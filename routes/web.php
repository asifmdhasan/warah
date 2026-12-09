<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\StorefrontController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'store.coming-soon')->name('home');
Route::get('/homepage', [StorefrontController::class, 'home'])->name('store.homepage');
Route::get('/shop', [StorefrontController::class, 'products'])->name('store.products');
Route::get('/shop/{product:slug}', [StorefrontController::class, 'product'])->name('store.product');
Route::post('/appointments', [AppointmentController::class, 'store'])->name('appointments.store');

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/items', [CartController::class, 'add'])->name('cart.add');
Route::patch('/cart/items/{product}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/items/{product}', [CartController::class, 'remove'])->name('cart.remove');
Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout.show');
Route::post('/checkout', [CheckoutController::class, 'place'])->name('checkout.place');
Route::get('/order-confirmation/{orderNumber}', [CheckoutController::class, 'success'])->name('checkout.success');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1')->name('login.store');
    Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:6,1')->name('register.store');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
Route::get('/account/orders', [StorefrontController::class, 'accountOrders'])->middleware('auth')->name('account.orders');

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/categories', [AdminController::class, 'categories'])->name('categories.index');
    Route::post('/categories', [AdminController::class, 'categoryStore'])->name('categories.store');
    Route::put('/categories/{category}', [AdminController::class, 'categoryUpdate'])->name('categories.update');
    Route::delete('/categories/{category}', [AdminController::class, 'categoryDestroy'])->name('categories.destroy');
    Route::get('/products', [AdminController::class, 'products'])->name('products.index');
    Route::get('/products/create', [AdminController::class, 'productCreate'])->name('products.create');
    Route::post('/products', [AdminController::class, 'productStore'])->name('products.store');
    Route::get('/products/{product}/edit', [AdminController::class, 'productEdit'])->name('products.edit');
    Route::put('/products/{product}', [AdminController::class, 'productUpdate'])->name('products.update');
    Route::delete('/products/{product}', [AdminController::class, 'productDestroy'])->name('products.destroy');
    Route::get('/orders', [AdminController::class, 'orders'])->name('orders.index');
    Route::get('/orders/{order}', [AdminController::class, 'orderShow'])->name('orders.show');
    Route::patch('/orders/{order}', [AdminController::class, 'orderUpdate'])->name('orders.update');
    Route::get('/appointments', [AdminController::class, 'appointments'])->name('appointments.index');
    Route::patch('/appointments/{appointment}', [AdminController::class, 'appointmentUpdate'])->name('appointments.update');
});

Route::redirect('/product.html', '/shop', 301);
Route::redirect('/product-detail.html', '/shop', 301);
Route::redirect('/cart.html', '/cart', 301);
Route::redirect('/login.html', '/login', 301);
Route::redirect('/signup.html', '/register', 301);
Route::redirect('/index.html', '/', 301);
