@extends('layouts.app')
@section('judul', 'Profil')

@section('isi')
<div class="page-head"><h1>Profil Saya</h1></div>

<div class="card">
    <h2>Data Kepegawaian</h2>
    <div class="grid c3">
        <div><span class="muted small">Peran</span><br><b>{{ $user->role_label }}</b></div>
        <div><span class="muted small">NIP</span><br><b>{{ $user->nip ?: '-' }}</b></div>
        <div><span class="muted small">Jabatan</span><br><b>{{ $user->jabatan?->nama ?: '-' }}</b></div>
    </div>
    <p class="small muted" style="margin:.75rem 0 0">NIP, jabatan, dan peran hanya dapat diubah oleh admin.</p>
</div>

<div class="card">
    <h2>Ubah Akun</h2>
    <form method="POST" action="{{ route('profil.update') }}">
        @csrf @method('PUT')
        <div class="form-grid">
            <div>
                <label for="name">Nama</label>
                <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required>
            </div>
            <div>
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required>
            </div>
            <div>
                <label for="password">Kata sandi baru <span class="muted small">(kosongkan bila tidak diganti)</span></label>
                <input type="password" id="password" name="password" autocomplete="new-password">
            </div>
            <div>
                <label for="password_confirmation">Ulangi kata sandi baru</label>
                <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password">
            </div>
        </div>
        <p style="margin-top:1rem"><button class="btn">Simpan</button></p>
    </form>
</div>
@endsection
