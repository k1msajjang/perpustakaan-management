@extends('layout.master')
@section('title', 'Laporan Denda')

@section('content')

{{-- Stats --}}
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:28px">
    <div class="stat-card red">
        <div class="stat-label">Outstanding</div>
        <div class="stat-value" style="font-size:1.4rem">{{ \App\Services\DendaService::formatRupiah($stats['total_outstanding']) }}</div>
        <div style="font-size:0.75rem;color:var(--muted);margin-top:4px">{{ $stats['jumlah_kasus'] }} kasus aktif</div>
    </div>
    <div class="stat-card green">
        <div class="stat-label">Terkumpul</div>
        <div class="stat-value" style="font-size:1.4rem">{{ \App\Services\DendaService::formatRupiah($stats['total_terkumpul']) }}</div>
        <div style="font-size:0.75rem;color:var(--muted);margin-top:4px">{{ $stats['jumlah_lunas'] }} transaksi lunas</div>
    </div>
    <div class="stat-card amber">
        <div class="stat-label">Tarif Denda</div>
        <div class="stat-value" style="font-size:1.4rem">Rp 3.000</div>
        <div style="font-size:0.75rem;color:var(--muted);margin-top:4px">per hari keterlambatan</div>
    </div>
    <div class="stat-card blue">
        <div class="stat-label">Batas Pinjam</div>
        <div class="stat-value" style="font-size:1.4rem">7 Hari</div>
        <div style="font-size:0.75rem;color:var(--muted);margin-top:4px">denda mulai H+1</div>
    </div>
</div>

{{-- Outstanding --}}
<div class="card" style="margin-bottom:24px">
    <div class="card-header">
        <div class="card-title">Denda Belum Lunas</div>
        <span class="badge badge-red">{{ $outstanding->count() }} kasus</span>
    </div>

    {{-- Filter bar --}}
    <div class="filter-bar">
        <div class="search-wrap">
            <svg width="14" height="14" viewBox="0 0 16 16" fill="none">
                <circle cx="6.5" cy="6.5" r="5" stroke="currentColor" stroke-width="1.5"/>
                <path d="M10.5 10.5L14 14" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
            </svg>
            <input type="text" id="searchDenda" class="search-input"
                   placeholder="Cari nama siswa atau judul buku..."
                   oninput="filterDenda()">
        </div>
        <select id="filterHari" class="filter-select" onchange="filterDenda()">
            <option value="">Semua Keterlambatan</option>
            <option value="ringan">1–3 hari</option>
            <option value="sedang">4–10 hari</option>
            <option value="berat">Lebih dari 10 hari</option>
        </select>
        <span id="dendaCount" class="filter-count">{{ $outstanding->count() }} kasus</span>
    </div>

    <div class="card-body">
        <table id="dendaTable">
            <thead>
                <tr>
                    <th style="width:36px">#</th>
                    <th>Siswa</th>
                    <th>Buku</th>
                    <th>Batas Kembali</th>
                    <th>Hari Terlambat</th>
                    <th>Denda Ini</th>
                    <th>Total Denda Siswa</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody id="dendaBody">
                @forelse($outstanding as $i => $p)
                @php
                    $hari       = \App\Services\DendaService::hariTerlambat($p);
                    $totalSiswa = $totalPerSiswa[$p->siswa_id] ?? $p->denda;
                    $hariKey    = $hari <= 3 ? 'ringan' : ($hari <= 10 ? 'sedang' : 'berat');
                @endphp
                <tr data-siswa="{{ strtolower($p->siswa->nama ?? '') }}"
                    data-buku="{{ strtolower($p->buku->judul ?? '') }}"
                    data-hari="{{ $hariKey }}">
                    <td class="row-num" style="color:var(--muted);font-size:0.78rem">{{ $i + 1 }}</td>
                    <td>
                        <strong>{{ $p->siswa->nama ?? '-' }}</strong><br>
                        <span style="font-size:0.75rem;color:var(--muted)">{{ $p->siswa->nis ?? '' }}</span>
                    </td>
                    <td>{{ $p->buku->judul ?? '-' }}</td>
                    <td style="color:var(--accent);font-weight:600">
                        {{ \Carbon\Carbon::parse($p->batas_kembali)->format('d M Y') }}
                    </td>
                    <td>
                        <span class="badge {{ $hari <= 3 ? 'badge-amber' : ($hari <= 10 ? 'badge-red' : 'badge-red') }}">
                            {{ $hari }} hari
                        </span>
                    </td>
                    <td>
                        <strong style="color:var(--accent)">
                            {{ \App\Services\DendaService::formatRupiah($p->denda) }}
                        </strong>
                    </td>
                    <td>
                        @if($totalSiswa > $p->denda)
                            {{-- Siswa punya lebih dari 1 peminjaman bermasalah --}}
                            <strong style="color:#6741d9">
                                {{ \App\Services\DendaService::formatRupiah($totalSiswa) }}
                            </strong>
                            <br>
                            <span style="font-size:0.7rem;color:var(--muted)">dari beberapa buku</span>
                        @else
                            <span style="color:var(--muted);font-size:0.82rem">
                                {{ \App\Services\DendaService::formatRupiah($totalSiswa) }}
                            </span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('pembayaran.create', $p->id) }}"
                           class="btn btn-sm" style="background:#fff0f0;color:var(--accent);border:1px solid #ffd0cc">
                            💰 Proses Bayar
                        </a>
                    </td>
                </tr>
                @empty
                <tr id="emptyDenda">
                    <td colspan="8" style="text-align:center;color:var(--muted);padding:32px">
                        ✓ Tidak ada denda outstanding.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div id="emptySearchDenda" style="display:none">
            <div class="empty-state">
                <div class="empty-icon">🔍</div>
                <div class="empty-title">Tidak ada hasil</div>
                <div class="empty-sub">Coba kata kunci atau filter yang berbeda</div>
                <button class="btn btn-ghost" onclick="resetFilterDenda()">Reset Filter</button>
            </div>
        </div>
    </div>

    <div class="pagination-bar" id="dendaPaginationBar">
        <span id="dendaPaginationInfo" style="font-size:0.8rem;color:var(--muted)"></span>
        <div class="pagination-links" id="dendaPaginationLinks"></div>
    </div>
