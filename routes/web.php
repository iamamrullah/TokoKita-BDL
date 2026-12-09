<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\PelangganController;
use App\Http\Controllers\Admin\ProdukController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

if (app()->isLocal()) {
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])
        ->name('admin.dashboard');

    Route::get('/admin/produk/tambah', [ProdukController::class, 'create'])
        ->name('admin.produk.create');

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

    Route::get('/admin/pelanggan', [PelangganController::class, 'index'])
        ->name('admin.pelanggan.index');

    Route::get('/admin/pelanggan/tambah', [PelangganController::class, 'create'])
        ->name('admin.pelanggan.create');

    Route::post('/admin/pelanggan', [PelangganController::class, 'store'])
        ->name('admin.pelanggan.store');

    Route::get('/admin/pelanggan/{idPelanggan}/edit', [PelangganController::class, 'edit'])
        ->name('admin.pelanggan.edit');

    Route::patch('/admin/pelanggan/{idPelanggan}', [PelangganController::class, 'update'])
        ->name('admin.pelanggan.update');

    Route::delete('/admin/pelanggan/{idPelanggan}', [PelangganController::class, 'destroy'])
        ->name('admin.pelanggan.destroy');

    Route::get('/admin/laporan', [LaporanController::class, 'index'])
    ->name('admin.laporan.index');

    Route::get('/admin/laporan/produk-belum-dipesan', [LaporanController::class, 'produkBelumDipesan'])
        ->name('admin.laporan.produk-belum-dipesan');

    Route::get('/admin/laporan/pelanggan-per-kota', [LaporanController::class, 'pelangganPerKota'])
        ->name('admin.laporan.pelanggan-per-kota');

    Route::get('/admin/laporan/pelanggan-belum-memesan', [LaporanController::class, 'pelangganBelumMemesan'])
        ->name('admin.laporan.pelanggan-belum-memesan');
}