<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Siswa;
use App\Models\Buku;
use App\Models\User;
use App\Services\DendaService;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PeminjamanController extends Controller
{
    public function index()
    {
        $semua = Peminjaman::with(['siswa', 'buku', 'user', 'pembayaran'])
            ->latest()
            ->get();

        foreach ($semua as $p) {
            DendaService::sinkron($p);
        }

        return view('peminjaman.index', compact('semua'));
    }

    public function create()
    {
        $siswa = Siswa::orderBy('nama')->get();
        $buku  = Buku::where('stok', '>', 0)->orderBy('judul')->get();
        $users = User::whereIn('role', ['admin', 'petugas'])->orderBy('name')->get();

        // Batas pilihan tanggal kembali: hari ini s/d +7 hari
        $minDate = DendaService::today()->format('Y-m-d');
        $maxDate = DendaService::today()->addDays(DendaService::LAMA_PINJAM)->format('Y-m-d');

        return view('peminjaman.create', compact('siswa', 'buku', 'users', 'minDate', 'maxDate'));
    }

    public function store(Request $request)
    {
        $today   = DendaService::today();
        $maxDate = $today->copy()->addDays(DendaService::LAMA_PINJAM)->format('Y-m-d');

        $request->validate([
            'siswa_id'       => 'required|exists:siswas,id',
            'buku_id'        => 'required|exists:bukus,id',
            'user_id'        => 'required|exists:users,id',
            'tanggal_pinjam' => 'required|date',
            'batas_kembali'  => "required|date|after_or_equal:tanggal_pinjam|before_or_equal:{$maxDate}",
            'status'         => 'required|in:dipinjam,dikembalikan',
        ]);

        $buku = Buku::findOrFail($request->buku_id);

        if ($buku->stok <= 0) {
            return back()->withErrors(['buku_id' => 'Stok buku habis.'])->withInput();
        }

        $duplicate = Peminjaman::where('siswa_id', $request->siswa_id)
            ->where('buku_id', $request->buku_id)
            ->where('status', 'dipinjam')
            ->exists();

        if ($duplicate) {
            return back()->withErrors(['buku_id' => 'Siswa ini masih meminjam buku yang sama.'])->withInput();
        }

        Peminjaman::create([
            'siswa_id'        => $request->siswa_id,
            'buku_id'         => $request->buku_id,
            'user_id'         => $request->user_id,
            'tanggal_pinjam'  => Carbon::parse($request->tanggal_pinjam, DendaService::TIMEZONE)->startOfDay(),
            'batas_kembali'   => Carbon::parse($request->batas_kembali, DendaService::TIMEZONE)->startOfDay(),
            'tanggal_kembali' => null,
            'status'          => 'dipinjam',
            'denda'           => 0,
        ]);

        $buku->decrement('stok');

        $batasFormatted = Carbon::parse($request->batas_kembali)->format('d M Y');

        return redirect()->route('peminjaman.index')
            ->with('success', "Peminjaman berhasil ditambahkan! Batas kembali: {$batasFormatted}.");
    }

    public function edit(Peminjaman $peminjaman)
    {
        $siswa = Siswa::orderBy('nama')->get();
        $buku  = Buku::orderBy('judul')->get();
        $users = User::whereIn('role', ['admin', 'petugas'])->orderBy('name')->get();

        $minDate = DendaService::today()->format('Y-m-d');
        $maxDate = Carbon::parse($peminjaman->tanggal_pinjam, DendaService::TIMEZONE)
            ->addDays(DendaService::LAMA_PINJAM)
            ->format('Y-m-d');

        return view('peminjaman.edit', compact('peminjaman', 'siswa', 'buku', 'users', 'minDate', 'maxDate'));
    }

    public function update(Request $request, Peminjaman $peminjaman)
    {
        $tanggalPinjam = Carbon::parse($request->tanggal_pinjam, DendaService::TIMEZONE);
        $maxDate       = $tanggalPinjam->copy()->addDays(DendaService::LAMA_PINJAM)->format('Y-m-d');

        $request->validate([
            'siswa_id'       => 'required|exists:siswas,id',
            'buku_id'        => 'required|exists:bukus,id',
            'user_id'        => 'required|exists:users,id',
            'tanggal_pinjam' => 'required|date',
            'batas_kembali'  => "required|date|after_or_equal:tanggal_pinjam|before_or_equal:{$maxDate}",
            'status'         => 'required|in:dipinjam,dikembalikan',
        ]);

        if ($peminjaman->status === 'dipinjam' && $request->status === 'dikembalikan') {
            Buku::find($peminjaman->buku_id)?->increment('stok');
        }

        $peminjaman->update([
            'siswa_id'        => $request->siswa_id,
            'buku_id'         => $request->buku_id,
            'user_id'         => $request->user_id,
            'tanggal_pinjam'  => $tanggalPinjam->startOfDay(),
            'batas_kembali'   => Carbon::parse($request->batas_kembali, DendaService::TIMEZONE)->startOfDay(),
            'status'          => $request->status,
            'tanggal_kembali' => $request->status === 'dikembalikan' ? DendaService::today() : null,
        ]);

        return redirect()->route('peminjaman.index')
            ->with('success', 'Data peminjaman berhasil diperbarui!');
    }

    public function destroy(Peminjaman $peminjaman)
    {
        if ($peminjaman->status === 'dipinjam') {
            Buku::find($peminjaman->buku_id)?->increment('stok');
        }

        $peminjaman->delete();

        return redirect()->route('peminjaman.index')
            ->with('success', 'Data peminjaman berhasil dihapus!');
    }

    /**
     * Admin: hapus/clear status denda — buku sudah dikembalikan langsung di perpus
     * tanpa melalui sistem pembayaran digital
     */
    public function clearStatus(Peminjaman $peminjaman)
    {
        // Hanya admin
        if (!auth()->user()->isAdmin()) {
            abort(403);
        }

        // Kembalikan stok kalau masih dipinjam
        if ($peminjaman->status === 'dipinjam') {
            $peminjaman->buku?->increment('stok');
        }

        // Hapus record pembayaran lama jika ada
        $peminjaman->pembayaran?->delete();

        // Set lunas manual — catat sebagai "bayar langsung di perpus"
        \App\Models\Pembayaran::create([
            'peminjaman_id' => $peminjaman->id,
            'jumlah_bayar'  => $peminjaman->denda,
            'tanggal_bayar' => DendaService::today(),
            'status'        => 'lunas',
            'keterangan'    => 'Dibayar langsung di perpus (admin: ' . auth()->user()->name . ')',
        ]);

        $peminjaman->update([
            'status'          => 'dikembalikan',
            'tanggal_kembali' => DendaService::today(),
        ]);

        return redirect()->route('peminjaman.index')
            ->with('success', 'Status berhasil di-clear. Buku tercatat dikembalikan.');
    }

    /**
     * Siswa pinjam buku dari portal
     */
    public function pinjam(Request $request, Buku $buku)
    {
        $request->validate([
            'batas_kembali' => 'required|date|after_or_equal:today|before_or_equal:'
                . DendaService::today()->addDays(DendaService::LAMA_PINJAM)->format('Y-m-d'),
        ]);

        $user  = auth()->user();
        $siswa = $user->siswa;

        if (!$siswa) {
            return back()->with('error', 'Data siswa tidak ditemukan.');
        }

        if ($buku->stok <= 0) {
            return back()->with('error', 'Stok buku habis.');
        }

        if (DendaService::punyaDendaOutstanding($siswa->id)) {
            return back()->with('error', 'Kamu masih memiliki denda yang belum dibayar. Hubungi petugas.');
        }

        $sudahPinjam = Peminjaman::where('siswa_id', $siswa->id)
            ->where('buku_id', $buku->id)
            ->where('status', 'dipinjam')
            ->exists();

        if ($sudahPinjam) {
            return back()->with('error', 'Kamu masih meminjam buku ini.');
        }

        $today        = DendaService::today();
        $batasKembali = Carbon::parse($request->batas_kembali, DendaService::TIMEZONE)->startOfDay();

        Peminjaman::create([
            'siswa_id'        => $siswa->id,
            'buku_id'         => $buku->id,
            'user_id'         => $user->id,
            'tanggal_pinjam'  => $today,
            'batas_kembali'   => $batasKembali,
            'tanggal_kembali' => null,
            'status'          => 'dipinjam',
            'denda'           => 0,
        ]);

        $buku->decrement('stok');

        return back()->with('success',
            "Buku \"{$buku->judul}\" berhasil dipinjam! Kembalikan sebelum {$batasKembali->format('d M Y')}."
        );
    }
}
