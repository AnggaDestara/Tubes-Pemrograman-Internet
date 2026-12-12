@extends('layouts.app')
@section('judul', 'Dokumen')

@section('isi')
<div class="page-head">
    <div><h1>Dokumen Pendukung</h1><p class="muted">Unggah bukti kegiatan (PDF, gambar, atau Word, maksimal 5 MB).</p></div>
    <a class="btn" href="{{ route('dosen.dokumen.create') }}">+ Unggah dokumen</a>
</div>

<div class="card">
    <div class="tabel-wrap">
        <table>
            <thead><tr><th>Nama dokumen</th><th>Jenis</th><th>Terkait kinerja</th><th>Diunggah</th><th></th></tr></thead>
            <tbody>
            @forelse ($dokumens as $d)
                <tr>
                    <td><b>{{ $d->nama }}</b><br><span class="muted small">{{ $d->nama_asli }}</span></td>
                    <td><span class="pill info">{{ $d->jenis }}</span></td>
                    <td>{{ $d->kinerja?->judul ?: '-' }}</td>
                    <td class="nowrap">{{ $d->created_at->translatedFormat('d F Y') }}</td>
                    <td>
                        <div class="aksi">
                            <a class="btn kecil sekunder" href="{{ route('dokumen.unduh', $d) }}">Unduh</a>
                            <a class="btn kecil sekunder" href="{{ route('dosen.dokumen.edit', $d) }}">Ubah</a>
                            <form method="POST" action="{{ route('dosen.dokumen.destroy', $d) }}" onsubmit="return confirm('Hapus dokumen ini?')">
                                @csrf @method('DELETE')
                                <button class="btn kecil bahaya">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="muted">Belum ada dokumen.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $dokumens->links('pagination::bootstrap-4') }}
</div>
@endsection
