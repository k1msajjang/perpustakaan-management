<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Buku;
use App\Models\Peminjaman;

class SiswaDashboardController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();

        // ========================
        // SISWA VIEW (DATA SENDIRI)
        // ========================
        if ($user->role === 'siswa') {
            $siswa = $user->siswa;

            if (!$siswa) {
                abort(403, 'User tidak memiliki data siswa');
            }

            $totalPinjam = Peminjaman::where('siswa_id', $siswa->id)->count();

            $sedangDipinjam = Peminjaman::where('siswa_id', $siswa->id)
                ->where('status', 'dipinjam')
                ->count();

            $totalDenda = Peminjaman::where('siswa_id', $siswa->id)->sum('denda');

            $peminjamanAktif = Peminjaman::with(['buku', 'pembayaran'])
                ->where('siswa_id', $siswa->id)
                ->where('status', 'dipinjam')
                ->get()
                ->each(function ($p) {
                    $denda = $p->hitungDenda();
                    if ($denda !== $p->denda) {
                        $p->update(['denda' => $denda]);
                        $p->denda = $denda;
                    }
                });
        }

        // ========================
        // ADMIN / PETUGAS VIEW (SEMUA DATA)
        // ========================
        else {
            $siswa = null;

            $totalPinjam = Peminjaman::count();

            $sedangDipinjam = Peminjaman::where('status', 'dipinjam')->count();

            $totalDenda = Peminjaman::sum('denda');

            $peminjamanAktif = Peminjaman::with(['buku', 'pembayaran', 'siswa'])
                ->where('status', 'dipinjam')
                ->get()
                ->each(function ($p) {
                    $denda = $p->hitungDenda();
                    if ($denda !== $p->denda) {
                        $p->update(['denda' => $denda]);
                        $p->denda = $denda;
                    }
                });
        }

        return view('siswa-panel.dashboard', compact(
            'siswa',
            'totalPinjam',
            'sedangDipinjam',
            'totalDenda',
            'peminjamanAktif'
        ));
    }

    public function riwayat()
    {
        $user = Auth::user();

        if ($user->role === 'siswa') {
            $siswa = $user->siswa;

            if (!$siswa) {
                abort(403);
            }

            $riwayat = Peminjaman::with(['buku', 'pembayaran'])
                ->where('siswa_id', $siswa->id)
                ->latest()
                ->get()
                ->each(function ($p) {
                    $denda = $p->hitungDenda();
                    if ($denda !== $p->denda) {
                        $p->update(['denda' => $denda]);
                        $p->denda = $denda;
                    }
                });
        } else {
            $siswa = null;

            $riwayat = Peminjaman::with(['buku', 'pembayaran', 'siswa'])
                ->latest()
                ->get()
                ->each(function ($p) {
                    $denda = $p->hitungDenda();
                    if ($denda !== $p->denda) {
                        $p->update(['denda' => $denda]);
                        $p->denda = $denda;
                    }
                });
        }

        return view('siswa-panel.riwayat', compact('siswa', 'riwayat'));
    }

    public function katalog()
    {
        $buku = Buku::with('kategori')->get();
        return view('siswa-panel.katalog', compact('buku'));
    }
}