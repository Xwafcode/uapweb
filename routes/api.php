<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\CartController;



// 1. AUTH ROUTES (Login & Register)
Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login',    [AuthController::class, 'login']);

    // Auth yang butuh login
    Route::middleware('auth:api')->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::get('me',      [AuthController::class, 'me']);
    });
});

// 2. PUBLIC ROUTES (Bisa diakses tanpa login)
Route::get('products', [ProductController::class, 'index']);
// PENTING: Route SLUG ditaruh sebelum ID agar tidak bentrok
Route::get('/products/slug/{slug}', [ProductController::class, 'showBySlug']);
Route::get('products/{id}', [ProductController::class, 'show']);


// 3. PROTECTED ROUTES (Hanya bisa diakses jika sudah Login/Punya Token)
Route::middleware('auth:api')->group(function () {

    // --- MANAJEMEN PRODUK (LENGKAP) ---
    Route::middleware('auth:api')->group(function () {

    Route::post('products',       [ProductController::class, 'store']);   // Tambah

    // --- TAMBAHKAN BARIS INI (SOLUSI ERROR 405) ---
    // Biarkan Route::put tetap ada (untuk Postman), tapi tambahkan Route::post (untuk Web)
    Route::put('products/{id}',   [ProductController::class, 'update']);
    Route::post('products/{id}',  [ProductController::class, 'update']);
    // ----------------------------------------------

    Route::delete('products/{id}',[ProductController::class, 'destroy']); // Hapus
    // ----------------------------------

    // --- KERANJANG (CART) ---
    Route::get('cart',        [CartController::class, 'index']);
    Route::post('cart',       [CartController::class, 'store']);
    Route::delete('cart/{id}',[CartController::class, 'destroy']);

    // --- TRANSAKSI (CHECKOUT) ---
    // Yang baru (SESUAI JAVASCRIPT):
Route::post('transactions', [TransactionController::class, 'checkout']);
    Route::get('history',   [TransactionController::class, 'history']);
});
});
