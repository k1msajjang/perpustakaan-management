<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Services\DendaService;
use Carbon\Carbon;

class Peminjaman extends Model
{
    use HasFactory;

    protected $table = 'peminjamans';

    protected $fillable = [
        'siswa_id',
        'buku_id',
        'user_id',
        'tanggal_pinjam',
        'tanggal_kembali',
        'batas_kembali',
        'denda',
        'status',
    ];

    protected $casts = [
        'tanggal_pinjam'  => 'date',
        'tanggal_kembali' => 'date',
        'batas_kembali'   => 'date',
    ];

    // ── Relations ────────────────────────────────────────────

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    public function buku()
    {
        return $this->belongsTo(Buku::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class);
    }

    // ── Denda helpers (delegates to DendaService) ───────────

    public function hitungDenda(): int
    {
        return DendaService::hitung($this);
    }

    public function isTerlambat(): bool
    {
        return DendaService::isTerlambat($this);
    }

    public function hariTerlambat(): int
    {
        return DendaService::hariTerlambat($this);
    }

    public function sudahLunas(): bool
    {
        return DendaService::sudahLunas($this);
    }
}