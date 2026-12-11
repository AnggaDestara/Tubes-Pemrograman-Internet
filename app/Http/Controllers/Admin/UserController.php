<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jabatan;
use App\Models\Prodi;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

/** Kelola data karyawan sekaligus akun pengguna (CRUD). */
class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::with(['jabatan', 'prodi'])
            ->when($request->filled('prodi_id'), fn ($q) => $q->where('prodi_id', $request->prodi_id))
            ->when($request->filled('q'), function ($q) use ($request) {
                $kata = '%'.$request->q.'%';
                $q->where(fn ($w) => $w->where('name', 'like', $kata)
                    ->orWhere('email', 'like', $kata)
                    ->orWhere('nip', 'like', $kata));
            })
            ->when($request->filled('role'), fn ($q) => $q->where('role', $request->role))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.users.index', ['users' => $users, 'prodis' => Prodi::orderBy('nama')->get()]);
    }

    public function create()
    {
        return view('admin.users.form', [
            'user' => new User(['aktif' => true, 'role' => User::ROLE_DOSEN]),
            'jabatans' => Jabatan::orderBy('urutan')->get(),
            'prodis' => Prodi::orderBy('nama')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validasi($request);
        $data['aktif'] = $request->boolean('aktif');

        User::create($data);

        return redirect()->route('admin.users.index')->with('sukses', 'Akun berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        return view('admin.users.form', [
            'user' => $user,
            'jabatans' => Jabatan::orderBy('urutan')->get(),
            'prodis' => Prodi::orderBy('nama')->get(),
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $this->validasi($request, $user);
        $data['aktif'] = $request->boolean('aktif');

        if (empty($data['password'])) {
            unset($data['password']);
        }

        // Admin tidak boleh menonaktifkan / menurunkan perannya sendiri
        if ($user->id === Auth::id()) {
            $data['aktif'] = true;
            $data['role'] = User::ROLE_ADMIN;
        }

        $user->update($data);

        return redirect()->route('admin.users.index')->with('sukses', 'Akun berhasil diperbarui.');
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->id === Auth::id()) {
            return back()->with('galat', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $user->delete();

        return back()->with('sukses', 'Akun berhasil dihapus.');
    }

    private function validasi(Request $request, ?User $user = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user?->id)],
            'role' => ['required', Rule::in(array_keys(User::ROLES))],
            'nip' => ['nullable', 'string', 'max:50', Rule::unique('users', 'nip')->ignore($user?->id)],
            'prodi_id' => ['nullable', 'exists:prodis,id'],
            'jabatan_id' => ['nullable', 'exists:jabatans,id'],
            'password' => [$user ? 'nullable' : 'required', 'string', 'min:8'],
        ]);
    }
}
