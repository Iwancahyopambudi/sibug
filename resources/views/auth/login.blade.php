<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk — {{ config('app.name', 'BugTrack') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Tabler Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --navy:   #0F172A;
            --navy-2: #1E293B;
            --red:    #EF4444;
            --red-dk: #DC2626;
            --red-lt: #FEE2E2;
            --slate:  #64748B;
            --border: #E2E8F0;
            --bg:     #F8FAFC;
            --font:   'Figtree', sans-serif;
        }

        html, body {
            height: 100%;
            font-family: var(--font);
            font-size: 14px;
            background: var(--bg);
            color: var(--navy-2);
        }

        /* ─── LAYOUT ─── */
        .login-shell {
            display: flex;
            min-height: 100vh;
        }

        /* ─── LEFT PANEL (branding) ─── */
        .login-left {
            width: 44%;
            background: var(--navy);
            display: flex;
            flex-direction: column;
            padding: 48px;
            position: relative;
            overflow: hidden;
        }

        /* grid overlay */
        .login-left::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.03) 1px, transparent 1px);
            background-size: 44px 44px;
            pointer-events: none;
        }
        /* red glow */
        .login-left::after {
            content: '';
            position: absolute;
            bottom: -100px;
            right: -100px;
            width: 420px;
            height: 420px;
            background: radial-gradient(circle, rgba(239,68,68,0.2) 0%, transparent 65%);
            pointer-events: none;
        }

        .login-left-content {
            position: relative;
            z-index: 1;
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        /* Logo top-left */
        .login-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }
        .login-brand-icon {
            width: 36px;
            height: 36px;
            background: var(--red);
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-brand-icon i { font-size: 19px; color: #fff; }
        .login-brand-name {
            font-size: 16px;
            font-weight: 700;
            color: #fff;
            letter-spacing: -0.01em;
        }
        .login-brand-sub {
            font-size: 10px;
            color: rgba(255,255,255,0.35);
            font-weight: 400;
            display: block;
            margin-top: 1px;
        }

        /* Center content */
        .login-left-mid {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 40px 0;
        }
        .login-left-eyebrow {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: #EF4444;
            margin-bottom: 16px;
        }
        .login-left-heading {
            font-size: clamp(26px, 3vw, 36px);
            font-weight: 800;
            color: #fff;
            line-height: 1.2;
            letter-spacing: -0.025em;
            margin-bottom: 16px;
        }
        .login-left-heading span { color: #EF4444; }
        .login-left-desc {
            font-size: 14px;
            color: rgba(255,255,255,0.5);
            line-height: 1.75;
            max-width: 340px;
            margin-bottom: 36px;
        }

        /* Feature bullets */
        .login-features {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }
        .login-feature {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .login-feature-icon {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.09);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .login-feature-icon i { font-size: 16px; color: rgba(255,255,255,0.55); }
        .login-feature-text {
            font-size: 13px;
            color: rgba(255,255,255,0.55);
            line-height: 1.4;
        }
        .login-feature-text strong {
            display: block;
            color: rgba(255,255,255,0.8);
            font-weight: 600;
            margin-bottom: 1px;
        }

        /* Bottom note */
        .login-left-footer {
            font-size: 12px;
            color: rgba(255,255,255,0.2);
        }

        /* ─── RIGHT PANEL (form) ─── */
        .login-right {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 24px;
            background: var(--bg);
        }
        .login-form-wrap {
            width: 100%;
            max-width: 420px;
        }

        /* Header */
        .login-form-header {
            margin-bottom: 32px;
        }
        .login-form-title {
            font-size: 22px;
            font-weight: 800;
            color: var(--navy);
            letter-spacing: -0.02em;
            margin-bottom: 6px;
        }
        .login-form-sub {
            font-size: 13px;
            color: var(--slate);
        }

        /* Session Status */
        .session-status {
            background: #D1FAE5;
            border: 1px solid #6EE7B7;
            color: #065F46;
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 13px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* Form groups */
        .form-group {
            margin-bottom: 18px;
        }
        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--navy-2);
            margin-bottom: 6px;
        }
        .form-input-wrap {
            position: relative;
        }
        .form-input-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 16px;
            color: #94A3B8;
            pointer-events: none;
        }
        .form-input {
            width: 100%;
            height: 42px;
            padding: 0 14px 0 38px;
            border: 1.5px solid var(--border);
            border-radius: 8px;
            font-size: 14px;
            font-family: var(--font);
            color: var(--navy-2);
            background: #fff;
            outline: none;
            transition: border-color 0.15s, box-shadow 0.15s;
        }
        .form-input:focus {
            border-color: var(--red);
            box-shadow: 0 0 0 3px rgba(239,68,68,0.1);
        }
        .form-input::placeholder { color: #CBD5E1; }

        /* Password toggle */
        .form-input-pw { padding-right: 42px; }
        .pw-toggle {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 17px;
            color: #94A3B8;
            cursor: pointer;
            background: none;
            border: none;
            padding: 2px;
            line-height: 1;
            transition: color 0.15s;
        }
        .pw-toggle:hover { color: var(--slate); }

        /* Error messages */
        .form-error {
            margin-top: 5px;
            font-size: 12px;
            color: var(--red);
            display: flex;
            align-items: center;
            gap: 4px;
        }
        .form-error i { font-size: 13px; }

        /* Remember me row */
        .form-check-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 22px;
        }
        .form-check-label {
            display: flex;
            align-items: center;
            gap: 7px;
            cursor: pointer;
            font-size: 13px;
            color: var(--slate);
            user-select: none;
        }
        .form-check-input {
            width: 15px;
            height: 15px;
            border: 1.5px solid var(--border);
            border-radius: 4px;
            accent-color: var(--red);
            cursor: pointer;
        }
        .forgot-link {
            font-size: 13px;
            color: var(--red);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.15s;
        }
        .forgot-link:hover { color: var(--red-dk); text-decoration: underline; }

        /* Submit button */
        .btn-login {
            width: 100%;
            height: 44px;
            background: var(--red);
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 700;
            font-family: var(--font);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: background 0.18s, transform 0.15s;
            letter-spacing: 0.01em;
        }
        .btn-login:hover {
            background: var(--red-dk);
            transform: translateY(-1px);
        }
        .btn-login:active { transform: translateY(0); }

        /* Divider */
        .form-divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 22px 0;
        }
        .form-divider-line {
            flex: 1;
            height: 1px;
            background: var(--border);
        }
        .form-divider-text {
            font-size: 12px;
            color: #CBD5E1;
            white-space: nowrap;
        }

        /* Register link */
        .login-register-row {
            text-align: center;
            font-size: 13px;
            color: var(--slate);
            margin-top: 20px;
        }
        .login-register-row a {
            color: var(--red);
            font-weight: 600;
            text-decoration: none;
            transition: color 0.15s;
        }
        .login-register-row a:hover { color: var(--red-dk); text-decoration: underline; }

        /* Back to home */
        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 12px;
            color: var(--slate);
            text-decoration: none;
            margin-top: 24px;
            transition: color 0.15s;
        }
        .back-link:hover { color: var(--navy-2); }

        /* ─── RESPONSIVE ─── */
        @media (max-width: 768px) {
            .login-left { display: none; }
            .login-right { padding: 32px 20px; }
        }
    </style>
