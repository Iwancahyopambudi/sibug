<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Sistem Bug Report') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Tabler Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --sidebar-bg: #0F172A;
            --sidebar-width: 240px;
            --navbar-height: 56px;
            --accent: #EF4444;
            --accent-light: #FCA5A5;
            --accent-dim: rgba(239, 68, 68, 0.15);
            --sidebar-text: rgba(255,255,255,0.55);
            --sidebar-text-active: #FCA5A5;
            --sidebar-border: rgba(255,255,255,0.07);
            --sidebar-hover: rgba(255,255,255,0.06);
            --font-main: 'Figtree', sans-serif;
        }

        html, body {
            height: 100%;
            font-family: var(--font-main);
            font-size: 14px;
            background: #F1F5F9;
            color: #1E293B;
        }

        /* ── Layout Shell ── */
        .app-shell {
            display: flex;
            height: 100vh;
            overflow: hidden;
        }

        /* ── Sidebar ── */
        .sidebar {
            width: var(--sidebar-width);
            min-width: var(--sidebar-width);
            background: var(--sidebar-bg);
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            overflow-x: hidden;
            position: relative;
            z-index: 30;
            scrollbar-width: thin;
            scrollbar-color: rgba(255,255,255,0.1) transparent;
        }
        .sidebar::-webkit-scrollbar { width: 4px; }
        .sidebar::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 4px; }

        /* Sidebar Logo */
        .sidebar-logo {
            padding: 20px 16px 18px;
            border-bottom: 1px solid var(--sidebar-border);
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            flex-shrink: 0;
        }
        .sidebar-logo-icon {
            width: 34px;
            height: 34px;
            background: var(--accent);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .sidebar-logo-icon i { font-size: 18px; color: #fff; }
        .sidebar-logo-text { line-height: 1.25; }
        .sidebar-logo-name {
            font-size: 13px;
            font-weight: 600;
            color: #fff;
            letter-spacing: 0.01em;
        }
        .sidebar-logo-sub {
            font-size: 10px;
            color: rgba(255,255,255,0.35);
            font-weight: 400;
        }

        /* Sidebar Section Label */
        .sidebar-section {
            padding: 18px 16px 6px;
            font-size: 9.5px;
            font-weight: 600;
            letter-spacing: 0.09em;
            text-transform: uppercase;
            color: rgba(255,255,255,0.25);
            flex-shrink: 0;
        }

        /* Nav Items */
        .nav-group { padding: 0 8px; }
        .nav-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 12px;
            margin: 1px 0;
            border-radius: 7px;
            cursor: pointer;
            color: var(--sidebar-text);
            font-size: 13px;
            font-weight: 500;
            text-decoration: none;
            transition: background 0.15s, color 0.15s;
            position: relative;
        }
        .nav-item:hover {
            background: var(--sidebar-hover);
            color: rgba(255,255,255,0.85);
        }
        .nav-item.active {
            background: var(--accent-dim);
            color: var(--accent-light);
        }
        .nav-item i {
            font-size: 17px;
            flex-shrink: 0;
            width: 20px;
            text-align: center;
        }
        .nav-item-label { flex: 1; }
        .nav-badge {
            margin-left: auto;
            font-size: 10px;
            font-weight: 600;
            padding: 2px 7px;
            border-radius: 20px;
            line-height: 1.4;
            min-width: 20px;
            text-align: center;
        }
        .badge-red    { background: #EF4444; color: #fff; }
        .badge-orange { background: #F97316; color: #fff; }
        .badge-blue   { background: #3B82F6; color: #fff; }
        .badge-green  { background: #10B981; color: #fff; }

        /* Sidebar Divider */
        .sidebar-divider {
            height: 1px;
            background: var(--sidebar-border);
            margin: 10px 16px;
        }

        /* Sidebar Bottom User */
        .sidebar-bottom {
            margin-top: auto;
            padding: 10px 8px 12px;
            border-top: 1px solid var(--sidebar-border);
            flex-shrink: 0;
        }
        .sidebar-user {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 8px 10px;
            border-radius: 7px;
            cursor: pointer;
            transition: background 0.15s;
            text-decoration: none;
        }
        .sidebar-user:hover { background: var(--sidebar-hover); }
        .sidebar-avatar {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: linear-gradient(135deg, #EF4444, #F97316);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            font-weight: 600;
            color: #fff;
            flex-shrink: 0;
        }
        .sidebar-user-info { flex: 1; overflow: hidden; }
        .sidebar-user-name {
            font-size: 12px;
            font-weight: 600;
            color: rgba(255,255,255,0.85);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .sidebar-user-role {
            font-size: 10px;
            color: rgba(255,255,255,0.35);
        }
        .sidebar-user-dots {
            font-size: 15px;
            color: rgba(255,255,255,0.25);
        }

        /* ── Main Area ── */
        .main-area {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            min-width: 0;
        }

        /* ── Navbar ── */
        .navbar {
            height: var(--navbar-height);
            min-height: var(--navbar-height);
            background: #fff;
            border-bottom: 1px solid #E2E8F0;
            display: flex;
            align-items: center;
            padding: 0 24px;
            gap: 12px;
            z-index: 20;
            flex-shrink: 0;
        }

        .navbar-brand {
            font-size: 15px;
            font-weight: 600;
            color: #1E293B;
            flex: 1;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .navbar-brand-accent { color: var(--accent); }
        .navbar-brand-dot {
            width: 6px;
            height: 6px;
            background: var(--accent);
            border-radius: 50%;
            display: inline-block;
        }

        /* Mobile menu toggle (hidden on desktop) */
        .navbar-mobile-toggle {
            display: none;
            width: 36px;
            height: 36px;
            align-items: center;
            justify-content: center;
            border: 1px solid #E2E8F0;
            border-radius: 8px;
            background: transparent;
            cursor: pointer;
            color: #64748B;
            font-size: 20px;
        }

        /* Language Toggle */
        .lang-toggle {
            display: flex;
            background: #F1F5F9;
            border: 1px solid #E2E8F0;
            border-radius: 7px;
            padding: 2px;
            gap: 1px;
        }
        .lang-btn {
            padding: 4px 11px;
            border-radius: 5px;
            font-size: 11px;
            font-weight: 600;
            cursor: pointer;
            color: #94A3B8;
            border: none;
            background: transparent;
            transition: all 0.15s;
            letter-spacing: 0.03em;
        }
        .lang-btn.active {
            background: #fff;
            color: #1E293B;
            box-shadow: 0 1px 3px rgba(0,0,0,0.08);
        }

        /* Notification Button */
        .notif-btn {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: #64748B;
            background: transparent;
            border: 1px solid #E2E8F0;
            position: relative;
            transition: background 0.15s, color 0.15s;
        }
        .notif-btn:hover { background: #F8FAFC; color: #1E293B; }
        .notif-btn i { font-size: 18px; }
        .notif-dot {
            width: 8px;
            height: 8px;
            background: var(--accent);
            border-radius: 50%;
            position: absolute;
            top: 5px;
            right: 5px;
            border: 1.5px solid #fff;
        }

        /* User Dropdown */
        .user-menu {
            position: relative;
        }
        .user-menu-trigger {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 5px 10px 5px 5px;
            border-radius: 8px;
            cursor: pointer;
            border: 1px solid #E2E8F0;
            background: #fff;
            transition: background 0.15s;
        }
        .user-menu-trigger:hover { background: #F8FAFC; }
        .user-avatar {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: linear-gradient(135deg, #EF4444, #F97316);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            font-weight: 700;
            color: #fff;
            flex-shrink: 0;
        }
        .user-info { line-height: 1.3; }
        .user-name {
            font-size: 12px;
            font-weight: 600;
            color: #1E293B;
        }
        .user-role {
            font-size: 10px;
            color: #94A3B8;
        }
        .user-chevron {
            font-size: 14px;
            color: #94A3B8;
            transition: transform 0.2s;
        }

        /* Dropdown Menu */
        .dropdown-menu {
            display: none;
            position: absolute;
            top: calc(100% + 6px);
            right: 0;
            background: #fff;
            border: 1px solid #E2E8F0;
            border-radius: 10px;
            min-width: 180px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.08);
            z-index: 100;
            overflow: hidden;
            padding: 4px;
        }
        .dropdown-menu.open { display: block; }
        .dropdown-header {
            padding: 10px 14px 8px;
            border-bottom: 1px solid #F1F5F9;
            margin-bottom: 4px;
        }
        .dropdown-header-name {
            font-size: 13px;
            font-weight: 600;
            color: #1E293B;
        }
        .dropdown-header-email {
            font-size: 11px;
            color: #94A3B8;
        }
        .dropdown-item {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 8px 12px;
            border-radius: 7px;
            font-size: 13px;
            color: #475569;
            text-decoration: none;
            cursor: pointer;
            transition: background 0.12s;
        }
        .dropdown-item:hover { background: #F8FAFC; color: #1E293B; }
        .dropdown-item i { font-size: 15px; color: #94A3B8; }
        .dropdown-item.danger { color: #EF4444; }
        .dropdown-item.danger i { color: #EF4444; }
        .dropdown-item.danger:hover { background: #FEF2F2; }
        .dropdown-divider {
            height: 1px;
            background: #F1F5F9;
            margin: 4px 0;
        }

        /* ── Page Header Slot ── */
        .page-header-bar {
            background: #fff;
            border-bottom: 1px solid #E2E8F0;
            padding: 14px 24px;
            flex-shrink: 0;
        }

        /* ── Page Content ── */
        .page-content {
            flex: 1;
            overflow-y: auto;
            padding: 24px;
            scrollbar-width: thin;
            scrollbar-color: #CBD5E1 transparent;
        }
        .page-content::-webkit-scrollbar { width: 5px; }
        .page-content::-webkit-scrollbar-thumb {
            background: #CBD5E1;
            border-radius: 4px;
        }

        /* ── Mobile Overlay ── */
        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.45);
            z-index: 25;
        }

        /* ── Responsive ── */
        @media (max-width: 768px) {
            .sidebar {
                position: fixed;
                left: -100%;
                top: 0;
                height: 100vh;
                transition: left 0.25s ease;
                z-index: 40;
            }
            .sidebar.open { left: 0; }
            .sidebar-overlay.open { display: block; }
            .navbar-mobile-toggle { display: flex; }
            .navbar-brand { font-size: 14px; }
            .page-content { padding: 16px; }
        }
    </style>
</head>
<body>

<div class="app-shell">

    <aside class="sidebar" id="sidebar">

        {{-- Logo --}}
        <a href="{{ route('dashboard') }}" class="sidebar-logo">
            <div class="sidebar-logo-icon">
                <i class="ti ti-bug"></i>
            </div>
            <div class="sidebar-logo-text">
                <div class="sidebar-logo-name">BugTrack</div>
                <div class="sidebar-logo-sub">Sistem Bug Report</div>
            </div>
        </a>

        {{-- Navigation: Utama --}}
        <div class="sidebar-section">Utama</div>
        <nav class="nav-group">
            <a href="{{ route('dashboard') }}"
               class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="ti ti-layout-dashboard"></i>
                <span class="nav-item-label">Dashboard</span>
            </a>

            {{-- TODO: ganti '#' dengan route('bugs.index') setelah halaman dibuat --}}
            <a href="#"
               class="nav-item {{ request()->routeIs('bugs.*') ? 'active' : '' }}">
                <i class="ti ti-bug"></i>
                <span class="nav-item-label">Semua Bug</span>
            </a>

            {{-- TODO: ganti '#' dengan route('bugs.create') setelah halaman dibuat --}}
            <a href="#"
               class="nav-item {{ request()->routeIs('bugs.create') ? 'active' : '' }}">
                <i class="ti ti-plus-circle"></i>
                <span class="nav-item-label">Laporkan Bug</span>
            </a>
        </nav>

        {{-- Navigation: Manajemen --}}
        <div class="sidebar-section">Manajemen</div>
        <nav class="nav-group">

            {{-- TODO: ganti '#' dengan route('projects.index') setelah halaman dibuat --}}
            <a href="{{ route('projects.index') }}"
               class="nav-item {{ request()->routeIs('projects.*') ? 'active' : '' }}">
                <i class="ti ti-folder"></i>
                <span class="nav-item-label">Proyek</span>
            </a>

            {{-- TODO: ganti '#' dengan route('teams.index') setelah halaman dibuat --}}
            <a href="#"
               class="nav-item {{ request()->routeIs('teams.*') ? 'active' : '' }}">
                <i class="ti ti-users"></i>
                <span class="nav-item-label">Tim</span>
            </a>

            {{-- TODO: ganti '#' dengan route('reports.index') setelah halaman dibuat --}}
            <a href="#"
               class="nav-item {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                <i class="ti ti-chart-bar"></i>
                <span class="nav-item-label">Laporan</span>
            </a>

            {{-- TODO: ganti '#' dengan route('notifications.index') setelah halaman dibuat --}}
            <a href="#"
               class="nav-item {{ request()->routeIs('notifications.*') ? 'active' : '' }}">
                <i class="ti ti-bell"></i>
                <span class="nav-item-label">Notifikasi</span>
            </a>
        </nav>

        {{-- Navigation: Sistem --}}
        <div class="sidebar-section">Sistem</div>
        <nav class="nav-group">
            <a href="{{ route('profile.edit') }}"
               class="nav-item {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                <i class="ti ti-user"></i>
                <span class="nav-item-label">Profil Saya</span>
            </a>

            {{-- TODO: ganti '#' dengan route('settings.index') setelah halaman dibuat --}}
            <a href="#"
               class="nav-item {{ request()->routeIs('settings.*') ? 'active' : '' }}">
                <i class="ti ti-settings"></i>
                <span class="nav-item-label">Pengaturan</span>
            </a>

            <a href="#" class="nav-item">
                <i class="ti ti-help-circle"></i>
                <span class="nav-item-label">Bantuan</span>
            </a>
        </nav>

        {{-- Bottom User Info --}}
        <div class="sidebar-bottom">
            <a href="{{ route('profile.edit') }}" class="sidebar-user">
                <div class="sidebar-avatar">
                    {{ strtoupper(substr(auth()->user()?->name ?? 'U', 0, 1)) }}{{ strtoupper(substr(explode(' ', auth()->user()?->name ?? 'U')[1] ?? '', 0, 1)) }}
                </div>
                <div class="sidebar-user-info">
                    <div class="sidebar-user-name">{{ auth()->user()?->name ?? 'Guest' }}</div>
                    <div class="sidebar-user-role">{{ auth()->user()?->role ?? 'User' }}</div>
                </div>
                <i class="ti ti-dots-vertical sidebar-user-dots"></i>
            </a>
        </div>

    </aside>

    {{-- Mobile Overlay --}}
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

    {{-- ═══════════════════════════════ MAIN AREA ═══════════════════════════════ --}}
    <div class="main-area">

        {{-- ──────────── NAVBAR ──────────── --}}
        <header class="navbar">

            {{-- Mobile Toggle --}}
            <button class="navbar-mobile-toggle" onclick="openSidebar()" aria-label="Buka menu">
                <i class="ti ti-menu-2"></i>
            </button>

            {{-- Brand Title --}}
            <div class="navbar-brand">
                <span class="navbar-brand-dot"></span>
                Sistem&nbsp;<span class="navbar-brand-accent">Bug Report</span>
            </div>

            {{-- Language Toggle --}}
            <div class="lang-toggle" role="group" aria-label="Pilih bahasa">
                <button class="lang-btn {{ app()->getLocale() === 'id' ? 'active' : '' }}"
                        onclick="setLocale('id')"
                        type="button">ID</button>
                <button class="lang-btn {{ app()->getLocale() === 'en' ? 'active' : '' }}"
                        onclick="setLocale('en')"
                        type="button">EN</button>
            </div>

            {{-- Notification Bell --}}
            {{-- TODO: ganti href '#' dengan route('notifications.index') setelah halaman dibuat --}}
            <button class="notif-btn" title="Notifikasi" onclick="window.location='#'">
                <i class="ti ti-bell"></i>
            </button>

            {{-- User Dropdown --}}
            <div class="user-menu" id="userMenu">
                <div class="user-menu-trigger" onclick="toggleUserMenu()" role="button" tabindex="0"
                     aria-haspopup="true" aria-expanded="false" id="userMenuTrigger">
                    <div class="user-avatar">
                        {{ strtoupper(substr(auth()->user()?->name ?? 'U', 0, 1)) }}{{ strtoupper(substr(explode(' ', auth()->user()?->name ?? 'U')[1] ?? '', 0, 1)) }}
                    </div>
                    <div class="user-info">
                        <div class="user-name">{{ auth()->user()?->name ?? 'Guest' }}</div>
                        <div class="user-role">{{ auth()->user()?->role ?? 'User' }}</div>
                    </div>
                    <i class="ti ti-chevron-down user-chevron" id="userChevron"></i>
                </div>

                <div class="dropdown-menu" id="userDropdown">
                    <div class="dropdown-header">
                        <div class="dropdown-header-name">{{ auth()->user()?->name ?? 'Guest' }}</div>
                        <div class="dropdown-header-email">{{ auth()->user()?->email ?? '' }}</div>
                    </div>
                    <a href="{{ route('profile.edit') }}" class="dropdown-item">
                        <i class="ti ti-user"></i> Profil Saya
                    </a>
                    {{-- TODO: ganti '#' dengan route('settings.index') setelah halaman dibuat --}}
                    <a href="#" class="dropdown-item">
                        <i class="ti ti-settings"></i> Pengaturan
                    </a>
                    <div class="dropdown-divider"></div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item danger" style="width:100%;border:none;cursor:pointer;text-align:left;">
                            <i class="ti ti-logout"></i> Keluar
                        </button>
                    </form>
                </div>
            </div>

        </header>

        {{-- ──────────── PAGE HEADING ──────────── --}}
        @isset($header)
            <div class="page-header-bar">
                {{ $header }}
            </div>
        @endisset

        {{-- ──────────── PAGE CONTENT ──────────── --}}
        <main class="page-content">
            {{ $slot }}
        </main>

    </div>{{-- /.main-area --}}

</div>{{-- /.app-shell --}}


{{-- ═══════════════════════════════ SCRIPTS ═══════════════════════════════ --}}
<script>
    /* ── User Dropdown ── */
    function toggleUserMenu() {
        const dropdown = document.getElementById('userDropdown');
        const chevron  = document.getElementById('userChevron');
        const trigger  = document.getElementById('userMenuTrigger');
        const isOpen   = dropdown.classList.toggle('open');
        chevron.style.transform = isOpen ? 'rotate(180deg)' : '';
        trigger.setAttribute('aria-expanded', isOpen);
    }

    /* Close dropdown when clicking outside */
    document.addEventListener('click', function(e) {
        const menu = document.getElementById('userMenu');
        if (menu && !menu.contains(e.target)) {
            document.getElementById('userDropdown').classList.remove('open');
            document.getElementById('userChevron').style.transform = '';
            document.getElementById('userMenuTrigger').setAttribute('aria-expanded', 'false');
        }
    });

    /* Keyboard accessibility for user menu */
    document.getElementById('userMenuTrigger').addEventListener('keydown', function(e) {
        if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); toggleUserMenu(); }
        if (e.key === 'Escape') {
            document.getElementById('userDropdown').classList.remove('open');
            document.getElementById('userChevron').style.transform = '';
        }
    });

    /* ── Mobile Sidebar ── */
    function openSidebar() {
        document.getElementById('sidebar').classList.add('open');
        document.getElementById('sidebarOverlay').classList.add('open');
        document.body.style.overflow = 'hidden';
    }
    function closeSidebar() {
        document.getElementById('sidebar').classList.remove('open');
        document.getElementById('sidebarOverlay').classList.remove('open');
        document.body.style.overflow = '';
    }

    /* ── Language Switcher ── */
    function setLocale(locale) {
        fetch('/locale/' + locale, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Content-Type': 'application/json'
            }
        }).then(() => location.reload());
    }
</script>

</body>
</html>