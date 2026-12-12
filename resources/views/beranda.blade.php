@extends('layouts.app')
@section('judul', 'Beranda')

@section('hero')
<section class="hero">
    <h1>Pantau Kenaikan Jabatan Anda</h1>
    <p><b>Program Studi {{ config('prodi.nama') }}</b><br>Satu sistem untuk seluruh dosen dan tenaga pendidik: lihat persyaratan, pantau persentase progres, dan terima notifikasi begitu Anda memenuhi syarat naik jabatan.</p>
    @guest
        <a class="btn" href="{{ route('login') }}">Masuk ke Sistem</a>
    @endguest
</section>
@endsection

@section('isi')
<div class="grid c3" style="margin-bottom:1.25rem">
    <div class="stat"><div class="angka">{{ $jabatans->count() }}</div><div class="ket">Jenjang jabatan</div></div>
    <div class="stat"><div class="angka">{{ $jumlahSyarat }}</div><div class="ket">Syarat terdaftar</div></div>
    <div class="stat"><div class="angka">{{ $jumlahDosen }}</div><div class="ket">Dosen & tenaga pendidik aktif</div></div>
</div>

<div class="card">
    <h2>Jenjang Jabatan</h2>
    <div class="tabel-wrap">
        <table>
            <thead><tr><th>Urutan</th><th>Jabatan</th><th>Keterangan</th><th>Jumlah Syarat</th></tr></thead>
            <tbody>
            @forelse ($jabatans as $j)
                <tr>
                    <td>{{ $j->urutan }}</td>
                    <td><b>{{ $j->nama }}</b></td>
                    <td class="muted">{{ $j->keterangan ?: '-' }}</td>
                    <td>{{ $j->syarats_count }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="muted">Belum ada data jabatan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <p class="small muted" style="margin:.75rem 0 0">Rincian syarat tiap jenjang ada di halaman <a href="{{ route('informasi') }}">Informasi Kenaikan Jabatan</a>.</p>
</div>

<div class="card">
    <h2>Alur Kenaikan Jabatan</h2>
    <ol class="langkah">
        <li><b>Admin prodi</b> menyiapkan jenjang jabatan dan syarat tiap jenjang.</li>
        <li><b>Dosen</b> mencatat kinerja dan mengunggah dokumen pendukung.</li>
        <li><b>Sistem</b> menghitung persentase progres dan mengirim notifikasi.</li>
        <li>Setelah 100% terpenuhi, <b>dosen mengajukan</b> kenaikan jabatan.</li>
        <li><b>Pimpinan (ketua prodi)</b> memeriksa lalu menyetujui atau menolak pengajuan.</li>
    </ol>
</div>
@endsection