</div>

{{-- Riwayat Lunas --}}
<div class="card">
    <div class="card-header">
        <div class="card-title">Riwayat Pembayaran Lunas</div>
        <span class="badge badge-green">{{ $lunas->count() }} transaksi</span>
    </div>

    {{-- Search riwayat lunas --}}
    <div class="filter-bar">
        <div class="search-wrap">
            <svg width="14" height="14" viewBox="0 0 16 16" fill="none">
                <circle cx="6.5" cy="6.5" r="5" stroke="currentColor" stroke-width="1.5"/>
                <path d="M10.5 10.5L14 14" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
            </svg>
            <input type="text" id="searchLunas" class="search-input"
                   placeholder="Cari nama siswa atau judul buku..."
                   oninput="filterLunas()">
        </div>
        <span id="lunasCount" class="filter-count">{{ $lunas->count() }} transaksi</span>
    </div>

    <div class="card-body">
        <table id="lunasTable">
            <thead>
                <tr>
                    <th style="width:36px">#</th>
                    <th>Siswa</th>
                    <th>Buku</th>
                    <th>Jumlah Dibayar</th>
                    <th>Tanggal Bayar</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody id="lunasBody">
                @forelse($lunas as $i => $p)
                <tr data-siswa="{{ strtolower($p->peminjaman->siswa->nama ?? '') }}"
                    data-buku="{{ strtolower($p->peminjaman->buku->judul ?? '') }}">
                    <td class="row-num" style="color:var(--muted);font-size:0.78rem">{{ $i + 1 }}</td>
                    <td><strong>{{ $p->peminjaman->siswa->nama ?? '-' }}</strong></td>
                    <td>{{ $p->peminjaman->buku->judul ?? '-' }}</td>
                    <td><strong style="color:#1a6b3a">{{ \App\Services\DendaService::formatRupiah($p->jumlah_bayar) }}</strong></td>
                    <td>{{ \Carbon\Carbon::parse($p->tanggal_bayar)->format('d M Y') }}</td>
                    <td style="color:var(--muted);font-size:0.82rem">{{ $p->keterangan ?: '-' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align:center;color:var(--muted);padding:32px">
                        Belum ada riwayat pembayaran.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div id="emptySearchLunas" style="display:none">
            <div class="empty-state">
                <div class="empty-icon">🔍</div>
                <div class="empty-title">Tidak ada hasil</div>
                <div class="empty-sub">Coba kata kunci yang berbeda</div>
                <button class="btn btn-ghost" onclick="resetFilterLunas()">Reset</button>
            </div>
        </div>
    </div>

    <div class="pagination-bar" id="lunasPaginationBar">
        <span id="lunasPaginationInfo" style="font-size:0.8rem;color:var(--muted)"></span>
        <div class="pagination-links" id="lunasPaginationLinks"></div>
    </div>
</div>

<script>
const PER_PAGE = 10;

// ── DENDA OUTSTANDING TABLE ───────────────────────────────────
let dendaRows = [], dendaPage = 1;

function filterDenda() {
    const q    = document.getElementById('searchDenda').value.toLowerCase().trim();
    const hari = document.getElementById('filterHari').value;
    const rows = Array.from(document.querySelectorAll('#dendaBody tr[data-siswa]'));

    dendaRows = rows.filter(r =>
        (!q    || r.dataset.siswa.includes(q) || r.dataset.buku.includes(q)) &&
        (!hari || r.dataset.hari === hari)
    );

    document.getElementById('dendaCount').textContent = dendaRows.length + ' kasus';
    dendaPage = 1;
    renderDenda();
}

function renderDenda() {
    Array.from(document.querySelectorAll('#dendaBody tr[data-siswa]')).forEach(r => r.style.display = 'none');

    const emptyEl = document.getElementById('emptySearchDenda');
    if (dendaRows.length === 0) {
        emptyEl.style.display = 'block';
        document.getElementById('dendaPaginationBar').style.display = 'none';
        return;
    }
    emptyEl.style.display = 'none';
    document.getElementById('dendaPaginationBar').style.display = 'flex';

    const start = (dendaPage - 1) * PER_PAGE;
    dendaRows.slice(start, start + PER_PAGE).forEach((r, i) => {
        r.style.display = '';
        r.style.animationDelay = (i * 0.03) + 's';
        r.querySelector('.row-num').textContent = start + i + 1;
    });

    renderPagination('denda', dendaRows.length, dendaPage,
        p => { dendaPage = p; renderDenda(); },
        'dendaPaginationInfo', 'dendaPaginationLinks', 'kasus');
}

function resetFilterDenda() {
    document.getElementById('searchDenda').value = '';
    document.getElementById('filterHari').value = '';
    filterDenda();
}

// ── LUNAS TABLE ───────────────────────────────────────────────
let lunasRows = [], lunasPage = 1;

function filterLunas() {
    const q    = document.getElementById('searchLunas').value.toLowerCase().trim();
    const rows = Array.from(document.querySelectorAll('#lunasBody tr[data-siswa]'));

    lunasRows = rows.filter(r =>
        !q || r.dataset.siswa.includes(q) || r.dataset.buku.includes(q)
    );

    document.getElementById('lunasCount').textContent = lunasRows.length + ' transaksi';
    lunasPage = 1;
    renderLunas();
}

function renderLunas() {
    Array.from(document.querySelectorAll('#lunasBody tr[data-siswa]')).forEach(r => r.style.display = 'none');

    const emptyEl = document.getElementById('emptySearchLunas');
    if (lunasRows.length === 0) {
        emptyEl.style.display = 'block';
        document.getElementById('lunasPaginationBar').style.display = 'none';
        return;
    }
    emptyEl.style.display = 'none';
    document.getElementById('lunasPaginationBar').style.display = 'flex';

    const start = (lunasPage - 1) * PER_PAGE;
    lunasRows.slice(start, start + PER_PAGE).forEach((r, i) => {
        r.style.display = '';
        r.style.animationDelay = (i * 0.03) + 's';
        r.querySelector('.row-num').textContent = start + i + 1;
    });

    renderPagination('lunas', lunasRows.length, lunasPage,
        p => { lunasPage = p; renderLunas(); },
        'lunasPaginationInfo', 'lunasPaginationLinks', 'transaksi');
}

function resetFilterLunas() {
    document.getElementById('searchLunas').value = '';
    filterLunas();
}

// ── SHARED PAGINATION RENDERER ────────────────────────────────
function renderPagination(id, total, currentPage, onPage, infoId, linksId, unit) {
    const pages = Math.ceil(total / PER_PAGE);
    const start = (currentPage - 1) * PER_PAGE + 1;
    const end   = Math.min(currentPage * PER_PAGE, total);

    document.getElementById(infoId).textContent =
        `Menampilkan ${start}–${end} dari ${total} ${unit}`;

    const links = document.getElementById(linksId);
    links.innerHTML = '';

    const mkBtn = (label, page, active = false, disabled = false) => {
        const a = document.createElement('a');
        a.className = 'page-btn' + (active ? ' active' : '') + (disabled ? ' disabled' : '');
        a.textContent = label;
        if (!disabled && !active) a.addEventListener('click', () => onPage(page));
        links.appendChild(a);
    };

    mkBtn('←', currentPage - 1, false, currentPage === 1);
    for (let p = 1; p <= pages; p++) {
        if (pages > 7 && p > 2 && p < pages - 1 && Math.abs(p - currentPage) > 1) {
            if (p === 3 || p === pages - 2) {
                const span = document.createElement('span');
                span.textContent = '…';
                span.style.cssText = 'padding:0 4px;color:var(--muted);font-size:0.78rem;line-height:30px';
                links.appendChild(span);
            }
            continue;
        }
        mkBtn(p, p, p === currentPage);
    }
    mkBtn('→', currentPage + 1, false, currentPage === pages);
}

// ── INIT ──────────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
    dendaRows = Array.from(document.querySelectorAll('#dendaBody tr[data-siswa]'));
    renderDenda();

    lunasRows = Array.from(document.querySelectorAll('#lunasBody tr[data-siswa]'));
    renderLunas();
});
</script>

@endsection