<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengajuan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/** Admin memantau seluruh pengajuan dan dapat menghapus data keliru. */
class PengajuanController extends Controller
{
    public function index(Request $request)
    {
        $pengajuans = Pengajuan::with(['user', 'jabatanTujuan', 'pemutus'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.pengajuan.index', ['pengajuans' => $pengajuans]);
    }

    public function destroy(Pengajuan $pengajuan): RedirectResponse
    {
        $pengajuan->delete();

        return back()->with('sukses', 'Pengajuan berhasil dihapus.');
    }
}
