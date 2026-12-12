@extends('layouts.app')
@section('judul', 'Dashboard Admin')

@section('isi')
<div class="page-head">
    <div><h1>Dashboard Admin</h1><p class="muted">Ringkasan data karyawan Program Studi {{ config('prodi.nama') }}.</p></div>
</div>

<div class="grid c4" style="margin-bottom:1.25rem">
    <div class="stat"><div class="angka">{{ $jumlahAkun }}</div><div class="ket">Total akun</div></div>
    <div class="stat"><div class="angka">{{ $jumlahDosen }}</div><div class="ket">Dosen & tenaga pendidik</div></div>
    <div class="stat"><div class="angka">{{ $jumlahJabatan }}</div><div class="ket">Jenjang jabatan</div></div>
    <div class="stat"><div class="angka">{{ $jumlahSyarat }}</div><div class="ket">Syarat kenaikan</div></div>
</div>

<div class="card">
    <div class="page-head" style="margin-bottom:.5rem">
        <h2>Pengajuan Terbaru @if ($menunggu) <span class="pill warn">{{ $menunggu }} menunggu</span> @endif</h2>
        <a class="btn sekunder kecil" href="{{ route('admin.pengajuan.index') }}">Lihat semua</a>
    </div>
    <div class="tabel-wrap">
        <table>
            <thead><tr><th>Dosen</th><th>Jabatan Tujuan</th><th>Status</th><th>Tanggal</th></tr></thead>
            <tbody>
            @forelse ($terbaru as $p)
                <tr>
                    <td>{{ $p->user->name }}</td>
                    <td>{{ $p->jabatanTujuan->nama }}</td>
                    <td>@include('partials.status', ['status' => $p->status])</td>
                    <td>{{ $p->created_at->translatedFormat('d F Y') }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="muted">Belum ada pengajuan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="grid c3">
    <a class="card" href="{{ route('admin.users.create') }}"><b>+ Tambah akun</b><br><span class="muted small">Daftarkan dosen, pimpinan, atau admin baru.</span></a>
    <a class="card" href="{{ route('admin.jabatan.create') }}"><b>+ Tambah jabatan</b><br><span class="muted small">Buat jenjang jabatan baru.</span></a>
    <a class="card" href="{{ route('admin.syarat.create') }}"><b>+ Tambah syarat</b><br><span class="muted small">Atur syarat angka kredit per jenjang.</span></a>
</div>
@endsection
