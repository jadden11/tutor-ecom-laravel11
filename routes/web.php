<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;

// Rute E-commerce: Product Listing & Detail (Public)
Route::get('/', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');

// Rute Dashboard (Hanya untuk user yang login dan terverifikasi)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Rute Terlindungi (Hanya untuk user yang login)
Route::middleware('auth')->group(function () {
    // Rute Profile Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Rute Order
    Route::post('/checkout/{product}', [OrderController::class, 'store'])->name('checkout.store');
    Route::get('/order/{order}/success', [OrderController::class, 'success'])->name('order.success');
});

require __DIR__.'/auth.php';