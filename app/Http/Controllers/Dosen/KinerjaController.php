<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Kinerja;
use App\Models\Syarat;
use App\Services\ProgresService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

/** Dosen mencatat kegiatan / angka kredit (CRUD) yang dihitung ke syarat jabatan tujuan. */
class KinerjaController extends Controller
{
    public function __construct(private ProgresService $progres) {}

    public function index()
    {
        return view('dosen.kinerja.index', [
            'kinerjas' => Auth::user()->kinerjas()->with('syarat.jabatan')->orderByDesc('tanggal')->paginate(10),
        ]);
    }

    public function create()
    {
        return view('dosen.kinerja.form', [
            'kinerja' => new Kinerja(['tanggal' => now()]),
            'syarats' => $this->pilihanSyarat(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validasi($request, $this->pilihanSyarat());
        Auth::user()->kinerjas()->create($data);
        $this->progres->perbaruiNotifikasi(Auth::user());

        return redirect()->route('dosen.kinerja.index')->with('sukses', 'Kinerja berhasil ditambahkan.');
    }

    public function edit(Kinerja $kinerja)
    {
        $this->pastikanMilik($kinerja);

        return view('dosen.kinerja.form', [
            'kinerja' => $kinerja,
            'syarats' => $this->pilihanSyarat($kinerja),
        ]);
    }

    public function update(Request $request, Kinerja $kinerja): RedirectResponse
    {
        $this->pastikanMilik($kinerja);
        $kinerja->update($this->validasi($request, $this->pilihanSyarat($kinerja)));
        $this->progres->perbaruiNotifikasi(Auth::user());

        return redirect()->route('dosen.kinerja.index')->with('sukses', 'Kinerja berhasil diperbarui.');
    }

    public function destroy(Kinerja $kinerja): RedirectResponse
    {
        $this->pastikanMilik($kinerja);
        $kinerja->delete();
        $this->progres->perbaruiNotifikasi(Auth::user());

        return back()->with('sukses', 'Kinerja berhasil dihapus.');
    }

    /** Syarat jabatan tujuan saat ini (ditambah syarat milik kinerja yang sedang diubah). */
    private function pilihanSyarat(?Kinerja $kinerja = null)
    {
        $tujuan = $this->progres->jabatanTujuan(Auth::user());

        return Syarat::with('jabatan')
            ->when($tujuan, fn ($q) => $q->where('jabatan_id', $tujuan->id), fn ($q) => $q->whereRaw('1 = 0'))
            ->when($kinerja, fn ($q) => $q->orWhere('id', $kinerja->syarat_id))
            ->orderBy('kategori')->orderBy('nama')
            ->get();
    }

    private function validasi(Request $request, $syarats): array
    {
        return $request->validate([
            'syarat_id' => ['required', Rule::in($syarats->pluck('id')->all())],
            'judul' => ['required', 'string', 'max:255'],
            'angka_kredit' => ['required', 'numeric', 'min:0.01', 'max:99999'],
            'tanggal' => ['required', 'date', 'before_or_equal:today'],
            'keterangan' => ['nullable', 'string'],
        ]);
    }

    private function pastikanMilik(Kinerja $kinerja): void
    {
        abort_unless($kinerja->user_id === Auth::id(), 403);
    }
}
