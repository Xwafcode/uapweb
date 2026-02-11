<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\CartController;




Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login',    [AuthController::class, 'login']);


    Route::middleware('auth:api')->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::get('me',      [AuthController::class, 'me']);
    });
});


Route::get('products', [ProductController::class, 'index']);

Route::get('/products/slug/{slug}', [ProductController::class, 'showBySlug']);
Route::get('products/{id}', [ProductController::class, 'show']);



Route::middleware('auth:api')->group(function () {


    Route::middleware('auth:api')->group(function () {

    Route::post('products',       [ProductController::class, 'store']);   


    Route::put('products/{id}',   [ProductController::class, 'update']);
    Route::post('products/{id}',  [ProductController::class, 'update']);


    Route::delete('products/{id}',[ProductController::class, 'destroy']);

Route::get('cart',        [CartController::class, 'index']);
Route::post('cart',       [CartController::class, 'store']);
Route::delete('cart/{id}',[CartController::class, 'destroy']);


Route::post('transactions', [TransactionController::class, 'checkout']);
    Route::get('history',   [TransactionController::class, 'history']);
});
});
