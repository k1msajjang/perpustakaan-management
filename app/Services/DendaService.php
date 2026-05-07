<?php

namespace App\Services;

use App\Models\Peminjaman;
use App\Models\Pembayaran;
use Carbon\Carbon;

/**
 * DendaService — single source of truth for all denda logic.
 *
 * Timezone : Asia/Makassar = WITA = UTC+8
 * Tarif    : Rp 3.000 / hari
 * Mulai    : H+1 setelah batas_kembali
 * Max      : Rp 150.000
 */
class DendaService
{
    const TARIF_PER_HARI = 3000;
    const DENDA_MAKSIMUM = 150000;
    const LAMA_PINJAM    = 7;
    const TIMEZONE       = 'Asia/Makassar'; // WITA UTC+8

    // ── Internal helper ──────────────────────────────────────

    public static function now(): Carbon
    {
        return Carbon::now(self::TIMEZONE);
    }

    public static function today(): Carbon
    {
        return Carbon::today(self::TIMEZONE);
    }

    // ── Hitung ───────────────────────────────────────────────

    /**
     * Hitung denda untuk satu peminjaman.
     * - Jika sudah dikembalikan: pakai nilai denda yang tersimpan di DB (final).
     * - Jika masih dipinjam: hitung dari selisih hari.
     */
    public static function hitung(Peminjaman $p): int
    {
        // Kalau sudah dikembalikan, nilai denda sudah final — jangan ubah lagi
        if ($p->status === 'dikembalikan') {
            return (int) $p->denda;
        }

        if (!$p->batas_kembali) {
            return 0;
        }

        $today = self::today();
        // Parse dengan timezone, pastikan startOfDay agar perbandingan akurat
        $batas = Carbon::parse($p->batas_kembali)->setTimezone(self::TIMEZONE)->startOfDay();

        // Belum terlambat
        if ($today->lte($batas)) {
            return 0;
        }

        // Hitung selisih: today - batas (today > batas, jadi diffInDays hasilnya positif)
        $hariTerlambat = (int) $batas->diffInDays($today);

        return min($hariTerlambat * self::TARIF_PER_HARI, self::DENDA_MAKSIMUM);
    }

    /**
     * Sinkronkan nilai denda di DB dengan hasil hitungan terkini.
     * Hanya update jika nilai berubah untuk menghindari write berlebih.
     */
    public static function sinkron(Peminjaman $p): int
    {
        // Peminjaman yang sudah dikembalikan tidak perlu disinkron
        if ($p->status === 'dikembalikan') {
            return (int) $p->denda;
        }

        $denda = self::hitung($p);

        // Hanya simpan kalau nilainya berbeda
        if ((int) $p->denda !== $denda) {
            // Gunakan update langsung agar tidak memicu event yang tidak perlu
            Peminjaman::where('id', $p->id)->update(['denda' => $denda]);
            $p->denda = $denda; // sinkron nilai di-memory juga
        }

        return $denda;
    }

    // ── Status ───────────────────────────────────────────────

    public static function isTerlambat(Peminjaman $p): bool
    {
        if ($p->status === 'dikembalikan') return false;
        if (!$p->batas_kembali) return false;

        $batas = Carbon::parse($p->batas_kembali)->setTimezone(self::TIMEZONE)->startOfDay();
        return self::today()->gt($batas);
    }

    public static function hariTerlambat(Peminjaman $p): int
    {
        if (!self::isTerlambat($p)) return 0;

        $batas = Carbon::parse($p->batas_kembali)->setTimezone(self::TIMEZONE)->startOfDay();
        return (int) $batas->diffInDays(self::today());
    }

    public static function sudahLunas(Peminjaman $p): bool
    {
        $p->loadMissing('pembayaran');
        return $p->pembayaran && $p->pembayaran->status === 'lunas';
    }

    public static function punyaDendaOutstanding(int $siswaId): bool
    {
        return Peminjaman::where('siswa_id', $siswaId)
            ->where('status', 'dipinjam')
            ->where('denda', '>', 0)
            ->whereDoesntHave('pembayaran', fn($q) => $q->where('status', 'lunas'))
            ->exists();
    }

    // ── Aggregate ────────────────────────────────────────────

    public static function totalOutstanding(): int
    {
        return (int) Peminjaman::where('status', 'dipinjam')
            ->where('denda', '>', 0)
            ->whereDoesntHave('pembayaran', fn($q) => $q->where('status', 'lunas'))
            ->sum('denda');
    }

    public static function totalTerkumpul(): int
    {
        return (int) Pembayaran::where('status', 'lunas')->sum('jumlah_bayar');
    }

    // ── Format ───────────────────────────────────────────────

    public static function formatRupiah(int $amount): string
    {
        return 'Rp ' . number_format($amount, 0, ',', '.');
    }
}