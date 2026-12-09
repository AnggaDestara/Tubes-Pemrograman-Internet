<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class NotifikasiController extends Controller
{
    public function index()
    {
        return view('notifikasi.index', [
            'notifikasis' => Auth::user()->notifikasis()->latest()->paginate(10),
        ]);
    }

    public function baca(Notifikasi $notifikasi): RedirectResponse
    {
        $this->pastikanMilik($notifikasi);
        $notifikasi->update(['dibaca' => true]);

        return back();
    }

    public function bacaSemua(): RedirectResponse
    {
        Auth::user()->notifikasis()->where('dibaca', false)->update(['dibaca' => true]);

        return back()->with('sukses', 'Semua notifikasi ditandai sudah dibaca.');
    }

    public function destroy(Notifikasi $notifikasi): RedirectResponse
    {
        $this->pastikanMilik($notifikasi);
        $notifikasi->delete();

        return back()->with('sukses', 'Notifikasi dihapus.');
    }

    private function pastikanMilik(Notifikasi $notifikasi): void
    {
        abort_unless($notifikasi->user_id === Auth::id(), 403);
    }
}
