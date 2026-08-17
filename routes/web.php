<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BarangMasukController;
use App\Http\Controllers\BarangKeluarController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\ResetController;
use App\Http\Controllers\AdminController;

// Auth Public Routes
Route::get('/', [AuthController::class, 'showLoginForm']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout']);

// Protected Internal Routes (Wajib Login & Terotentikasi)
Route::middleware(['auth.user'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index']);

    // Barang Masuk
    Route::get('/barang-masuk', [BarangMasukController::class, 'index']);
    Route::get('/barang-masuk/create', [BarangMasukController::class, 'create']);
    Route::post('/barang-masuk', [BarangMasukController::class, 'store']);

    // Barang Keluar
    Route::get('/barang-keluar', [BarangKeluarController::class, 'index']);
    Route::post('/barang-keluar', [BarangKeluarController::class, 'store']);
    Route::get('/surat-jalan/{no_transaksi}', [BarangKeluarController::class, 'suratJalan'])->where('no_transaksi', '.*');
    Route::get('/cetak-surat-jalan', [BarangKeluarController::class, 'cetakSuratJalan']);

    // Laporan
    Route::get('/omset', [LaporanController::class, 'omset']);
    Route::get('/laporan', [LaporanController::class, 'pembelian']);
    Route::get('/laporan-penjualan', [LaporanController::class, 'penjualan']);
    Route::get('/cetak-laporan-penjualan', [LaporanController::class, 'cetakPenjualan']);

    // Reset Data
    Route::delete('/reset-data', [ResetController::class, 'resetData'])->name('reset.data');

    // Admin Management
    Route::get('/admin', [AdminController::class, 'index']);
    Route::post('/admin', [AdminController::class, 'store']);
    Route::put('/admin/{id}', [AdminController::class, 'update']);
    Route::delete('/admin/{id}', [AdminController::class, 'destroy']);
});