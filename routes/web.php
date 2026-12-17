<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

// F1: Landing page publik
Route::get('/', [LandingController::class, 'index'])->name('landing');

// F3 - F6: Halaman terproteksi autentikasi
Route::middleware('auth')->group(function () {
    // F3: Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // F4: Daftar Produk (+ Bonus CRUD)
    Route::get('/produk', [ProductController::class, 'index'])->name('products.index');
    Route::post('/produk', [ProductController::class, 'store'])->name('products.store');
    Route::put('/produk/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/produk/{product}', [ProductController::class, 'destroy'])->name('products.destroy');

    // F5: Kasir / Buat Order
    Route::get('/kasir', [KasirController::class, 'index'])->name('kasir.index');
    Route::post('/kasir', [KasirController::class, 'store'])->name('kasir.store');

    // F6: Riwayat Order & Detail Order
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
});

require __DIR__.'/auth.php';
