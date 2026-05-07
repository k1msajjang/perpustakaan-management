@extends('layout.master')
@section('title', 'Buku')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="card-title">Daftar Buku</div>
        <a href="{{ route('buku.create') }}" class="btn btn-primary">+ Tambah Buku</a>
    </div>

    {{-- Filter bar --}}
    <div class="filter-bar">
        <div class="search-wrap">
            <svg width="14" height="14" viewBox="0 0 16 16" fill="none">
                <circle cx="6.5" cy="6.5" r="5" stroke="currentColor" stroke-width="1.5"/>
                <path d="M10.5 10.5L14 14" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
            </svg>
            <input type="text" id="searchInput" class="search-input"
                   placeholder="Cari judul atau penulis..."
                   oninput="filterTable()">
        </div>
        <select id="filterKategori" class="filter-select" onchange="filterTable()">
            <option value="">Semua Kategori</option>
            @foreach($kategoris as $k)
                <option value="{{ strtolower($k->nama_kategori) }}">{{ $k->nama_kategori }}</option>
            @endforeach
        </select>
        <select id="filterStok" class="filter-select" onchange="filterTable()">
            <option value="">Semua Stok</option>
            <option value="tersedia">Tersedia</option>
            <option value="habis">Habis</option>
        </select>
        <span id="filterCount" class="filter-count">{{ $buku->count() }} buku</span>
    </div>

    <div class="card-body">
        <table id="bukuTable">
            <thead>
                <tr>
                    <th style="width:40px">#</th>
                    <th onclick="sortTable(1)" class="sorted">Judul <span class="sort-icon">↕</span></th>
                    <th onclick="sortTable(2)">Penulis <span class="sort-icon">↕</span></th>
                    <th onclick="sortTable(3)">Tahun <span class="sort-icon">↕</span></th>
                    <th>Kategori</th>
                    <th onclick="sortTable(5)">Stok <span class="sort-icon">↕</span></th>
                    <th style="width:130px">Aksi</th>
                </tr>
            </thead>
            <tbody id="bukuBody">
                @forelse($buku as $i => $b)
                <tr data-judul="{{ strtolower($b->judul) }}"
                    data-penulis="{{ strtolower($b->penulis) }}"
                    data-kategori="{{ strtolower($b->kategori->nama_kategori ?? '') }}"
                    data-stok="{{ $b->stok > 0 ? 'tersedia' : 'habis' }}">
                    <td class="row-num" style="color:var(--muted);font-size:0.78rem">{{ $i + 1 }}</td>
                    <td>
                        <strong>{{ $b->judul }}</strong><br>
                        <span style="font-size:0.74rem;color:var(--muted)">{{ $b->tahun_terbit }}</span>
                    </td>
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
                    <td>
                        <div style="display:flex;gap:5px">
                            <a href="{{ route('buku.edit', $b->id) }}" class="btn btn-edit btn-sm">Edit</a>
                            <form method="POST" action="{{ route('buku.destroy', $b->id) }}"
                                  data-confirm="Buku <strong>{{ $b->judul }}</strong> akan dihapus permanen."
                                  data-confirm-title="Hapus buku?"
                                  data-confirm-btn="Ya, hapus">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm" type="submit">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr id="emptyRow">
                    <td colspan="7">
                        <div class="empty-state">
                            <div class="empty-icon">📚</div>
                            <div class="empty-title">Belum ada buku</div>
                            <div class="empty-sub">Tambahkan buku pertama ke koleksi perpustakaan</div>
                            <a href="{{ route('buku.create') }}" class="btn btn-primary">+ Tambah Buku</a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        {{-- Empty search state --}}
        <div id="emptySearch" style="display:none">
            <div class="empty-state">
                <div class="empty-icon">🔍</div>
                <div class="empty-title">Tidak ada hasil</div>
                <div class="empty-sub">Coba kata kunci atau filter yang berbeda</div>
                <button class="btn btn-ghost" onclick="clearFilters()">Reset Filter</button>
            </div>
        </div>
    </div>

    {{-- Pagination --}}
    <div class="pagination-bar" id="paginationBar">
        <span id="paginationInfo" style="font-size:0.8rem;color:var(--muted)"></span>
        <div class="pagination-links" id="paginationLinks"></div>
    </div>
</div>

<script>
const PER_PAGE = 10;
let currentPage = 1;
let visibleRows = [];
let sortCol = -1;
let sortAsc = true;

function filterTable() {
    const q    = document.getElementById('searchInput').value.toLowerCase().trim();
    const kat  = document.getElementById('filterKategori').value;
    const stok = document.getElementById('filterStok').value;

    const rows = Array.from(document.querySelectorAll('#bukuBody tr[data-judul]'));

    visibleRows = rows.filter(row => {
        const matchQ   = !q || row.dataset.judul.includes(q) || row.dataset.penulis.includes(q);
        const matchKat = !kat || row.dataset.kategori === kat;
        const matchStok = !stok || row.dataset.stok === stok;
        return matchQ && matchKat && matchStok;
    });

    document.getElementById('filterCount').textContent = visibleRows.length + ' buku';

    currentPage = 1;
    renderPage();
}

function renderPage() {
    const rows = Array.from(document.querySelectorAll('#bukuBody tr[data-judul]'));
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
    const pageRows = visibleRows.slice(start, end);

    pageRows.forEach((row, i) => {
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
        `Menampilkan ${start}–${end} dari ${total} buku`;

    const links = document.getElementById('paginationLinks');
    links.innerHTML = '';

    const mkBtn = (label, page, active = false, disabled = false) => {
        const a = document.createElement('a');
        a.className = 'page-btn' + (active ? ' active' : '') + (disabled ? ' disabled' : '');
        a.textContent = label;
        if (!disabled && !active) a.addEventListener('click', () => goPage(page));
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

function goPage(p) {
    currentPage = p;
    renderPage();
    document.querySelector('.card').scrollIntoView({ behavior: 'smooth', block: 'start' });
}

function clearFilters() {
    document.getElementById('searchInput').value = '';
    document.getElementById('filterKategori').value = '';
    document.getElementById('filterStok').value = '';
    filterTable();
}

function sortTable(col) {
    if (sortCol === col) sortAsc = !sortAsc;
    else { sortCol = col; sortAsc = true; }

    document.querySelectorAll('th').forEach(th => th.classList.remove('sorted'));
    document.querySelectorAll('th')[col].classList.add('sorted');

    visibleRows.sort((a, b) => {
        const va = a.cells[col]?.textContent.trim().toLowerCase() || '';
        const vb = b.cells[col]?.textContent.trim().toLowerCase() || '';
        const na = parseFloat(va), nb = parseFloat(vb);
        if (!isNaN(na) && !isNaN(nb)) return sortAsc ? na - nb : nb - na;
        return sortAsc ? va.localeCompare(vb) : vb.localeCompare(va);
    });

    currentPage = 1;
    renderPage();
}

// Init
document.addEventListener('DOMContentLoaded', () => {
    visibleRows = Array.from(document.querySelectorAll('#bukuBody tr[data-judul]'));
    renderPage();
});
</script>
@endsection