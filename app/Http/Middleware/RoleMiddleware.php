<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, $role): Response
    {
        // 1. Pastikan user sudah login
        // 2. Pastikan role user sama dengan role yang diizinkan di rute
        if (Auth::check() && Auth::user()->role->value === $role) {
            return $next($request); // Silakan masuk
        }

        // Jika role tidak sesuai, tampilkan error 403 (Forbidden / Dilarang Masuk)
        abort(403, 'Akses Ditolak! Halaman ini khusus untuk ' . strtoupper($role) . '.');
    }
}