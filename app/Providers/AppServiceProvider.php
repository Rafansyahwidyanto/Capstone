<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if ($this->app->environment('production')) {
            URL::forceScheme('https');

            // Pastikan symlink storage & 18 gambar awal tersedia saat Persistent Volume pertama kali dipasang
            if (!file_exists(public_path('storage'))) {
                try {
                    Artisan::call('storage:link', ['--force' => true]);
                } catch (\Throwable $e) {
                    // Abaikan jika link sudah ada atau dibatasi sistem file
                }
            }

            $productsDir = storage_path('app/public/products');
            $existingImages = is_dir($productsDir)
                ? (glob($productsDir . '/*.{jpg,jpeg,png,webp}', GLOB_BRACE) ?: [])
                : [];
            if (count($existingImages) === 0) {
                \Database\Seeders\ProductSeeder::syncProductImages();
            }
        }

        // Share jumlah pesanan yang menunggu verifikasi QRIS ke seluruh view admin layout
        // agar badge di sidebar selalu real-time dari database MySQL.
        View::composer('layouts.admin', function ($view) {
            try {
                $pendingOrdersBadge = DB::table('orders')
                    ->whereIn('status_pesanan', [
                        'Menunggu Pembayaran',
                        'Menunggu Verifikasi',
                        'Menunggu Verifikasi QRIS Manual',
                    ])
                    ->count();
            } catch (\Exception $e) {
                $pendingOrdersBadge = 0;
            }

            $view->with('pendingOrdersBadge', $pendingOrdersBadge);
        });
    }
}
