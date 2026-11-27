<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\TransaksiController;

Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    // Rekap Transaksi & Dashboard (Bisa diakses Admin & Kasir)
    Route::get('/dashboard', [TransaksiController::class, 'index'])->name('dashboard');
    Route::post('/transaksi', [TransaksiController::class, 'store'])->name('transaksi.store');
    Route::patch('/transaksi/{transaksi}/selesai', [TransaksiController::class, 'markSelesai'])->name('transaksi.selesai');

    // Data Layanan (Khusus Admin)
    Route::middleware('role:admin')->group(function () {
        Route::resource('layanan', LayananController::class)->except(['show', 'create', 'edit']);
    });
});