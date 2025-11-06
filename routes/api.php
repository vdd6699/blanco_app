<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:api')->group(function () {
    // ORDER
    Route::get('/mgmt-orders', 'App\Http\Controllers\Management\Order\OrderController@getDataPage')->name('mgmt-order-load.api');

    // PRODUCT
    Route::post('/mgmt-categories', 'App\Http\Controllers\Management\Product\ProductController@updateCategory')->name('mgmt-category-post.api');
    
    Route::get('/mgmt-products', 'App\Http\Controllers\Management\Product\ProductController@getDataPage')->name('mgmt-product-load.api');
    Route::post('/mgmt-products', 'App\Http\Controllers\Management\Product\ProductController@updateProduct')->name('mgmt-product-post.api');
});

// HOME
Route::get('/home', 'App\Http\Controllers\Website\HomeController@getDataPage')->name('home-get.api');

// USER
Route::post('/login', 'App\Http\Controllers\Website\User\AuthController@login')->name('login-post.api');
Route::post('/mgmt-login', 'App\Http\Controllers\Management\User\AuthController@login')->name('mgmt-login-post.api');

// PAYMENT
Route::post('/payment', 'App\Http\Controllers\Website\StripeController@payment')->name('payment-post.api');

// ORDER
Route::post('/order', 'App\Http\Controllers\Website\Order\OrderController@createOrder')->name('order-post.api');
