<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

Route::get('/', [HomeController::class, 'index']);

Route::get('/home/{id}', function ($id) {
    
    return view('Home');
});


Route::get('/product/{id}', [App\Http\Controllers\ShopController::class, 'show'])->name('product.show');
Route::post('/product/{id}/review', [App\Http\Controllers\ReviewController::class, 'store'])->name('product.review.store');

Route::get('/about', function () {
    return view('pages.about');
});

Route::get('/services', function () {
    return view('pages.services');
});
Route::get('/contact', function () {
    return view('pages.contact');
});

Route::get('/blogs', function () {
    return view('pages.blogs');
});


use App\Http\Controllers\ShopController;
Route::get('/products/{category?}', [ShopController::class, 'index'])->name('shop.index');



Route::get('/my-orders', function () {
    return view('my-orders');
});


use App\Http\Controllers\AuthController;

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


use App\Http\Controllers\Admin\AdminController;

Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');


use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;

Route::prefix('admin')->group(function () {
        Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('admin.products.edit');
        Route::put('/products/{product}', [ProductController::class, 'update'])->name('admin.products.update');
        Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('admin.products.destroy');
        Route::delete('/product-images/{id}', [ProductController::class, 'deleteImage'])->name('admin.products.image.delete');
    
    Route::get('/categories', [CategoryController::class, 'index'])->name('admin.categories.index');
    Route::get('/categories/create', [CategoryController::class, 'create'])->name('admin.categories.create');
    Route::post('/categories', [CategoryController::class, 'store'])->name('admin.categories.store');

    
    Route::get('/products', [ProductController::class, 'index'])->name('admin.products.index');
    Route::get('/products/create', [ProductController::class, 'create'])->name('admin.products.create');
    Route::post('/products', [ProductController::class, 'store'])->name('admin.products.store');
    Route::get('/products-out-of-stock', [ProductController::class, 'outOfStock'])->name('admin.products.out-of-stock');

    
    Route::get('/orders', [\App\Http\Controllers\Admin\OrderController::class, 'index'])->name('admin.orders.index');
    Route::get('/orders/{order}', [\App\Http\Controllers\Admin\OrderController::class, 'show'])->name('admin.orders.show');
});
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;


Route::middleware('auth')->group(function () {

    
    Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout.index');
    Route::post('/place-order', [OrderController::class, 'placeOrder'])->name('checkout.place');
    Route::get('/my-orders', [OrderController::class, 'myOrders'])->name('my-orders');
    Route::get('/order/{order}/invoice', [OrderController::class, 'invoice'])->name('order.invoice');
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
    Route::post('/cart/remove/{item}', [CartController::class, 'remove'])->name('cart.remove');
});