<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('judul', 'Beranda') — Sistem Karyawan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
@auth
    @php
        $u = auth()->user();
        $belumDibaca = $u->notifikasis()->where('dibaca', false)->count();

        $menu = match ($u->role) {
            'admin' => [
                ['admin.dashboard', 'Dashboard', 'admin.dashboard'],
                ['admin.users.index', 'Akun & Karyawan', 'admin.users.*'],
                ['admin.jabatan.index', 'Jabatan', 'admin.jabatan.*'],
                ['admin.syarat.index', 'Syarat Kenaikan', 'admin.syarat.*'],
                ['admin.pengajuan.index', 'Pengajuan', 'admin.pengajuan.*'],
            ],
            'pimpinan' => [
                ['pimpinan.dashboard', 'Dashboard', 'pimpinan.dashboard'],
                ['pimpinan.pengajuan.index', 'Verifikasi Pengajuan', 'pimpinan.pengajuan.*'],
            ],
            default => [
                ['dosen.dashboard', 'Progres Saya', 'dosen.dashboard'],
                ['dosen.kinerja.index', 'Kinerja', 'dosen.kinerja.*'],
                ['dosen.dokumen.index', 'Dokumen', 'dosen.dokumen.*'],
                ['dosen.pengajuan.index', 'Pengajuan Saya', 'dosen.pengajuan.*'],
            ],
        };
    @endphp
    <div class="app">
        <aside class="sidebar">
            <a class="brand" href="{{ route('dashboard') }}">Sistem Karyawan<small>{{ config('prodi.singkatan') }} — Kenaikan jabatan</small></a>
            <div class="label">Menu</div>
            @foreach ($menu as [$rute, $label, $pola])
                <a class="nav {{ request()->routeIs($pola) ? 'aktif' : '' }}" href="{{ route($rute) }}">{{ $label }}</a>
            @endforeach
            <div class="label">Umum</div>
            <a class="nav {{ request()->routeIs('notifikasi.*') ? 'aktif' : '' }}" href="{{ route('notifikasi.index') }}">
                Notifikasi @if ($belumDibaca) <span class="badge-count">{{ $belumDibaca }}</span> @endif
            </a>
            <a class="nav {{ request()->routeIs('profil.*') ? 'aktif' : '' }}" href="{{ route('profil.edit') }}">Profil</a>
            <a class="nav" href="{{ route('informasi') }}">Informasi Publik</a>
            <div class="spacer"></div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn sekunder" style="width:100%">Keluar</button>
            </form>
        </aside>

        <div class="content">
            <div class="topbar">
                <span class="muted">@yield('judul', 'Beranda')</span>
                <div class="who"><b>{{ $u->name }}</b><span class="muted small">{{ $u->role_label }}</span></div>
            </div>
            <main class="main">
                @include('partials.pesan')
                @yield('isi')
            </main>
        </div>
    </div>
@else
    <header class="publik-nav">
        <a class="brand" href="{{ route('beranda') }}">Sistem Karyawan <small>{{ config('prodi.singkatan') }}</small></a>
        <nav>
            <a href="{{ route('beranda') }}">Beranda</a>
            <a href="{{ route('informasi') }}">Informasi Kenaikan Jabatan</a>
            <a class="btn" href="{{ route('login') }}">Masuk</a>
        </nav>
    </header>
    @yield('hero')
    <div class="wrap">
        @include('partials.pesan')
        @yield('isi')
    </div>
    <footer class="kaki">Sistem Karyawan Program Studi {{ config('prodi.nama') }}</footer>
@endauth
</body>
</html>
