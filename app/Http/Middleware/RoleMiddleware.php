<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // 1. Cek apakah pengguna sudah login
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan masuk terlebih dahulu.');
        }

        $user = Auth::user();

        // 2. Cek apakah role pengguna cocok
        if ($user->role !== $role) {
            // Admin dialihkan ke dashboard admin jika mengakses area peminjam
            if ($user->isAdmin()) {
                return redirect()->route('admin.dashboard')->with('error', 'Akun admin tidak diperkenankan mengakses halaman peminjam.');
            }

            // Peminjam ditolak dengan response 403 rapi jika mengakses area admin
            abort(403, 'Akses ditolak. Anda tidak memiliki izin untuk mengakses halaman admin ini.');
        }

        return $next($request);
    }
}

