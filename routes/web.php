<?php

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MobilController as AdminMobilController;
use App\Http\Controllers\Admin\PelangganController as AdminPelangganController;
use App\Http\Controllers\Admin\PengembalianController as AdminPengembalianController;
use App\Http\Controllers\Admin\RiwayatController as AdminRiwayatController;
use App\Http\Controllers\Admin\TransaksiController as AdminTransaksiController;
use App\Http\Controllers\Pelanggan\AuthController as PelangganAuthController;
use App\Http\Controllers\Pelanggan\HomeController;
use App\Http\Controllers\Pelanggan\MobilController as PelangganMobilController;
use App\Http\Controllers\Pelanggan\SewaController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Portal Pelanggan
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('pelanggan.beranda');
Route::get('/mobil', [PelangganMobilController::class, 'index'])->name('pelanggan.mobil');

Route::middleware('guest:pelanggan')->group(function () {
    Route::get('/masuk', [PelangganAuthController::class, 'showLogin'])->name('pelanggan.login');
    Route::post('/masuk', [PelangganAuthController::class, 'login'])->name('pelanggan.login.submit');
    Route::get('/daftar', [PelangganAuthController::class, 'showRegister'])->name('pelanggan.register');
    Route::post('/daftar', [PelangganAuthController::class, 'register'])->name('pelanggan.register.submit');
});

Route::middleware('auth:pelanggan')->group(function () {
    Route::post('/keluar', [PelangganAuthController::class, 'logout'])->name('pelanggan.logout');
    Route::get('/sewa', [SewaController::class, 'create'])->name('pelanggan.sewa.quick');
    Route::get('/sewa/{mobil}', [SewaController::class, 'create'])->name('pelanggan.sewa.create');
    Route::post('/sewa', [SewaController::class, 'store'])->name('pelanggan.sewa.store');
    Route::get('/konfirmasi-wa/{kode}', [SewaController::class, 'konfirmasi'])->name('pelanggan.konfirmasi');
    Route::post('/konfirmasi-wa/{kode}/bukti', [SewaController::class, 'uploadBukti'])->name('pelanggan.konfirmasi.bukti');
    Route::get('/riwayat', [SewaController::class, 'riwayat'])->name('pelanggan.riwayat');
});

/*
|--------------------------------------------------------------------------
| Admin Panel
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest:admin')->group(function () {
        Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');
    });

    Route::middleware('auth:admin')->group(function () {
        Route::get('/', fn () => redirect()->route('admin.dashboard'));
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

        Route::resource('mobil', AdminMobilController::class)->except(['show']);
        Route::resource('pelanggan', AdminPelangganController::class)->except(['show']);

        Route::post('transaksi/{transaksi}/konfirmasi', [AdminTransaksiController::class, 'konfirmasi'])
            ->name('transaksi.konfirmasi');
        Route::resource('transaksi', AdminTransaksiController::class)->except(['show']);

        Route::resource('pengembalian', AdminPengembalianController::class)->except(['show']);

        Route::get('riwayat', [AdminRiwayatController::class, 'index'])->name('riwayat.index');
    });
});
