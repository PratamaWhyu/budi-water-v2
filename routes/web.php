<?php

use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;
use App\Livewire\InputPenjualan;

// Redirect root ke login
Route::get('/', fn() => redirect()->route('login'));

// Auth
Route::get('/login', [LoginController::class, 'index'])->name('login')->middleware('guest');
Route::post('/login', [LoginController::class, 'store'])->name('login.store');
Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

// Owner routes
Route::middleware(['auth', 'role:owner'])
    ->prefix('owner')
    ->name('owner.')
    ->group(function () {
        Route::get('/dashboard',          fn() => view('owner.dashboard'))->name('dashboard');
        Route::get('/produk',             fn() => view('owner.produk'))->name('produk');
        Route::get('/karyawan',           fn() => view('owner.karyawan'))->name('karyawan');
        Route::get('/pengeluaran',        fn() => view('owner.pengeluaran'))->name('pengeluaran');
        Route::get('/bagi-hasil',         fn() => view('owner.bagi-hasil'))->name('bagi-hasil');
        Route::get('/laporan',            fn() => view('owner.laporan'))->name('laporan');
        Route::get('/input-penjualan', fn() => view('owner.input-penjualan'))->name('input-penjualan');
    });

// Kurir & Produksi routes
Route::middleware(['auth', 'role:kurir,produksi'])
    ->prefix('kurir')
    ->name('kurir.')
    ->group(function () {
        Route::get('/dashboard',       fn() => view('kurir.dashboard'))->name('dashboard');
        Route::get('/input-penjualan', fn() => view('kurir.input-penjualan'))->name('input-penjualan');
        Route::get('/talangan',        fn() => view('kurir.talangan'))->name('talangan');
        Route::get('/laporan',         fn() => view('kurir.laporan'))->name('laporan');
    });