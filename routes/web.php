<?php

use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\KaryaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\MahasiswaController;
use App\Http\Controllers\Admin\PrestasiController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\PengajuanController;
use App\Http\Controllers\Admin\VerifikatorController;
use Illuminate\Support\Facades\Route;

// Halaman publik / guest (tanpa login)
Route::get('/', function () {
    return view('publik.beranda');
})->name('beranda');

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
    Route::get('/dashboard', fn () => view('admin.dashboard'))->name('dashboard');
    Route::resource('mahasiswa', MahasiswaController::class)->except(['create', 'show', 'edit']);
    Route::resource('verifikator', VerifikatorController::class)->except(['create', 'show', 'edit']);
    Route::resource('admin', AdminUserController::class)->except(['create', 'show', 'edit']);
    Route::resource('prestasi', PrestasiController::class)->except(['create', 'show', 'edit']);
    Route::resource('karya', KaryaController::class)->except(['create', 'show', 'edit']);

    Route::get('kategori', [KategoriController::class, 'index'])->name('kategori.index');
    Route::post('kategori/{jenis}', [KategoriController::class, 'store'])->name('kategori.store');
    Route::put('kategori/{jenis}/{id}', [KategoriController::class, 'update'])->name('kategori.update');
    Route::delete('kategori/{jenis}/{id}', [KategoriController::class, 'destroy'])->name('kategori.destroy');

    Route::get('pengajuan', [PengajuanController::class, 'index'])->name('pengajuan.index');
    Route::post('pengajuan/{jenis}/{id}/verifikasi', [PengajuanController::class, 'verifikasi'])->name('pengajuan.verifikasi');
});

// Mahasiswa
Route::middleware(['auth', 'role:mahasiswa'])->prefix('mahasiswa')->name('mahasiswa.')->group(function () {
    Route::get('/dashboard', fn () => view('mahasiswa.dashboard'))->name('dashboard');
});

// Verifikator
Route::middleware(['auth', 'role:verifikator'])->prefix('verifikator')->name('verifikator.')->group(function () {
    Route::get('/dashboard', fn () => view('verifikator.dashboard'))->name('dashboard');
});