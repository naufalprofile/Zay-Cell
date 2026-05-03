<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfLogged
{
    /**
     * Jalankan pengecekan akses (Middleware).
     * Jika pengguna sudah login, alihkan ke dashboard yang sesuai.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            // Jika admin, ke dashboard admin
            if (Auth::user()->peran === 'admin') {
                return redirect()->route('admin.dashboard');
            }
            // Jika nasabah, ke dashboard user
            return redirect()->route('user.dashboard');
        }

        return $next($request);
    }
}
