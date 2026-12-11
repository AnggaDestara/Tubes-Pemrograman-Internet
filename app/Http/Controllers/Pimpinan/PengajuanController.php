<?php

namespace App\Http\Controllers\Pimpinan;

use App\Http\Controllers\Controller;
use App\Models\Notifikasi;
use App\Models\Pengajuan;
use App\Services\ProgresService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/** Pimpinan memeriksa dan memutuskan pengajuan kenaikan jabatan. */
class PengajuanController extends Controller
{
    public function __construct(private ProgresService $progres) {}

    public function index(Request $request)
    {
        $pengajuans = Pengajuan::with(['user.jabatan', 'user.prodi', 'jabatanTujuan'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('prodi_id'), fn ($q) => $q->whereHas('user', fn ($u) => $u->where('prodi_id', $request->prodi_id)))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('pimpinan.pengajuan.index', [
            'pengajuans' => $pengajuans,
            'prodis' => \App\Models\Prodi::orderBy('nama')->get(),
        ]);
    }

    public function show(Pengajuan $pengajuan)
    {
        $pengajuan->load(['user.jabatan', 'user.prodi', 'jabatanTujuan', 'pemutus']);
        $dosen = $pengajuan->user;

        $kinerjas = $dosen->kinerjas()
            ->whereHas('syarat', fn ($q) => $q->where('jabatan_id', $pengajuan->jabatan_tujuan_id))
            ->with('syarat')->orderByDesc('tanggal')->get();

        return view('pimpinan.pengajuan.show', [
            'pengajuan' => $pengajuan,
            'hasil' => $this->progres->hitung($dosen),
            'kinerjas' => $kinerjas,
            'dokumens' => $dosen->dokumens()->latest()->get(),
        ]);
    }

    public function putusan(Request $request, Pengajuan $pengajuan): RedirectResponse
    {
        if ($pengajuan->status !== Pengajuan::MENUNGGU) {
            return back()->with('galat', 'Pengajuan ini sudah diputuskan sebelumnya.');
        }

        $data = $request->validate([
            'keputusan' => ['required', Rule::in([Pengajuan::DISETUJUI, Pengajuan::DITOLAK])],
            'catatan' => ['nullable', 'required_if:keputusan,'.Pengajuan::DITOLAK, 'string'],
        ], [
            'catatan.required_if' => 'Catatan wajib diisi bila pengajuan ditolak.',
        ]);

        DB::transaction(function () use ($pengajuan, $data) {
            $pengajuan->update([
                'status' => $data['keputusan'],
                'catatan' => $data['catatan'] ?? null,
                'diputuskan_oleh' => Auth::id(),
                'diputuskan_pada' => now(),
            ]);

            $dosen = $pengajuan->user;
            $nama = $pengajuan->jabatanTujuan->nama;
            $disetujui = $data['keputusan'] === Pengajuan::DISETUJUI;

            if ($disetujui) {
                $dosen->update(['jabatan_id' => $pengajuan->jabatan_tujuan_id]);
                Notifikasi::where('user_id', $dosen->id)->whereIn('jenis', ['layak', 'progres'])->delete();
            }

            Notifikasi::create([
                'user_id' => $dosen->id,
                'jenis' => 'keputusan',
                'judul' => $disetujui ? 'Pengajuan kenaikan jabatan disetujui' : 'Pengajuan kenaikan jabatan ditolak',
                'pesan' => $disetujui
                    ? "Selamat, pengajuan Anda menjadi {$nama} telah disetujui."
                    : "Pengajuan Anda menjadi {$nama} ditolak. Catatan: {$data['catatan']}",
            ]);

            if ($disetujui) {
                // Hitung ulang progres menuju jenjang berikutnya
                $this->progres->perbaruiNotifikasi($dosen->fresh());
            }
        });

        return redirect()->route('pimpinan.pengajuan.index')->with('sukses', 'Keputusan berhasil disimpan.');
    }
}
