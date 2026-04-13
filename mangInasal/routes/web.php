<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\KioskController;

// LOGIN ROUTES
Route::get('/', [KioskController::class, 'welcome']);
Route::get('/welcome', [KioskController::class, 'welcome'])->name('welcome');Route::get('/login', function() {
    return view('auth.login');
});
Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout']);


// KIOSK ROUTES
Route::get('/kiosk', [KioskController::class, 'index']);
Route::get('/kiosk/menu', [KioskController::class, 'getMenu']);
Route::get('/kiosk/cart', [KioskController::class, 'getCart']);
Route::post('/kiosk/cart/add', [KioskController::class, 'addToCart']);
Route::post('/kiosk/cart/update', [KioskController::class, 'updateCart']);
Route::post('/kiosk/cart/remove', [KioskController::class, 'removeFromCart']);
Route::post('/kiosk/cart/clear', [KioskController::class, 'clearCart']);
Route::get('/kiosk/checkout', [KioskController::class, 'checkout']);
Route::post('/kiosk/checkout', [KioskController::class, 'checkout']);

// ADMIN ROUTES
Route::get('/admin/dashboard', [AdminController::class, 'dashboard']);
Route::get('/admin/products', [AdminController::class, 'products']);
Route::post('/admin/products', [AdminController::class, 'storeProduct']);
Route::put('/admin/products/{product}', [AdminController::class, 'updateProduct']);
Route::delete('/admin/products/{product}', [AdminController::class, 'deleteProduct']);
Route::get('/admin/orders', [AdminController::class, 'orders']);
Route::put('/admin/orders/{order}', [AdminController::class, 'updateOrder']);
Route::get('/admin/users', [AdminController::class, 'users']);
Route::delete('/admin/users/{user}', [AdminController::class, 'deleteUser']);

Route::get('/', function () {
    return redirect('/kiosk');
});