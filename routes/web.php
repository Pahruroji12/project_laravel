<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

// Halaman utama sekarang langsung ke login (bukan welcome lagi)
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Halaman produk hanya bisa diakses setelah login
Route::middleware('auth')->group(function () {
    Route::get('/products/pdf', [ProductController::class, 'generatePDF'])->name('products.pdf');
    Route::resource('products', ProductController::class);
    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::post('/transactions', [TransactionController::class, 'store'])->name('transactions.store');
    Route::get('/history', [TransactionController::class, 'history'])->name('transactions.history');
});
