<?php

use App\Http\Controllers\KatalogController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\PelangganController;
use App\Http\Controllers\Admin\ProdukController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/katalog', [KatalogController::class, 'index'])
    ->name('katalog.index');

Route::get('/katalog/{id}', [KatalogController::class, 'show'])
    ->name('katalog.show');

Route::get('/keranjang', [CartController::class, 'index'])
    ->name('keranjang.index');

Route::post('/keranjang/tambah', [CartController::class, 'add'])
    ->name('keranjang.tambah');

Route::post('/keranjang/update', [CartController::class, 'update'])
    ->name('keranjang.update');

Route::post('/keranjang/hapus', [CartController::class, 'remove'])
    ->name('keranjang.hapus');

Route::get('/checkout', [CheckoutController::class, 'index'])
    ->name('checkout.index');

Route::post('/checkout', [CheckoutController::class, 'store'])
    ->name('checkout.store');

// Admin - Dashboard
Route::get('/admin/dashboard', [DashboardController::class, 'index'])
    ->name('admin.dashboard');

// Admin - Produk
Route::get('/admin/produk', [ProdukController::class, 'index'])
    ->name('admin.produk.index');

Route::post('/admin/produk', [ProdukController::class, 'store'])
    ->name('admin.produk.store');

Route::get('/admin/produk/{idProduk}/edit', [ProdukController::class, 'edit'])
    ->name('admin.produk.edit');

Route::patch('/admin/produk/{idProduk}', [ProdukController::class, 'update'])
    ->name('admin.produk.update');

Route::delete('/admin/produk/{idProduk}', [ProdukController::class, 'destroy'])
    ->name('admin.produk.destroy');

// Admin - Pelanggan
Route::get('/admin/pelanggan', [PelangganController::class, 'index'])
    ->name('admin.pelanggan.index');

Route::post('/admin/pelanggan', [PelangganController::class, 'store'])
    ->name('admin.pelanggan.store');

Route::get('/admin/pelanggan/{idPelanggan}/edit', [PelangganController::class, 'edit'])
    ->name('admin.pelanggan.edit');

Route::patch('/admin/pelanggan/{idPelanggan}', [PelangganController::class, 'update'])
    ->name('admin.pelanggan.update');

Route::delete('/admin/pelanggan/{idPelanggan}', [PelangganController::class, 'destroy'])
    ->name('admin.pelanggan.destroy');

// Admin - Laporan
Route::get('/admin/laporan/produk-belum-dipesan', [LaporanController::class, 'produkBelumDipesan'])
    ->name('admin.laporan.produk-belum-dipesan');

Route::get('/admin/laporan/pelanggan-per-kota', [LaporanController::class, 'pelangganPerKota'])
    ->name('admin.laporan.pelanggan-per-kota');

Route::get('/admin/laporan/pelanggan-belum-memesan', [LaporanController::class, 'pelangganBelumMemesan'])
    ->name('admin.laporan.pelanggan-belum-memesan');
