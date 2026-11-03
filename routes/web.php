<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminAuthController; // Tambahkan baris ini

/*
|--------------------------------------------------------------------------
| Web Routes - Gaspro Automotive E-Commerce
|--------------------------------------------------------------------------
*/

// Halaman Utama / Beranda
Route::get('/', function () {
    return view('home');
});

// Halaman Detail Produk: Super Coolant 1L
Route::get('/produk/super-coolant', function () {
    return view('products.show');
});

// Halaman Keranjang Belanja
Route::get('/cart', function () {
    return view('cart.index');
});

// Halaman Checkout & Pembayaran QRIS Manual
Route::get('/checkout', function () {
    return view('checkout.index');
});

// Halaman Status Konfirmasi Pesanan
Route::get('/checkout/success', function () {
    return view('checkout.success');
});


/*
|--------------------------------------------------------------------------
| Area Admin
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {
    
    // Route untuk halaman dan proses Login
    Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.post');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    // Halaman Dashboard (Hanya bisa diakses jika sudah login)
    Route::middleware('auth:admin')->group(function () {
        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');
    });
    
});