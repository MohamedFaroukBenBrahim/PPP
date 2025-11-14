<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;


Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

//products

Route::get('/products/product-single/{id}', [App\Http\Controllers\Products\ProductController::class, 'singleProduct'])->name('product.single');
Route::post('/products/product-single/{id}', [App\Http\Controllers\Products\ProductController::class, 'addcart'])->name('add.cart');
Route::get('/products/cart', [App\Http\Controllers\Products\ProductController::class, 'cart'])->name('cart');
Route::get('/products/cart-delete/{id}', [App\Http\Controllers\Products\ProductController::class, 'deleteProductCart'])->name('cart.product.delete');

Route::post('/products/prepare-checkout', [App\Http\Controllers\Products\ProductController::class, 'prepareCheckout'])->name('prepare.checkout');
Route::get('/products/checkout', [App\Http\Controllers\Products\ProductController::class, 'checkout'])->name('checkout');
Route::post('/products/checkout', [App\Http\Controllers\Products\ProductController::class, 'storeCheckout'])->name('process.checkout');
