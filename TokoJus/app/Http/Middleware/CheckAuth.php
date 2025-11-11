<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CheckAuth
{
    public function handle(Request $request, Closure $next)
    {
        // Skip untuk route yang tidak memerlukan auth
        $publicRoutes = ['welcome', 'login', 'login.submit', 'register', 'register.submit', 'auth.google', 'auth.microsoft'];
        
        if (in_array($request->route()->getName(), $publicRoutes)) {
            // Jika sudah login dan mengakses halaman publik, redirect ke dashboard
            if (Session::get('is_logged_in') && in_array($request->route()->getName(), ['login', 'register'])) {
                return redirect()->route('dashboard');
            }
            return $next($request);
        }

        // Cek auth untuk route yang memerlukan login
        if (!Session::get('is_logged_in')) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        return $next($request);
    }
}