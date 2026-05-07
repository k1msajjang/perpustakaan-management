@extends('layout.master')
@section('title', 'Siswa')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="card-title">Daftar Siswa</div>
        <a href="{{ route('siswa.create') }}" class="btn btn-primary">+ Tambah Siswa</a>
    </div>

    <div class="filter-bar">
        <div class="search-wrap">
            <svg width="14" height="14" viewBox="0 0 16 16" fill="none">
                <circle cx="6.5" cy="6.5" r="5" stroke="currentColor" stroke-width="1.5"/>
                <path d="M10.5 10.5L14 14" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
            </svg>
            <input type="text" id="searchInput" class="search-input"
                   placeholder="Cari nama atau NIS..."
                   oninput="filterTable()">
        </div>
        <select id="filterKelas" class="filter-select" onchange="filterTable()">
            <option value="">Semua Kelas</option>
            @foreach($kelasList as $k)
                <option value="{{ strtolower($k) }}">{{ $k }}</option>
            @endforeach
        </select>
        <select id="filterJurusan" class="filter-select" onchange="filterTable()">
            <option value="">Semua Jurusan</option>
            @foreach($jurusanList as $j)
                <option value="{{ strtolower($j) }}">{{ $j }}</option>
            @endforeach
        </select>
        <span id="filterCount" class="filter-count">{{ $siswa->count() }} siswa</span>
    </div>

    <table id="siswaTable">
        <thead>
            <tr>
                <th style="width:36px">#</th>
                <th>Nama</th>
                <th>NIS</th>
                <th>Kelas</th>
                <th>Jurusan</th>
                <th style="width:120px">Aksi</th>
            </tr>
        </thead>
        <tbody id="siswaBody">
            @forelse($siswa as $i => $s)
            <tr data-nama="{{ strtolower($s->nama) }}"
                data-nis="{{ $s->nis }}"
                data-kelas="{{ strtolower($s->kelas) }}"
                data-jurusan="{{ strtolower($s->jurusan) }}">
                <td class="row-num" style="color:var(--muted);font-size:0.78rem">{{ $i + 1 }}</td>
                <td>
                    <div style="display:flex;align-items:center;gap:10px">
                        <div style="width:30px;height:30px;background:var(--ink);border-radius:50%;
                                    display:flex;align-items:center;justify-content:center;
                                    color:#fff;font-size:0.72rem;font-weight:600;flex-shrink:0">
                            {{ strtoupper(substr($s->nama, 0, 1)) }}
                        </div>
                        <strong>{{ $s->nama }}</strong>
                    </div>
                </td>
                <td><code style="font-size:0.8rem;background:var(--paper);padding:2px 7px;border-radius:4px">{{ $s->nis }}</code></td>
                <td>{{ $s->kelas }}</td>
                <td><span class="badge badge-blue">{{ $s->jurusan }}</span></td>
                <td>
                    <div style="display:flex;gap:5px">
                        <a href="{{ route('siswa.edit', $s->id) }}" class="btn btn-edit btn-sm">Edit</a>
                        <form method="POST" action="{{ route('siswa.destroy', $s->id) }}"
                              data-confirm="Data siswa <strong>{{ $s->nama }}</strong> (NIS: {{ $s->nis }}) akan dihapus permanen."
                              data-confirm-title="Hapus siswa?"
                              data-confirm-btn="Ya, hapus">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm" type="submit">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6">
                    <div class="empty-state">
                        <div class="empty-icon">🎓</div>
                        <div class="empty-title">Belum ada data siswa</div>
                        <div class="empty-sub">Tambahkan siswa pertama</div>
                        <a href="{{ route('siswa.create') }}" class="btn btn-primary">+ Tambah Siswa</a>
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
            <div class="empty-sub">Coba kata kunci atau filter yang lain</div>
            <button class="btn btn-ghost" onclick="clearFilters()">Reset Filter</button>
        </div>
    </div>

    <div class="pagination-bar" id="paginationBar">
        <span id="paginationInfo" style="font-size:0.8rem;color:var(--muted)"></span>
        <div class="pagination-links" id="paginationLinks"></div>
    </div>
</div>

<script>
const PER_PAGE = 10;
let currentPage = 1, visibleRows = [];

function filterTable() {
    const q  = document.getElementById('searchInput').value.toLowerCase().trim();
    const kl = document.getElementById('filterKelas').value;
    const jr = document.getElementById('filterJurusan').value;
    const rows = Array.from(document.querySelectorAll('#siswaBody tr[data-nama]'));

    visibleRows = rows.filter(r =>
        (!q  || r.dataset.nama.includes(q) || r.dataset.nis.includes(q)) &&
        (!kl || r.dataset.kelas === kl) &&
        (!jr || r.dataset.jurusan === jr)
    );

    document.getElementById('filterCount').textContent = visibleRows.length + ' siswa';
    currentPage = 1;
    renderPage();
}

function renderPage() {
    Array.from(document.querySelectorAll('#siswaBody tr[data-nama]')).forEach(r => r.style.display = 'none');
    const empty = document.getElementById('emptySearch');
    if (visibleRows.length === 0) { empty.style.display = 'block'; document.getElementById('paginationBar').style.display = 'none'; return; }
    empty.style.display = 'none';
    document.getElementById('paginationBar').style.display = 'flex';

    const start = (currentPage - 1) * PER_PAGE;
    visibleRows.slice(start, start + PER_PAGE).forEach((r, i) => {
        r.style.display = '';
        r.style.animationDelay = (i * 0.03) + 's';
        r.querySelector('.row-num').textContent = start + i + 1;
    });

    const total = visibleRows.length, pages = Math.ceil(total / PER_PAGE);
    const end = Math.min(currentPage * PER_PAGE, total);
    document.getElementById('paginationInfo').textContent = `Menampilkan ${start+1}–${end} dari ${total} siswa`;

    const links = document.getElementById('paginationLinks'); links.innerHTML = '';
    const mkBtn = (label, page, active, disabled) => {
        const a = document.createElement('a');
        a.className = 'page-btn' + (active ? ' active' : '') + (disabled ? ' disabled' : '');
        a.textContent = label;
        if (!disabled && !active) a.addEventListener('click', () => { currentPage = page; renderPage(); });
        links.appendChild(a);
    };
    mkBtn('←', currentPage-1, false, currentPage===1);
    for (let p=1; p<=pages; p++) mkBtn(p, p, p===currentPage, false);
    mkBtn('→', currentPage+1, false, currentPage===pages);
}

function clearFilters() {
    document.getElementById('searchInput').value = '';
    document.getElementById('filterKelas').value = '';
    document.getElementById('filterJurusan').value = '';
    filterTable();
}

document.addEventListener('DOMContentLoaded', () => {
    visibleRows = Array.from(document.querySelectorAll('#siswaBody tr[data-nama]'));
    renderPage();
});
</script>
@endsection