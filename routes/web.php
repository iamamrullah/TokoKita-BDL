<?php

use App\Http\Controllers\KatalogController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;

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
