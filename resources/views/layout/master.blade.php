<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan — @yield('title', 'Dashboard')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,400&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <style>
        :root {
            --ink: #0f0f0f;
            --paper: #f5f0e8;
            --cream: #faf7f2;
            --accent: #c0392b;
            --accent-light: #e74c3c;
            --muted: #6b6560;
            --border: #e0d9ce;
            --sidebar-w: 240px;
            --ease: cubic-bezier(0.16, 1, 0.3, 1);
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--cream);
            color: var(--ink);
            display: flex;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* ── PAGE LOAD ANIMATION (hanya saat pertama buka, pakai sessionStorage) ── */

        #page-loader {
            position: fixed;
            inset: 0;
            background: var(--ink);
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            gap: 16px;
            pointer-events: none;
        }

        /* Loader disembunyikan via JS jika sudah pernah dikunjungi */
        #page-loader.skip {
            display: none !important;
        }

        #page-loader .loader-brand {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            color: #fff;
            opacity: 0;
            transform: translateY(10px);
            animation: loaderFadeUp 0.5s var(--ease) 0.1s forwards;
        }

        #page-loader .loader-bar-wrap {
            width: 120px;
            height: 2px;
            background: rgba(255,255,255,0.15);
            border-radius: 2px;
            overflow: hidden;
            opacity: 0;
            animation: loaderFadeUp 0.4s var(--ease) 0.3s forwards;
        }

        #page-loader .loader-bar {
            height: 100%;
            width: 0%;
            background: #fff;
            border-radius: 2px;
            animation: loaderProgress 0.7s var(--ease) 0.4s forwards;
        }

        #page-loader.done {
            animation: loaderExit 0.5s var(--ease) forwards;
        }

        @keyframes loaderFadeUp {
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes loaderProgress {
            to { width: 100%; }
        }
        @keyframes loaderExit {
            0%   { opacity: 1; transform: translateY(0); }
            100% { opacity: 0; transform: translateY(-12px); pointer-events: none; }
        }

        /* ── SIDEBAR ─────────────────────────────────────────── */

        .sidebar {
            width: var(--sidebar-w);
            background: var(--ink);
            color: #fff;
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0; left: 0; bottom: 0;
            z-index: 100;
            /* Animasi hanya saat first-visit, dikontrol via JS */
        }

        /* Class ini dipasang JS kalau BUKAN first visit → langsung muncul */
        .sidebar.no-anim {
            transform: translateX(0) !important;
            animation: none !important;
        }

        .sidebar.first-visit {
            transform: translateX(-100%);
            animation: slideInSidebar 0.6s var(--ease) 0.9s forwards;
        }

        @keyframes slideInSidebar {
            to { transform: translateX(0); }
        }

        .sidebar-brand {
            padding: 28px 24px 22px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }
        .sidebar-brand .lib-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.25rem;
            color: #fff;
            letter-spacing: -0.02em;
        }
        .sidebar-brand .lib-sub {
            font-size: 0.68rem;
            color: rgba(255,255,255,0.35);
            text-transform: uppercase;
            letter-spacing: 0.14em;
            margin-top: 3px;
        }

        .sidebar-nav {
            padding: 16px 10px;
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 1px;
            overflow-y: auto;
        }

        .nav-section-label {
            font-size: 0.63rem;
            text-transform: uppercase;
            letter-spacing: 0.14em;
            color: rgba(255,255,255,0.28);
            padding: 14px 12px 5px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 12px;
            border-radius: 7px;
            color: rgba(255,255,255,0.6);
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 400;
            transition: background 0.15s, color 0.15s, transform 0.15s;
            position: relative;
        }
        .nav-link:hover {
            background: rgba(255,255,255,0.07);
            color: #fff;
            transform: translateX(2px);
        }
        .nav-link.active {
            background: var(--accent);
            color: #fff;
            font-weight: 500;
        }
        .nav-link .nav-icon {
            width: 16px;
            text-align: center;
            font-size: 13px;
            flex-shrink: 0;
        }
        .nav-badge {
            margin-left: auto;
            background: var(--accent);
            color: #fff;
            font-size: 0.65rem;
            font-weight: 600;
            padding: 2px 6px;
            border-radius: 10px;
            min-width: 18px;
            text-align: center;
        }
        .nav-link.active .nav-badge {
            background: rgba(255,255,255,0.25);
        }

        .sidebar-footer {
            padding: 14px 16px;
            border-top: 1px solid rgba(255,255,255,0.08);
        }
        .logout-btn {
            display: flex;
            align-items: center;
            gap: 8px;
            background: none;
            border: none;
            color: rgba(255,255,255,0.4);
            font-size: 0.8rem;
            cursor: pointer;
            font-family: inherit;
            padding: 7px 10px;
            border-radius: 6px;
            width: 100%;
            text-align: left;
            transition: background 0.15s, color 0.15s;
        }
        .logout-btn:hover {
            background: rgba(255,255,255,0.07);
            color: rgba(255,255,255,0.75);
        }

        /* ── MAIN CONTENT ─────────────────────────────────────── */

        .main-content {
            margin-left: var(--sidebar-w);
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Animasi fade hanya saat first visit */
        .main-content.first-visit {
            opacity: 0;
            animation: fadeInMain 0.5s var(--ease) 1.1s forwards;
        }

        .main-content.no-anim {
            opacity: 1;
            animation: none;
        }

        @keyframes fadeInMain {
            to { opacity: 1; }
        }

        .topbar {
            background: var(--cream);
            border-bottom: 1px solid var(--border);
            padding: 14px 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 50;
            backdrop-filter: blur(8px);
        }

        .page-heading { font-size: 0.9rem; font-weight: 400; color: var(--muted); }
        .page-heading strong { color: var(--ink); font-weight: 500; }

        .user-badge {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.8rem;
            color: var(--muted);
        }
        .user-avatar {
            width: 30px; height: 30px;
            background: var(--accent);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: #fff;
            font-weight: 600;
            font-size: 0.72rem;
            flex-shrink: 0;
        }
        .role-pill {
            background: var(--paper);
            border: 1px solid var(--border);
            color: var(--muted);
            font-size: 0.68rem;
            font-weight: 500;
            padding: 2px 8px;
            border-radius: 20px;
            text-transform: capitalize;
        }

        .page-body {
            padding: 28px 32px;
            flex: 1;
        }

        /* ── CARDS ──────────────────────────────────────────────── */

        .card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 12px;
            overflow: hidden;
            animation: fadeInUp 0.4s var(--ease) both;
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .card-header {
            padding: 18px 22px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }
        .card-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.05rem;
            font-weight: 700;
        }

        /* ── SEARCH & FILTER BAR ──────────────────────────────── */

        .filter-bar {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            padding: 14px 22px;
            border-bottom: 1px solid var(--border);
            background: var(--paper);
        }

        .search-wrap {
            flex: 1;
            min-width: 200px;
            position: relative;
        }
        .search-wrap svg {
            position: absolute;
            left: 11px;
            top: 50%;
            transform: translateY(-50%);
            pointer-events: none;
            color: var(--muted);
        }
        .search-input {
            width: 100%;
            padding: 8px 12px 8px 34px;
            border: 1px solid var(--border);
            border-radius: 7px;
            font-size: 0.84rem;
            font-family: 'DM Sans', sans-serif;
            background: #fff;
            color: var(--ink);
            transition: border-color 0.15s, box-shadow 0.15s;
        }
        .search-input:focus {
            outline: none;
            border-color: var(--ink);
            box-shadow: 0 0 0 3px rgba(15,15,15,0.06);
        }

        .filter-select {
            padding: 8px 12px;
            border: 1px solid var(--border);
            border-radius: 7px;
            font-size: 0.82rem;
            font-family: 'DM Sans', sans-serif;
            background: #fff;
            color: var(--ink);
            cursor: pointer;
            transition: border-color 0.15s;
        }
        .filter-select:focus { outline: none; border-color: var(--ink); }

        .filter-count {
            font-size: 0.75rem;
            color: var(--muted);
            white-space: nowrap;
            padding: 0 4px;
        }

        /* ── TABLE ──────────────────────────────────────────────── */

        table { width: 100%; border-collapse: collapse; }
        thead tr { background: var(--paper); }
        th {
            padding: 10px 18px;
            text-align: left;
            font-size: 0.68rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.09em;
            color: var(--muted);
            border-bottom: 1px solid var(--border);
            white-space: nowrap;
            cursor: pointer;
            user-select: none;
            transition: color 0.15s;
        }
        th:hover { color: var(--ink); }
        th.sorted { color: var(--ink); }
        th .sort-icon { margin-left: 4px; opacity: 0.4; font-size: 0.6rem; }
        th.sorted .sort-icon { opacity: 1; }

        td {
            padding: 13px 18px;
            font-size: 0.855rem;
            border-bottom: 1px solid var(--border);
            vertical-align: middle;
        }
        tr:last-child td { border-bottom: none; }
        tbody tr { transition: background 0.12s; }
        tbody tr:hover td { background: var(--paper); }

        tbody tr {
            animation: rowFadeIn 0.3s var(--ease) both;
        }
        @keyframes rowFadeIn {
            from { opacity: 0; transform: translateX(-6px); }
            to   { opacity: 1; transform: translateX(0); }
        }

        /* ── PAGINATION ───────────────────────────────────────── */

        .pagination-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 22px;
            border-top: 1px solid var(--border);
            background: var(--paper);
            font-size: 0.8rem;
            color: var(--muted);
            gap: 12px;
            flex-wrap: wrap;
        }
        .pagination-links {
            display: flex;
            gap: 4px;
            align-items: center;
        }
        .pagination-links .page-btn {
            width: 30px; height: 30px;
            display: flex; align-items: center; justify-content: center;
            border-radius: 6px;
            border: 1px solid var(--border);
            background: #fff;
            font-size: 0.78rem;
            cursor: pointer;
            text-decoration: none;
            color: var(--ink);
            transition: all 0.15s;
        }
        .pagination-links .page-btn:hover { background: var(--paper); border-color: var(--ink); }
        .pagination-links .page-btn.active { background: var(--ink); color: #fff; border-color: var(--ink); }
        .pagination-links .page-btn.disabled { opacity: 0.35; pointer-events: none; }

        /* ── BUTTONS ──────────────────────────────────────────── */

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 7px 14px;
            border-radius: 7px;
            font-size: 0.8rem;
            font-weight: 500;
            cursor: pointer;
            text-decoration: none;
            border: none;
            transition: all 0.15s;
            font-family: 'DM Sans', sans-serif;
            white-space: nowrap;
        }
        .btn:active { transform: scale(0.97); }
        .btn-primary { background: var(--ink); color: #fff; }
        .btn-primary:hover { background: #2a2a2a; }
        .btn-danger { background: #fff0f0; color: var(--accent); border: 1px solid #ffd0cc; }
        .btn-danger:hover { background: var(--accent); color: #fff; }
        .btn-edit { background: #f0f4ff; color: #3b5bdb; border: 1px solid #d0daff; }
        .btn-edit:hover { background: #3b5bdb; color: #fff; }
        .btn-green { background: #f0faf4; color: #1a6b3a; border: 1px solid #b3e6c8; }
        .btn-green:hover { background: #1a6b3a; color: #fff; }
        .btn-purple { background: #f5f0ff; color: #6741d9; border: 1px solid #d3bfff; }
        .btn-purple:hover { background: #6741d9; color: #fff; }
        .btn-sm { padding: 4px 10px; font-size: 0.74rem; }
        .btn-ghost { background: transparent; color: var(--muted); border: 1px solid var(--border); }
        .btn-ghost:hover { background: var(--paper); color: var(--ink); }

        /* ── FORMS ──────────────────────────────────────────────── */

        .form-group { margin-bottom: 18px; }
        .form-label {
            display: block;
            font-size: 0.8rem;
            font-weight: 500;
            margin-bottom: 6px;
            color: var(--ink);
        }
        .form-label .optional { color: var(--muted); font-weight: 400; }
        .form-control {
            width: 100%;
            padding: 9px 13px;
            border: 1px solid var(--border);
            border-radius: 7px;
            font-size: 0.87rem;
            font-family: 'DM Sans', sans-serif;
            background: #fff;
            color: var(--ink);
            transition: border-color 0.15s, box-shadow 0.15s;
        }
        .form-control:focus {
            outline: none;
            border-color: var(--ink);
            box-shadow: 0 0 0 3px rgba(15,15,15,0.06);
        }
        .form-control.is-invalid { border-color: var(--accent); }
        .form-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 26px 30px;
            max-width: 620px;
            animation: fadeInUp 0.4s var(--ease) both;
        }
        .form-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.25rem;
            margin-bottom: 22px;
            padding-bottom: 16px;
            border-bottom: 1px solid var(--border);
        }
        .invalid-feedback { color: var(--accent); font-size: 0.76rem; margin-top: 4px; display: block; }
        .form-hint { font-size: 0.75rem; color: var(--muted); margin-top: 4px; }

        /* ── BADGES ───────────────────────────────────────────── */

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 3px;
            padding: 3px 8px;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 600;
            white-space: nowrap;
        }
        .badge-green  { background: #e8f8ee; color: #1a6b3a; }
        .badge-red    { background: #fff0f0; color: #c0392b; }
        .badge-gray   { background: #f0efec; color: #5f5e5a; }
        .badge-amber  { background: #fff8e1; color: #e67700; }
        .badge-blue   { background: #e8f0ff; color: #1c4ed8; }
        .badge-purple { background: #f5f0ff; color: #6741d9; }

        /* ── ALERTS ───────────────────────────────────────────── */

        .alert {
            padding: 11px 16px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 0.84rem;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            animation: fadeInUp 0.3s var(--ease) both;
        }
        .alert-success { background: #f0faf4; color: #1a6b3a; border: 1px solid #b3e6c8; }
        .alert-error   { background: #fff0f0; color: var(--accent); border: 1px solid #ffd0cc; }
        .alert-warning { background: #fff8e1; color: #92580a; border: 1px solid #fde68a; }

        /* ── STATS GRID ───────────────────────────────────────── */

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 14px;
            margin-bottom: 24px;
        }

        .stat-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 18px 22px;
            position: relative;
            overflow: hidden;
            animation: fadeInUp 0.4s var(--ease) both;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 24px rgba(0,0,0,0.06);
        }
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 3px;
        }
        .stat-card.red::before   { background: var(--accent); }
        .stat-card.blue::before  { background: #3b5bdb; }
        .stat-card.green::before { background: #2f9e44; }
        .stat-card.amber::before { background: #e67700; }
        .stat-label {
            font-size: 0.68rem;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--muted);
            margin-bottom: 6px;
        }
        .stat-value {
            font-family: 'Playfair Display', serif;
            font-size: 1.9rem;
            line-height: 1;
            color: var(--ink);
        }
        .stat-sub {
            font-size: 0.72rem;
            color: var(--muted);
            margin-top: 5px;
        }
        .stat-sub.good  { color: #2f9e44; }
        .stat-sub.warn  { color: #e67700; }
        .stat-sub.bad   { color: var(--accent); }

        /* ── BACK LINK ────────────────────────────────────────── */

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.82rem;
            color: var(--muted);
            text-decoration: none;
            margin-bottom: 18px;
            transition: color 0.15s, gap 0.15s;
        }
        .back-link:hover { color: var(--ink); gap: 8px; }

        /* ── EMPTY STATE ──────────────────────────────────────── */

        .empty-state {
            padding: 52px 20px;
            text-align: center;
        }
        .empty-icon {
            width: 48px; height: 48px;
            border-radius: 50%;
            background: var(--paper);
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 14px;
            font-size: 1.1rem;
        }
        .empty-title {
            font-size: 0.92rem;
            font-weight: 500;
            margin-bottom: 5px;
        }
        .empty-sub {
            font-size: 0.82rem;
            color: var(--muted);
            margin-bottom: 18px;
        }

        /* ── MODAL CONFIRM ────────────────────────────────────── */

        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.45);
            z-index: 1000;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            opacity: 0;
            animation: modalIn 0.2s var(--ease) forwards;
        }
        @keyframes modalIn { to { opacity: 1; } }
        .modal-box {
            background: #fff;
            border-radius: 12px;
            padding: 24px 26px;
            max-width: 380px;
            width: 100%;
            transform: translateY(12px) scale(0.98);
            animation: modalBoxIn 0.25s var(--ease) forwards;
        }
        @keyframes modalBoxIn { to { transform: translateY(0) scale(1); } }
        .modal-title { font-size: 0.95rem; font-weight: 500; margin-bottom: 8px; }
        .modal-body {
            font-size: 0.84rem;
            color: var(--muted);
            line-height: 1.6;
            margin-bottom: 20px;
        }
        .modal-body strong { color: var(--ink); font-weight: 500; }
        .modal-actions { display: flex; gap: 8px; justify-content: flex-end; }

        /* ── TOAST ────────────────────────────────────────────── */

        #toast-container {
            position: fixed;
            bottom: 24px;
            right: 24px;
            z-index: 2000;
            display: flex;
            flex-direction: column;
            gap: 8px;
            pointer-events: none;
        }

        .toast {
            background: #fff;
            border-radius: 9px;
            padding: 12px 16px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            min-width: 280px;
            max-width: 360px;
            pointer-events: all;
            border-left: 3px solid var(--ink);
            box-shadow: 0 4px 20px rgba(0,0,0,0.12);
            animation: toastIn 0.3s var(--ease) both;
            border: 1px solid var(--border);
        }
        .toast.success { border-left-color: #2f9e44; }
        .toast.error   { border-left-color: var(--accent); }
        .toast.warning { border-left-color: #e67700; }

        .toast-dot {
            width: 7px; height: 7px;
            border-radius: 50%;
            background: var(--ink);
            margin-top: 5px;
            flex-shrink: 0;
        }
        .toast.success .toast-dot { background: #2f9e44; }
        .toast.error   .toast-dot { background: var(--accent); }
        .toast.warning .toast-dot { background: #e67700; }

        .toast-title   { font-size: 0.84rem; font-weight: 500; }
        .toast-sub     { font-size: 0.76rem; color: var(--muted); margin-top: 1px; }

        @keyframes toastIn {
            from { opacity: 0; transform: translateX(20px); }
            to   { opacity: 1; transform: translateX(0); }
        }
        @keyframes toastOut {
            to { opacity: 0; transform: translateX(20px); max-height: 0; padding: 0; margin: 0; }
        }
        .toast.removing {
            animation: toastOut 0.25s var(--ease) forwards;
        }

        /* ── STAGGER delay for cards ───────────────────────── */
        .stat-card:nth-child(1) { animation-delay: 0.05s; }
        .stat-card:nth-child(2) { animation-delay: 0.1s; }
        .stat-card:nth-child(3) { animation-delay: 0.15s; }
        .stat-card:nth-child(4) { animation-delay: 0.2s; }

        tbody tr:nth-child(1)  { animation-delay: 0.04s; }
        tbody tr:nth-child(2)  { animation-delay: 0.07s; }
        tbody tr:nth-child(3)  { animation-delay: 0.10s; }
        tbody tr:nth-child(4)  { animation-delay: 0.13s; }
        tbody tr:nth-child(5)  { animation-delay: 0.16s; }
        tbody tr:nth-child(6)  { animation-delay: 0.19s; }
        tbody tr:nth-child(7)  { animation-delay: 0.22s; }
        tbody tr:nth-child(8)  { animation-delay: 0.25s; }
        tbody tr:nth-child(9)  { animation-delay: 0.28s; }
        tbody tr:nth-child(10) { animation-delay: 0.31s; }
    </style>
</head>
<body>

{{-- ── PAGE LOADER (hanya first visit) ──────────────────────── --}}
<div id="page-loader">
    <div class="loader-brand">Perpustakaan</div>
    <div class="loader-bar-wrap">
        <div class="loader-bar"></div>
    </div>
</div>

{{-- ── SIDEBAR ─────────────────────────────────────────────── --}}
<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <div class="lib-title">Perpustakaan</div>
        <div class="lib-sub">Management System</div>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-section-label">Main</div>
        <a href="{{ route('dashboard') }}"
           class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <span class="nav-icon">⊞</span> Dashboard
        </a>

        <div class="nav-section-label" style="margin-top:4px">Koleksi</div>
        <a href="{{ route('buku.index') }}"
           class="nav-link {{ request()->routeIs('buku.*') ? 'active' : '' }}">
            <span class="nav-icon">📚</span> Buku
        </a>
        <a href="{{ route('kategori.index') }}"
           class="nav-link {{ request()->routeIs('kategori.*') ? 'active' : '' }}">
            <span class="nav-icon">🏷</span> Kategori
        </a>

        <div class="nav-section-label" style="margin-top:4px">Transaksi</div>
        <a href="{{ route('peminjaman.index') }}"
           class="nav-link {{ request()->routeIs('peminjaman.*') ? 'active' : '' }}">
            <span class="nav-icon">📋</span> Peminjaman
            @php
                $dendaCount = \App\Models\Peminjaman::where('status','dipinjam')
                    ->where('denda','>',0)
                    ->whereDoesntHave('pembayaran', fn($q)=>$q->where('status','lunas'))
                    ->count();
            @endphp
            @if($dendaCount > 0)
                <span class="nav-badge">{{ $dendaCount }}</span>
            @endif
        </a>
        <a href="{{ route('pembayaran.index') }}"
           class="nav-link {{ request()->routeIs('pembayaran.*') ? 'active' : '' }}">
            <span class="nav-icon">💳</span> Pembayaran
        </a>

        @if(auth()->user()?->isAdmin())
        <a href="{{ route('denda.index') }}"
           class="nav-link {{ request()->routeIs('denda.*') ? 'active' : '' }}">
            <span class="nav-icon">💰</span> Laporan Denda
        </a>
        @endif

        @if(auth()->user()?->isAdmin())
        <a href="{{ route('user.index') }}"
           class="nav-link {{ request()->routeIs('user.*') ? 'active' : '' }}">
            <span class="nav-icon">👤</span> User
        </a>
        @endif
    </nav>

    <div class="sidebar-footer">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-btn">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                    <polyline points="16 17 21 12 16 7"/>
                    <line x1="21" y1="12" x2="9" y2="12"/>
                </svg>
                Logout
            </button>
        </form>
    </div>
</aside>

{{-- ── MAIN ─────────────────────────────────────────────────── --}}
<div class="main-content" id="mainContent">
    <div class="topbar">
        <div class="page-heading">
            <span>Perpustakaan</span> / <strong>@yield('title', 'Dashboard')</strong>
        </div>
        <div class="user-badge">
            <div class="user-avatar">
                {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
            </div>
            {{ auth()->user()->name ?? 'Admin' }}
            <span class="role-pill">{{ auth()->user()->role ?? '' }}</span>
        </div>
    </div>

    <div class="page-body">
        @yield('content')
    </div>
</div>

{{-- ── TOAST CONTAINER ──────────────────────────────────────── --}}
<div id="toast-container"></div>

{{-- ── MODAL CONTAINER ──────────────────────────────────────── --}}
<div id="modal-container"></div>

<script>
// ── FIRST-VISIT ANIMATION CONTROL ─────────────────────────────
// Loader & animasi masuk hanya saat PERTAMA buka web (tab baru / login pertama kali).
// Navigasi antar halaman: tidak ada loader, sidebar & main langsung muncul.
(function () {
    const VISITED_KEY = 'perpus_visited';
    const isFirstVisit = !sessionStorage.getItem(VISITED_KEY);

    const loader      = document.getElementById('page-loader');
    const sidebar     = document.getElementById('sidebar');
    const mainContent = document.getElementById('mainContent');

    if (isFirstVisit) {
        // Tandai sudah pernah dikunjungi dalam sesi ini
        sessionStorage.setItem(VISITED_KEY, '1');

        // Pasang class animasi
        sidebar.classList.add('first-visit');
        mainContent.classList.add('first-visit');

        // Jalankan loader lalu hapus
        window.addEventListener('load', () => {
            setTimeout(() => {
                loader.classList.add('done');
                setTimeout(() => loader.remove(), 600);
            }, 1100);
        });
    } else {
        // Bukan first visit → sembunyikan loader seketika, langsung tampilkan konten
        loader.classList.add('skip');
        sidebar.classList.add('no-anim');
        mainContent.classList.add('no-anim');
    }
})();

// ── TOAST SYSTEM ──────────────────────────────────────────────
window.showToast = function(title, sub = '', type = 'success', duration = 4000) {
    const container = document.getElementById('toast-container');
    const toast = document.createElement('div');
    toast.className = `toast ${type}`;
    toast.innerHTML = `
        <div class="toast-dot"></div>
        <div>
            <div class="toast-title">${title}</div>
            ${sub ? `<div class="toast-sub">${sub}</div>` : ''}
        </div>
    `;
    container.appendChild(toast);
    setTimeout(() => {
        toast.classList.add('removing');
        setTimeout(() => toast.remove(), 300);
    }, duration);
};

// ── MODAL CONFIRM SYSTEM ───────────────────────────────────────
window.confirmModal = function({ title, body, confirmText = 'Konfirmasi', confirmClass = 'btn-danger', onConfirm }) {
    const container = document.getElementById('modal-container');
    const overlay = document.createElement('div');
    overlay.className = 'modal-overlay';
    overlay.innerHTML = `
        <div class="modal-box">
            <div class="modal-title">${title}</div>
            <div class="modal-body">${body}</div>
            <div class="modal-actions">
                <button class="btn btn-ghost btn-cancel">Batal</button>
                <button class="btn ${confirmClass} btn-confirm">${confirmText}</button>
            </div>
        </div>
    `;

    const close = () => {
        overlay.style.animation = 'none';
        overlay.style.opacity = '0';
        overlay.style.transition = 'opacity 0.2s';
        setTimeout(() => overlay.remove(), 200);
    };

    overlay.querySelector('.btn-cancel').addEventListener('click', close);
    overlay.querySelector('.btn-confirm').addEventListener('click', () => {
        close();
        if (onConfirm) onConfirm();
    });
    overlay.addEventListener('click', e => { if (e.target === overlay) close(); });

    container.appendChild(overlay);
};

// ── INTERCEPT DELETE FORMS ─────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('form[data-confirm]').forEach(form => {
        form.addEventListener('submit', e => {
            e.preventDefault();
            const title    = form.dataset.confirmTitle || 'Konfirmasi';
            const body     = form.dataset.confirm;
            const btnClass = form.dataset.confirmClass || 'btn-danger';
            const btnText  = form.dataset.confirmBtn || 'Ya, lanjutkan';

            confirmModal({
                title,
                body,
                confirmText: btnText,
                confirmClass: btnClass,
                onConfirm: () => form.submit()
            });
        });
    });
});

// ── SHOW TOAST from session flash ──────────────────────────────
@if(session('success'))
    window.addEventListener('DOMContentLoaded', () => {
        showToast('{{ addslashes(session('success')) }}', '', 'success');
    });
@endif
@if(session('error'))
    window.addEventListener('DOMContentLoaded', () => {
        showToast('{{ addslashes(session('error')) }}', '', 'error');
    });
@endif
@if($errors->has('auth'))
    window.addEventListener('DOMContentLoaded', () => {
        showToast('Akses ditolak', '{{ addslashes($errors->first('auth')) }}', 'error');
    });
@endif
</script>

</body>
</html>