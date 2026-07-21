<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\PersediaanController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\AuthController;


// Dashboard
Route::get('/', function () {
    return redirect('/dashboard');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');

Route::get('/dashboard/data', [DashboardController::class, 'data'])
    ->name('dashboard.data');

// Auth
Route::get('/login', [AuthController::class, 'showLoginForm'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.submit');

Route::get('/register', [AuthController::class, 'showRegisterForm'])
    ->name('register');

Route::post('/register', [AuthController::class, 'register'])
    ->name('register.submit');


// Produk
Route::get('/products', [ProdukController::class, 'index'])
    ->name('products');

Route::post('/products/add', [ProdukController::class, 'store'])
    ->name('products.add');

Route::post('/products/update', [ProdukController::class, 'update'])
    ->name('products.update');

Route::post('/products/delete', [ProdukController::class, 'destroy'])
    ->name('products.delete');


// Barang & Stok
Route::get('/inventory', [PersediaanController::class, 'index'])
    ->name('inventory');

Route::post('/inventory/add', [PersediaanController::class, 'add'])
    ->name('inventory.add');

Route::post('/inventory/update', [PersediaanController::class, 'update'])
    ->name('inventory.update');


// Kasir
Route::get('/cart', [KasirController::class, 'index'])
    ->name('cart');

Route::post('/cart/add', [KasirController::class, 'add'])
    ->name('cart.add');

Route::post('/cart/remove', [KasirController::class, 'remove'])
    ->name('cart.remove');

Route::post('/transaction/confirm', [KasirController::class, 'checkout'])
    ->name('transaction.confirm');


// Laporan
Route::get('/orders', [LaporanController::class, 'index'])
    ->name('orders');


// Logout
Route::post('/logout', function () {
    Auth::logout();
    session()->invalidate();
    session()->regenerateToken();

    return redirect('/login');
})->name('logout');