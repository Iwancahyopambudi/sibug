<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'BugTrack') }} — Sistem Manajemen Bug Profesional</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

    <!-- Tabler Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --navy:   #0F172A;
            --navy-2: #1E293B;
            --navy-3: #334155;
            --red:    #EF4444;
            --red-dk: #DC2626;
            --red-lt: #FEE2E2;
            --slate:  #64748B;
            --border: #E2E8F0;
            --bg:     #F8FAFC;
            --white:  #FFFFFF;
            --font:   'Figtree', sans-serif;
            --radius: 10px;
        }

        html { scroll-behavior: smooth; }

        body {
            font-family: var(--font);
            background: var(--white);
            color: var(--navy-2);
            font-size: 15px;
            line-height: 1.6;
        }

        /* ─── UTILITIES ─── */
        .container {
            max-width: 1120px;
            margin: 0 auto;
            padding: 0 24px;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 11px 22px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            border: none;
            transition: all 0.18s;
            white-space: nowrap;
        }
        .btn-primary {
            background: var(--red);
            color: #fff;
        }
        .btn-primary:hover { background: var(--red-dk); transform: translateY(-1px); }
        .btn-outline {
            background: transparent;
            color: var(--navy-2);
            border: 1.5px solid var(--border);
        }
        .btn-outline:hover { background: var(--bg); border-color: #CBD5E1; }
        .btn-white {
            background: #fff;
            color: var(--red-dk);
            font-weight: 700;
        }
        .btn-white:hover { background: #FEF2F2; transform: translateY(-1px); }

        /* ─── NAVBAR ─── */
        .wl-nav {
            position: sticky;
            top: 0;
            z-index: 100;
            background: rgba(255,255,255,0.92);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--border);
        }
        .wl-nav-inner {
            display: flex;
            align-items: center;
            height: 60px;
            gap: 32px;
            justify-content: space-between;
        }
        .wl-nav-logo {
            display: flex;
            align-items: center;
            gap: 9px;
            text-decoration: none;
            flex-shrink: 0;
        }
        .wl-nav-logo-icon {
            width: 32px;
            height: 32px;
            background: var(--red);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .wl-nav-logo-icon i { font-size: 17px; color: #fff; }
        .wl-nav-logo-name {
            font-size: 15px;
            font-weight: 700;
            color: var(--navy);
            letter-spacing: -0.01em;
        }
        .wl-nav-links {
            display: flex;
            align-items: center;
            gap: 4px;
            flex: 1;
        }
        .wl-nav-link {
            padding: 6px 12px;
            border-radius: 7px;
            font-size: 13px;
            font-weight: 500;
            color: var(--slate);
            text-decoration: none;
            transition: color 0.15s, background 0.15s;
        }
        .wl-nav-link:hover { color: var(--navy-2); background: var(--bg); }
        .wl-nav-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
        }
        .wl-nav-hamburger {
            display: none;
            width: 36px;
            height: 36px;
            border: 1px solid var(--border);
            border-radius: 8px;
            background: transparent;
            cursor: pointer;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: var(--slate);
        }

        /* Mobile nav drawer */
        .wl-mobile-nav {
            display: none;
            flex-direction: column;
            background: var(--white);
            border-bottom: 1px solid var(--border);
            padding: 12px 24px 20px;
            gap: 4px;
        }
        .wl-mobile-nav.open { display: flex; }
        .wl-mobile-nav a {
            padding: 10px 12px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            color: var(--slate);
            text-decoration: none;
        }
        .wl-mobile-nav a:hover { background: var(--bg); color: var(--navy-2); }
        .wl-mobile-nav-actions {
            display: flex;
            gap: 10px;
            padding: 8px 0 0;
            border-top: 1px solid var(--border);
            margin-top: 8px;
        }

        /* ─── HERO ─── */
        .wl-hero {
            background: var(--navy);
            padding: 88px 0 80px;
            position: relative;
            overflow: hidden;
        }
        /* subtle grid pattern */
        .wl-hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.03) 1px, transparent 1px);
            background-size: 48px 48px;
            pointer-events: none;
        }
        /* red glow top-right */
        .wl-hero::after {
            content: '';
            position: absolute;
            top: -120px;
            right: -120px;
            width: 480px;
            height: 480px;
            background: radial-gradient(circle, rgba(239,68,68,0.18) 0%, transparent 70%);
            pointer-events: none;
        }
        .wl-hero-inner {
            position: relative;
            z-index: 1;
            text-align: center;
            max-width: 740px;
            margin: 0 auto;
        }
        .wl-hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(239,68,68,0.15);
            border: 1px solid rgba(239,68,68,0.3);
            color: #FCA5A5;
            font-size: 12px;
            font-weight: 600;
            padding: 5px 14px;
            border-radius: 99px;
            margin-bottom: 28px;
            letter-spacing: 0.02em;
        }
        .wl-hero-badge-dot {
            width: 6px;
            height: 6px;
            background: #EF4444;
            border-radius: 50%;
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50%       { opacity: 0.5; transform: scale(0.85); }
        }
        .wl-hero h1 {
            font-size: clamp(32px, 5vw, 52px);
            font-weight: 800;
            color: #fff;
            line-height: 1.15;
            letter-spacing: -0.025em;
            margin-bottom: 20px;
        }
        .wl-hero h1 span { color: #EF4444; }
        .wl-hero-sub {
            font-size: 17px;
            color: rgba(255,255,255,0.55);
            max-width: 560px;
            margin: 0 auto 36px;
            line-height: 1.7;
        }
        .wl-hero-cta {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            flex-wrap: wrap;
        }
        .wl-hero-note {
            margin-top: 20px;
            font-size: 12px;
            color: rgba(255,255,255,0.3);
        }

        /* ─── STATS STRIP ─── */
        .wl-stats {
            background: var(--bg);
            border-bottom: 1px solid var(--border);
            padding: 28px 0;
        }
        .wl-stats-inner {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0;
            flex-wrap: wrap;
        }
        .wl-stat-item {
            flex: 1;
            min-width: 160px;
            text-align: center;
            padding: 10px 24px;
            border-right: 1px solid var(--border);
        }
        .wl-stat-item:last-child { border-right: none; }
        .wl-stat-num {
            font-size: 28px;
            font-weight: 800;
            color: var(--navy);
            letter-spacing: -0.02em;
            line-height: 1;
        }
        .wl-stat-num span { color: var(--red); }
        .wl-stat-label {
            font-size: 12px;
            color: var(--slate);
            margin-top: 4px;
            font-weight: 500;
        }

        /* ─── SECTIONS COMMON ─── */
        .wl-section {
            padding: 80px 0;
        }
        .wl-section-alt { background: var(--bg); }
        .wl-section-label {
            display: inline-block;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--red);
            margin-bottom: 12px;
        }
        .wl-section-title {
            font-size: clamp(24px, 3.5vw, 36px);
            font-weight: 800;
            color: var(--navy);
            letter-spacing: -0.02em;
            line-height: 1.2;
            margin-bottom: 14px;
        }
        .wl-section-sub {
            font-size: 15px;
            color: var(--slate);
            max-width: 540px;
            line-height: 1.7;
        }
        .wl-section-head { margin-bottom: 48px; }
        .wl-section-head.center { text-align: center; }
        .wl-section-head.center .wl-section-sub { margin: 0 auto; }

        /* ─── FEATURES GRID ─── */
        .wl-features {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }
        .wl-feature-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 26px 24px;
            transition: border-color 0.2s, transform 0.2s;
        }
        .wl-feature-card:hover {
            border-color: #EF4444;
            transform: translateY(-3px);
        }
        .wl-feature-icon {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            margin-bottom: 16px;
        }
        .fi-red    { background: #FEE2E2; color: #EF4444; }
        .fi-blue   { background: #DBEAFE; color: #3B82F6; }
        .fi-green  { background: #D1FAE5; color: #10B981; }
        .fi-purple { background: #EDE9FE; color: #8B5CF6; }
        .fi-orange { background: #FEF3C7; color: #F59E0B; }
        .fi-teal   { background: #CCFBF1; color: #14B8A6; }
        .wl-feature-title {
            font-size: 14px;
            font-weight: 700;
            color: var(--navy);
            margin-bottom: 8px;
        }
        .wl-feature-desc {
            font-size: 13px;
            color: var(--slate);
            line-height: 1.65;
        }

        /* ─── HOW IT WORKS ─── */
        .wl-steps {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 0;
            position: relative;
        }
        .wl-steps::before {
            content: '';
            position: absolute;
            top: 28px;
            left: 12.5%;
            right: 12.5%;
            height: 1px;
            background: var(--border);
            z-index: 0;
        }
        .wl-step {
            text-align: center;
            padding: 0 16px;
            position: relative;
            z-index: 1;
        }
        .wl-step-num {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background: var(--white);
            border: 2px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 18px;
            font-size: 16px;
            font-weight: 800;
            color: var(--slate);
            transition: border-color 0.2s, color 0.2s, background 0.2s;
        }
        .wl-step:hover .wl-step-num {
            border-color: var(--red);
            color: var(--red);
            background: #FEF2F2;
        }
        .wl-step-title {
            font-size: 13px;
            font-weight: 700;
            color: var(--navy);
            margin-bottom: 6px;
        }
        .wl-step-desc {
            font-size: 12px;
            color: var(--slate);
            line-height: 1.6;
        }

        /* ─── TESTIMONIALS ─── */
        .wl-testimonials {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }
        .wl-testi-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 24px;
        }
        .wl-testi-stars {
            display: flex;
            gap: 3px;
            margin-bottom: 14px;
            color: #F59E0B;
            font-size: 14px;
        }
        .wl-testi-text {
            font-size: 13px;
            color: var(--navy-3);
            line-height: 1.7;
            margin-bottom: 18px;
            font-style: italic;
        }
        .wl-testi-author {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .wl-testi-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 700;
            color: #fff;
            flex-shrink: 0;
        }
        .wl-testi-name {
            font-size: 13px;
            font-weight: 600;
            color: var(--navy);
        }
        .wl-testi-role {
            font-size: 11px;
            color: var(--slate);
        }

        /* ─── CTA BANNER ─── */
        .wl-cta-banner {
            background: var(--navy);
            border-radius: 16px;
            padding: 56px 48px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        .wl-cta-banner::before {
            content: '';
            position: absolute;
            bottom: -80px;
            left: -80px;
            width: 320px;
            height: 320px;
            background: radial-gradient(circle, rgba(239,68,68,0.15) 0%, transparent 70%);
            pointer-events: none;
        }
        .wl-cta-banner::after {
            content: '';
            position: absolute;
            top: -80px;
            right: -80px;
            width: 320px;
            height: 320px;
            background: radial-gradient(circle, rgba(239,68,68,0.12) 0%, transparent 70%);
            pointer-events: none;
        }
        .wl-cta-banner-inner { position: relative; z-index: 1; }
        .wl-cta-banner h2 {
            font-size: clamp(22px, 3vw, 34px);
            font-weight: 800;
            color: #fff;
            letter-spacing: -0.02em;
            margin-bottom: 12px;
        }
        .wl-cta-banner p {
            font-size: 15px;
            color: rgba(255,255,255,0.55);
            margin-bottom: 32px;
            max-width: 480px;
            margin-left: auto;
            margin-right: auto;
        }
        .wl-cta-actions {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            flex-wrap: wrap;
        }
        .btn-ghost-white {
            background: transparent;
            color: rgba(255,255,255,0.7);
            border: 1.5px solid rgba(255,255,255,0.2);
        }
        .btn-ghost-white:hover {
            color: #fff;
            border-color: rgba(255,255,255,0.45);
            background: rgba(255,255,255,0.06);
        }

        /* ─── FOOTER ─── */
        .wl-footer {
            background: var(--navy);
            padding: 56px 0 0;
        }
        .wl-footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 40px;
            padding-bottom: 48px;
            border-bottom: 1px solid rgba(255,255,255,0.07);
        }
        .wl-footer-brand-name {
            font-size: 15px;
            font-weight: 700;
            color: #fff;
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 12px;
        }
        .wl-footer-brand-icon {
            width: 28px;
            height: 28px;
            background: var(--red);
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            color: #fff;
        }
        .wl-footer-brand-desc {
            font-size: 13px;
            color: rgba(255,255,255,0.4);
            line-height: 1.7;
            max-width: 260px;
        }
        .wl-footer-col-title {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: rgba(255,255,255,0.3);
            margin-bottom: 16px;
        }
        .wl-footer-links {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .wl-footer-links a {
            font-size: 13px;
            color: rgba(255,255,255,0.5);
            text-decoration: none;
            transition: color 0.15s;
        }
        .wl-footer-links a:hover { color: rgba(255,255,255,0.85); }
        .wl-footer-bottom {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 20px 0;
            flex-wrap: wrap;
            gap: 12px;
        }
        .wl-footer-copy {
            font-size: 12px;
            color: rgba(255,255,255,0.25);
        }
        .wl-footer-copy a { color: rgba(255,255,255,0.4); text-decoration: none; }
        .wl-footer-copy a:hover { color: rgba(255,255,255,0.7); }
        .wl-footer-social {
            display: flex;
            gap: 8px;
        }
        .wl-social-btn {
            width: 32px;
            height: 32px;
            border-radius: 7px;
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            color: rgba(255,255,255,0.45);
            font-size: 15px;
            text-decoration: none;
            transition: background 0.15s, color 0.15s;
        }
        .wl-social-btn:hover { background: rgba(255,255,255,0.12); color: #fff; }

        /* ─── RESPONSIVE ─── */
        @media (max-width: 960px) {
            .wl-features { grid-template-columns: repeat(2, 1fr); }
            .wl-testimonials { grid-template-columns: repeat(2, 1fr); }
            .wl-footer-grid { grid-template-columns: 1fr 1fr; }
        }
        @media (max-width: 700px) {
            .wl-nav-links, .wl-nav-actions { display: none; }
            .wl-nav-hamburger { display: flex; }
            .wl-section { padding: 56px 0; }
            .wl-features { grid-template-columns: 1fr; }
            .wl-steps { grid-template-columns: repeat(2, 1fr); gap: 28px; }
            .wl-steps::before { display: none; }
            .wl-testimonials { grid-template-columns: 1fr; }
            .wl-footer-grid { grid-template-columns: 1fr; gap: 28px; }
            .wl-stat-item { min-width: 130px; border-right: none; border-bottom: 1px solid var(--border); }
            .wl-stat-item:last-child { border-bottom: none; }
            .wl-cta-banner { padding: 40px 24px; }
        }
        @media (max-width: 480px) {
            .wl-steps { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

{{-- ══════════════════════════════════════════
     NAVBAR
══════════════════════════════════════════ --}}
<nav class="wl-nav">
    <div class="container">
        <div class="wl-nav-inner">

            <a href="/" class="wl-nav-logo">
                <div class="wl-nav-logo-icon">
                    <i class="ti ti-bug"></i>
                </div>
                <span class="wl-nav-logo-name">{{ config('app.name', 'BugTrack') }}</span>
            </a>

            <div class="wl-nav-links">
                <a href="#fitur" class="wl-nav-link">Fitur</a>
                <a href="#cara-kerja" class="wl-nav-link">Cara Kerja</a>
                <a href="#testimoni" class="wl-nav-link">Testimoni</a>
                <a href="#harga" class="wl-nav-link">Harga</a>
            </div>

            <div class="wl-nav-actions">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-primary" style="padding:9px 18px; font-size:13px;">
                        <i class="ti ti-layout-dashboard" style="font-size:15px;"></i>
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline" style="padding:9px 18px; font-size:13px;">
                        Masuk
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn btn-primary" style="padding:9px 18px; font-size:13px;">
                            Mulai Gratis
                        </a>
                    @endif
                @endauth
            </div>

            <button class="wl-nav-hamburger" onclick="toggleMobileNav()" aria-label="Menu">
                <i class="ti ti-menu-2" id="hamIcon"></i>
            </button>

        </div>
    </div>

    {{-- Mobile Nav --}}
    <div class="wl-mobile-nav" id="mobileNav">
        <a href="#fitur">Fitur</a>
        <a href="#cara-kerja">Cara Kerja</a>
        <a href="#testimoni">Testimoni</a>
        <a href="#harga">Harga</a>
        <div class="wl-mobile-nav-actions">
            @auth
                <a href="{{ route('dashboard') }}" class="btn btn-primary" style="flex:1; justify-content:center;">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="btn btn-outline" style="flex:1; justify-content:center;">Masuk</a>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="btn btn-primary" style="flex:1; justify-content:center;">Mulai Gratis</a>
                @endif
            @endauth
        </div>
    </div>
</nav>


{{-- ══════════════════════════════════════════
     HERO
══════════════════════════════════════════ --}}
<section class="wl-hero">
    <div class="container">
        <div class="wl-hero-inner">

            <div class="wl-hero-badge">
                <span class="wl-hero-badge-dot"></span>
                Platform Manajemen Bug Terpercaya
            </div>

            <h1>
                Lacak, Kelola &amp;<br>
                Selesaikan <span>Bug Lebih Cepat</span>
            </h1>

            <p class="wl-hero-sub">
                Satu platform untuk seluruh tim Anda — dari pengembang hingga QA hingga manajer proyek.
                Pantau setiap bug, tetapkan prioritas, dan kirim produk berkualitas tanpa hambatan.
            </p>

            <div class="wl-hero-cta">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-primary" style="padding:13px 28px; font-size:15px;">
                        <i class="ti ti-layout-dashboard"></i>
                        Buka Dashboard
                    </a>
                @else
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn btn-primary" style="padding:13px 28px; font-size:15px;">
                            <i class="ti ti-rocket"></i>
                            Mulai Gratis Sekarang
                        </a>
                    @endif
                    <a href="{{ route('login') }}" class="btn" style="padding:13px 28px; font-size:15px; background:rgba(255,255,255,0.08); color:#fff; border:1.5px solid rgba(255,255,255,0.15);">
                        <i class="ti ti-login"></i>
                        Masuk ke Akun
                    </a>
                @endauth
            </div>

            <p class="wl-hero-note">Tidak perlu kartu kredit &middot; Setup dalam 5 menit &middot; Gratis hingga 5 pengguna</p>

        </div>
    </div>
</section>


{{-- ══════════════════════════════════════════
     STATS STRIP
══════════════════════════════════════════ --}}
<div class="wl-stats">
    <div class="container">
        <div class="wl-stats-inner">
            <div class="wl-stat-item">
                <div class="wl-stat-num">10<span>K+</span></div>
                <div class="wl-stat-label">Bug terselesaikan</div>
            </div>
            <div class="wl-stat-item">
                <div class="wl-stat-num">500<span>+</span></div>
                <div class="wl-stat-label">Tim aktif</div>
            </div>
            <div class="wl-stat-item">
                <div class="wl-stat-num">98<span>%</span></div>
                <div class="wl-stat-label">Tingkat kepuasan</div>
            </div>
            <div class="wl-stat-item">
                <div class="wl-stat-num">3<span>x</span></div>
                <div class="wl-stat-label">Lebih cepat dari email</div>
            </div>
        </div>
    </div>
</div>


{{-- ══════════════════════════════════════════
     FITUR
══════════════════════════════════════════ --}}
<section class="wl-section" id="fitur">
    <div class="container">
        <div class="wl-section-head center">
            <span class="wl-section-label">Fitur Unggulan</span>
            <h2 class="wl-section-title">Semua yang dibutuhkan<br>tim Anda dalam satu tempat</h2>
            <p class="wl-section-sub">Dirancang untuk tim dari berbagai ukuran dan industri — dari startup hingga enterprise.</p>
        </div>

        <div class="wl-features">

            <div class="wl-feature-card">
                <div class="wl-feature-icon fi-red"><i class="ti ti-bug"></i></div>
                <div class="wl-feature-title">Pelaporan Bug Instan</div>
                <div class="wl-feature-desc">Laporkan bug dengan detail lengkap: screenshot, log, langkah reproduksi, dan tingkat keparahan — dalam hitungan detik.</div>
            </div>

            <div class="wl-feature-card">
                <div class="wl-feature-icon fi-blue"><i class="ti ti-users"></i></div>
                <div class="wl-feature-title">Kolaborasi Tim Real-time</div>
                <div class="wl-feature-desc">Tugaskan bug ke anggota tim, tambahkan komentar, dan pantau perkembangan tanpa harus rapat panjang.</div>
            </div>

            <div class="wl-feature-card">
                <div class="wl-feature-icon fi-green"><i class="ti ti-chart-bar"></i></div>
                <div class="wl-feature-title">Laporan &amp; Analitik</div>
                <div class="wl-feature-desc">Dashboard analitik visual yang membantu manajer memahami tren bug, beban kerja tim, dan kecepatan resolusi.</div>
            </div>

            <div class="wl-feature-card">
                <div class="wl-feature-icon fi-purple"><i class="ti ti-bell"></i></div>
                <div class="wl-feature-title">Notifikasi Cerdas</div>
                <div class="wl-feature-desc">Dapatkan notifikasi tepat waktu via email atau aplikasi saat ada pembaruan pada bug yang Anda ikuti.</div>
            </div>

            <div class="wl-feature-card">
                <div class="wl-feature-icon fi-orange"><i class="ti ti-lock"></i></div>
                <div class="wl-feature-title">Kontrol Akses &amp; Peran</div>
                <div class="wl-feature-desc">Atur siapa yang bisa melihat, membuat, atau menyelesaikan bug dengan sistem peran berbasis proyek yang fleksibel.</div>
            </div>

            <div class="wl-feature-card">
                <div class="wl-feature-icon fi-teal"><i class="ti ti-history"></i></div>
                <div class="wl-feature-title">Riwayat &amp; Audit Log</div>
                <div class="wl-feature-desc">Setiap perubahan tercatat rapi. Lihat siapa yang mengubah apa dan kapan — transparan dan dapat diaudit kapan saja.</div>
            </div>

        </div>
    </div>
</section>


{{-- ══════════════════════════════════════════
     CARA KERJA
══════════════════════════════════════════ --}}
<section class="wl-section wl-section-alt" id="cara-kerja">
    <div class="container">
        <div class="wl-section-head center">
            <span class="wl-section-label">Cara Kerja</span>
            <h2 class="wl-section-title">Mulai dalam empat langkah mudah</h2>
            <p class="wl-section-sub">Tidak perlu konfigurasi rumit. Tim Anda bisa langsung produktif hari ini.</p>
        </div>

        <div class="wl-steps">
            <div class="wl-step">
                <div class="wl-step-num">1</div>
                <div class="wl-step-title">Buat Akun</div>
                <div class="wl-step-desc">Daftar gratis dalam 30 detik. Tidak perlu kartu kredit untuk memulai.</div>
            </div>
            <div class="wl-step">
                <div class="wl-step-num">2</div>
                <div class="wl-step-title">Buat Proyek</div>
                <div class="wl-step-desc">Atur proyek dan undang anggota tim Anda dengan satu tautan.</div>
            </div>
            <div class="wl-step">
                <div class="wl-step-num">3</div>
                <div class="wl-step-title">Laporkan Bug</div>
                <div class="wl-step-desc">Isi formulir laporan bug dengan detail, prioritas, dan tetapkan ke anggota tim.</div>
            </div>
            <div class="wl-step">
                <div class="wl-step-num">4</div>
                <div class="wl-step-title">Selesaikan &amp; Pantau</div>
                <div class="wl-step-desc">Lacak kemajuan di dashboard dan rayakan setiap bug yang berhasil diselesaikan.</div>
            </div>
        </div>
    </div>
</section>


{{-- ══════════════════════════════════════════
     TESTIMONI
══════════════════════════════════════════ --}}
<section class="wl-section" id="testimoni">
    <div class="container">
        <div class="wl-section-head center">
            <span class="wl-section-label">Testimoni</span>
            <h2 class="wl-section-title">Dipercaya oleh tim yang peduli kualitas</h2>
        </div>

        <div class="wl-testimonials">

            <div class="wl-testi-card">
                <div class="wl-testi-stars">
                    <i class="ti ti-star-filled"></i><i class="ti ti-star-filled"></i>
                    <i class="ti ti-star-filled"></i><i class="ti ti-star-filled"></i>
                    <i class="ti ti-star-filled"></i>
                </div>
                <p class="wl-testi-text">"Sebelumnya kami pakai spreadsheet untuk melacak bug — kacau sekali. Sejak pakai sistem ini, seluruh tim QA kami jauh lebih terorganisir dan waktu resolusi berkurang hampir 40%."</p>
                <div class="wl-testi-author">
                    <div class="wl-testi-avatar" style="background: linear-gradient(135deg, #EF4444, #F97316);">SR</div>
                    <div>
                        <div class="wl-testi-name">Sari Rahayu</div>
                        <div class="wl-testi-role">QA Lead &middot; Startup Fintech</div>
                    </div>
                </div>
            </div>

            <div class="wl-testi-card">
                <div class="wl-testi-stars">
                    <i class="ti ti-star-filled"></i><i class="ti ti-star-filled"></i>
                    <i class="ti ti-star-filled"></i><i class="ti ti-star-filled"></i>
                    <i class="ti ti-star-filled"></i>
                </div>
                <p class="wl-testi-text">"Fitur laporan dan analitiknya luar biasa. Saya bisa melihat bottleneck tim dengan cepat dan mengambil keputusan berbasis data, bukan asumsi."</p>
                <div class="wl-testi-author">
                    <div class="wl-testi-avatar" style="background: linear-gradient(135deg, #3B82F6, #8B5CF6);">BP</div>
                    <div>
                        <div class="wl-testi-name">Budi Prasetyo</div>
                        <div class="wl-testi-role">Engineering Manager &middot; Perusahaan E-commerce</div>
                    </div>
                </div>
            </div>

            <div class="wl-testi-card">
                <div class="wl-testi-stars">
                    <i class="ti ti-star-filled"></i><i class="ti ti-star-filled"></i>
                    <i class="ti ti-star-filled"></i><i class="ti ti-star-filled"></i>
                    <i class="ti ti-star-half-filled"></i>
                </div>
                <p class="wl-testi-text">"Sebagai manajer proyek, saya perlu visibilitas penuh. Dashboard-nya bersih, mudah dipahami, dan tidak perlu pelatihan panjang untuk tim yang baru bergabung."</p>
                <div class="wl-testi-author">
                    <div class="wl-testi-avatar" style="background: linear-gradient(135deg, #10B981, #14B8A6);">DW</div>
                    <div>
                        <div class="wl-testi-name">Dewi Wulandari</div>
                        <div class="wl-testi-role">Project Manager &middot; Konsultan IT</div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>


{{-- ══════════════════════════════════════════
     CTA BANNER
══════════════════════════════════════════ --}}
<section class="wl-section wl-section-alt" id="harga">
    <div class="container">
        <div class="wl-cta-banner">
            <div class="wl-cta-banner-inner">
                <h2>Siap meningkatkan kualitas<br>produk Anda?</h2>
                <p>Bergabunglah dengan ratusan tim yang sudah menggunakan platform ini untuk mengirimkan produk tanpa bug lebih cepat.</p>
                <div class="wl-cta-actions">
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn btn-white" style="padding:13px 28px; font-size:14px;">
                            <i class="ti ti-rocket"></i>
                            Mulai Gratis Sekarang
                        </a>
                    @endif
                    <a href="{{ route('login') }}" class="btn btn-ghost-white" style="padding:13px 28px; font-size:14px;">
                        <i class="ti ti-login"></i>
                        Sudah punya akun? Masuk
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>


{{-- ══════════════════════════════════════════
     FOOTER
══════════════════════════════════════════ --}}
<footer class="wl-footer">
    <div class="container">
        <div class="wl-footer-grid">

            {{-- Brand --}}
            <div>
                <div class="wl-footer-brand-name">
                    <div class="wl-footer-brand-icon"><i class="ti ti-bug"></i></div>
                    {{ config('app.name', 'BugTrack') }}
                </div>
                <p class="wl-footer-brand-desc">
                    Platform manajemen bug yang membantu tim pengembang melacak, mengelola, dan menyelesaikan masalah dengan lebih efisien.
                </p>
            </div>

            {{-- Produk --}}
            <div>
                <div class="wl-footer-col-title">Produk</div>
                <ul class="wl-footer-links">
                    <li><a href="#fitur">Fitur</a></li>
                    <li><a href="#cara-kerja">Cara Kerja</a></li>
                    <li><a href="#harga">Harga</a></li>
                    <li><a href="#">Changelog</a></li>
                    <li><a href="#">Roadmap</a></li>
                </ul>
            </div>

            {{-- Perusahaan --}}
            <div>
                <div class="wl-footer-col-title">Perusahaan</div>
                <ul class="wl-footer-links">
                    <li><a href="#">Tentang Kami</a></li>
                    <li><a href="#">Blog</a></li>
                    <li><a href="#">Karir</a></li>
                    <li><a href="#">Hubungi Kami</a></li>
                </ul>
            </div>

            {{-- Legal --}}
            <div>
                <div class="wl-footer-col-title">Legal</div>
                <ul class="wl-footer-links">
                    <li><a href="#">Syarat &amp; Ketentuan</a></li>
                    <li><a href="#">Kebijakan Privasi</a></li>
                    <li><a href="#">Keamanan Data</a></li>
                    <li><a href="#">Cookie Policy</a></li>
                </ul>
            </div>

        </div>

        <div class="wl-footer-bottom">
            <p class="wl-footer-copy">
                &copy; {{ date('Y') }} {{ config('app.name', 'BugTrack') }}. Hak cipta dilindungi.
                Dibuat dengan <span style="color:#EF4444;">&#9829;</span> menggunakan
                <a href="https://laravel.com" target="_blank" rel="noopener">Laravel</a>.
            </p>
            <div class="wl-footer-social">
                <a href="#" class="wl-social-btn" aria-label="Twitter/X">
                    <i class="ti ti-brand-x"></i>
                </a>
                <a href="#" class="wl-social-btn" aria-label="GitHub">
                    <i class="ti ti-brand-github"></i>
                </a>
                <a href="#" class="wl-social-btn" aria-label="LinkedIn">
                    <i class="ti ti-brand-linkedin"></i>
                </a>
            </div>
        </div>

    </div>
</footer>


{{-- ══════════════════════════════════════════
     SCRIPTS
══════════════════════════════════════════ --}}
<script>
    /* Mobile nav toggle */
    function toggleMobileNav() {
        const nav  = document.getElementById('mobileNav');
        const icon = document.getElementById('hamIcon');
        const open = nav.classList.toggle('open');
        icon.className = open ? 'ti ti-x' : 'ti ti-menu-2';
    }

    /* Smooth scroll for anchor links */
    document.querySelectorAll('a[href^="#"]').forEach(a => {
        a.addEventListener('click', function(e) {
            const id = this.getAttribute('href');
            if (id === '#') return;
            const el = document.querySelector(id);
            if (el) {
                e.preventDefault();
                el.scrollIntoView({ behavior: 'smooth', block: 'start' });
                /* close mobile nav if open */
                document.getElementById('mobileNav').classList.remove('open');
                document.getElementById('hamIcon').className = 'ti ti-menu-2';
            }
        });
    });

    /* Navbar active state on scroll */
    const sections = document.querySelectorAll('section[id], div[id]');
    const navLinks = document.querySelectorAll('.wl-nav-link');
    window.addEventListener('scroll', () => {
        let current = '';
        sections.forEach(s => {
            if (window.scrollY >= s.offsetTop - 80) current = s.id;
        });
        navLinks.forEach(l => {
            l.style.color = l.getAttribute('href') === '#' + current ? '#1E293B' : '';
            l.style.fontWeight = l.getAttribute('href') === '#' + current ? '600' : '';
        });
    }, { passive: true });
</script>

</body>
</html>