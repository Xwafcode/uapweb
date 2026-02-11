<?php

use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
});


Route::get('/login', function () {
    return view('login');
})->name('login');


Route::get('/register', function () {
    return view('register');
})->name('register');


Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

Route::get('/admin', function () {
    return view('admin');
});


Route::get('/product/{slug}', function () {
    return view('detail');
});

Route::get('/cart', function () {
    return view('cart');
});


Route::get('/dashboard/{slug}', function () {
    return view('dashboard_detail'); 
});
