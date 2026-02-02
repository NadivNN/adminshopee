<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\StockController;
use Illuminate\Support\Facades\Route;

// Halaman Login
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

// Logout
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// Halaman Dashboard Ternity Premium
Route::middleware('auth')->group(function () {
    Route::get('/', [StockController::class, 'index'])->name('dashboard');
    Route::get('/take-account', [StockController::class, 'take']);
    Route::get('/get-stock-list', [StockController::class, 'getStockList']);
    Route::get('/get-counts', [StockController::class, 'getCounts']); // ⭐ INI YANG KURANG!
    Route::post('/store-stock', [StockController::class, 'store']);
    Route::delete('/delete-stock/{id}', [StockController::class, 'destroy'])->name('delete-stock');
});
