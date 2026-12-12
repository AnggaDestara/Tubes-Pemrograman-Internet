@extends('layouts.app')
@section('judul', 'Progres Kenaikan Jabatan')

@section('isi')
<div class="page-head">
    <div>
        <h1>Halo, {{ $user->name }}</h1>
        <p class="muted">Jabatan saat ini: <b>{{ $user->jabatan?->nama ?: 'Belum diatur' }}</b></p>
    </div>
</div>

@if (! $hasil['tujuan'])
    <div class="card">
        <h2>Anda berada di jenjang tertinggi</h2>
        <p class="muted" style="margin:0">Tidak ada jenjang jabatan berikutnya di sistem.</p>
    </div>
@else
    <div class="card">
        <div class="grid c2" style="align-items:center">
            <div>
                <span class="muted small">Progres menuju</span>
                <h2 style="margin-bottom:.25rem">{{ $hasil['tujuan']->nama }}</h2>
                <div class="persen-besar">{{ rtrim(rtrim(number_format($hasil['persen'], 1, ',', ''), '0'), ',') }}%</div>
            </div>
            <div>
                @include('partials.progres', ['persen' => $hasil['persen'], 'besar' => true])
                <p style="margin:.75rem 0 0">
                    @if ($hasil['rincian']->isEmpty())
                        <span class="pill warn">Syarat jenjang ini belum disiapkan admin</span>
                    @elseif ($hasil['layak'])
                        <span class="pill ok">Seluruh syarat terpenuhi — Anda dapat mengajukan kenaikan jabatan</span>
                    @else
                        Anda telah menyelesaikan <b>{{ rtrim(rtrim(number_format($hasil['persen'], 1, ',', ''), '0'), ',') }}%</b> persyaratan kenaikan jabatan.
                    @endif
                </p>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="page-head" style="margin-bottom:.5rem">
            <h2>Rincian Syarat</h2>
            <div class="aksi">
                <a class="btn sekunder kecil" href="{{ route('dosen.kinerja.create') }}">+ Catat kinerja</a>
                @if ($hasil['layak'])
                    <a class="btn ok kecil" href="{{ route('dosen.pengajuan.index') }}">Ajukan sekarang</a>
                @endif
            </div>
        </div>
        <div class="tabel-wrap">
            <table>
                <thead><tr><th>Kategori</th><th>Syarat</th><th>Capaian / Target</th><th style="width:22%">Progres</th><th>Status</th></tr></thead>
                <tbody>
                @forelse ($hasil['rincian'] as $r)
                    <tr>
                        <td><span class="pill info">{{ $r['syarat']->kategori }}</span></td>
                        <td>{{ $r['syarat']->nama }}</td>
                        <td>{{ number_format($r['capaian'], 2, ',', '.') }} / {{ number_format($r['target'], 2, ',', '.') }}</td>
                        <td>@include('partials.progres', ['persen' => $r['persen']])</td>
                        <td>
                            @if ($r['terpenuhi']) <span class="pill ok">Terpenuhi</span>
                            @else <span class="pill warn">Kurang {{ number_format($r['target'] - $r['capaian'], 2, ',', '.') }}</span> @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="muted">Belum ada syarat untuk jenjang ini.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endif

@if ($pengajuanTerakhir)
    <div class="card">
        <h2>Pengajuan Terakhir</h2>
        <p style="margin:0">
            Ke <b>{{ $pengajuanTerakhir->jabatanTujuan->nama }}</b>
            @include('partials.status', ['status' => $pengajuanTerakhir->status])
            <span class="muted small">— {{ $pengajuanTerakhir->created_at->translatedFormat('d F Y') }}</span>
        </p>
        @if ($pengajuanTerakhir->catatan)
            <p class="muted small" style="margin:.5rem 0 0">Catatan pimpinan: {{ $pengajuanTerakhir->catatan }}</p>
        @endif
    </div>
@endif
@endsection
