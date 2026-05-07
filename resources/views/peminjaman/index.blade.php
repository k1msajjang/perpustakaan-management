@extends('layout.master')
@section('title', 'Peminjaman')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="card-title">Daftar Peminjaman</div>
        <a href="{{ route('peminjaman.create') }}" class="btn btn-primary">+ Tambah Peminjaman</a>
    </div>

    <div class="filter-bar">
        <div class="search-wrap">
            <svg width="14" height="14" viewBox="0 0 16 16" fill="none">
                <circle cx="6.5" cy="6.5" r="5" stroke="currentColor" stroke-width="1.5"/>
                <path d="M10.5 10.5L14 14" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
            </svg>
            <input type="text" id="searchInput" class="search-input"
                   placeholder="Cari nama siswa atau judul buku..."
                   oninput="filterTable()">
        </div>
        <select id="filterStatus" class="filter-select" onchange="filterTable()">
            <option value="">Semua Status</option>
            <option value="dipinjam">Dipinjam</option>
            <option value="terlambat">Terlambat</option>
            <option value="dikembalikan">Dikembalikan</option>
        </select>
        <select id="filterDenda" class="filter-select" onchange="filterTable()">
            <option value="">Semua Denda</option>
            <option value="ada">Ada Denda</option>
            <option value="lunas">Sudah Lunas</option>
            <option value="tidak">Tidak Ada Denda</option>
        </select>
        <span id="filterCount" class="filter-count">{{ $semua->count() }} data</span>
    </div>

    <div class="card-body">
        <table id="pinjamTable">
            <thead>
                <tr>
                    <th style="width:36px">#</th>
                    <th>Siswa</th>
                    <th>Buku</th>
                    <th>Tgl Pinjam</th>
                    <th>Batas Kembali</th>
                    <th>Denda</th>
                    <th>Status</th>
                    <th style="width:200px">Aksi</th>
                </tr>
            </thead>
            <tbody id="pinjamBody">
                @forelse($semua as $i => $p)
                @php
                    $terlambat  = $p->isTerlambat();
                    $lunas      = $p->sudahLunas();
                    $isAdmin    = auth()->user()->isAdmin();
                    $statusKey  = $p->status === 'dikembalikan' ? 'dikembalikan'
                                : ($terlambat ? 'terlambat' : 'dipinjam');
                    $dendaKey   = $p->denda > 0 ? ($lunas ? 'lunas' : 'ada') : 'tidak';
                @endphp
                <tr data-siswa="{{ strtolower($p->siswa->nama ?? '') }}"
                    data-buku="{{ strtolower($p->buku->judul ?? '') }}"
                    data-status="{{ $statusKey }}"
                    data-denda="{{ $dendaKey }}">
                    <td class="row-num" style="color:var(--muted);font-size:0.78rem">{{ $i + 1 }}</td>
                    <td>
                        <strong>{{ $p->siswa->nama ?? '-' }}</strong><br>
                        <span style="font-size:0.74rem;color:var(--muted)">{{ $p->siswa->nis ?? '' }}</span>
                    </td>
                    <td style="max-width:160px;font-size:0.84rem">{{ $p->buku->judul ?? '-' }}</td>
                    <td style="font-size:0.84rem">
                        {{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d M Y') }}
                    </td>
                    <td>
                        @if($p->batas_kembali)
                            <span style="{{ $terlambat && $p->status === 'dipinjam' ? 'color:var(--accent);font-weight:600' : 'font-size:0.84rem' }}">
                                {{ \Carbon\Carbon::parse($p->batas_kembali)->format('d M Y') }}
                            </span>
                            @if($terlambat && $p->status === 'dipinjam')
                                <br><span style="font-size:0.7rem;color:var(--accent)">
                                    +{{ $p->hariTerlambat() }} hari
                                </span>
                            @endif
                        @else
                            <span style="color:var(--muted)">-</span>
                        @endif
                    </td>
                    <td>
                        @if($p->denda > 0)
                            @if($lunas)
                                <span style="color:#2f9e44;font-weight:500;font-size:0.84rem">
                                    {{ \App\Services\DendaService::formatRupiah($p->denda) }}
                                </span><br>
                                <span class="badge badge-green" style="font-size:0.65rem">Lunas</span>
                            @else
                                <span style="color:var(--accent);font-weight:600;font-size:0.84rem">
                                    {{ \App\Services\DendaService::formatRupiah($p->denda) }}
                                </span>
                            @endif
                        @else
                            <span style="color:var(--muted);font-size:0.8rem">—</span>
                        @endif
                    </td>
                    <td>
                        @if($p->status === 'dikembalikan')
                            <span class="badge badge-green">Dikembalikan</span>
                        @elseif($terlambat)
                            <span class="badge badge-red">Terlambat</span>
                        @else
                            <span class="badge badge-amber">Dipinjam</span>
                        @endif
                    </td>
                    <td>
                        <div style="display:flex;gap:4px;flex-wrap:wrap">
                            @if($p->status === 'dipinjam')
                                @if($terlambat && !$lunas)
                                    <a href="{{ route('pembayaran.create', $p->id) }}"
                                       class="btn btn-sm"
                                       style="background:#fff0f0;color:var(--accent);border:1px solid #ffd0cc;font-size:0.72rem">
                                        💰 Bayar Denda
                                    </a>
                                @else
                                    <form method="POST" action="{{ route('pembayaran.kembalikan', $p->id) }}"
                                          data-confirm="Konfirmasi pengembalian buku <strong>{{ $p->buku->judul }}</strong> oleh <strong>{{ $p->siswa->nama }}</strong>?"
                                          data-confirm-title="Kembalikan buku"
                                          data-confirm-btn="Ya, kembalikan"
                                          data-confirm-class="btn-green">
                                        @csrf
                                        <button class="btn btn-green btn-sm" type="submit">✓ Kembalikan</button>
                                    </form>
                                @endif

                                @if($isAdmin)
                                    <form method="POST" action="{{ route('peminjaman.clearStatus', $p->id) }}"
                                          data-confirm="Tandai peminjaman ini selesai secara manual.<br><br>Gunakan jika siswa sudah bayar/kembalikan langsung di perpus tanpa sistem."
                                          data-confirm-title="Clear status?"
                                          data-confirm-btn="Ya, clear"
                                          data-confirm-class="btn-purple">
                                        @csrf
                                        <button class="btn btn-purple btn-sm" type="submit"
                                                title="Clear manual — bayar langsung di perpus">
                                            🔑 Clear
                                        </button>
                                    </form>
                                @endif
                            @endif

                            <a href="{{ route('peminjaman.edit', $p->id) }}"
                               class="btn btn-edit btn-sm">Edit</a>

                            <form method="POST" action="{{ route('peminjaman.destroy', $p->id) }}"
                                  data-confirm="Data peminjaman <strong>{{ $p->siswa->nama }}</strong> – <strong>{{ $p->buku->judul }}</strong> akan dihapus permanen."
                                  data-confirm-title="Hapus peminjaman?"
                                  data-confirm-btn="Ya, hapus">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm" type="submit">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8">
                        <div class="empty-state">
                            <div class="empty-icon">📋</div>
                            <div class="empty-title">Belum ada data peminjaman</div>
                            <div class="empty-sub">Tambahkan peminjaman pertama</div>
                            <a href="{{ route('peminjaman.create') }}" class="btn btn-primary">+ Tambah</a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div id="emptySearch" style="display:none">
            <div class="empty-state">
                <div class="empty-icon">🔍</div>
                <div class="empty-title">Tidak ada hasil</div>
                <div class="empty-sub">Coba ubah kata kunci atau filter</div>
                <button class="btn btn-ghost" onclick="clearFilters()">Reset Filter</button>
            </div>
        </div>
    </div>

    <div class="pagination-bar" id="paginationBar">
        <span id="paginationInfo" style="font-size:0.8rem;color:var(--muted)"></span>
        <div class="pagination-links" id="paginationLinks"></div>
    </div>
</div>

@if(auth()->user()->isAdmin())
<div style="margin-top:10px;font-size:0.75rem;color:var(--muted)">
    🔑 <strong>Clear</strong> — gunakan jika siswa sudah bayar/kembalikan langsung di perpus tanpa melalui sistem digital.
</div>
@endif

<script>
const PER_PAGE = 10;
let currentPage = 1;
let visibleRows = [];

function filterTable() {
    const q      = document.getElementById('searchInput').value.toLowerCase().trim();
    const status = document.getElementById('filterStatus').value;
    const denda  = document.getElementById('filterDenda').value;
    const rows   = Array.from(document.querySelectorAll('#pinjamBody tr[data-siswa]'));

    visibleRows = rows.filter(row => {
        const matchQ = !q || row.dataset.siswa.includes(q) || row.dataset.buku.includes(q);
        const matchS = !status || row.dataset.status === status;
        const matchD = !denda || row.dataset.denda === denda;
        return matchQ && matchS && matchD;
    });

    document.getElementById('filterCount').textContent = visibleRows.length + ' data';
    currentPage = 1;
    renderPage();
}

function renderPage() {
    const rows = Array.from(document.querySelectorAll('#pinjamBody tr[data-siswa]'));
    rows.forEach(r => r.style.display = 'none');

    const emptySearch = document.getElementById('emptySearch');
    if (visibleRows.length === 0) {
        emptySearch.style.display = 'block';
        document.getElementById('paginationBar').style.display = 'none';
        return;
    }
    emptySearch.style.display = 'none';
    document.getElementById('paginationBar').style.display = 'flex';

    const start = (currentPage - 1) * PER_PAGE;
    const end   = start + PER_PAGE;
    visibleRows.slice(start, end).forEach((row, i) => {
        row.style.display = '';
        row.style.animationDelay = (i * 0.03) + 's';
        row.querySelector('.row-num').textContent = start + i + 1;
    });

    renderPagination();
}

function renderPagination() {
    const total = visibleRows.length;
    const pages = Math.ceil(total / PER_PAGE);
    const start = (currentPage - 1) * PER_PAGE + 1;
    const end   = Math.min(currentPage * PER_PAGE, total);

    document.getElementById('paginationInfo').textContent =
        `Menampilkan ${start}–${end} dari ${total} data`;

    const links = document.getElementById('paginationLinks');
    links.innerHTML = '';

    const mkBtn = (label, page, active = false, disabled = false) => {
        const a = document.createElement('a');
        a.className = 'page-btn' + (active ? ' active' : '') + (disabled ? ' disabled' : '');
        a.textContent = label;
        if (!disabled && !active) a.addEventListener('click', () => { currentPage = page; renderPage(); });
        links.appendChild(a);
    };

    mkBtn('←', currentPage - 1, false, currentPage === 1);
    for (let p = 1; p <= pages; p++) mkBtn(p, p, p === currentPage);
    mkBtn('→', currentPage + 1, false, currentPage === pages);
}

function clearFilters() {
    document.getElementById('searchInput').value = '';
    document.getElementById('filterStatus').value = '';
    document.getElementById('filterDenda').value = '';
    filterTable();
}

document.addEventListener('DOMContentLoaded', () => {
    visibleRows = Array.from(document.querySelectorAll('#pinjamBody tr[data-siswa]'));
    renderPage();
});
</script>
@endsection