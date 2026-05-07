@extends('layout.master')
@section('title', 'Proses Pembayaran Denda')

@section('content')
<a href="{{ route('peminjaman.index') }}" class="back-link">← Kembali ke Peminjaman</a>

<div class="form-card" style="max-width:520px">
    <div class="form-title">Proses Pembayaran Denda</div>

    {{-- Ringkasan peminjaman --}}
    <div style="background:var(--paper);border:1px solid var(--border);border-radius:8px;padding:18px;margin-bottom:24px">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;font-size:0.85rem">
            <div>
                <div style="color:var(--muted);font-size:0.7rem;text-transform:uppercase;letter-spacing:0.08em;margin-bottom:3px">Siswa</div>
                <strong>{{ $peminjaman->siswa->nama }}</strong>
            </div>
            <div>
                <div style="color:var(--muted);font-size:0.7rem;text-transform:uppercase;letter-spacing:0.08em;margin-bottom:3px">NIS</div>
                <strong>{{ $peminjaman->siswa->nis }}</strong>
            </div>
            <div>
                <div style="color:var(--muted);font-size:0.7rem;text-transform:uppercase;letter-spacing:0.08em;margin-bottom:3px">Buku</div>
                <strong>{{ $peminjaman->buku->judul }}</strong>
            </div>
            <div>
                <div style="color:var(--muted);font-size:0.7rem;text-transform:uppercase;letter-spacing:0.08em;margin-bottom:3px">Tanggal Pinjam</div>
                <strong>{{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('d M Y') }}</strong>
            </div>
            <div>
                <div style="color:var(--muted);font-size:0.7rem;text-transform:uppercase;letter-spacing:0.08em;margin-bottom:3px">Batas Kembali</div>
                <strong style="color:var(--accent)">
                    {{ \Carbon\Carbon::parse($peminjaman->batas_kembali)->format('d M Y') }}
                </strong>
            </div>
            <div>
                <div style="color:var(--muted);font-size:0.7rem;text-transform:uppercase;letter-spacing:0.08em;margin-bottom:3px">Hari Ini</div>
                <strong>{{ \Carbon\Carbon::today()->format('d M Y') }}</strong>
            </div>
        </div>

        {{-- Denda breakdown --}}
        <div style="margin-top:16px;padding-top:16px;border-top:1px solid var(--border)">
            <div style="font-size:0.8rem;color:var(--muted);margin-bottom:6px">
                Terlambat
                <strong style="color:var(--accent)">{{ $hariTerlambat }} hari</strong>
                × Rp 3.000/hari
            </div>
            <div style="display:flex;align-items:center;justify-content:space-between">
                <div style="font-family:'Playfair Display',serif;font-size:1.75rem;color:var(--accent)">
                    {{ \App\Services\DendaService::formatRupiah($denda) }}
                </div>
                <span class="badge badge-red" style="padding:6px 14px;font-size:0.8rem">
                    Wajib Dibayar
                </span>
            </div>
            <div style="font-size:0.74rem;color:var(--muted);margin-top:6px">
                Jumlah ini dihitung otomatis dan tidak dapat diubah.
            </div>
        </div>
    </div>

    <form action="{{ route('pembayaran.store', $peminjaman->id) }}" method="POST">
        @csrf

        <div class="form-group">
            <label class="form-label">Metode Pembayaran</label>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px">
                <label style="display:flex;align-items:center;gap:10px;padding:12px 14px;border:1px solid var(--border);border-radius:7px;cursor:pointer;transition:all 0.15s"
                       id="label-tunai">
                    <input type="radio" name="metode_bayar" value="tunai" checked
                           onchange="highlightMetode()"
                           style="accent-color:var(--ink)">
                    <span style="font-size:0.88rem;font-weight:500">💵 Tunai</span>
                </label>
                <label style="display:flex;align-items:center;gap:10px;padding:12px 14px;border:1px solid var(--border);border-radius:7px;cursor:pointer;transition:all 0.15s"
                       id="label-transfer">
                    <input type="radio" name="metode_bayar" value="transfer"
                           onchange="highlightMetode()"
                           style="accent-color:var(--ink)">
                    <span style="font-size:0.88rem;font-weight:500">🏦 Transfer</span>
                </label>
            </div>
            @error('metode_bayar')
                <div class="invalid-feedback" style="display:block">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label class="form-label">
                Keterangan <span style="color:var(--muted);font-weight:400">(opsional)</span>
            </label>
            <input type="text" name="keterangan" class="form-control"
                   value="{{ old('keterangan') }}"
                   placeholder="Cth: Dibayar tunai oleh wali siswa">
        </div>

        {{-- Warning box --}}
        <div style="background:#fff8e1;border:1px solid #ffe082;border-radius:7px;
                    padding:12px 14px;margin-bottom:22px;font-size:0.82rem;color:#7c5800;
                    display:flex;gap:8px;align-items:flex-start">
            <span>⚠️</span>
            <span>
                Setelah dikonfirmasi, status peminjaman akan berubah jadi
                <strong>Dikembalikan</strong> dan stok buku akan bertambah.
                Tindakan ini tidak dapat dibatalkan.
            </span>
        </div>

        <div style="display:flex;gap:10px">
            <button type="submit" class="btn btn-primary">
                ✓ Konfirmasi — {{ \App\Services\DendaService::formatRupiah($denda) }}
            </button>
            <a href="{{ route('peminjaman.index') }}"
               class="btn" style="background:#f0f0f0;color:#333">
                Batal
            </a>
        </div>
    </form>
</div>

<script>
function highlightMetode() {
    const tunai    = document.querySelector('input[value="tunai"]');
    const transfer = document.querySelector('input[value="transfer"]');
    document.getElementById('label-tunai').style.borderColor    = tunai.checked    ? 'var(--ink)' : 'var(--border)';
    document.getElementById('label-transfer').style.borderColor = transfer.checked ? 'var(--ink)' : 'var(--border)';
}
// init
document.addEventListener('DOMContentLoaded', highlightMetode);
</script>

@endsection