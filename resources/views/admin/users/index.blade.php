@extends('layouts.app')
@section('judul', 'Akun & Karyawan')

@section('isi')
<div class="page-head">
    <div><h1>Akun & Karyawan</h1><p class="muted">Kelola data karyawan sekaligus akun login.</p></div>
    <a class="btn" href="{{ route('admin.users.create') }}">+ Tambah akun</a>
</div>

<div class="card">
    <form class="filter" method="GET">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama, email, atau NIP">
        <select name="role">
            <option value="">Semua peran</option>
            @foreach (\App\Models\User::ROLES as $nilai => $label)
                <option value="{{ $nilai }}" @selected(request('role') === $nilai)>{{ $label }}</option>
            @endforeach
        </select>
        <button class="btn sekunder">Cari</button>
    </form>

    <div class="tabel-wrap">
        <table>
            <thead><tr><th>Nama</th><th>Email</th><th>NIP</th><th>Peran</th><th>Jabatan</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @forelse ($users as $u)
                <tr>
                    <td><b>{{ $u->name }}</b></td>
                    <td>{{ $u->email }}</td>
                    <td>{{ $u->nip ?: '-' }}</td>
                    <td>{{ $u->role_label }}</td>
                    <td>{{ $u->jabatan?->nama ?: '-' }}</td>
                    <td>@if ($u->aktif) <span class="pill ok">Aktif</span> @else <span class="pill bad">Nonaktif</span> @endif</td>
                    <td>
                        <div class="aksi">
                            <a class="btn kecil sekunder" href="{{ route('admin.users.edit', $u) }}">Ubah</a>
                            @if ($u->id !== auth()->id())
                                <form method="POST" action="{{ route('admin.users.destroy', $u) }}" onsubmit="return confirm('Hapus akun {{ $u->name }}? Seluruh kinerja dan dokumennya ikut terhapus.')">
                                    @csrf @method('DELETE')
                                    <button class="btn kecil bahaya">Hapus</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="muted">Tidak ada data.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $users->links('pagination::bootstrap-4') }}
</div>
@endsection
