<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Periksa apakah request berasal dari admin yang sudah login via guard 'admin'
     * atau user dengan role admin pada guard 'web'.
     * Jika belum, arahkan ke halaman login admin.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Pengecekan sesi guard 'admin' (tabel admins)
        if (Auth::guard('admin')->check()) {
            return $next($request);
        }

        // 2. Pengecekan sesi guard 'web' (tabel users dengan role admin)
        if (Auth::guard('web')->check()) {
            $webUser = Auth::guard('web')->user();
            if (isset($webUser->role) && in_array(strtolower($webUser->role), ['admin', 'administrator', 'superadmin'])) {
                return $next($request);
            }
        }

        return redirect()->route('admin.login')
            ->with('error', 'Silakan login sebagai Admin Gaspro terlebih dahulu.');
    }
}
