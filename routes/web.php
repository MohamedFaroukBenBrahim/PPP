<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Products\ProductController;
use App\Http\Controllers\Users\UsersController;
use App\Http\Controllers\Admins\AdminsController;


// ------------------- Home Page -------------------
Route::get('/', [HomeController::class, 'index'])->name('home');

// ------------------- Authentication -------------------
Auth::routes();

// ------------------- Static Pages -------------------
Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/services', function () {
    return view('services');
})->name('services');

// ------------------- Product Routes -------------------
// Single product page & add to cart
Route::get('/products/product-single/{id}', [ProductController::class, 'singleProduct'])->name('product.single');
Route::post('/products/product-single/{id}', [ProductController::class, 'addcart'])->name('add.cart');

// Cart management
Route::get('/products/cart', [ProductController::class, 'cart'])->name('cart');
Route::get('/products/cart-delete/{id}', [ProductController::class, 'deleteProductCart'])->name('cart.product.delete');

// Checkout
Route::post('/products/prepare-checkout', [ProductController::class, 'prepareCheckout'])->name('prepare.checkout');
Route::get('/products/checkout', [ProductController::class, 'checkout'])
    ->name('checkout')->middleware('auth:web');
Route::post('/products/checkout', [ProductController::class, 'storeCheckout'])
    ->name('process.checkout')->middleware('checkforprice');

// PayPal
Route::get('/products/pay', [ProductController::class, 'payWithPaypal'])
    ->name('products.pay')->middleware(['auth', 'checkforprice']);
Route::get('/products/success', [ProductController::class, 'success'])
    ->name('products.pay.success')->middleware(['auth', 'checkforprice']);

// Booking
//Route::post('/products/booking', [ProductController::class, 'BookTables'])->name('booking.tables');
Route::post('/products/booking', [App\Http\Controllers\Products\ProductController::class, 'BookTables'])
    ->name('booking.tables')
    ->middleware('auth');


// Menu
Route::get('/products/menu', [ProductController::class, 'menu'])->name('products.menu');
Route::get('/products/menu', [ProductController::class, 'showMenu'])->name('products.menu');


// ------------------- User Pages -------------------
Route::middleware('auth')->group(function () {
    Route::get('users/orders', [UsersController::class, 'orders'])->name('users.orders');
    Route::get('users/bookings', [UsersController::class, 'bookings'])->name('users.bookings');

    // Write reviews
    Route::get('/users/write-review', [UsersController::class, 'writeReview'])->name('write.review');
    Route::post('/users/write-review', [UsersController::class, 'proccesswriteReview'])->name('process.write.review');
});


Route::get('admin/login', [AdminsController::class, 'viewLogin'])->name('view.login');
Route::post('admin/login', [AdminsController::class, 'checkLogin'])->name('check.login');

Route::group(['prefix' => 'admin' , 'middleware' => 'auth:admin'],function(){
    Route::get('index', [AdminsController::class, 'index'])->name('admins.dashboard');

    //admins section
    Route::get('all-admins', [AdminsController::class, 'displayAllAdmins'])->name('all.admins');
    Route::get('create-admins', [AdminsController::class, 'createAdmins'])->name('create.admins');
    Route::post('create-admins', [AdminsController::class, 'storeAdmins'])->name('store.admins');


    //orders
    Route::get('all-orders', [AdminsController::class, 'displayAllOrders'])->name('all.orders');
    Route::get('edit-order/{id}', [AdminsController::class, 'editOrders'])->name('edit.order');
    Route::post('edit-order/{id}', [AdminsController::class, 'UpdateOrders'])->name('update.order');
    Route::get('delete-order/{id}', [AdminsController::class, 'deleteOrders'])->name('delete.order');
    //products
    
    Route::get('all-products', [AdminsController::class, 'displayProducts'])->name('all.products');
    Route::get('create-products', [AdminsController::class, 'createProducts'])->name('create.products');
    Route::post('create-products', [AdminsController::class, 'storeProducts'])->name('store.products');
    Route::get('delete-products/{id}', [AdminsController::class, 'deleteProducts'])->name('delete.products');
    
    //Bookings
    Route::get('all-bookings', [AdminsController::class, 'displayBookings'])->name('all.bookings');
    Route::get('edit-bookings/{id}', [AdminsController::class, 'editBookings'])->name('edit.bookings');
    Route::post('edit-bookings/{id}', [AdminsController::class, 'updateBookings'])->name('update.bookings');
    Route::get('delete-bookings/{id}', [AdminsController::class, 'deleteBookings'])->name('delete.bookings');
    
    
});


