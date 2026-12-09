<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\PelangganController;
use App\Http\Controllers\Admin\PesananController;
use App\Http\Controllers\Admin\ProdukController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\KatalogController;
use Illuminate\Support\Facades\Route;


// ==========================================
// HALAMAN UTAMA
// ==========================================

Route::get('/', function () {
    return view('welcome');
});


// ==========================================
// KATALOG PELANGGAN
// ==========================================

Route::get('/katalog', [KatalogController::class, 'index'])
    ->name('katalog.index');

Route::get('/katalog/{id}', [KatalogController::class, 'show'])
    ->name('katalog.show');


// ==========================================
// KERANJANG BELANJA
// ==========================================

Route::get('/keranjang', [CartController::class, 'index'])
    ->name('keranjang.index');

Route::post('/keranjang/tambah', [CartController::class, 'add'])
    ->name('keranjang.tambah');

Route::post('/keranjang/update', [CartController::class, 'update'])
    ->name('keranjang.update');

Route::post('/keranjang/hapus', [CartController::class, 'remove'])
    ->name('keranjang.hapus');


// ==========================================
// CHECKOUT
// ==========================================

Route::get('/checkout', [CheckoutController::class, 'index'])
    ->name('checkout.index');

Route::post('/checkout', [CheckoutController::class, 'store'])
    ->name('checkout.store');


// ==========================================
// AUTENTIKASI ADMIN
// ==========================================

// Halaman login
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])
    ->name('admin.login');

// Proses login
Route::post('/admin/login', [AdminAuthController::class, 'login'])
    ->middleware('throttle:5,1')
    ->name('admin.login.process');


// ==========================================
// HALAMAN ADMIN - WAJIB LOGIN
// ==========================================

Route::middleware('admin.auth')
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Logout
        Route::post('/logout', [AdminAuthController::class, 'logout'])
            ->name('logout');


        // ======================================
        // DASHBOARD
        // ======================================

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');


        // ======================================
        // PRODUK
        // ======================================

        Route::get('/produk/tambah', [ProdukController::class, 'create'])
            ->name('produk.create');

        Route::get('/produk', [ProdukController::class, 'index'])
            ->name('produk.index');

        Route::post('/produk', [ProdukController::class, 'store'])
            ->name('produk.store');

        Route::get('/produk/{idProduk}/edit', [ProdukController::class, 'edit'])
            ->name('produk.edit');

        Route::patch('/produk/{idProduk}', [ProdukController::class, 'update'])
            ->name('produk.update');

        Route::delete('/produk/{idProduk}', [ProdukController::class, 'destroy'])
            ->name('produk.destroy');


        // ======================================
        // PELANGGAN
        // ======================================

        Route::get('/pelanggan', [PelangganController::class, 'index'])
            ->name('pelanggan.index');

        Route::get('/pelanggan/tambah', [PelangganController::class, 'create'])
            ->name('pelanggan.create');

        Route::post('/pelanggan', [PelangganController::class, 'store'])
            ->name('pelanggan.store');

        Route::get('/pelanggan/{idPelanggan}/edit', [PelangganController::class, 'edit'])
            ->name('pelanggan.edit');

        Route::patch('/pelanggan/{idPelanggan}', [PelangganController::class, 'update'])
            ->name('pelanggan.update');

        Route::delete('/pelanggan/{idPelanggan}', [PelangganController::class, 'destroy'])
            ->name('pelanggan.destroy');


        // ======================================
        // PESANAN
        // ======================================

        Route::get('/pesanan', [PesananController::class, 'index'])
            ->name('pesanan.index');

        Route::get('/pesanan/{idPesanan}', [PesananController::class, 'show'])
            ->whereNumber('idPesanan')
            ->name('pesanan.show');

        // Mengubah status pesanan
        Route::patch('/pesanan/{idPesanan}/status', [PesananController::class, 'updateStatus'])
            ->whereNumber('idPesanan')
            ->name('pesanan.update-status');


        // ======================================
        // LAPORAN
        // ======================================

        Route::get('/laporan', [LaporanController::class, 'index'])
            ->name('laporan.index');

        Route::get('/laporan/produk-belum-dipesan', [LaporanController::class, 'produkBelumDipesan'])
            ->name('laporan.produk-belum-dipesan');

        Route::get('/laporan/pelanggan-per-kota', [LaporanController::class, 'pelangganPerKota'])
            ->name('laporan.pelanggan-per-kota');

        Route::get('/laporan/pelanggan-belum-memesan', [LaporanController::class, 'pelangganBelumMemesan'])
            ->name('laporan.pelanggan-belum-memesan');

    });
