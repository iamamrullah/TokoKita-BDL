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
}