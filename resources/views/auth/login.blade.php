@extends('layouts.app')
@section('judul', 'Masuk')

@section('isi')
<div class="login-box">
    <div class="card">
        <h1>Masuk</h1>
        <p class="muted">Gunakan akun yang diberikan oleh admin program studi.</p>
        <form method="POST" action="{{ route('login.proses') }}">
            @csrf
            <div style="margin-bottom:.9rem">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
            </div>
            <div style="margin-bottom:.9rem">
                <label for="password">Kata sandi</label>
                <input type="password" id="password" name="password" required>
            </div>
            <div class="cek" style="margin-bottom:1rem">
                <input type="checkbox" id="ingat" name="ingat" value="1">
                <label for="ingat">Ingat saya</label>
            </div>
            <button class="btn" style="width:100%">Masuk</button>
        </form>
    </div>
</div>
@endsection
