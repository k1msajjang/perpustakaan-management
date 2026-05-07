<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Siswa;
use App\Models\Buku;
use App\Models\User;
use App\Services\DendaService;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PerpusController extends Controller
{
    public function index()
    {
        $perpus = Peminjaman::with(['siswa', 'buku', 'user'])->get();
        return view('perpus.index', compact('perpus'));
    }

    public function dashboard()
    {
        $totalSiswa    = Siswa::count();
        $totalBuku     = Buku::count();
        $totalKategori = \App\Models\Kategori::count();
        $totalDipinjam = Peminjaman::where('status', 'dipinjam')->count();

        // ── Recent Activity (10 terakhir) ─────────────────────
        $recentPeminjaman = Peminjaman::with(['siswa', 'buku'])
            ->latest()
            ->limit(10)
            ->get();

        $recentActivity = $recentPeminjaman->map(function ($p) {
            $terlambat = DendaService::isTerlambat($p);
            $lunas     = DendaService::sudahLunas($p);
            $siswa     = $p->siswa->nama ?? 'Siswa';
            $buku      = $p->buku->judul ?? 'Buku';

            if ($p->status === 'dikembalikan') {
                return [
                    'dot'   => 'dot-green',
                    'title' => "{$siswa} mengembalikan buku",
                    'sub'   => $buku,
                    'time'  => Carbon::parse($p->tanggal_kembali ?? $p->updated_at)
                                    ->diffForHumans(),
                ];
            }

            if ($terlambat && !$lunas) {
                return [
                    'dot'   => 'dot-red',
                    'title' => "{$siswa} terlambat " . DendaService::hariTerlambat($p) . " hari",
                    'sub'   => $buku . ' — ' . DendaService::formatRupiah($p->denda),
                    'time'  => Carbon::parse($p->batas_kembali)->diffForHumans(),
                ];
            }

            if ($terlambat && $lunas) {
                return [
                    'dot'   => 'dot-blue',
                    'title' => "{$siswa} melunasi denda",
                    'sub'   => $buku,
                    'time'  => Carbon::parse($p->updated_at)->diffForHumans(),
                ];
            }

            return [
                'dot'   => 'dot-amber',
                'title' => "{$siswa} meminjam buku",
                'sub'   => $buku . ' — kembali ' .
                           Carbon::parse($p->batas_kembali)->format('d M Y'),
                'time'  => Carbon::parse($p->tanggal_pinjam)->diffForHumans(),
            ];
        });

        return view('dashboard', compact(
            'totalSiswa',
            'totalBuku',
            'totalKategori',
            'totalDipinjam',
            'recentActivity'
        ));
    }

    public function buku()
    {
        $buku = Buku::with('kategori')->get();
        return view('buku.index', compact('buku'));
    }

    public function siswa()
    {
        $siswa = Siswa::all();
        return view('siswa.index', compact('siswa'));
    }

    public function kategori()
    {
        $kategori = \App\Models\Kategori::all();
        return view('kategori.index', compact('kategori'));
    }

    public function user()
    {
        $users = User::all();
        return view('user.index', compact('users'));
    }
}