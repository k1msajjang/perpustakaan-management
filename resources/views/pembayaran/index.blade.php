@extends('layout.master')
@section('title', 'Pembayaran Denda')

@section('content')

{{-- Stats row --}}
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:28px">
    <div class="stat-card green">
        <div class="stat-label">Total Terkumpul</div>
        <div class="stat-value" style="font-size:1.3rem">
            {{ \App\Services\DendaService::formatRupiah($stats['terkumpul']) }}
        </div>
        <div style="font-size:0.74rem;color:var(--muted);margin-top:4px">{{ $stats['lunas'] }} transaksi lunas</div>
    </div>
    <div class="stat-card red">
        <div class="stat-label">Outstanding</div>
        <div class="stat-value" style="font-size:1.3rem">
            {{ \App\Services\DendaService::formatRupiah($stats['outstanding']) }}
        </div>
        <div style="font-size:0.74rem;color:var(--muted);margin-top:4px">{{ $stats['kasus'] }} kasus aktif</div>
    </div>
    <div class="stat-card amber">
        <div class="stat-label">Tarif Denda</div>
        <div class="stat-value" style="font-size:1.3rem">Rp 3.000</div>
        <div style="font-size:0.74rem;color:var(--muted);margin-top:4px">per hari keterlambatan</div>
    </div>
    <div class="stat-card blue">
        <div class="stat-label">Batas Pinjam</div>
        <div class="stat-value" style="font-size:1.3rem">7 Hari</div>
        <div style="font-size:0.74rem;color:var(--muted);margin-top:4px">denda mulai H+1</div>
    </div>
</div>

{{-- ── OUTSTANDING ─────────────────────────────────────────── --}}
<div class="card" style="margin-bottom:24px">
    <div class="card-header">
        <div class="card-title">Denda Belum Dibayar</div>
        @if($outstanding->count() > 0)
            <span class="badge badge-red">{{ $outstanding->count() }} kasus</span>
        @else
            <span class="badge badge-green">Bersih</span>
        @endif
    </div>
    <div class="card-body">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Siswa</th>
                    <th>Buku</th>
                    <th>Batas Kembali</th>
                    <th>Hari Terlambat</th>
                    <th>Denda</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($outstanding as $i => $p)
                @php $hari = \App\Services\DendaService::hariTerlambat($p); @endphp
                <tr>
                    <td style="color:var(--muted);font-size:0.8rem">{{ $i + 1 }}</td>
                    <td>
                        <strong>{{ $p->siswa->nama ?? '-' }}</strong><br>
                        <span style="font-size:0.74rem;color:var(--muted)">
                            NIS {{ $p->siswa->nis ?? '-' }}
                        </span>
                    </td>
                    <td>{{ $p->buku->judul ?? '-' }}</td>
                    <td style="color:var(--accent);font-weight:600">
                        {{ \Carbon\Carbon::parse($p->batas_kembali)->format('d M Y') }}
                    </td>
                    <td>
                        <span class="badge badge-red">{{ $hari }} hari</span>
                    </td>
                    <td>
                        <strong style="color:var(--accent);font-size:0.95rem">
                            {{ \App\Services\DendaService::formatRupiah($p->denda) }}
                        </strong>
                    </td>
                    <td>
                        <a href="{{ route('pembayaran.create', $p->id) }}"
                           class="btn btn-sm"
                           style="background:#fff0f0;color:var(--accent);border:1px solid #ffd0cc">
                            💰 Proses Bayar
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align:center;color:var(--muted);padding:32px">
                        ✓ Tidak ada denda yang belum dibayar.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- ── RIWAYAT LUNAS ───────────────────────────────────────── --}}
<div class="card">
    <div class="card-header">
        <div class="card-title">Riwayat Pembayaran</div>
        <span class="badge badge-green">{{ $pembayaran->count() }} transaksi</span>
    </div>
    <div class="card-body">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Siswa</th>
                    <th>Buku</th>
                    <th>Jumlah Dibayar</th>
                    <th>Tanggal Bayar</th>
                    <th>Keterangan</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pembayaran as $i => $p)
                <tr>
                    <td style="color:var(--muted);font-size:0.8rem">{{ $i + 1 }}</td>
                    <td>
                        <strong>{{ $p->peminjaman->siswa->nama ?? '-' }}</strong><br>
                        <span style="font-size:0.74rem;color:var(--muted)">
                            NIS {{ $p->peminjaman->siswa->nis ?? '-' }}
                        </span>
                    </td>
                    <td>{{ $p->peminjaman->buku->judul ?? '-' }}</td>
                    <td>
                        <strong style="color:#1a6b3a">
                            {{ \App\Services\DendaService::formatRupiah($p->jumlah_bayar) }}
                        </strong>
                    </td>
                    <td>{{ \Carbon\Carbon::parse($p->tanggal_bayar)->format('d M Y') }}</td>
                    <td style="font-size:0.8rem;color:var(--muted)">
                        {{ $p->keterangan ?: '-' }}
                    </td>
                    <td>
                        <span class="badge badge-green">Lunas</span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align:center;color:var(--muted);padding:32px">
                        Belum ada riwayat pembayaran.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection