@extends('layouts.app')
@section('judul', 'Jabatan')

@section('isi')
<div class="page-head">
    <div><h1>Jenjang Jabatan</h1><p class="muted">Urutan menentukan jenjang berikutnya yang dituju dosen.</p></div>
    <a class="btn" href="{{ route('admin.jabatan.create') }}">+ Tambah jabatan</a>
</div>

<div class="card">
    <div class="tabel-wrap">
        <table>
            <thead><tr><th>Urutan</th><th>Jabatan</th><th>Keterangan</th><th>Syarat</th><th>Pemegang</th><th></th></tr></thead>
            <tbody>
            @forelse ($jabatans as $j)
                <tr>
                    <td>{{ $j->urutan }}</td>
                    <td><b>{{ $j->nama }}</b></td>
                    <td class="muted">{{ $j->keterangan ?: '-' }}</td>
                    <td>{{ $j->syarats_count }}</td>
                    <td>{{ $j->users_count }}</td>
                    <td>
                        <div class="aksi">
                            <a class="btn kecil sekunder" href="{{ route('admin.jabatan.edit', $j) }}">Ubah</a>
                            <form method="POST" action="{{ route('admin.jabatan.destroy', $j) }}" onsubmit="return confirm('Hapus jabatan {{ $j->nama }} beserta seluruh syaratnya?')">
                                @csrf @method('DELETE')
                                <button class="btn kecil bahaya">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="muted">Belum ada jabatan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
