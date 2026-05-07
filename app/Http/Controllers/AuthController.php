<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Siswa;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        // Sudah login → redirect ke halaman sesuai role
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'login'    => 'required|string',
            'password' => 'required|string',
            'role'     => 'required|in:admin,petugas,siswa',
        ]);

        // ── Siswa login pakai NIS ─────────────────────────────
        if ($request->role === 'siswa') {
            $siswa = Siswa::where('nis', trim($request->login))->first();

            if (!$siswa) {
                return back()
                    ->withErrors(['login' => 'NIS tidak ditemukan.'])
                    ->withInput($request->except('password'));
            }

            $user = User::where('siswa_id', $siswa->id)
                        ->where('role', 'siswa')
                        ->first();

            if (!$user || !Hash::check($request->password, $user->password)) {
                return back()
                    ->withErrors(['login' => 'NIS atau password salah.'])
                    ->withInput($request->except('password'));
            }

            Auth::login($user, $request->boolean('remember'));
            $request->session()->regenerate();

            return redirect()->route('siswa.dashboard');
        }

        // ── Admin / Petugas login pakai email ─────────────────
        $credentials = [
            'email'    => trim($request->login),
            'password' => $request->password,
            'role'     => $request->role,
        ];

        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['login' => 'Email atau password salah.'])
                ->withInput($request->except('password'));
        }

        $request->session()->regenerate();
        return redirect()->route('dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Kamu berhasil logout.');
    }

    // ── Helper ────────────────────────────────────────────────
    private function redirectByRole(User $user)
    {
        if ($user->isSiswa()) {
            return redirect()->route('siswa.dashboard');
        }
        return redirect()->route('dashboard');
    }
}