<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Seminar</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --navy:    #0F172A;
            --navy-2:  #1E293B;
            --indigo:  #6366F1;
            --indigo-l:#818CF8;
            --teal:    #14B8A6;
            --amber:   #F59E0B;
            --rose:    #F43F5E;
            --bg:      #F1F5F9;
            --surface: #FFFFFF;
            --border:  #E2E8F0;
            --text:    #0F172A;
            --muted:   #64748B;
            --font:    'Inter', sans-serif;
        }

        body {
            font-family: var(--font);
            background: var(--bg);
            color: var(--text);
            display: flex;
            min-height: 100vh;
        }

        /* ── SIDEBAR ── */
        .sidebar {
            width: 240px;
            min-height: 100vh;
            background: var(--navy);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0; left: 0;
            z-index: 100;
        }

        .sidebar-brand {
            padding: 28px 24px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }

        .sidebar-brand .brand-icon {
            width: 36px; height: 36px;
            background: var(--indigo);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 18px;
            margin-bottom: 10px;
        }

        .sidebar-brand .brand-name {
            font-size: 14px;
            font-weight: 700;
            color: #fff;
            letter-spacing: 0.02em;
            line-height: 1.2;
        }

        .sidebar-brand .brand-sub {
            font-size: 11px;
            color: var(--indigo-l);
            font-weight: 500;
            margin-top: 2px;
        }

        .sidebar-nav {
            padding: 16px 12px;
            flex: 1;
        }

        .nav-label {
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: rgba(255,255,255,0.3);
            padding: 0 12px;
            margin: 12px 0 6px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: 8px;
            text-decoration: none;
            color: rgba(255,255,255,0.65);
            font-size: 13.5px;
            font-weight: 500;
            transition: background 0.15s, color 0.15s;
            margin-bottom: 2px;
        }

        .nav-item:hover {
            background: rgba(99,102,241,0.15);
            color: #fff;
        }

        .nav-item.active {
            background: var(--indigo);
            color: #fff;
        }

        .nav-item .nav-icon {
            font-size: 16px;
            width: 20px;
            text-align: center;
        }

        .sidebar-footer {
            padding: 16px;
            border-top: 1px solid rgba(255,255,255,0.08);
            font-size: 11px;
            color: rgba(255,255,255,0.25);
            text-align: center;
        }

        /* ── MAIN ── */
        .main {
            margin-left: 240px;
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .topbar {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            padding: 0 32px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .topbar-title {
            font-size: 14px;
            font-weight: 600;
            color: var(--muted);
        }

        .topbar-title span {
            color: var(--text);
        }

        .topbar-badge {
            background: var(--indigo);
            color: #fff;
            font-size: 11px;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 20px;
        }

        .content {
            padding: 32px;
            flex: 1;
        }

        /* ── GLOBAL COMPONENTS ── */
        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 28px;
        }

        .page-title {
            font-size: 22px;
            font-weight: 800;
            color: var(--text);
            letter-spacing: -0.02em;
        }

        .page-title span {
            color: var(--indigo);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 9px 18px;
            border-radius: 8px;
            font-size: 13.5px;
            font-weight: 600;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: transform 0.1s, box-shadow 0.1s;
            font-family: var(--font);
        }

        .btn:active { transform: scale(0.98); }

        .btn-primary {
            background: var(--indigo);
            color: #fff;
            box-shadow: 0 2px 8px rgba(99,102,241,0.35);
        }

        .btn-primary:hover {
            box-shadow: 0 4px 14px rgba(99,102,241,0.45);
        }

        .btn-ghost {
            background: var(--surface);
            color: var(--muted);
            border: 1px solid var(--border);
        }

        .btn-ghost:hover {
            background: var(--bg);
            color: var(--text);
        }

        .btn-danger {
            background: #FEF2F2;
            color: var(--rose);
            border: 1px solid #FECACA;
            padding: 6px 12px;
            font-size: 12px;
        }

        .btn-danger:hover {
            background: var(--rose);
            color: #fff;
        }

        /* Card */
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            overflow: hidden;
        }

        /* Table */
        .table-wrap { overflow-x: auto; }

        table.data-table {
            width: 100%;
            border-collapse: collapse;
        }

        table.data-table thead tr {
            background: var(--bg);
            border-bottom: 2px solid var(--border);
        }

        table.data-table th {
            padding: 12px 16px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.07em;
            color: var(--muted);
            text-align: left;
        }

        table.data-table td {
            padding: 14px 16px;
            font-size: 13.5px;
            color: var(--text);
            border-bottom: 1px solid var(--border);
        }

        table.data-table tbody tr:hover { background: #F8FAFF; }
        table.data-table tbody tr:last-child td { border-bottom: none; }

        /* Form Elements */
        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 12.5px;
            font-weight: 600;
            color: var(--muted);
            margin-bottom: 6px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 10px 14px;
            border: 1.5px solid var(--border);
            border-radius: 8px;
            font-size: 14px;
            font-family: var(--font);
            color: var(--text);
            background: var(--surface);
            transition: border-color 0.15s, box-shadow 0.15s;
            outline: none;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: var(--indigo);
            box-shadow: 0 0 0 3px rgba(99,102,241,0.1);
        }

        .form-group textarea { resize: vertical; min-height: 90px; }

        /* Alert */
        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13.5px;
        }

        .alert-error {
            background: #FEF2F2;
            border: 1px solid #FECACA;
            color: #991B1B;
        }

        .alert-error ul { padding-left: 16px; }

        /* Pagination override */
        .pagination-wrap {
            padding: 16px;
            border-top: 1px solid var(--border);
        }

        /* Filter bar */
        .filter-bar {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 16px;
            margin-bottom: 20px;
            display: flex;
            gap: 10px;
            align-items: center;
            flex-wrap: wrap;
        }

        .filter-bar input,
        .filter-bar select {
            padding: 8px 12px;
            border: 1.5px solid var(--border);
            border-radius: 7px;
            font-size: 13px;
            font-family: var(--font);
            color: var(--text);
            background: var(--bg);
            outline: none;
        }

        .filter-bar input:focus,
        .filter-bar select:focus {
            border-color: var(--indigo);
        }

        /* Poster thumbnail */
        .poster-thumb {
            width: 64px;
            height: 48px;
            object-fit: cover;
            border-radius: 6px;
            border: 1px solid var(--border);
        }

        /* Stat cards */
        .stat-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 22px 24px;
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0;
            width: 4px;
            height: 100%;
        }

        .stat-card.c1::before { background: var(--indigo); }
        .stat-card.c2::before { background: var(--teal); }
        .stat-card.c3::before { background: var(--amber); }
        .stat-card.c4::before { background: var(--rose); }

        .stat-card .stat-label {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--muted);
            margin-bottom: 8px;
        }

        .stat-card .stat-value {
            font-size: 36px;
            font-weight: 800;
            color: var(--text);
            letter-spacing: -0.03em;
            line-height: 1;
        }

        .stat-card .stat-icon {
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 32px;
            opacity: 0.08;
        }
    </style>
