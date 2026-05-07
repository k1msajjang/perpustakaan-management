<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Peminjaman;
use App\Services\DendaService;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    public function index()
    {
        $pembayaran = Pembayaran::with(['peminjaman.siswa', 'peminjaman.buku'])
            ->latest('tanggal_bayar')
            ->get();

        $outstanding = Peminjaman::with(['siswa', 'buku'])
            ->where('status', 'dipinjam')
            ->where('denda', '>', 0)
            ->whereDoesntHave('pembayaran', fn($q) => $q->where('status', 'lunas'))
            ->orderByDesc('denda')
            ->get();

        $stats = [
            'terkumpul'   => DendaService::totalTerkumpul(),
            'outstanding' => DendaService::totalOutstanding(),
            'kasus'       => $outstanding->count(),
            'lunas'       => $pembayaran->count(),
        ];

        return view('pembayaran.index', compact('pembayaran', 'outstanding', 'stats'));
    }

    public function create(Peminjaman $peminjaman)
    {
        if ($peminjaman->status === 'dikembalikan') {
            return redirect()->route('peminjaman.index')
                ->with('error', 'Buku ini sudah dikembalikan.');
        }

        if (DendaService::sudahLunas($peminjaman)) {
            return redirect()->route('peminjaman.index')
                ->with('error', 'Denda peminjaman ini sudah lunas.');
        }

        $denda         = DendaService::sinkron($peminjaman);
        $hariTerlambat = DendaService::hariTerlambat($peminjaman);

        return view('pembayaran.create', compact('peminjaman', 'denda', 'hariTerlambat'));
    }

    public function store(Request $request, Peminjaman $peminjaman)
    {
        $dendaAktual = DendaService::hitung($peminjaman);

        $request->validate([
            'metode_bayar' => 'required|in:tunai,transfer',
            'keterangan'   => 'nullable|string|max:255',
        ]);

        if ($peminjaman->status === 'dikembalikan') {
            return redirect()->route('peminjaman.index')
                ->with('error', 'Buku ini sudah dikembalikan.');
        }

        $existing = $peminjaman->pembayaran;
        $ket = trim(($request->keterangan ?? '') . ' · Metode: ' . $request->metode_bayar, ' ·');

        $payload = [
            'jumlah_bayar'  => $dendaAktual,
            'tanggal_bayar' => DendaService::today(),
            'status'        => 'lunas',
            'keterangan'    => $ket,
        ];

        if ($existing) {
            $existing->update($payload);
        } else {
            Pembayaran::create(array_merge(['peminjaman_id' => $peminjaman->id], $payload));
        }

        $peminjaman->update([
            'status'          => 'dikembalikan',
            'tanggal_kembali' => DendaService::today(),
            'denda'           => $dendaAktual,
        ]);

        $peminjaman->buku->increment('stok');

        return redirect()->route('pembayaran.index')
            ->with('success',
                'Pembayaran ' . DendaService::formatRupiah($dendaAktual)
                . ' berhasil. Buku "' . $peminjaman->buku->judul . '" dikembalikan.'
            );
    }

    public function kembalikan(Peminjaman $peminjaman)
    {
        DendaService::sinkron($peminjaman);
        $peminjaman->refresh();

        if (DendaService::isTerlambat($peminjaman)) {
            return redirect()->route('pembayaran.create', $peminjaman->id)
                ->with('error', 'Buku sudah terlambat. Selesaikan pembayaran denda terlebih dahulu.');
        }

        $peminjaman->update([
            'status'          => 'dikembalikan',
            'tanggal_kembali' => DendaService::today(),
            'denda'           => 0,
        ]);

        $peminjaman->buku->increment('stok');

        return redirect()->route('peminjaman.index')
            ->with('success', 'Buku "' . $peminjaman->buku->judul . '" berhasil dikembalikan.');
    }
}
