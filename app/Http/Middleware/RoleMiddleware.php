<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * RoleMiddleware
 * 
 * Usage di routes:
 *   ->middleware('role:admin')
 *   ->middleware('role:admin,petugas')
 *   ->middleware('role:siswa')
 */
class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        // Belum login
        if (!auth()->check()) {
            return redirect()->route('login')
                ->withErrors(['auth' => 'Silakan login terlebih dahulu.']);
        }

        $user = auth()->user();

        // Role tidak diizinkan
        if (!in_array($user->role, $roles)) {
            // Siswa yang nyoba akses halaman admin → redirect ke portal siswa
            if ($user->isSiswa()) {
                return redirect()->route('siswa.dashboard')
                    ->withErrors(['auth' => 'Akses ditolak. Halaman ini hanya untuk admin/petugas.']);
            }

            // Admin/petugas yang nyoba akses halaman siswa → redirect ke dashboard
            return redirect()->route('dashboard')
                ->withErrors(['auth' => 'Akses ditolak.']);
        }

        return $next($request);
    }
}