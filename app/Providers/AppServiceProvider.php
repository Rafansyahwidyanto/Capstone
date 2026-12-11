<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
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

            // Pastikan database produksi ter-seed otomatis secara idempotent jika baru dideploy di plan tanpa preDeployCommand
            if (!$this->app->runningInConsole()) {
                try {
                    if (!Cache::has('gaspro_production_seeded_v1') && Schema::hasTable('admins') && Schema::hasTable('products')) {
                        $needsAdminOrProductSeed = !DB::table('admins')->exists() || !DB::table('products')->exists();
                        if ($needsAdminOrProductSeed && Cache::add('gaspro_autoseed_lock', 1, 60)) {
                            Artisan::call('db:seed', ['--force' => true]);
                        }
                        if (DB::table('admins')->exists() && DB::table('products')->exists()) {
                            Cache::forever('gaspro_production_seeded_v1', true);
                        }
                    }
                } catch (\Throwable $e) {
                    \Illuminate\Support\Facades\Log::error('Gaspro production auto-seed failed: ' . $e->getMessage());
                }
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
