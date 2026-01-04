<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Jika sudah login DAN role-nya adalah admin, izinkan lanjut
        if (auth()->check() && auth()->user()->role === 'admin') {
            return $next($request);
        }

        // Jika bukan admin, tendang balik ke dashboard dengan pesan error
        return redirect('/')->with('error', 'Akses ditolak! Anda bukan Admin.');
    }
}