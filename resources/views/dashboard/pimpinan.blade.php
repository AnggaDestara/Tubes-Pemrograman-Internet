@extends('layouts.app')
@section('judul', 'Dashboard Pimpinan')

@section('isi')
<div class="page-head">
    <div><h1>Dashboard Pimpinan</h1><p class="muted">Pantau progres kenaikan jabatan seluruh dosen dan tenaga pendidik Program Studi {{ config('prodi.nama') }}.</p></div>
    <a class="btn" href="{{ route('pimpinan.pengajuan.index', ['status' => 'menunggu']) }}">
        Pengajuan menunggu @if ($menunggu) ({{ $menunggu }}) @endif
    </a>
</div>

<div class="card">
    <div class="tabel-wrap">
        <table>
            <thead><tr><th>Nama</th><th>NIP</th><th>Jabatan</th><th>Menuju</th><th style="width:22%">Progres</th><th>Status</th></tr></thead>
            <tbody>
            @forelse ($dosens as $d)
                <tr>
                    <td><b>{{ $d->name }}</b></td>
                    <td>{{ $d->nip ?: '-' }}</td>
                    <td>{{ $d->jabatan?->nama ?: '-' }}</td>
                    <td>{{ $d->tujuan?->nama ?: '-' }}</td>
                    <td>
                        @include('partials.progres', ['persen' => $d->persen])
                        <span class="small muted">{{ rtrim(rtrim(number_format($d->persen, 1, ',', ''), '0'), ',') }}%</span>
                    </td>
                    <td>
                        @if ($d->layak) <span class="pill ok">Layak</span>
                        @elseif (! $d->tujuan) <span class="pill info">Jenjang tertinggi</span>
                        @else <span class="pill warn">Belum layak</span> @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="muted">Belum ada data dosen.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
