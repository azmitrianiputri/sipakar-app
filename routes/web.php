<?php

use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\KaryaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\MahasiswaController;
use App\Http\Controllers\Admin\PrestasiController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\PengajuanController;
use App\Http\Controllers\Admin\VerifikasiController;
use App\Http\Controllers\Admin\VerifikatorController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\ProfilController;

use App\Http\Controllers\Mahasiswa\MahasiswaDashboardController;
use App\Http\Controllers\Mahasiswa\PrestasiController as MahasiswaPrestasiController;
use App\Http\Controllers\Mahasiswa\KaryaController as MahasiswaKaryaController;
use App\Http\Controllers\Mahasiswa\KaryaMahasiswaController;
use App\Http\Controllers\Mahasiswa\MahasiswaKaryaController as MahasiswaMahasiswaKaryaController;
use App\Http\Controllers\Mahasiswa\ProfilController as MahasiswaProfilController;
use App\Http\Controllers\Mahasiswa\RepositoryController;

use App\Http\Controllers\Verifikator\DashboardController as VerifikatorDashboardController;
use App\Http\Controllers\Verifikator\VerifikasiController as VerifikatorVerifikasiController;
use App\Http\Controllers\Verifikator\ProfilController as VerifikatorProfilController;

use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

// Halaman publik / guest (tanpa login)
Route::get('/', [PublicController::class, 'beranda'])->name('beranda');
Route::get('/prestasi', [PublicController::class, 'prestasi'])->name('public.prestasi');
Route::get('/karya', [PublicController::class, 'karya'])->name('public.karya');
Route::get('/mahasiswa', [PublicController::class, 'mahasiswa'])->name('public.mahasiswa');
Route::get('/prestasi/{prestasi}', [PublicController::class, 'detailPrestasi'])->name('public.prestasi.detail');
Route::get('/karya/{karya}', [PublicController::class, 'detailKarya'])->name('public.karya.detail');

// Login & logout
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::resource('mahasiswa', MahasiswaController::class)->except(['create', 'show', 'edit']);
    Route::resource('verifikator', VerifikatorController::class)->except(['create', 'show', 'edit']);
    Route::resource('admin', AdminUserController::class)->except(['create', 'show', 'edit']);

    Route::resource('prestasi', PrestasiController::class)->only(['index', 'destroy']);
    Route::resource('karya', KaryaController::class)->only(['index', 'destroy']);

    Route::get('kategori', [KategoriController::class, 'index'])->name('kategori.index');
    Route::post('kategori/{jenis}', [KategoriController::class, 'store'])->name('kategori.store');
    Route::put('kategori/{jenis}/{id}', [KategoriController::class, 'update'])->name('kategori.update');
    Route::delete('kategori/{jenis}/{id}', [KategoriController::class, 'destroy'])->name('kategori.destroy');

    Route::get('pengajuan', [PengajuanController::class, 'index'])->name('pengajuan.index');
    Route::get('verifikasi', [VerifikasiController::class, 'index'])->name('verifikasi.index');

    Route::get('laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('laporan/export', [LaporanController::class, 'exportCsv'])->name('laporan.export');

    Route::get('/profil', [ProfilController::class, 'index'])->name('profil.index');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::put('/profil/password', [ProfilController::class, 'updatePassword'])->name('profil.password');
});

// Mahasiswa
Route::middleware(['auth', 'role:mahasiswa'])->prefix('mahasiswa')->name('mahasiswa.')->group(function () {
    Route::get('/dashboard', [MahasiswaDashboardController::class, 'index'])->name('dashboard');
    Route::resource('prestasi', MahasiswaPrestasiController::class)->except(['show', 'create', 'edit']);
    Route::resource('karya', MahasiswaMahasiswaKaryaController::class)->except(['show', 'create', 'edit']);
    Route::get('/repository', [RepositoryController::class, 'index'])->name('repository.index');

    Route::get('/profil', [MahasiswaProfilController::class, 'index'])->name('profil.index');
    Route::put('/profil', [MahasiswaProfilController::class, 'update'])->name('profil.update');
    Route::put('/profil/password', [MahasiswaProfilController::class, 'updatePassword'])->name('profil.password');

});

// Verifikator
Route::middleware(['auth', 'role:verifikator'])->prefix('verifikator')->name('verifikator.')->group(function () {
    Route::get('/dashboard', [VerifikatorDashboardController::class, 'index'])->name('dashboard');

    Route::get('/verifikasi', [VerifikatorVerifikasiController::class, 'index'])->name('verifikasi.index');
    Route::post('/verifikasi/{jenis}/{id}', [VerifikatorVerifikasiController::class, 'proses'])
        ->whereIn('jenis', ['prestasi', 'karya'])
        ->name('verifikasi.proses');
    Route::get('/riwayat', [VerifikatorVerifikasiController::class, 'riwayat'])->name('riwayat.index');

    Route::get('/profil', [VerifikatorProfilController::class, 'index'])->name('profil.index');
    Route::put('/profil', [VerifikatorProfilController::class, 'update'])->name('profil.update');
    Route::put('/profil/password', [VerifikatorProfilController::class, 'updatePassword'])->name('profil.password');
});