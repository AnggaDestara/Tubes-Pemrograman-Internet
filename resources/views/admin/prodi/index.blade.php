@extends('layouts.app')
@section('judul', 'Program Studi')

@section('isi')
<div class="page-head">
    <div><h1>Program Studi</h1><p class="muted">Program studi di {{ config('fakultas.nama') }}.</p></div>
    <a class="btn" href="{{ route('admin.prodi.create') }}">+ Tambah program studi</a>
</div>

<div class="card">
    <div class="tabel-wrap">
        <table>
            <thead><tr><th>Kode</th><th>Program studi</th><th>Jenjang</th><th>Ketua prodi</th><th>Karyawan</th><th></th></tr></thead>
            <tbody>
            @forelse ($prodis as $p)
                <tr>
                    <td>{{ $p->kode }}</td>
                    <td><b>{{ $p->nama }}</b></td>
                    <td><span class="pill info">{{ $p->jenjang }}</span></td>
                    <td>{{ $p->ketua ?: '-' }}</td>
                    <td>{{ $p->users_count }}</td>
                    <td>
                        <div class="aksi">
                            <a class="btn kecil sekunder" href="{{ route('admin.prodi.edit', $p) }}">Ubah</a>
                            <form method="POST" action="{{ route('admin.prodi.destroy', $p) }}" onsubmit="return confirm('Hapus program studi {{ $p->nama }}?')">
                                @csrf @method('DELETE')
                                <button class="btn kecil bahaya">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="muted">Belum ada program studi.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
