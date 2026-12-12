@extends('layouts.app')
@section('judul', 'Informasi Kenaikan Jabatan')

@section('isi')
<div class="page-head">
    <div>
        <h1>Informasi Kenaikan Jabatan</h1>
        <p class="muted">Persyaratan angka kredit untuk setiap jenjang jabatan. Halaman ini terbuka untuk umum.</p>
    </div>
</div>

@forelse ($jabatans as $jabatan)
    <div class="card">
        <h2>{{ $jabatan->urutan }}. {{ $jabatan->nama }}</h2>
        @if ($jabatan->keterangan)<p class="muted">{{ $jabatan->keterangan }}</p>@endif

        @if ($jabatan->syarats->isEmpty())
            <p class="muted small">Tidak ada syarat (jenjang awal).</p>
        @else
            <div class="tabel-wrap">
                <table>
                    <thead><tr><th>Kategori</th><th>Syarat</th><th class="right">Target Angka Kredit</th></tr></thead>
                    <tbody>
                    @foreach ($jabatan->syarats as $s)
                        <tr>
                            <td><span class="pill info">{{ $s->kategori }}</span></td>
                            <td>{{ $s->nama }}</td>
                            <td class="right">{{ number_format($s->target_kredit, 2, ',', '.') }}</td>
                        </tr>
                    @endforeach
                    <tr>
                        <td colspan="2"><b>Total</b></td>
                        <td class="right"><b>{{ number_format($jabatan->syarats->sum('target_kredit'), 2, ',', '.') }}</b></td>
                    </tr>
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@empty
    <div class="card muted">Belum ada data jabatan.</div>
@endforelse
@endsection
