<?php

use Illuminate\Support\Facades\Route;

// 1. Halaman Utama (Landing Page)
Route::get('/', function () {
    return view('welcome');
});

// 2. Halaman Login
Route::get('/login', function () {
    return view('login');
})->name('login');

// 3. Halaman Register (INI WAJIB ADA)
Route::get('/register', function () {
    return view('register');
})->name('register');

// 4. Halaman Dashboard (Wajib ada agar bisa diklik)
Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

Route::get('/admin', function () {
    return view('admin');
});

// Halaman Detail Produk (Parameter dinamis {slug})
Route::get('/product/{slug}', function () {
    return view('detail');
});

Route::get('/cart', function () {
    return view('cart');
});

// Route untuk halaman detail produk berdasarkan slug
Route::get('/dashboard/{slug}', function () {
    return view('dashboard_detail'); // Kita akan buat file view ini
});