</head>
<body>

    {{-- SIDEBAR --}}
    <aside class="sidebar">
        <div class="sidebar-brand">
            <div class="brand-icon">🎓</div>
            <div class="brand-name">SeminarHub</div>
            <div class="brand-sub">Management System</div>
        </div>
        <nav class="sidebar-nav">
            <div class="nav-label">Menu Utama</div>
            <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <span class="nav-icon">⊞</span> Dashboard
            </a>
            <a href="/kategori" class="nav-item {{ request()->is('kategori*') ? 'active' : '' }}">
                <span class="nav-icon">⊟</span> Kategori
            </a>
            <a href="/seminar" class="nav-item {{ request()->is('seminar*') ? 'active' : '' }}">
                <span class="nav-icon">◈</span> Seminar
            </a>
            <a href="/peserta" class="nav-item {{ request()->is('peserta*') ? 'active' : '' }}">
                <span class="nav-icon">◉</span> Peserta
            </a>
            <a href="/pendaftaran" class="nav-item {{ request()->is('pendaftaran*') ? 'active' : '' }}">
                <span class="nav-icon">◎</span> Pendaftaran
            </a>
        </nav>
        <div class="sidebar-footer">v1.0 &nbsp;·&nbsp; SeminarHub</div>
    </aside>

    {{-- MAIN --}}
    <div class="main">
        <header class="topbar">
            <div class="topbar-title">SeminarHub &nbsp;/&nbsp; <span>@yield('page-title', 'Dashboard')</span></div>
            <span class="topbar-badge">✦ Admin</span>
        </header>
        <main class="content">
            @yield('content')
        </main>
    </div>

</body>
</html>