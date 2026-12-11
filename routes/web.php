<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\AnggaranController;

// Route 1: Dashboard
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Route 2: Transaksi
Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
Route::post('/transaksi', [TransaksiController::class, 'store'])->name('transaksi.store');
Route::delete('/transaksi/{id}', [TransaksiController::class, 'destroy'])->name('transaksi.destroy');

// Route 3: Anggaran
Route::get('/anggaran', [AnggaranController::class, 'index'])->name('anggaran.index');
Route::post('/anggaran', [AnggaranController::class, 'store'])->name('anggaran.store');