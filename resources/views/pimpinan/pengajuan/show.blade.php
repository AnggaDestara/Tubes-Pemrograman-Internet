@extends('layouts.app')
@section('judul', 'Detail Pengajuan')

@section('isi')
@php($dosen = $pengajuan->user)
<div class="page-head">
    <div>
        <h1>Pengajuan {{ $dosen->name }}</h1>
        <p class="muted">
            {{ $dosen->jabatan?->nama ?: '-' }} &rarr; <b>{{ $pengajuan->jabatanTujuan->nama }}</b>
            @include('partials.status', ['status' => $pengajuan->status])
        </p>
    </div>
    <a class="btn sekunder" href="{{ route('pimpinan.pengajuan.index') }}">&larr; Kembali</a>
</div>

<div class="card">
    <h2>Data Dosen</h2>
    <div class="grid c3">
        <div><span class="muted small">NIP</span><br><b>{{ $dosen->nip ?: '-' }}</b></div>
        <div><span class="muted small">Program studi</span><br><b>{{ config('prodi.nama') }}</b></div>
        <div><span class="muted small">Progres saat diajukan</span><br><b>{{ rtrim(rtrim(number_format($pengajuan->persen_saat_ajuan, 1, ',', ''), '0'), ',') }}%</b></div>
    </div>
</div>

<div class="card">
    <h2>Kinerja untuk {{ $pengajuan->jabatanTujuan->nama }}</h2>
    <div class="tabel-wrap">
        <table>
            <thead><tr><th>Tanggal</th><th>Kegiatan</th><th>Syarat</th><th class="right">Angka kredit</th></tr></thead>
            <tbody>
            @forelse ($kinerjas as $k)
                <tr>
                    <td class="nowrap">{{ $k->tanggal->translatedFormat('d F Y') }}</td>
                    <td>{{ $k->judul }}</td>
                    <td><span class="pill info">{{ $k->syarat->kategori }}</span> <span class="small">{{ $k->syarat->nama }}</span></td>
                    <td class="right">{{ number_format($k->angka_kredit, 2, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="muted">Tidak ada catatan kinerja.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <h2>Dokumen Pendukung</h2>
    <div class="tabel-wrap">
        <table>
            <thead><tr><th>Nama</th><th>Jenis</th><th>Diunggah</th><th></th></tr></thead>
            <tbody>
            @forelse ($dokumens as $d)
                <tr>
                    <td>{{ $d->nama }}<br><span class="muted small">{{ $d->nama_asli }}</span></td>
                    <td><span class="pill info">{{ $d->jenis }}</span></td>
                    <td class="nowrap">{{ $d->created_at->translatedFormat('d F Y') }}</td>
                    <td><a class="btn kecil sekunder" href="{{ route('dokumen.unduh', $d) }}">Unduh</a></td>
                </tr>
            @empty
                <tr><td colspan="4" class="muted">Belum ada dokumen.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

@if ($pengajuan->status === 'menunggu')
    <div class="card">
        <h2>Keputusan</h2>
        <form method="POST" action="{{ route('pimpinan.pengajuan.putusan', $pengajuan) }}">
            @csrf @method('PATCH')
            <div style="margin-bottom:.9rem">
                <label for="catatan">Catatan <span class="muted small">(wajib bila menolak)</span></label>
                <textarea id="catatan" name="catatan" rows="3">{{ old('catatan') }}</textarea>
            </div>
            <div class="aksi">
                <button class="btn ok" name="keputusan" value="disetujui" onclick="return confirm('Setujui pengajuan ini? Jabatan dosen akan diperbarui.')">Setujui</button>
                <button class="btn bahaya" name="keputusan" value="ditolak" onclick="return confirm('Tolak pengajuan ini?')">Tolak</button>
            </div>
        </form>
    </div>
@else
    <div class="card">
        <h2>Keputusan</h2>
        <p style="margin:0">Diputuskan oleh <b>{{ $pengajuan->pemutus?->name ?: '-' }}</b> pada {{ $pengajuan->diputuskan_pada?->translatedFormat('d F Y') }}.</p>
        @if ($pengajuan->catatan)<p class="muted" style="margin:.5rem 0 0">Catatan: {{ $pengajuan->catatan }}</p>@endif
    </div>
@endif
@endsection
