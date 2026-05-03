<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Middleware untuk membatasi akses berdasarkan peran (Role).
     * Ini seperti "Satpam" yang bertugas mengecek kartu identitas (peran) user.
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // 1. Cek apakah user sudah login?
        // Kalau belum login, dia tidak boleh masuk sama sekali.
        if (!auth()->check()) {
            return redirect()->route('admin.login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // 2. Cek apakah peran user sama dengan peran yang diminta rute?
        // Contoh: Jika rute minta 'admin', tapi user peran-nya adalah 'nasabah', maka ditolak.
        if (auth()->user()->peran !== $role) {
            // Jika peran tidak sesuai, kembalikan ke halaman login dengan pesan error.
            return redirect()->route('admin.login')->with('error', 'Akses Ditolak! Anda tidak punya izin untuk masuk ke area ini.');
        }

        // 3. Jika peran sesuai (Lolos Filtering), izinkan lanjut ke halaman yang diminta.
        return $next($request);
    }
}
