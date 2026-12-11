<?php

namespace App\Http\Controllers;

use App\Models\Jabatan;
use App\Models\Pengajuan;
use App\Models\Prodi;
use App\Models\Syarat;
use App\Models\User;
use App\Services\ProgresService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /** Arahkan pengguna ke dashboard sesuai perannya. */
    public function index(): RedirectResponse
    {
        return match (Auth::user()->role) {
            User::ROLE_ADMIN => redirect()->route('admin.dashboard'),
            User::ROLE_PIMPINAN => redirect()->route('pimpinan.dashboard'),
            default => redirect()->route('dosen.dashboard'),
        };
    }

    public function admin()
    {
        return view('dashboard.admin', [
            'jumlahAkun' => User::count(),
            'jumlahDosen' => User::where('role', User::ROLE_DOSEN)->count(),
            'jumlahProdi' => Prodi::count(),
            'jumlahJabatan' => Jabatan::count(),
            'jumlahSyarat' => Syarat::count(),
            'menunggu' => Pengajuan::where('status', Pengajuan::MENUNGGU)->count(),
            'terbaru' => Pengajuan::with(['user', 'jabatanTujuan'])->latest()->take(5)->get(),
        ]);
    }

    public function dosen(ProgresService $progres)
    {
        $user = Auth::user()->load('jabatan');

        return view('dashboard.dosen', [
            'user' => $user,
            'hasil' => $progres->hitung($user),
            'pengajuanTerakhir' => $user->pengajuans()->with('jabatanTujuan')->latest()->first(),
        ]);
    }

    public function pimpinan(Request $request, ProgresService $progres)
    {
        $dosens = User::with(['jabatan', 'prodi'])
            ->where('role', User::ROLE_DOSEN)->where('aktif', true)
            ->when($request->filled('prodi_id'), fn ($q) => $q->where('prodi_id', $request->prodi_id))
            ->orderBy('name')->get()
            ->map(function (User $dosen) use ($progres) {
                $hasil = $progres->hitung($dosen);
                $dosen->setAttribute('persen', $hasil['persen']);
                $dosen->setAttribute('layak', $hasil['layak']);
                $dosen->setAttribute('tujuan', $hasil['tujuan']);

                return $dosen;
            });

        return view('dashboard.pimpinan', [
            'dosens' => $dosens,
            'prodis' => Prodi::orderBy('nama')->get(),
            'menunggu' => Pengajuan::where('status', Pengajuan::MENUNGGU)->count(),
        ]);
    }
}
