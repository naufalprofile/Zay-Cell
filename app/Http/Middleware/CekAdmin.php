<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CekAdmin
{
    /**
     * Jalankan pengecekan akses (Middleware).
     * Memastikan pengguna yang masuk adalah Admin.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Cek apakah pengguna sudah login?
        // 2. Cek apakah perannya adalah 'admin'?
        if (auth()->check() && auth()->user()->peran === 'admin') {
            return $next($request);
        }

        // Jika bukan admin, tendang ke halaman login dengan pesan error
        return redirect()->route('admin.login')->with('error', 'Akses ditolak! Anda bukan Administrator.');
    }
}
