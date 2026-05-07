<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * RedirectBasedOnRole
 * 
 * Dipasang di route '/' dan '/login'.
 * Kalau sudah login, redirect ke halaman yang sesuai role-nya.
 * Mencegah siswa landing di dashboard admin dan sebaliknya.
 */
class RedirectBasedOnRole
{
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check()) {
            $user = auth()->user();

            if ($user->isSiswa()) {
                return redirect()->route('siswa.dashboard');
            }

            return redirect()->route('dashboard');
        }

        return $next($request);
    }
}