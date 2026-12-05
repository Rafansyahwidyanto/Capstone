<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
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
