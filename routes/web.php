<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\KasirManagementController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\VariantController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\LaporanController;


// ======================================
// HALAMAN UTAMA
// ======================================

Route::get('/', function () {
    return redirect()->route('login');
});


// ======================================
// LOGIN
// ======================================

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

});


// ======================================
// LOGOUT
// ======================================

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


// ======================================
// HALAMAN ADMIN
// ======================================

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [AdminController::class, 'dashboard'])
            ->name('dashboard');


        // Manajemen Produk
        Route::resource('produk', ProductController::class)
            ->except(['show'])
            ->names('produk');


        // Manajemen Kategori
        Route::resource('kategori', CategoryController::class)
            ->except(['show'])
            ->names('kategori');


        // Manajemen Varian
        Route::resource('varian', VariantController::class)
            ->except(['show'])
            ->names('varian');


        // Manajemen Stok
        Route::get('/stok', [StockController::class, 'index'])
            ->name('stok.index');

        Route::post('/stok/update', [StockController::class, 'updateStock'])
            ->name('stok.update');


        // Manajemen Kasir
        Route::resource('kasir', KasirManagementController::class)
            ->except(['show'])
            ->names('kasir');

        Route::patch('/kasir/{id}/status', [KasirManagementController::class, 'toggleStatus'])
            ->name('kasir.toggleStatus');


        // Laporan Penjualan
        Route::get('/laporan', [LaporanController::class, 'index'])
            ->name('laporan.index');

        Route::get('/laporan/detail/{id}', [LaporanController::class, 'show'])
            ->name('laporan.detail');

        Route::get('/laporan/cetak-pdf', [LaporanController::class, 'cetakPdf'])
            ->name('laporan.cetak-pdf');

    });


// ======================================
// HALAMAN KASIR
// ======================================

Route::middleware(['auth', 'role:kasir'])
    ->prefix('kasir')
    ->name('kasir.')
    ->group(function () {

        // Dashboard Kasir
        Route::get('/dashboard', [KasirController::class, 'dashboard'])
            ->name('dashboard');


        // Transaksi Baru
        Route::get('/transaksi', [KasirController::class, 'transaksiBaru'])
            ->name('transaksi');


        // Simpan Transaksi
        Route::post('/transaksi', [TransaksiController::class, 'store'])
            ->name('transaksi.store');


        // Struk Transaksi
        Route::get('/transaksi/{order}/struk', [TransaksiController::class, 'receipt'])
            ->name('transaksi.struk');


        // Riwayat Penjualan
        Route::get('/riwayat', [TransaksiController::class, 'index'])
            ->name('riwayat');

    });


// ======================================
// NOTIFIKASI MIDTRANS
// ======================================

// Endpoint ini tidak menggunakan middleware auth karena
// notifikasi dikirim langsung oleh server Midtrans.
// Keamanannya akan diverifikasi menggunakan signature key.

Route::post('/midtrans/notification', [TransaksiController::class, 'notification'])
    ->name('midtrans.notification');
