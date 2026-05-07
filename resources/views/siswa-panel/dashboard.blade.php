@extends('siswa-panel.layout')
@section('title', 'Dashboard')

@section('content')
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-label">Total Pinjaman</div>
        <div class="stat-value">{{ $totalPinjam }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Sedang Dipinjam</div>
        <div class="stat-value">{{ $sedangDipinjam }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Total Denda</div>
        <div class="stat-value" style="{{ $totalDenda > 0 ? 'color:var(--accent)' : '' }}">
            Rp {{ number_format($totalDenda, 0, ',', '.') }}
        </div>
    </div>
</div>

@if($peminjamanAktif->count() > 0)
<div class="card">
    <div class="card-header">
        <div class="card-title">Pinjaman Aktif</div>
    </div>
    <table>
        <thead>
            <tr>
                <th>Buku</th>
                <th>Tgl Pinjam</th>
                <th>Batas Kembali</th>
                <th>Denda</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($peminjamanAktif as $p)
            <tr>
                <td><strong>{{ $p->buku->judul ?? '-' }}</strong></td>
                <td>{{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d M Y') }}</td>
                <td>
                    <span style="{{ $p->isTerlambat() ? 'color:var(--accent);font-weight:600' : '' }}">
                        {{ \Carbon\Carbon::parse($p->batas_kembali)->format('d M Y') }}
                    </span>
                </td>
                <td>
                    @if($p->denda > 0)
                        <span class="badge badge-red">Rp {{ number_format($p->denda, 0, ',', '.') }}</span>
                    @else
                        <span style="color:var(--muted)">-</span>
                    @endif
                </td>
                <td>
                    @if($p->isTerlambat())
                        <span class="badge badge-red">Terlambat</span>
                    @else
                        <span class="badge" style="background:#fff8e1;color:#e67700">Dipinjam</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@else
<div class="card">
    <div style="padding:32px;text-align:center;color:var(--muted);font-size:0.9rem">
        Tidak ada pinjaman aktif saat ini.
    </div>
</div>
@endif
@endsection