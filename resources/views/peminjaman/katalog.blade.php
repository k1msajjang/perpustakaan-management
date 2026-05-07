@extends('siswa-panel.layout')
@section('title', 'Katalog Buku')

@section('content')

@if(session('error'))
    <div style="background:#fff0f0;border:1px solid #ffd0cc;color:#c0392b;padding:12px 16px;border-radius:7px;margin-bottom:20px;font-size:0.85rem">
        ✕ {{ session('error') }}
    </div>
@endif

@php
    $today   = \App\Services\DendaService::today()->format('Y-m-d');
    $maxDate = \App\Services\DendaService::today()->addDays(7)->format('Y-m-d');
@endphp

<div class="card">
    <div class="card-header">
        <div class="card-title">Katalog Buku</div>
        <span style="font-size:0.8rem;color:var(--muted)">{{ $buku->count() }} buku tersedia</span>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Judul</th>
                <th>Penulis</th>
                <th>Tahun</th>
                <th>Kategori</th>
                <th>Stok</th>
                <th>Batas Kembali</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($buku as $i => $b)
            <tr>
                <td style="color:var(--muted);font-size:0.8rem">{{ $i + 1 }}</td>

                <td><strong>{{ $b->judul }}</strong></td>
                <td>{{ $b->penulis }}</td>
                <td>{{ $b->tahun_terbit }}</td>

                <td>
                    <span class="badge badge-gray">{{ $b->kategori->nama_kategori ?? '-' }}</span>
                </td>

                <td>
                    <span class="badge {{ $b->stok > 0 ? 'badge-green' : 'badge-red' }}">
                        {{ $b->stok > 0 ? $b->stok . ' tersedia' : 'Habis' }}
                    </span>
                </td>

                {{-- Date picker per buku, disabled kalau habis --}}
                <td>
                    @if($b->stok > 0)
                        <input type="date"
                               id="batas_{{ $b->id }}"
                               value="{{ $maxDate }}"
                               min="{{ $today }}"
                               max="{{ $maxDate }}"
                               style="padding:6px 10px;border:1px solid var(--border);border-radius:6px;
                                      font-size:0.8rem;font-family:inherit;color:var(--ink);
                                      background:#fff;cursor:pointer;width:140px"
                               title="Pilih tanggal rencana pengembalian (maks. 7 hari)">
                        <div style="font-size:0.7rem;color:var(--muted);margin-top:3px">
                            maks. {{ \Carbon\Carbon::parse($maxDate)->format('d M Y') }}
                        </div>
                    @else
                        <span style="color:var(--muted);font-size:0.8rem">-</span>
                    @endif
                </td>

                <td>
                    @if($b->stok > 0)
                        <form method="POST"
                              action="{{ route('siswa.pinjam', $b->id) }}"
                              id="form_pinjam_{{ $b->id }}"
                              onsubmit="return submitPinjam(event, {{ $b->id }})">
                            @csrf
                            {{-- batas_kembali diisi via JS dari date picker --}}
                            <input type="hidden" name="batas_kembali" id="hidden_batas_{{ $b->id }}">
                            <button type="submit"
                                    class="btn btn-sm btn-primary">
                                📖 Pinjam
                            </button>
                        </form>
                    @else
                        <button class="btn btn-sm"
                                style="background:#f0f0f0;color:#aaa;cursor:not-allowed"
                                disabled>
                            Habis
                        </button>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" style="text-align:center;color:var(--muted);padding:40px">
                    Tidak ada buku.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Info box denda --}}
<div style="margin-top:16px;background:var(--paper);border:1px solid var(--border);
            border-radius:8px;padding:14px 18px;font-size:0.82rem;color:var(--muted);
            display:flex;gap:10px;align-items:flex-start">
    <span style="font-size:1rem">ℹ️</span>
    <div>
        Pilih tanggal rencana pengembalian sebelum klik <strong>Pinjam</strong>.
        Maksimal <strong>7 hari</strong> dari hari ini.
        Keterlambatan dikenakan denda <strong>Rp 3.000/hari</strong> mulai H+1 dari batas kembali.
    </div>
</div>

<script>
function submitPinjam(event, bukuId) {
    event.preventDefault();

    const dateInput  = document.getElementById('batas_' + bukuId);
    const hiddenInput = document.getElementById('hidden_batas_' + bukuId);

    if (!dateInput.value) {
        alert('Pilih tanggal batas kembali terlebih dahulu.');
        dateInput.focus();
        return false;
    }

    // Validasi client-side: tidak boleh lebih dari maxDate
    const max = dateInput.max;
    if (dateInput.value > max) {
        alert('Batas kembali maksimal ' + formatDate(max) + ' (7 hari dari hari ini).');
        return false;
    }

    hiddenInput.value = dateInput.value;

    // Konfirmasi
    const batasFormatted = formatDate(dateInput.value);
    if (!confirm('Pinjam buku ini?\n\nBatas kembali: ' + batasFormatted + '\nDenda Rp 3.000/hari jika terlambat.')) {
        return false;
    }

    document.getElementById('form_pinjam_' + bukuId).submit();
    return false;
}

function formatDate(ymd) {
    if (!ymd) return '-';
    const [y, m, d] = ymd.split('-');
    const months = ['','Jan','Feb','Mar','Apr','Mei','Jun','Jul','Ags','Sep','Okt','Nov','Des'];
    return d + ' ' + months[parseInt(m)] + ' ' + y;
}
</script>

@endsection
