<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jabatan;
use App\Models\Syarat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Kelola syarat kenaikan jabatan per jenjang (CRUD). */
class SyaratController extends Controller
{
    public function index(Request $request)
    {
        $syarats = Syarat::with('jabatan')
            ->when($request->filled('jabatan_id'), fn ($q) => $q->where('jabatan_id', $request->jabatan_id))
            ->orderBy('jabatan_id')->orderBy('kategori')->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('admin.syarat.index', [
            'syarats' => $syarats,
            'jabatans' => Jabatan::orderBy('urutan')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.syarat.form', ['syarat' => new Syarat, 'jabatans' => Jabatan::orderBy('urutan')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        Syarat::create($this->validasi($request));

        return redirect()->route('admin.syarat.index')->with('sukses', 'Syarat berhasil ditambahkan.');
    }

    public function edit(Syarat $syarat)
    {
        return view('admin.syarat.form', ['syarat' => $syarat, 'jabatans' => Jabatan::orderBy('urutan')->get()]);
    }

    public function update(Request $request, Syarat $syarat): RedirectResponse
    {
        $syarat->update($this->validasi($request));

        return redirect()->route('admin.syarat.index')->with('sukses', 'Syarat berhasil diperbarui.');
    }

    public function destroy(Syarat $syarat): RedirectResponse
    {
        $syarat->delete();

        return back()->with('sukses', 'Syarat berhasil dihapus (kinerja terkait ikut terhapus).');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'jabatan_id' => ['required', 'exists:jabatans,id'],
            'kategori' => ['required', Rule::in(Syarat::KATEGORI)],
            'nama' => ['required', 'string', 'max:255'],
            'target_kredit' => ['required', 'numeric', 'min:0.01', 'max:99999'],
            'keterangan' => ['nullable', 'string'],
        ]);
    }
}
