<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Pembayaran;
use App\Services\DendaService;
use Illuminate\Http\Request;

class DendaController extends Controller
{
    /**
     * Laporan denda — admin only
     */
    public function index()
    {
        // ── 1. Paksa hitung ulang semua peminjaman aktif ──────
        // Ambil semua dulu, sinkron satu per satu agar DendaService::hitung() jalan
        $aktif = Peminjaman::with(['buku', 'siswa', 'pembayaran'])
            ->where('status', 'dipinjam')
            ->get();

        foreach ($aktif as $p) {
            DendaService::sinkron($p);
        }

        // ── 2. Denda outstanding per baris peminjaman ─────────
        // Re-query setelah sinkron agar nilai denda sudah terupdate
        $outstanding = Peminjaman::with(['siswa', 'buku', 'pembayaran'])
            ->where('status', 'dipinjam')
            ->where('denda', '>', 0)
            ->whereDoesntHave('pembayaran', fn($q) => $q->where('status', 'lunas'))
            ->orderByDesc('denda')
            ->get();

        // ── 3. Grouping total denda per siswa ─────────────────
        // Dipakai untuk kolom "Total Denda" per siswa di tabel
        $totalPerSiswa = $outstanding
            ->groupBy('siswa_id')
            ->map(fn($rows) => $rows->sum('denda'));

        // ── 4. Riwayat yang sudah lunas ───────────────────────
        $lunas = Pembayaran::with(['peminjaman.siswa', 'peminjaman.buku'])
            ->where('status', 'lunas')
            ->latest('tanggal_bayar')
            ->get();

        // ── 5. Stats ──────────────────────────────────────────
        $stats = [
            'total_outstanding' => DendaService::totalOutstanding(),
            'total_terkumpul'   => DendaService::totalTerkumpul(),
            'jumlah_kasus'      => $outstanding->count(),
            'jumlah_lunas'      => $lunas->count(),
        ];

        return view('denda.index', compact('outstanding', 'lunas', 'stats', 'totalPerSiswa'));
    }
}