@extends('layout.master')
@section('title', 'Bayar Denda')

@section('content')
<a href="{{ route('peminjaman.index') }}" class="back-link">← Kembali ke Peminjaman</a>

<div class="form-card" style="max-width:500px">
    <div class="form-title">Proses Pembayaran Denda</div>

    {{-- Ringkasan --}}
    <div style="background:var(--paper);border:1px solid var(--border);border-radius:8px;padding:16px;margin-bottom:24px">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;font-size:0.85rem">
            <div>
                <div style="color:var(--muted);font-size:0.72rem;text-transform:uppercase;letter-spacing:0.08em;margin-bottom:2px">Siswa</div>
                <strong>{{ $peminjaman->siswa->nama }}</strong>
            </div>
            <div>
                <div style="color:var(--muted);font-size:0.72rem;text-transform:uppercase;letter-spacing:0.08em;margin-bottom:2px">NIS</div>
                <strong>{{ $peminjaman->siswa->nis }}</strong>
            </div>
            <div>
                <div style="color:var(--muted);font-size:0.72rem;text-transform:uppercase;letter-spacing:0.08em;margin-bottom:2px">Buku</div>
                <strong>{{ $peminjaman->buku->judul }}</strong>
            </div>
            <div>
                <div style="color:var(--muted);font-size:0.72rem;text-transform:uppercase;letter-spacing:0.08em;margin-bottom:2px">Batas Kembali</div>
                <strong>{{ \Carbon\Carbon::parse($peminjaman->batas_kembali)->format('d M Y') }}</strong>
            </div>
        </div>

        @if($denda > 0)
        <div style="margin-top:14px;padding-top:14px;border-top:1px solid var(--border)">
            @php
                $hari = \Carbon\Carbon::today()->diffInDays(\Carbon\Carbon::parse($peminjaman->batas_kembali));
            @endphp
            <div style="font-size:0.78rem;color:var(--muted);margin-bottom:6px">
                Terlambat <strong style="color:var(--accent)">{{ $hari }} hari</strong> × Rp 1.000/hari
            </div>
            <div style="font-size:1.3rem;font-family:'Playfair Display',serif;color:var(--accent)">
                Denda: Rp {{ number_format($denda, 0, ',', '.') }}
            </div>
        </div>
        @else
        <div style="margin-top:14px;padding-top:14px;border-top:1px solid var(--border)">
            <span class="badge badge-green">Tidak ada denda — belum terlambat</span>
        </div>
        @endif
    </div>

    <form action="{{ route('pembayaran.store', $peminjaman->id) }}" method="POST">
        @csrf
        <div class="form-group">
            <label class="form-label">Jumlah Dibayar (Rp)</label>
            <input type="number" name="jumlah_bayar" class="form-control" value="{{ $denda }}" min="0">
        </div>
        <div class="form-group">
            <label class="form-label">Keterangan <span style="color:var(--muted)">(opsional)</span></label>
            <input type="text" name="keterangan" class="form-control" placeholder="Cth: Dibayar tunai">
        </div>
        <div style="display:flex;gap:10px">
            <button type="submit" class="btn btn-primary">
                {{ $denda > 0 ? 'Bayar & Kembalikan Buku' : 'Kembalikan Buku (Tanpa Denda)' }}
            </button>
            <a href="{{ route('peminjaman.index') }}" class="btn" style="background:#f0f0f0;color:#333">Batal</a>
        </div>
    </form>
</div>
@endsection