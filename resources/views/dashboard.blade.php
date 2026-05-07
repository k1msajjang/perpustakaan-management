@extends('layout.master')
@section('title', 'Dashboard')

@section('content')

<style>
/* ── DASHBOARD SPECIFIC STYLES ───────────────────────────── */

/* Counter animation */
.stat-value[data-count] { transition: none; }

/* ── HERO / PRINCIPAL CARD ───────────────────────────────── */
.principal-card {
    background: var(--ink);
    border-radius: 16px;
    padding: 0;
    margin-bottom: 28px;
    overflow: hidden;
    position: relative;
    display: grid;
    grid-template-columns: 1fr 320px;
    min-height: 220px;
    animation: fadeInUp 0.5s var(--ease) 0.05s both;
}

/* Decorative background pattern */
.principal-card::before {
    content: '';
    position: absolute;
    inset: 0;
    background:
        radial-gradient(ellipse 60% 80% at 80% 50%, rgba(192,57,43,0.18) 0%, transparent 70%),
        radial-gradient(ellipse 40% 60% at 10% 80%, rgba(255,255,255,0.04) 0%, transparent 60%);
    pointer-events: none;
}

/* Subtle grid lines */
.principal-card::after {
    content: '';
    position: absolute;
    inset: 0;
    background-image:
        linear-gradient(rgba(255,255,255,0.03) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255,255,255,0.03) 1px, transparent 1px);
    background-size: 40px 40px;
    pointer-events: none;
}

.principal-text {
    padding: 36px 40px;
    position: relative;
    z-index: 1;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.principal-eyebrow {
    font-size: 0.65rem;
    text-transform: uppercase;
    letter-spacing: 0.18em;
    color: var(--accent);
    margin-bottom: 10px;
    font-weight: 600;
}

.principal-greeting {
    font-family: 'Playfair Display', serif;
    font-size: 1.8rem;
    color: #fff;
    line-height: 1.2;
    margin-bottom: 12px;
    letter-spacing: -0.02em;
}

.principal-quote {
    font-size: 0.88rem;
    color: rgba(255,255,255,0.55);
    line-height: 1.7;
    max-width: 480px;
    font-style: italic;
    border-left: 2px solid var(--accent);
    padding-left: 14px;
    margin-bottom: 20px;
}

.principal-name-block {
    display: flex;
    flex-direction: column;
    gap: 2px;
}
.principal-fullname {
    font-size: 0.9rem;
    font-weight: 600;
    color: #fff;
}
.principal-title {
    font-size: 0.75rem;
    color: rgba(255,255,255,0.4);
}

/* Photo side */
.principal-photo-side {
    position: relative;
    z-index: 1;
    display: flex;
    align-items: flex-end;
    justify-content: center;
    padding: 0 32px 0 0;
    overflow: hidden;
}

.principal-photo-frame {
    width: 180px;
    height: 210px;
    position: relative;
    flex-shrink: 0;
    margin-bottom: 0;
    align-self: flex-end;
}

.principal-photo-frame img,
.principal-photo-placeholder {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: top center;
    border-radius: 12px 12px 0 0;
    display: block;
}

.principal-photo-placeholder {
    background: linear-gradient(160deg, #2a2a2a 0%, #1a1a1a 100%);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 10px;
    border-radius: 12px 12px 0 0;
}

.principal-photo-placeholder .ph-icon {
    width: 64px;
    height: 64px;
    border-radius: 50%;
    background: rgba(255,255,255,0.07);
    border: 2px dashed rgba(255,255,255,0.15);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.6rem;
}

.principal-photo-placeholder .ph-text {
    font-size: 0.7rem;
    color: rgba(255,255,255,0.25);
    text-align: center;
    line-height: 1.4;
}

/* Decorative accent line on photo */
.principal-photo-frame::before {
    content: '';
    position: absolute;
    bottom: 0;
    left: -12px;
    right: -12px;
    height: 3px;
    background: var(--accent);
    z-index: 2;
}

/* ── STATS ROW ───────────────────────────────────────────── */
.dash-stats {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 14px;
    margin-bottom: 28px;
}

.dash-stat {
    background: #fff;
    border: 1px solid var(--border);
    border-radius: 12px;
    padding: 20px 22px;
    position: relative;
    overflow: hidden;
    animation: fadeInUp 0.5s var(--ease) both;
    cursor: default;
    transition: transform 0.2s var(--ease), box-shadow 0.2s var(--ease);
}
.dash-stat:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 28px rgba(0,0,0,0.07);
}

.dash-stat::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 3px;
    transform: scaleX(0);
    transform-origin: left;
    transition: transform 0.4s var(--ease);
}
.dash-stat:hover::before { transform: scaleX(1); }

