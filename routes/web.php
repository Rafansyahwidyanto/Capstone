<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductKnowledgeController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\B2BController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\MidtransController;
use App\Http\Controllers\ShippingController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminProductController;
use App\Http\Controllers\Admin\AdminCategoryController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\AdminCustomerController;
use App\Http\Controllers\Admin\AdminReportController;
use App\Http\Controllers\Admin\AdminStaffController;
use App\Http\Controllers\Admin\AdminProfileController;

/*
|--------------------------------------------------------------------------
| Web Routes - Gaspro Automotive E-Commerce (9 Halaman & Admin CRUD)
|--------------------------------------------------------------------------
*/

// 1. Halaman Beranda (HomePage)
Route::get('/', [HomeController::class, 'index'])->name('home');

// 1b. Halaman Product Knowledge (Panduan Lengkap Penggunaan Produk)
Route::get('/product-knowledge', [ProductKnowledgeController::class, 'index'])->name('product-knowledge.index');

// API endpoint untuk live search suggestions navbar
Route::get('/api/search-suggestions', function (\Illuminate\Http\Request $request) {
    $q = trim($request->input('q', ''));
    if (strlen($q) < 2) return response()->json(['products' => []]);

    $products = \Illuminate\Support\Facades\DB::table('products as p')
        ->leftJoin('categories as c', 'c.id_kategori', '=', 'p.id_kategori')
        ->where('p.status_aktif', 1)
        ->where(function ($query) use ($q) {
            $query->where('p.nama_produk', 'LIKE', "%{$q}%")
                  ->orWhere('c.nama_kategori', 'LIKE', "%{$q}%")
                  ->orWhere('p.deskripsi', 'LIKE', "%{$q}%");
        })
        ->select('p.id_produk', 'p.nama_produk', 'p.slug', 'p.harga', 'p.image', 'p.gambar')
        ->orderBy('p.nama_produk')
        ->limit(6)
        ->get()
        ->map(function ($p) {
            $rawImg = $p->image ?: ($p->gambar ?: null);
            $cleanImg = $rawImg ? ltrim(str_replace('storage/', '', $rawImg), '/') : null;
            return [
                'name'            => $p->nama_produk,
                'slug'            => $p->slug,
                'price_formatted' => 'Rp ' . number_format($p->harga, 0, ',', '.'),
                'image'           => $rawImg,
                'image_url'       => $cleanImg ? asset('storage/' . $cleanImg) : null,
                'url'             => route('products.show', $p->slug),
            ];
        });

    return response()->json(['products' => $products]);
});

// 1c. Halaman Syarat & Ketentuan Resmi Gaspro
Route::get('/syarat-ketentuan', function () {
    return view('pages.terms');
})->name('terms');

// 2. Halaman Katalog Produk & Detail Produk (Product)
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/produk', [ProductController::class, 'index']); // Alias Indonesia
Route::get('/products/{slug}', [ProductController::class, 'show'])->name('products.show');
Route::get('/produk/super-coolant', [ProductController::class, 'show']); // Alias produk unggulan

// 3. Halaman B2B / Private Label Maklon (B2B)
Route::get('/b2b', [B2BController::class, 'index'])->name('b2b');
Route::post('/b2b', [B2BController::class, 'store'])->name('b2b.store');

// 4. Halaman Favorit Item / Wishlist (Layar Favorit item)
Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist');
Route::get('/favorit', [WishlistController::class, 'index']); // Alias Indonesia
Route::post('/wishlist/sync', [WishlistController::class, 'sync'])->name('wishlist.sync');
Route::post('/wishlist/toggle', [WishlistController::class, 'toggle'])->name('wishlist.toggle');

