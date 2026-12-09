<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jabatan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Kelola jenjang jabatan fungsional (CRUD). */
class JabatanController extends Controller
{
    public function index()
    {
        return view('admin.jabatan.index', [
            'jabatans' => Jabatan::withCount(['syarats', 'users'])->orderBy('urutan')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.jabatan.form', [
            'jabatan' => new Jabatan(['urutan' => (Jabatan::max('urutan') ?? 0) + 1]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Jabatan::create($this->validasi($request));

        return redirect()->route('admin.jabatan.index')->with('sukses', 'Jabatan berhasil ditambahkan.');
    }

    public function edit(Jabatan $jabatan)
    {
        return view('admin.jabatan.form', ['jabatan' => $jabatan]);
    }

    public function update(Request $request, Jabatan $jabatan): RedirectResponse
    {
        $jabatan->update($this->validasi($request, $jabatan));

        return redirect()->route('admin.jabatan.index')->with('sukses', 'Jabatan berhasil diperbarui.');
    }

    public function destroy(Jabatan $jabatan): RedirectResponse
    {
        if ($jabatan->users()->exists()) {
            return back()->with('galat', 'Jabatan masih dipakai oleh karyawan, ubah jabatan karyawan terlebih dahulu.');
        }

        $jabatan->delete();

        return back()->with('sukses', 'Jabatan berhasil dihapus beserta syaratnya.');
    }

    private function validasi(Request $request, ?Jabatan $jabatan = null): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'urutan' => ['required', 'integer', 'min:1', Rule::unique('jabatans', 'urutan')->ignore($jabatan?->id)],
            'keterangan' => ['nullable', 'string'],
        ]);
    }
}
