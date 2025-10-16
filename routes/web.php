<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\TransaksiController;
Route::resource('produk', ProdukController::class);


// Dashboard dan keranjang
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/cart/add/{id}', [DashboardController::class, 'addToCart'])->name('cart.add');
Route::get('/cart/remove/{id}', [DashboardController::class, 'removeFromCart'])->name('cart.remove');
Route::get('/cart/checkout', [DashboardController::class, 'checkout'])->name('cart.checkout');

// Produk
Route::resource('produk', ProdukController::class);

// Transaksi
Route::resource('transaksi', TransaksiController::class)->only(['index', 'show']);
