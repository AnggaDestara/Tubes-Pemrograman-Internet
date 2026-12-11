<?php

namespace App\Http\Controllers;

use App\Models\Jabatan;
use App\Models\Prodi;
use App\Models\Syarat;
use App\Models\User;

class HomeController extends Controller
{
    /** Beranda publik: ringkasan sistem dan jenjang jabatan. */
    public function beranda()
    {
        return view('beranda', [
            'jabatans' => Jabatan::withCount('syarats')->orderBy('urutan')->get(),
            'prodis' => Prodi::withCount(['users' => fn ($q) => $q->where('role', User::ROLE_DOSEN)->where('aktif', true)])
                ->orderBy('nama')->get(),
            'jumlahDosen' => User::where('role', User::ROLE_DOSEN)->where('aktif', true)->count(),
            'jumlahSyarat' => Syarat::count(),
        ]);
    }

    /** Informasi publik: persyaratan kenaikan jabatan tiap jenjang. */
    public function informasi()
    {
        return view('informasi', [
            'jabatans' => Jabatan::with(['syarats' => fn ($q) => $q->orderBy('kategori')->orderBy('nama')])
                ->orderBy('urutan')->get(),
        ]);
    }
}
