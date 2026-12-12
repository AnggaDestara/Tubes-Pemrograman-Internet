@extends('layouts.app')
@section('judul', 'Kinerja')

@section('isi')
<div class="page-head">
    <div><h1>Kinerja Saya</h1><p class="muted">Setiap catatan menambah angka kredit pada syarat jabatan tujuan.</p></div>
    <a class="btn" href="{{ route('dosen.kinerja.create') }}">+ Catat kinerja</a>
</div>

<div class="card">
    <div class="tabel-wrap">
        <table>
            <thead><tr><th>Tanggal</th><th>Kegiatan</th><th>Syarat</th><th class="right">Angka kredit</th><th></th></tr></thead>
            <tbody>
            @forelse ($kinerjas as $k)
                <tr>
                    <td class="nowrap">{{ $k->tanggal->translatedFormat('d F Y') }}</td>
                    <td><b>{{ $k->judul }}</b>@if ($k->keterangan)<br><span class="muted small">{{ $k->keterangan }}</span>@endif</td>
                    <td><span class="pill info">{{ $k->syarat->kategori }}</span> <span class="small">{{ $k->syarat->nama }}</span><br><span class="muted small">untuk {{ $k->syarat->jabatan->nama }}</span></td>
                    <td class="right nowrap">{{ number_format($k->angka_kredit, 2, ',', '.') }}</td>
                    <td>
                        <div class="aksi">
                            <a class="btn kecil sekunder" href="{{ route('dosen.kinerja.edit', $k) }}">Ubah</a>
                            <form method="POST" action="{{ route('dosen.kinerja.destroy', $k) }}" onsubmit="return confirm('Hapus catatan kinerja ini?')">
                                @csrf @method('DELETE')
                                <button class="btn kecil bahaya">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="muted">Belum ada catatan kinerja.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $kinerjas->links('pagination::bootstrap-4') }}
</div>
@endsection
