<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Dosen;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\Pimpinan;
use App\Http\Controllers\ProfilController;
use App\Http\Middleware\CekPeran;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman publik (Guest)
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'beranda'])->name('beranda');
Route::get('/informasi', [HomeController::class, 'informasi'])->name('informasi');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'form'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
});

/*
|--------------------------------------------------------------------------
| Halaman yang butuh login (semua peran)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profil', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');

    Route::get('/notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi.index');
    Route::patch('/notifikasi/baca-semua', [NotifikasiController::class, 'bacaSemua'])->name('notifikasi.baca-semua');
    Route::patch('/notifikasi/{notifikasi}/baca', [NotifikasiController::class, 'baca'])->name('notifikasi.baca');
    Route::delete('/notifikasi/{notifikasi}', [NotifikasiController::class, 'destroy'])->name('notifikasi.destroy');

    // Unduh dokumen: pemilik, admin, atau pimpinan (dicek di controller)
    Route::get('/dokumen/{dokumen}/unduh', [Dosen\DokumenController::class, 'unduh'])->name('dokumen.unduh');
});

/*
|--------------------------------------------------------------------------
| Admin
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', CekPeran::class.':admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'admin'])->name('dashboard');

    Route::resource('users', Admin\UserController::class)->except('show')->parameters(['users' => 'user']);
    Route::resource('jabatan', Admin\JabatanController::class)->except('show')->parameters(['jabatan' => 'jabatan']);
    Route::resource('syarat', Admin\SyaratController::class)->except('show')->parameters(['syarat' => 'syarat']);

    Route::get('pengajuan', [Admin\PengajuanController::class, 'index'])->name('pengajuan.index');
    Route::delete('pengajuan/{pengajuan}', [Admin\PengajuanController::class, 'destroy'])->name('pengajuan.destroy');
});

/*
|--------------------------------------------------------------------------
| Dosen & tenaga pendidik
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', CekPeran::class.':dosen'])->prefix('dosen')->name('dosen.')->group(function () {
    Route::get('/', [DashboardController::class, 'dosen'])->name('dashboard');

    Route::resource('kinerja', Dosen\KinerjaController::class)->except('show')->parameters(['kinerja' => 'kinerja']);
    Route::resource('dokumen', Dosen\DokumenController::class)->except(['show'])->parameters(['dokumen' => 'dokumen']);

    Route::get('pengajuan', [Dosen\PengajuanController::class, 'index'])->name('pengajuan.index');
    Route::post('pengajuan', [Dosen\PengajuanController::class, 'store'])->name('pengajuan.store');
    Route::delete('pengajuan/{pengajuan}', [Dosen\PengajuanController::class, 'destroy'])->name('pengajuan.destroy');
});

/*
|--------------------------------------------------------------------------
| Pimpinan
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', CekPeran::class.':pimpinan'])->prefix('pimpinan')->name('pimpinan.')->group(function () {
    Route::get('/', [DashboardController::class, 'pimpinan'])->name('dashboard');

    Route::get('pengajuan', [Pimpinan\PengajuanController::class, 'index'])->name('pengajuan.index');
    Route::get('pengajuan/{pengajuan}', [Pimpinan\PengajuanController::class, 'show'])->name('pengajuan.show');
    Route::patch('pengajuan/{pengajuan}', [Pimpinan\PengajuanController::class, 'putusan'])->name('pengajuan.putusan');
});
