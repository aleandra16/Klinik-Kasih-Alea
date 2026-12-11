<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\KunjunganController;
use App\Http\Controllers\DokterController;
use App\Http\Controllers\DiagnosaController;
use App\Http\Controllers\ResepController;
use App\Http\Controllers\TindakanController;

// HALAMAN UTAMA & AUTENTIKASI
Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// SEMUA ROUTE WAJIB LOGIN
Route::middleware('auth')->group(function () {

    // HANYA ADMIN: Kelola Data Dokter
    Route::middleware('role:admin')->group(function () {
        Route::resource('dokter', DokterController::class);
    });

    // ADMIN, PETUGAS, DOKTER: Data Pasien & Kunjungan
    Route::middleware('role:admin,petugas,dokter')->group(function () {
        Route::get('/pasien', [PasienController::class, 'index'])->name('pasien.index');
        Route::get('/pasien/create', [PasienController::class, 'create'])->name('pasien.create');
        Route::post('/pasien', [PasienController::class, 'store'])->name('pasien.store');
        Route::get('/pasien/{id}', [PasienController::class, 'show'])->name('pasien.show');
        Route::get('/pasien/{id}/edit', [PasienController::class, 'edit'])->name('pasien.edit');
        Route::put('/pasien/{id}', [PasienController::class, 'update'])->name('pasien.update');
        Route::delete('/pasien/{id}', [PasienController::class, 'destroy'])->name('pasien.destroy');

        Route::get('/kunjungan', [KunjunganController::class, 'index'])->name('kunjungan.index');
        Route::get('/kunjungan/create', [KunjunganController::class, 'create'])->name('kunjungan.create');
        Route::post('/kunjungan', [KunjunganController::class, 'store'])->name('kunjungan.store');
        Route::get('/kunjungan/{id}/edit', [KunjunganController::class, 'edit'])->name('kunjungan.edit');
        Route::put('/kunjungan/{id}', [KunjunganController::class, 'update'])->name('kunjungan.update');
        Route::delete('/kunjungan/{id}', [KunjunganController::class, 'destroy'])->name('kunjungan.destroy');
    });

    // ADMIN & DOKTER: Data Diagnosa, Resep, dan Tindakan
    Route::middleware('role:admin,dokter')->group(function () {
        Route::resource('diagnosa', DiagnosaController::class);
        Route::resource('resep', ResepController::class);
        Route::resource('tindakan', TindakanController::class);
    });
});