.dash-stat.s-blue::before  { background: #3b5bdb; }
.dash-stat.s-green::before { background: #2f9e44; }
.dash-stat.s-amber::before { background: #e67700; }
.dash-stat.s-red::before   { background: var(--accent); }

/* Decorative circle bg */
.dash-stat .stat-bg-icon {
    position: absolute;
    right: -8px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 4rem;
    opacity: 0.06;
    line-height: 1;
    pointer-events: none;
    user-select: none;
}

.dash-stat .ds-label {
    font-size: 0.67rem;
    text-transform: uppercase;
    letter-spacing: 0.11em;
    color: var(--muted);
    margin-bottom: 8px;
    font-weight: 600;
}

.dash-stat .ds-value {
    font-family: 'Playfair Display', serif;
    font-size: 2.4rem;
    line-height: 1;
    color: var(--ink);
    margin-bottom: 6px;
}

.dash-stat .ds-sub {
    font-size: 0.72rem;
    color: var(--muted);
}

/* ── BOTTOM GRID ─────────────────────────────────────────── */
.dash-bottom {
    display: grid;
    grid-template-columns: 1fr 340px;
    gap: 20px;
    align-items: start;
}

/* ── RECENT ACTIVITY ─────────────────────────────────────── */
.activity-card {
    background: #fff;
    border: 1px solid var(--border);
    border-radius: 12px;
    overflow: hidden;
    animation: fadeInUp 0.5s var(--ease) 0.2s both;
}

.activity-header {
    padding: 18px 22px;
    border-bottom: 1px solid var(--border);
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.activity-list {
    padding: 8px 0;
}

.activity-item {
    display: flex;
    align-items: flex-start;
    gap: 14px;
    padding: 12px 22px;
    border-bottom: 1px solid var(--border);
    transition: background 0.12s;
    animation: rowFadeIn 0.3s var(--ease) both;
}
.activity-item:last-child { border-bottom: none; }
.activity-item:hover { background: var(--paper); }

.activity-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    margin-top: 5px;
    flex-shrink: 0;
}
.dot-amber  { background: #e67700; }
.dot-red    { background: var(--accent); }
.dot-green  { background: #2f9e44; }
.dot-blue   { background: #3b5bdb; }
.dot-gray   { background: #aaa; }

.activity-content { flex: 1; min-width: 0; }
.activity-title {
    font-size: 0.84rem;
    font-weight: 500;
    color: var(--ink);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.activity-sub {
    font-size: 0.74rem;
    color: var(--muted);
    margin-top: 2px;
}
.activity-time {
    font-size: 0.7rem;
    color: var(--muted);
    white-space: nowrap;
    flex-shrink: 0;
    margin-top: 3px;
}

.activity-empty {
    padding: 36px 22px;
    text-align: center;
    color: var(--muted);
    font-size: 0.84rem;
}

/* ── QUICK INFO CARD ─────────────────────────────────────── */
.info-card {
    background: #fff;
    border: 1px solid var(--border);
    border-radius: 12px;
    overflow: hidden;
    animation: fadeInUp 0.5s var(--ease) 0.25s both;
}

.info-header {
    padding: 18px 22px;
    border-bottom: 1px solid var(--border);
}

.info-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 13px 22px;
    border-bottom: 1px solid var(--border);
    font-size: 0.84rem;
    transition: background 0.12s;
}
.info-row:last-child { border-bottom: none; }
.info-row:hover { background: var(--paper); }

.info-row-label { color: var(--muted); }
.info-row-value { font-weight: 600; color: var(--ink); }

/* denda highlight */
.info-row.warn .info-row-value { color: var(--accent); }

/* ── STAGGER delays ──────────────────────────────────────── */
.dash-stat:nth-child(1) { animation-delay: 0.08s; }
.dash-stat:nth-child(2) { animation-delay: 0.13s; }
.dash-stat:nth-child(3) { animation-delay: 0.18s; }
.dash-stat:nth-child(4) { animation-delay: 0.23s; }

.activity-item:nth-child(1) { animation-delay: 0.05s; }
.activity-item:nth-child(2) { animation-delay: 0.08s; }
.activity-item:nth-child(3) { animation-delay: 0.11s; }
.activity-item:nth-child(4) { animation-delay: 0.14s; }
.activity-item:nth-child(5) { animation-delay: 0.17s; }
</style>

{{-- ── PRINCIPAL HERO ──────────────────────────────────────── --}}
<div class="principal-card">
    <div class="principal-text">
        <div class="principal-eyebrow">Sambutan Kepala Sekolah</div>
        <div class="principal-greeting">Selamat Datang di<br>Perpustakaan Kami</div>
        <div class="principal-quote">
            "Buku adalah jendela dunia. Melalui membaca, kita membuka cakrawala ilmu
            yang tak terbatas dan mempersiapkan generasi yang cerdas dan berkarakter."
        </div>
        <div class="principal-name-block">
            <div class="principal-fullname">Drs. Rusdi Ironis , M.Pd.</div>
            <div class="principal-title">Kepala Sekolah — STM Kapal Karam</div>
        </div>
    </div>
    <div class="principal-photo-side">
        <div class="principal-photo-frame">
            {{-- Ganti src dengan path foto asli, misal: asset('images/kepsek.jpg') --}}
            <img src="{{ asset('hitam.jpg') }}" alt="Foto Kepala Sekolah" class="principal-photo">
        </div>
    </div>
</div>

{{-- ── STATS ────────────────────────────────────────────────── --}}
<div class="dash-stats">
    <div class="dash-stat s-blue">
        <div class="stat-bg-icon">📚</div>
        <div class="ds-label">Total Buku</div>
        <div class="ds-value" data-count="{{ $totalBuku }}">0</div>
        <div class="ds-sub">koleksi perpustakaan</div>
    </div>
    <div class="dash-stat s-green">
        <div class="stat-bg-icon">🎓</div>
        <div class="ds-label">Total Siswa</div>
        <div class="ds-value" data-count="{{ $totalSiswa }}">0</div>
        <div class="ds-sub">terdaftar aktif</div>
    </div>
    <div class="dash-stat s-amber">
        <div class="stat-bg-icon">🏷</div>
        <div class="ds-label">Total Kategori</div>
        <div class="ds-value" data-count="{{ $totalKategori }}">0</div>
        <div class="ds-sub">kategori buku</div>
    </div>
    <div class="dash-stat s-red">
        <div class="stat-bg-icon">📋</div>
        <div class="ds-label">Sedang Dipinjam</div>
        <div class="ds-value" data-count="{{ $totalDipinjam }}">0</div>
        <div class="ds-sub">buku aktif dipinjam</div>
    </div>
</div>

{{-- ── BOTTOM GRID ──────────────────────────────────────────── --}}
<div class="dash-bottom">

    {{-- Recent Activity --}}
    <div class="activity-card">
        <div class="activity-header">
            <div class="card-title">Aktivitas Terbaru</div>
            <a href="{{ route('peminjaman.index') }}"
               style="font-size:0.78rem;color:var(--muted);text-decoration:none;transition:color 0.15s"
               onmouseover="this.style.color='var(--ink)'"
               onmouseout="this.style.color='var(--muted)'">
                Lihat semua →
            </a>
        </div>
        <div class="activity-list">
            @forelse($recentActivity as $act)
            <div class="activity-item">
                <div class="activity-dot {{ $act['dot'] }}"></div>
                <div class="activity-content">
                    <div class="activity-title">{{ $act['title'] }}</div>
                    <div class="activity-sub">{{ $act['sub'] }}</div>
                </div>
                <div class="activity-time">{{ $act['time'] }}</div>
            </div>
            @empty
            <div class="activity-empty">
                Belum ada aktivitas peminjaman.
            </div>
            @endforelse
        </div>
    </div>

    {{-- Quick Info --}}
    <div class="info-card">
        <div class="info-header">
            <div class="card-title" style="font-size:0.95rem">Info Cepat</div>
        </div>

        @php
            $dendaOutstanding = \App\Services\DendaService::totalOutstanding();
            $dendaTerkumpul   = \App\Services\DendaService::totalTerkumpul();
            $terlambat        = \App\Models\Peminjaman::where('status','dipinjam')
                ->where('denda','>',0)
                ->whereDoesntHave('pembayaran', fn($q)=>$q->where('status','lunas'))
                ->count();
            $tersedia         = \App\Models\Buku::where('stok','>',0)->count();
        @endphp

        <div class="info-row">
            <span class="info-row-label">📅 Hari ini</span>
            <span class="info-row-value">{{ \Carbon\Carbon::now('Asia/Makassar')->translatedFormat('d F Y') }}</span>
        </div>
        <div class="info-row">
            <span class="info-row-label">📚 Buku Tersedia</span>
            <span class="info-row-value">{{ $tersedia }} judul</span>
        </div>
        <div class="info-row {{ $terlambat > 0 ? 'warn' : '' }}">
            <span class="info-row-label">⚠️ Terlambat</span>
            <span class="info-row-value">
                {{ $terlambat > 0 ? $terlambat . ' siswa' : 'Tidak ada' }}
            </span>
        </div>
        <div class="info-row {{ $dendaOutstanding > 0 ? 'warn' : '' }}">
            <span class="info-row-label">💰 Denda Outstanding</span>
            <span class="info-row-value">
                {{ \App\Services\DendaService::formatRupiah($dendaOutstanding) }}
            </span>
        </div>
        <div class="info-row">
            <span class="info-row-label">✅ Denda Terkumpul</span>
            <span class="info-row-value" style="color:#2f9e44">
                {{ \App\Services\DendaService::formatRupiah($dendaTerkumpul) }}
            </span>
        </div>
        <div class="info-row">
            <span class="info-row-label">🔖 Tarif Denda</span>
            <span class="info-row-value">Rp 3.000 / hari</span>
        </div>
    </div>

</div>

<script>
// ── ANIMATED COUNTER ──────────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
    const counters = document.querySelectorAll('.ds-value[data-count]');

    const animateCount = (el) => {
        const target = parseInt(el.dataset.count, 10);
        if (target === 0) { el.textContent = '0'; return; }

        const duration = 900;
        const start    = performance.now();

        const step = (now) => {
            const elapsed  = now - start;
            const progress = Math.min(elapsed / duration, 1);
            // Ease-out cubic
            const eased    = 1 - Math.pow(1 - progress, 3);
            el.textContent = Math.round(eased * target);
            if (progress < 1) requestAnimationFrame(step);
        };

        requestAnimationFrame(step);
    };

    // Gunakan IntersectionObserver agar counter jalan saat elemen terlihat
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                animateCount(entry.target);
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.3 });

    counters.forEach(el => observer.observe(el));
});
</script>

@endsection