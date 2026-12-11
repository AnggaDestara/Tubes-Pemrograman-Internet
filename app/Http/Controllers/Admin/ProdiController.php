<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Prodi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Kelola program studi di lingkup fakultas (CRUD). */
class ProdiController extends Controller
{
    public function index()
    {
        return view('admin.prodi.index', [
            'prodis' => Prodi::withCount('users')->orderBy('nama')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.prodi.form', ['prodi' => new Prodi(['jenjang' => 'S1'])]);
    }

    public function store(Request $request): RedirectResponse
    {
        Prodi::create($this->validasi($request));

        return redirect()->route('admin.prodi.index')->with('sukses', 'Program studi berhasil ditambahkan.');
    }

    public function edit(Prodi $prodi)
    {
        return view('admin.prodi.form', ['prodi' => $prodi]);
    }

    public function update(Request $request, Prodi $prodi): RedirectResponse
    {
        $prodi->update($this->validasi($request, $prodi));

        return redirect()->route('admin.prodi.index')->with('sukses', 'Program studi berhasil diperbarui.');
    }

    public function destroy(Prodi $prodi): RedirectResponse
    {
        if ($prodi->users()->exists()) {
            return back()->with('galat', 'Program studi masih memiliki karyawan, pindahkan karyawannya terlebih dahulu.');
        }

        $prodi->delete();

        return back()->with('sukses', 'Program studi berhasil dihapus.');
    }

    private function validasi(Request $request, ?Prodi $prodi = null): array
    {
        return $request->validate([
            'kode' => ['required', 'string', 'max:20', Rule::unique('prodis', 'kode')->ignore($prodi?->id)],
            'nama' => ['required', 'string', 'max:255'],
            'jenjang' => ['required', Rule::in(Prodi::JENJANG)],
            'ketua' => ['nullable', 'string', 'max:255'],
        ]);
    }
}