// 5. Halaman Keranjang & Pembayaran (Layar keranjang dan pembayaran)
Route::get('/cart', [CartController::class, 'index'])->name('cart');
Route::get('/keranjang', [CartController::class, 'index']); // Alias
Route::get('/checkout', [CartController::class, 'index'])->name('checkout'); // Alias checkout
Route::post('/cart/sync', [CartController::class, 'sync'])->name('cart.sync');
Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');
Route::post('/checkout/calculate', [CheckoutController::class, 'calculate'])->name('checkout.calculate');
Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process');
Route::get('/checkout/success', [CheckoutController::class, 'success'])->name('checkout.success');
Route::post('/midtrans/notification', [MidtransController::class, 'notification'])->name('midtrans.notification');
Route::post('/midtrans/sync-status', [MidtransController::class, 'syncStatus'])->name('midtrans.sync-status');
Route::get('/shipping/destinations', [ShippingController::class, 'destinations'])->name('shipping.destinations');
Route::post('/shipping/cost', [ShippingController::class, 'cost'])->name('shipping.cost');
Route::get('/orders/{id}', [OrderController::class, 'show'])->name('orders.show');

// 6. Halaman User / Akun Pelanggan (Layar user)
Route::get('/user/profile', [UserController::class, 'profile'])->name('user.profile');
Route::put('/user/profile', [UserController::class, 'updateProfile'])->name('user.profile.update');
Route::get('/profile', [UserController::class, 'profile']); // Alias
Route::put('/profile', [UserController::class, 'updateProfile']); // Alias
Route::get('/akun', [UserController::class, 'profile']); // Alias

// 7. Halaman Sign In Pelanggan (Layar Sign in)
Route::get('/login', [AuthController::class, 'showLogin'])->name('auth.login');
Route::post('/login', [AuthController::class, 'login'])->name('auth.login.post');

// 7b. Fitur Lupa & Reset Password Pelanggan
Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('auth.forgot-password');
Route::post('/forgot-password', [AuthController::class, 'verifyForgotPassword'])->name('auth.forgot-password.post');
Route::get('/reset-password', [AuthController::class, 'showResetPassword'])->name('auth.reset-password');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('auth.reset-password.post');
Route::get('/lupa-password', [AuthController::class, 'showForgotPassword']); // Alias

// 8. Halaman Sign Up Pelanggan (Layar Sign up)
Route::get('/register', [AuthController::class, 'showRegister'])->name('auth.register');
Route::post('/register', [AuthController::class, 'register'])->name('auth.register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('auth.logout');

// 9. Area Panel Admin Gaspro (Layar Admin & Fitur CRUD Lengkap)
// Redirect /admin → /admin/login jika mengakses root admin tanpa path
Route::get('/admin', function () {
    return redirect()->route('admin.login');
});

Route::prefix('admin')->name('admin.')->group(function () {
    // Autentikasi Admin (tidak perlu middleware)
    Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AdminAuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AdminAuthController::class, 'register'])->name('register.post');
    Route::get('/forgot-password', [AdminAuthController::class, 'showForgotPasswordForm'])->name('forgot-password');
    Route::post('/forgot-password', [AdminAuthController::class, 'resetPassword'])->name('forgot-password.post');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    // Route yang dilindungi middleware admin.auth
    Route::middleware('admin.auth')->group(function () {
        // Dashboard Overview
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Manajemen Produk (CRUD Katalog & Stok)
        Route::resource('products', AdminProductController::class);

        // Manajemen Kategori (CRUD)
        Route::get('/categories', [AdminCategoryController::class, 'index'])->name('categories.index');
        Route::post('/categories', [AdminCategoryController::class, 'store'])->name('categories.store');
        Route::delete('/categories/{id}', [AdminCategoryController::class, 'destroy'])->name('categories.destroy');

        // Manajemen Pesanan Masuk
        Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::post('/orders/{id}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.updateStatus');

        // Data Pelanggan / Akun Customer
        Route::get('/customers', [AdminCustomerController::class, 'index'])->name('customers.index');

        // Laporan Penjualan & Pendapatan
        Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');

        // Manajemen Staf Admin
        Route::get('/staff', [AdminStaffController::class, 'index'])->name('staff.index');
        Route::post('/staff', [AdminStaffController::class, 'store'])->name('staff.store');
        Route::delete('/staff/{id}', [AdminStaffController::class, 'destroy'])->name('staff.destroy');

        // Profil Admin
        Route::get('/profile', [AdminProfileController::class, 'show'])->name('profile');
        Route::put('/profile', [AdminProfileController::class, 'update'])->name('profile.update');
        Route::put('/profile/password', [AdminProfileController::class, 'updatePassword'])->name('profile.password');
    });
});
