@extends('layouts.app')
@section('judul', 'Verifikasi Pengajuan')

@section('isi')
<div class="page-head">
    <div><h1>Verifikasi Pengajuan</h1><p class="muted">Periksa kelengkapan lalu setujui atau tolak pengajuan kenaikan jabatan.</p></div>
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
            <thead><tr><th>Dosen</th><th>Jabatan sekarang</th><th>Tujuan</th><th>Status</th><th>Diajukan</th><th></th></tr></thead>
            <tbody>
            @forelse ($pengajuans as $p)
                <tr>
                    <td><b>{{ $p->user->name }}</b><br><span class="muted small">{{ $p->user->nip ?: '-' }}</span></td>
                    <td>{{ $p->user->jabatan?->nama ?: '-' }}</td>
                    <td>{{ $p->jabatanTujuan->nama }}</td>
                    <td>@include('partials.status', ['status' => $p->status])</td>
                    <td class="nowrap">{{ $p->created_at->translatedFormat('d F Y') }}</td>
                    <td><a class="btn kecil" href="{{ route('pimpinan.pengajuan.show', $p) }}">{{ $p->status === 'menunggu' ? 'Periksa' : 'Detail' }}</a></td>
                </tr>
            @empty
                <tr><td colspan="6" class="muted">Tidak ada pengajuan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $pengajuans->links('pagination::bootstrap-4') }}
</div>
@endsection
