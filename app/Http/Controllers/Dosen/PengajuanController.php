<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Notifikasi;
use App\Models\Pengajuan;
use App\Models\User;
use App\Services\ProgresService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

/** Dosen mengajukan kenaikan jabatan saat seluruh syarat terpenuhi. */
class PengajuanController extends Controller
{
    public function __construct(private ProgresService $progres) {}

    public function index()
    {
        $user = Auth::user();

        return view('dosen.pengajuan.index', [
            'hasil' => $this->progres->hitung($user),
            'pengajuans' => $user->pengajuans()->with(['jabatanTujuan', 'pemutus'])->latest()->paginate(10),
            'adaMenunggu' => $user->pengajuans()->where('status', Pengajuan::MENUNGGU)->exists(),
        ]);
    }

    public function store(): RedirectResponse
    {
        $user = Auth::user();
        $hasil = $this->progres->hitung($user);

        if (! $hasil['layak']) {
            return back()->with('galat', 'Persyaratan belum seluruhnya terpenuhi, pengajuan belum dapat dikirim.');
        }

        if ($user->pengajuans()->where('status', Pengajuan::MENUNGGU)->exists()) {
            return back()->with('galat', 'Anda masih memiliki pengajuan yang menunggu keputusan.');
        }

        $pengajuan = $user->pengajuans()->create([
            'jabatan_tujuan_id' => $hasil['tujuan']->id,
            'status' => Pengajuan::MENUNGGU,
            'persen_saat_ajuan' => $hasil['persen'],
        ]);

        // Beritahu seluruh pimpinan aktif
        User::where('role', User::ROLE_PIMPINAN)->where('aktif', true)->get()->each(
            fn (User $pimpinan) => Notifikasi::create([
                'user_id' => $pimpinan->id,
                'jenis' => 'pengajuan',
                'judul' => 'Pengajuan kenaikan jabatan baru',
                'pesan' => "{$user->name} mengajukan kenaikan jabatan ke {$pengajuan->jabatanTujuan->nama}.",
            ])
        );

        return redirect()->route('dosen.pengajuan.index')->with('sukses', 'Pengajuan berhasil dikirim ke pimpinan.');
    }

    /** Pengajuan hanya dapat dibatalkan selama masih menunggu. */
    public function destroy(Pengajuan $pengajuan): RedirectResponse
    {
        abort_unless($pengajuan->user_id === Auth::id(), 403);

        if ($pengajuan->status !== Pengajuan::MENUNGGU) {
            return back()->with('galat', 'Pengajuan yang sudah diputuskan tidak dapat dibatalkan.');
        }

        $pengajuan->delete();

        return back()->with('sukses', 'Pengajuan dibatalkan.');
    }
}
