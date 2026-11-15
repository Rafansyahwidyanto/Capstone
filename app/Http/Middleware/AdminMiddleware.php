<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Periksa apakah request berasal dari admin yang sudah login via guard 'admin'.
     * Jika belum, arahkan ke halaman login admin.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::guard('admin')->check()) {
            return redirect()->route('admin.login')
                ->with('error', 'Silakan login sebagai Admin Gaspro terlebih dahulu.');
        }

        return $next($request);
    }
}