</head>
<body>

<div class="login-shell">

    {{-- ═══ LEFT PANEL ═══ --}}
    <div class="login-left">
        <div class="login-left-content">

            {{-- Logo --}}
            <a href="/" class="login-brand">
                <div class="login-brand-icon"><i class="ti ti-bug"></i></div>
                <div>
                    <span class="login-brand-name">{{ config('app.name', 'BugTrack') }}</span>
                    <span class="login-brand-sub">Sistem Bug Report</span>
                </div>
            </a>

            {{-- Center copy --}}
            <div class="login-left-mid">
                <div class="login-left-eyebrow">Platform Manajemen Bug</div>
                <h2 class="login-left-heading">
                    Selesaikan bug<br>lebih cepat <span>bersama</span><br>tim Anda
                </h2>
                <p class="login-left-desc">
                    Satu platform terpadu untuk melaporkan, melacak, dan menyelesaikan setiap bug — dari critical hingga minor.
                </p>

                <div class="login-features">
                    <div class="login-feature">
                        <div class="login-feature-icon"><i class="ti ti-bolt"></i></div>
                        <div class="login-feature-text">
                            <strong>Pelaporan Instan</strong>
                            Laporkan bug dalam hitungan detik
                        </div>
                    </div>
                    <div class="login-feature">
                        <div class="login-feature-icon"><i class="ti ti-users"></i></div>
                        <div class="login-feature-text">
                            <strong>Kolaborasi Tim</strong>
                            Tugaskan dan pantau progres bersama
                        </div>
                    </div>
                    <div class="login-feature">
                        <div class="login-feature-icon"><i class="ti ti-chart-bar"></i></div>
                        <div class="login-feature-text">
                            <strong>Analitik Real-time</strong>
                            Dashboard visual untuk keputusan lebih cepat
                        </div>
                    </div>
                </div>
            </div>

            <div class="login-left-footer">
                &copy; {{ date('Y') }} {{ config('app.name', 'BugTrack') }}. Hak cipta dilindungi.
            </div>

        </div>
    </div>

    {{-- ═══ RIGHT PANEL ═══ --}}
    <div class="login-right">
        <div class="login-form-wrap">

            {{-- Form header --}}
            <div class="login-form-header">
                <h1 class="login-form-title">Selamat datang kembali 👋</h1>
                <p class="login-form-sub">Masuk ke akun Anda untuk melanjutkan</p>
            </div>

            {{-- Session Status --}}
            @if (session('status'))
                <div class="session-status">
                    <i class="ti ti-circle-check" style="font-size:16px;"></i>
                    {{ session('status') }}
                </div>
            @endif

            {{-- FORM --}}
            <form method="POST" action="{{ route('login') }}">
                @csrf

                {{-- Email --}}
                <div class="form-group">
                    <label for="email" class="form-label">Alamat Email</label>
                    <div class="form-input-wrap">
                        <i class="ti ti-mail form-input-icon"></i>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            class="form-input"
                            placeholder="nama@perusahaan.com"
                            required
                            autofocus
                            autocomplete="username"
                        />
                    </div>
                    @error('email')
                        <div class="form-error">
                            <i class="ti ti-alert-circle"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- Password --}}
                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <div class="form-input-wrap">
                        <i class="ti ti-lock form-input-icon"></i>
                        <input
                            id="password"
                            type="password"
                            name="password"
                            class="form-input form-input-pw"
                            placeholder="Masukkan password Anda"
                            required
                            autocomplete="current-password"
                        />
                        <button type="button" class="pw-toggle" onclick="togglePassword()" id="pwToggleBtn" title="Tampilkan password">
                            <i class="ti ti-eye" id="pwIcon"></i>
                        </button>
                    </div>
                    @error('password')
                        <div class="form-error">
                            <i class="ti ti-alert-circle"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- Remember me + Forgot password --}}
                <div class="form-check-row">
                    <label for="remember_me" class="form-check-label">
                        <input id="remember_me" type="checkbox" name="remember" class="form-check-input" />
                        Ingat saya
                    </label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="forgot-link">
                            Lupa password?
                        </a>
                    @endif
                </div>

                {{-- Submit --}}
                <button type="submit" class="btn-login">
                    <i class="ti ti-login" style="font-size:16px;"></i>
                    Masuk ke Dashboard
                </button>

                {{-- Register link --}}
                @if (Route::has('register'))
                    <div class="login-register-row">
                        Belum punya akun?
                        <a href="{{ route('register') }}">Daftar sekarang</a>
                    </div>
                @endif

                {{-- Back to home --}}
                <div style="text-align:center;">
                    <a href="/" class="back-link">
                        <i class="ti ti-arrow-left" style="font-size:13px;"></i>
                        Kembali ke halaman utama
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>

<script>
    function togglePassword() {
        const input = document.getElementById('password');
        const icon  = document.getElementById('pwIcon');
        if (input.type === 'password') {
            input.type = 'text';
            icon.className = 'ti ti-eye-off';
        } else {
            input.type = 'password';
            icon.className = 'ti ti-eye';
        }
    }
</script>

</body>
</html>