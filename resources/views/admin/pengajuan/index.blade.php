@extends('layouts.app')
@section('judul', 'Pengajuan')

@section('isi')
<div class="page-head">
    <div><h1>Pengajuan Kenaikan Jabatan</h1><p class="muted">Seluruh pengajuan dari dosen. Keputusan diberikan oleh pimpinan.</p></div>
</div>

<div class="card">
    <form class="filter" method="GET">
        <select name="status">
            <option value="">Semua status</option>
            @foreach (['menunggu' => 'Menunggu', 'disetujui' => 'Disetujui', 'ditolak' => 'Ditolak'] as $nilai => $label)
                <option value="{{ $nilai }}" @selected(request('status') === $nilai)>{{ $label }}</option>
            @endforeach
        </select>
        <button class="btn sekunder">Filter</button>
    </form>

    <div class="tabel-wrap">
        <table>
            <thead><tr><th>Dosen</th><th>Jabatan tujuan</th><th>Status</th><th>Diajukan</th><th>Keputusan</th><th></th></tr></thead>
            <tbody>
            @forelse ($pengajuans as $p)
                <tr>
                    <td><b>{{ $p->user->name }}</b></td>
                    <td>{{ $p->jabatanTujuan->nama }}</td>
                    <td>@include('partials.status', ['status' => $p->status])</td>
                    <td class="nowrap">{{ $p->created_at->translatedFormat('d F Y') }}</td>
                    <td class="small">
                        @if ($p->diputuskan_pada)
                            {{ $p->pemutus?->name ?: '-' }}<br><span class="muted">{{ $p->diputuskan_pada->translatedFormat('d F Y') }}</span>
                            @if ($p->catatan)<br><span class="muted">{{ $p->catatan }}</span>@endif
                        @else - @endif
                    </td>
                    <td>
                        <form method="POST" action="{{ route('admin.pengajuan.destroy', $p) }}" onsubmit="return confirm('Hapus data pengajuan ini?')">
                            @csrf @method('DELETE')
                            <button class="btn kecil bahaya">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="muted">Belum ada pengajuan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $pengajuans->links('pagination::bootstrap-4') }}
</div>
@endsection
