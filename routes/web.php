<?php

use App\Http\Controllers\Admin\ProdukController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

if (app()->isLocal()) {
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
}