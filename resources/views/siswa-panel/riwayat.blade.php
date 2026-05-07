@extends('siswa-panel.layout')
@section('title', 'Riwayat Pinjam')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="card-title">Riwayat Peminjaman</div>
    </div>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Buku</th>
                <th>Tgl Pinjam</th>
                <th>Batas Kembali</th>
                <th>Tgl Kembali</th>
                <th>Denda</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($riwayat as $i => $p)
            <tr>
                <td style="color:var(--muted);font-size:0.8rem">{{ $i + 1 }}</td>
                <td><strong>{{ $p->buku->judul ?? '-' }}</strong></td>
                <td>{{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d M Y') }}</td>
                <td>{{ $p->batas_kembali ? \Carbon\Carbon::parse($p->batas_kembali)->format('d M Y') : '-' }}</td>
                <td>{{ $p->tanggal_kembali ? \Carbon\Carbon::parse($p->tanggal_kembali)->format('d M Y') : '-' }}</td>
                <td>
                    @if($p->denda > 0)
                        <span class="badge badge-red">Rp {{ number_format($p->denda, 0, ',', '.') }}</span>
                    @else
                        <span style="color:var(--muted)">-</span>
                    @endif
                </td>
                <td>
                    @if($p->status === 'dipinjam')
                        @if($p->isTerlambat())
                            <span class="badge badge-red">Terlambat</span>
                        @else
                            <span class="badge" style="background:#fff8e1;color:#e67700">Dipinjam</span>
                        @endif
                    @else
                        <span class="badge badge-green">Dikembalikan</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="7" style="text-align:center;color:var(--muted);padding:32px">Belum ada riwayat peminjaman.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection