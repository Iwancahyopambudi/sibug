<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Daftar Akun — {{ config('app.name', 'BugTrack') }}</title>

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
            min-height: 100%;
            font-family: var(--font);
            font-size: 14px;
            background: var(--bg);
            color: var(--navy-2);
        }

        /* ─── LAYOUT ─── */
        .reg-shell {
            display: flex;
            min-height: 100vh;
        }

        /* ─── LEFT PANEL ─── */
        .reg-left {
            width: 40%;
            background: var(--navy);
            display: flex;
            flex-direction: column;
            padding: 48px;
            position: relative;
            overflow: hidden;
            flex-shrink: 0;
        }
        .reg-left::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.03) 1px, transparent 1px);
            background-size: 44px 44px;
            pointer-events: none;
        }
        .reg-left::after {
            content: '';
            position: absolute;
            top: -80px;
            left: -80px;
            width: 380px;
            height: 380px;
            background: radial-gradient(circle, rgba(239,68,68,0.18) 0%, transparent 65%);
            pointer-events: none;
        }
        .reg-left-content {
            position: relative;
            z-index: 1;
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        /* Brand */
        .reg-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }
        .reg-brand-icon {
            width: 36px;
            height: 36px;
            background: var(--red);
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .reg-brand-icon i { font-size: 19px; color: #fff; }
        .reg-brand-name {
            font-size: 16px;
            font-weight: 700;
            color: #fff;
            letter-spacing: -0.01em;
        }
        .reg-brand-sub {
            display: block;
            font-size: 10px;
            color: rgba(255,255,255,0.35);
            font-weight: 400;
            margin-top: 1px;
        }

        /* Mid content */
        .reg-left-mid {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 40px 0;
        }
        .reg-left-eyebrow {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--red);
            margin-bottom: 16px;
        }
        .reg-left-heading {
            font-size: clamp(24px, 2.8vw, 34px);
            font-weight: 800;
            color: #fff;
            line-height: 1.2;
            letter-spacing: -0.025em;
            margin-bottom: 14px;
        }
        .reg-left-heading span { color: var(--red); }
        .reg-left-desc {
            font-size: 13px;
            color: rgba(255,255,255,0.45);
            line-height: 1.75;
            max-width: 300px;
            margin-bottom: 32px;
        }

        /* Steps */
        .reg-steps {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }
        .reg-step {
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }
        .reg-step-num {
            width: 26px;
            height: 26px;
            border-radius: 50%;
            background: rgba(239,68,68,0.18);
            border: 1px solid rgba(239,68,68,0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            font-weight: 700;
            color: #FCA5A5;
            flex-shrink: 0;
            margin-top: 1px;
        }
        .reg-step-text {
            font-size: 13px;
            color: rgba(255,255,255,0.5);
            line-height: 1.5;
        }
        .reg-step-text strong {
            display: block;
            color: rgba(255,255,255,0.8);
            font-weight: 600;
            margin-bottom: 1px;
        }

        .reg-left-footer {
            font-size: 12px;
            color: rgba(255,255,255,0.2);
        }

        /* ─── RIGHT PANEL ─── */
        .reg-right {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 24px;
            background: var(--bg);
            overflow-y: auto;
        }
        .reg-form-wrap {
            width: 100%;
            max-width: 460px;
        }

        /* Header */
        .reg-form-header {
            margin-bottom: 28px;
        }
        .reg-form-title {
            font-size: 22px;
            font-weight: 800;
            color: var(--navy);
            letter-spacing: -0.02em;
            margin-bottom: 6px;
        }
        .reg-form-sub {
            font-size: 13px;
            color: var(--slate);
        }

        /* Form groups */
        .form-group { margin-bottom: 16px; }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }
        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--navy-2);
            margin-bottom: 6px;
        }
        .form-input-wrap { position: relative; }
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
        .form-input.input-valid {
            border-color: #10B981;
            box-shadow: 0 0 0 3px rgba(16,185,129,0.08);
        }
        .form-input.input-error-state {
            border-color: var(--red);
            box-shadow: 0 0 0 3px rgba(239,68,68,0.08);
        }
        .form-input::placeholder { color: #CBD5E1; }
        .form-input-pw { padding-right: 42px; }

        /* Password toggle */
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

        /* Validation icon */
        .form-input-check {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 16px;
            color: #10B981;
            pointer-events: none;
            display: none;
        }

        /* Error message */
        .form-error {
            margin-top: 5px;
            font-size: 12px;
            color: var(--red);
            display: flex;
            align-items: center;
            gap: 4px;
        }
        .form-error i { font-size: 13px; flex-shrink: 0; }

        /* Password strength */
        .pw-strength-wrap {
            margin-top: 8px;
        }
        .pw-strength-bars {
            display: flex;
            gap: 4px;
            margin-bottom: 4px;
        }
        .pw-bar {
            flex: 1;
            height: 3px;
            border-radius: 99px;
            background: var(--border);
            transition: background 0.25s;
        }
        .pw-bar.weak     { background: #EF4444; }
        .pw-bar.fair     { background: #F59E0B; }
        .pw-bar.strong   { background: #10B981; }
        .pw-strength-text {
            font-size: 11px;
            color: var(--slate);
        }

        /* Password match indicator */
        .pw-match {
            margin-top: 5px;
            font-size: 12px;
            display: none;
            align-items: center;
            gap: 4px;
        }
        .pw-match.match    { display: flex; color: #10B981; }
        .pw-match.no-match { display: flex; color: var(--red); }

        /* Terms note */
        .form-terms {
            font-size: 12px;
            color: var(--slate);
            line-height: 1.6;
            margin-bottom: 18px;
            padding: 12px 14px;
            background: #F8FAFC;
            border: 1px solid var(--border);
            border-radius: 8px;
        }
        .form-terms a { color: var(--red); text-decoration: none; font-weight: 500; }
        .form-terms a:hover { text-decoration: underline; }

        /* Submit button */
        .btn-register {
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
            margin-bottom: 16px;
        }
        .btn-register:hover {
            background: var(--red-dk);
            transform: translateY(-1px);
        }
        .btn-register:active { transform: translateY(0); }

        /* Login link */
        .reg-login-row {
            text-align: center;
            font-size: 13px;
            color: var(--slate);
        }
        .reg-login-row a {
            color: var(--red);
            font-weight: 600;
            text-decoration: none;
            transition: color 0.15s;
        }
        .reg-login-row a:hover { color: var(--red-dk); text-decoration: underline; }

        /* Back link */
        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 12px;
            color: var(--slate);
            text-decoration: none;
            margin-top: 20px;
            transition: color 0.15s;
        }
        .back-link:hover { color: var(--navy-2); }

        /* ─── RESPONSIVE ─── */
        @media (max-width: 768px) {
            .reg-left { display: none; }
            .reg-right { padding: 32px 20px; }
            .form-row { grid-template-columns: 1fr; gap: 0; }
        }
    </style>
</head>
<body>

<div class="reg-shell">

    {{-- ═══ LEFT PANEL ═══ --}}
    <div class="reg-left">
        <div class="reg-left-content">

            <a href="/" class="reg-brand">
                <div class="reg-brand-icon"><i class="ti ti-bug"></i></div>
                <div>
                    <span class="reg-brand-name">{{ config('app.name', 'BugTrack') }}</span>
                    <span class="reg-brand-sub">Sistem Bug Report</span>
                </div>
            </a>

            <div class="reg-left-mid">
                <div class="reg-left-eyebrow">Bergabung Sekarang</div>
                <h2 class="reg-left-heading">
                    Mulai kelola<br>bug dengan <span>lebih</span><br>terstruktur
                </h2>
                <p class="reg-left-desc">
                    Buat akun gratis dan undang tim Anda. Tidak perlu kartu kredit, tidak ada batasan waktu uji coba.
                </p>

                <div class="reg-steps">
                    <div class="reg-step">
                        <div class="reg-step-num">1</div>
                        <div class="reg-step-text">
                            <strong>Buat Akun</strong>
                            Daftar dalam 30 detik, langsung aktif
                        </div>
                    </div>
                    <div class="reg-step">
                        <div class="reg-step-num">2</div>
                        <div class="reg-step-text">
                            <strong>Buat Proyek</strong>
                            Atur tim dan proyek pertama Anda
                        </div>
                    </div>
                    <div class="reg-step">
                        <div class="reg-step-num">3</div>
                        <div class="reg-step-text">
                            <strong>Mulai Melacak Bug</strong>
                            Laporkan dan selesaikan bug bersama tim
                        </div>
                    </div>
                </div>
            </div>

            <div class="reg-left-footer">
                &copy; {{ date('Y') }} {{ config('app.name', 'BugTrack') }}. Hak cipta dilindungi.
            </div>

        </div>
    </div>

    {{-- ═══ RIGHT PANEL ═══ --}}
    <div class="reg-right">
        <div class="reg-form-wrap">

            <div class="reg-form-header">
                <h1 class="reg-form-title">Buat akun baru ✨</h1>
                <p class="reg-form-sub">Isi formulir di bawah untuk memulai perjalanan Anda</p>
            </div>

            <form method="POST" action="{{ route('register') }}" id="regForm">
                @csrf

                {{-- Name --}}
                <div class="form-group">
                    <label for="name" class="form-label">Nama Lengkap</label>
                    <div class="form-input-wrap">
                        <i class="ti ti-user form-input-icon"></i>
                        <input
                            id="name"
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            class="form-input {{ $errors->get('name') ? 'input-error-state' : '' }}"
                            placeholder="Nama lengkap Anda"
                            required
                            autofocus
                            autocomplete="name"
                        />
                    </div>
                    @error('name')
                        <div class="form-error">
                            <i class="ti ti-alert-circle"></i> {{ $message }}
                        </div>
                    @enderror
                </div>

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
                            class="form-input {{ $errors->get('email') ? 'input-error-state' : '' }}"
                            placeholder="nama@perusahaan.com"
                            required
                            autocomplete="username"
                        />
                    </div>
                    @error('email')
                        <div class="form-error">
                            <i class="ti ti-alert-circle"></i> {{ $message }}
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
                            class="form-input form-input-pw {{ $errors->get('password') ? 'input-error-state' : '' }}"
                            placeholder="Minimal 8 karakter"
                            required
                            autocomplete="new-password"
                            oninput="checkStrength(this.value)"
                        />
                        <button type="button" class="pw-toggle" onclick="togglePw('password','icon1')" title="Tampilkan password">
                            <i class="ti ti-eye" id="icon1"></i>
                        </button>
                    </div>
                    {{-- Strength meter --}}
                    <div class="pw-strength-wrap" id="strengthWrap" style="display:none;">
                        <div class="pw-strength-bars">
                            <div class="pw-bar" id="bar1"></div>
                            <div class="pw-bar" id="bar2"></div>
                            <div class="pw-bar" id="bar3"></div>
                            <div class="pw-bar" id="bar4"></div>
                        </div>
                        <span class="pw-strength-text" id="strengthText">Lemah</span>
                    </div>
                    @error('password')
                        <div class="form-error">
                            <i class="ti ti-alert-circle"></i> {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- Confirm Password --}}
                <div class="form-group">
                    <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                    <div class="form-input-wrap">
                        <i class="ti ti-lock-check form-input-icon"></i>
                        <input
                            id="password_confirmation"
                            type="password"
                            name="password_confirmation"
                            class="form-input form-input-pw {{ $errors->get('password_confirmation') ? 'input-error-state' : '' }}"
                            placeholder="Ulangi password Anda"
                            required
                            autocomplete="new-password"
                            oninput="checkMatch()"
                        />
                        <button type="button" class="pw-toggle" onclick="togglePw('password_confirmation','icon2')" title="Tampilkan password">
                            <i class="ti ti-eye" id="icon2"></i>
                        </button>
                    </div>
                    <div class="pw-match" id="pwMatch">
                        <i class="ti ti-circle-check"></i>
                        <span id="pwMatchText">Password cocok</span>
                    </div>
                    @error('password_confirmation')
                        <div class="form-error">
                            <i class="ti ti-alert-circle"></i> {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- Terms note --}}
                <div class="form-terms">
                    Dengan mendaftar, Anda menyetujui
                    <a href="#">Syarat &amp; Ketentuan</a> serta
                    <a href="#">Kebijakan Privasi</a> kami.
                </div>

                {{-- Submit --}}
                <button type="submit" class="btn-register">
                    <i class="ti ti-user-plus" style="font-size:16px;"></i>
                    Buat Akun Sekarang
                </button>

                {{-- Already registered --}}
                <div class="reg-login-row">
                    Sudah punya akun?
                    <a href="{{ route('login') }}">Masuk di sini</a>
                </div>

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
    /* Show/hide password */
    function togglePw(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon  = document.getElementById(iconId);
        if (input.type === 'password') {
            input.type = 'text';
            icon.className = 'ti ti-eye-off';
        } else {
            input.type = 'password';
            icon.className = 'ti ti-eye';
        }
    }

    /* Password strength meter */
    function checkStrength(val) {
        const wrap = document.getElementById('strengthWrap');
        const bars = [document.getElementById('bar1'), document.getElementById('bar2'),
                      document.getElementById('bar3'), document.getElementById('bar4')];
        const text = document.getElementById('strengthText');

        if (!val) { wrap.style.display = 'none'; return; }
        wrap.style.display = 'block';

        let score = 0;
        if (val.length >= 8)                    score++;
        if (/[A-Z]/.test(val))                  score++;
        if (/[0-9]/.test(val))                  score++;
        if (/[^A-Za-z0-9]/.test(val))           score++;

        const levels = [
            { cls: 'weak',   label: 'Lemah',    color: '#EF4444' },
            { cls: 'fair',   label: 'Cukup',    color: '#F59E0B' },
            { cls: 'strong', label: 'Kuat',     color: '#10B981' },
            { cls: 'strong', label: 'Sangat Kuat', color: '#10B981' },
        ];
        const lvl = levels[score - 1] || levels[0];

        bars.forEach((b, i) => {
            b.className = 'pw-bar';
            if (i < score) b.classList.add(lvl.cls);
        });
        text.textContent = lvl.label;
        text.style.color = lvl.color;

        checkMatch();
    }

    /* Password match checker */
    function checkMatch() {
        const pw   = document.getElementById('password').value;
        const cpw  = document.getElementById('password_confirmation').value;
        const el   = document.getElementById('pwMatch');
        const txt  = document.getElementById('pwMatchText');
        if (!cpw) { el.className = 'pw-match'; return; }
        if (pw === cpw) {
            el.className = 'pw-match match';
            el.querySelector('i').className = 'ti ti-circle-check';
            txt.textContent = 'Password cocok';
        } else {
            el.className = 'pw-match no-match';
            el.querySelector('i').className = 'ti ti-alert-circle';
            txt.textContent = 'Password tidak cocok';
        }
    }
</script>

</body>
</html>