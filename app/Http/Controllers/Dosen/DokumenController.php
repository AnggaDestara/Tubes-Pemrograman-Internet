<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Dokumen;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

/** Dosen mengunggah dokumen pendukung (CRUD) dan dokumen dapat diunduh pihak berwenang. */
class DokumenController extends Controller
{
    public function index()
    {
        return view('dosen.dokumen.index', [
            'dokumens' => Auth::user()->dokumens()->with('kinerja')->latest()->paginate(10),
        ]);
    }

    public function create()
    {
        return view('dosen.dokumen.form', [
            'dokumen' => new Dokumen,
            'kinerjas' => Auth::user()->kinerjas()->orderByDesc('tanggal')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validasi($request, true);
        $berkas = $request->file('berkas');

        Auth::user()->dokumens()->create([
            'nama' => $data['nama'],
            'jenis' => $data['jenis'],
            'kinerja_id' => $data['kinerja_id'] ?? null,
            'nama_asli' => $berkas->getClientOriginalName(),
            'path' => $berkas->store('dokumen/'.Auth::id(), 'public'),
        ]);

        return redirect()->route('dosen.dokumen.index')->with('sukses', 'Dokumen berhasil diunggah.');
    }

    public function edit(Dokumen $dokumen)
    {
        $this->pastikanMilik($dokumen);

        return view('dosen.dokumen.form', [
            'dokumen' => $dokumen,
            'kinerjas' => Auth::user()->kinerjas()->orderByDesc('tanggal')->get(),
        ]);
    }

    public function update(Request $request, Dokumen $dokumen): RedirectResponse
    {
        $this->pastikanMilik($dokumen);
        $data = $this->validasi($request, false);

        $perubahan = [
            'nama' => $data['nama'],
            'jenis' => $data['jenis'],
            'kinerja_id' => $data['kinerja_id'] ?? null,
        ];

        // Ganti berkas hanya bila pengguna memilih berkas baru
        if ($berkas = $request->file('berkas')) {
            Storage::disk('public')->delete($dokumen->path);
            $perubahan['nama_asli'] = $berkas->getClientOriginalName();
            $perubahan['path'] = $berkas->store('dokumen/'.Auth::id(), 'public');
        }

        $dokumen->update($perubahan);

        return redirect()->route('dosen.dokumen.index')->with('sukses', 'Dokumen berhasil diperbarui.');
    }

    public function destroy(Dokumen $dokumen): RedirectResponse
    {
        $this->pastikanMilik($dokumen);
        Storage::disk('public')->delete($dokumen->path);
        $dokumen->delete();

        return back()->with('sukses', 'Dokumen berhasil dihapus.');
    }

    /** Unduh berkas: pemilik, admin, atau pimpinan. */
    public function unduh(Dokumen $dokumen)
    {
        $user = Auth::user();
        abort_unless(
            $dokumen->user_id === $user->id || in_array($user->role, [User::ROLE_ADMIN, User::ROLE_PIMPINAN], true),
            403
        );
        abort_unless(Storage::disk('public')->exists($dokumen->path), 404, 'Berkas tidak ditemukan.');

        return Storage::disk('public')->download($dokumen->path, $dokumen->nama_asli);
    }

    private function validasi(Request $request, bool $berkasWajib): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'jenis' => ['required', Rule::in(Dokumen::JENIS)],
            'kinerja_id' => ['nullable', Rule::exists('kinerjas', 'id')->where('user_id', Auth::id())],
            'berkas' => [$berkasWajib ? 'required' : 'nullable', 'file', 'mimes:pdf,jpg,jpeg,png,doc,docx', 'max:5120'],
        ]);
    }

    private function pastikanMilik(Dokumen $dokumen): void
    {
        abort_unless($dokumen->user_id === Auth::id(), 403);
    }
}
