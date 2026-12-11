<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Percayai reverse proxy Railway agar deteksi HTTPS/IP akurat
        $middleware->trustProxies(at: '*');

        // Daftarkan alias 'admin.auth' untuk perlindungan route admin panel
        $middleware->alias([
            'admin.auth' => \App\Http\Middleware\AdminMiddleware::class,
        ]);

        // Kecualikan webhook resmi Midtrans dari proteksi CSRF
        $middleware->validateCsrfTokens(except: [
            'midtrans/notification',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
