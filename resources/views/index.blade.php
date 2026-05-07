@extends('layout.master')
@section('title', 'Peminjaman')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="card-title">Daftar Peminjaman</div>
        <a href="{{ route('peminjaman.create') }}" class="btn btn-primary">+ Tambah Peminjaman</a>
    </div>
    <div class="card-body">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Siswa</th>
                    <th>Buku</th>
                    <th>Tgl Pinjam</th>
                    <th>Batas Kembali</th>
                    <th>Denda</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($peminjaman as $i => $p)
                @php
                    $denda = $p->hitungDenda();
                    $terlambat = $p->isTerlambat();
                @endphp
                <tr>
                    <td style="color:var(--muted);font-size:0.8rem">{{ $i + 1 }}</td>
                    <td>
                        <strong>{{ $p->siswa->nama ?? '-' }}</strong><br>
                        <span style="font-size:0.75rem;color:var(--muted)">{{ $p->siswa->nis ?? '' }}</span>
                    </td>
                    <td>{{ $p->buku->judul ?? '-' }}</td>
                    <td>{{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d M Y') }}</td>
                    <td>
                        @if($p->batas_kembali)
                            <span style="{{ $terlambat && $p->status === 'dipinjam' ? 'color:var(--accent);font-weight:600' : '' }}">
                                {{ \Carbon\Carbon::parse($p->batas_kembali)->format('d M Y') }}
                            </span>
                        @else
                            <span style="color:var(--muted)">-</span>
                        @endif
                    </td>
                    <td>
                        @if($denda > 0)
                            <span class="badge badge-red">Rp {{ number_format($denda, 0, ',', '.') }}</span>
                        @else
                            <span style="color:var(--muted);font-size:0.82rem">-</span>
                        @endif
                    </td>
                    <td>
                        @if($p->status === 'dipinjam')
                            @if($terlambat)
                                <span class="badge badge-red">Terlambat</span>
                            @else
                                <span class="badge" style="background:#fff8e1;color:#e67700">Dipinjam</span>
                            @endif
                        @else
                            <span class="badge badge-green">Dikembalikan</span>
                        @endif
                    </td>
                    <td>
                        <div style="display:flex;gap:6px;flex-wrap:wrap">
                            @if($p->status === 'dipinjam')
                                @if($terlambat)
                                    <a href="{{ route('pembayaran.create', $p->id) }}" class="btn btn-sm" style="background:#fff0f0;color:var(--accent);border:1px solid #ffd0cc">
                                        💰 Bayar Denda
                                    </a>
                                @else
                                    <form action="{{ route('pembayaran.kembalikan', $p->id) }}" method="POST" onsubmit="return confirm('Kembalikan buku ini?')">
                                        @csrf
                                        <button class="btn btn-sm" style="background:#f0faf4;color:#1a6b3a;border:1px solid #b3e6c8" type="submit">
                                            ✓ Kembalikan
                                        </button>
                                    </form>
                                @endif
                            @endif
                            <a href="{{ route('peminjaman.edit', $p->id) }}" class="btn btn-edit btn-sm">Edit</a>
                            <form action="{{ route('peminjaman.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Hapus data ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm" type="submit">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" style="text-align:center;color:var(--muted);padding:32px">Belum ada data peminjaman.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection