<?php

use App\Http\Controllers\Website\HomeController;
use App\Http\Controllers\Website\Product\ProductController;
use App\Http\Controllers\Website\Product\ProductDetailController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'loadPage'])->name('index');

Route::get('/index', function () {
    return redirect('/');
})->name('redirect');

Route::get('/checkout', function () {
    return view('checkout');
})->name('checkout');

Route::get('/detail', [ProductDetailController::class, 'show'])->name('product.detail');

Route::get('/login', function () {
    return view('login');
})->name('login');

Route::get('/prosper-florist-flower-delivery', [ProductController::class, 'loadPage'])->name('prosper-florist-flower-delivery');

Route::get('/signup', function () {
    return view('signup');
})->name('signup');

Route::get('/privacy', function () {
    return view('privacy');
})->name('privacy');

Route::get('/terms-of-service', function () {
    return view('terms-of-service');
})->name('terms-of-service');
