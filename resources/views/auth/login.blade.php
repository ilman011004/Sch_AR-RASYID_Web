@php
    $brandName = $foundation?->name ?: config('school.foundation_name', 'Yayasan Ar-Rasyid');
    $brandLogo = $foundation?->logoUrl();
    $brandColor = $foundation ? $foundation->safeColor() : '#0f766e';
@endphp
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="referrer" content="strict-origin-when-cross-origin">
    <meta name="theme-color" content="{{ $brandColor }}">
    <title>Masuk Panel Admin — {{ $brandName }}</title>
    <link rel="icon" href="{{ $brandLogo ?: asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --adm-primary: {{ $brandColor }};
            --adm-gold: #f5b800;
            --adm-ink: #0f2537;
            --adm-text: #1e293b;
            --adm-muted: #64748b;
            --adm-line: #e2e8f0;
        }

        *, *::before, *::after { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100svh;
            display: grid;
            place-items: center;
            padding: 1.5rem 1.25rem;
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            color: var(--adm-text);
            background:
                radial-gradient(900px 460px at 8% -5%, color-mix(in srgb, var(--adm-primary) 16%, transparent), transparent 60%),
                radial-gradient(760px 420px at 96% 108%, rgba(245, 184, 0, .14), transparent 60%),
                #f1f5f9;
        }

        .adm-wrap {
            width: min(940px, 100%);
        }

        .adm-card {
            display: grid;
            grid-template-columns: 5fr 6fr;
            overflow: hidden;
            background: #fff;
            border: 1px solid rgba(15, 23, 42, .08);
            border-radius: 24px;
            box-shadow:
                0 2px 4px rgba(15, 23, 42, .04),
                0 28px 70px -20px rgba(15, 23, 42, .22);
        }

        /* ---------- Panel Kiri (Identitas & Nilai) ---------- */
        .adm-side {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            padding: 2.8rem 2.5rem 2.2rem;
            color: #fff;
            background:
                radial-gradient(460px 320px at 105% -5%, rgba(245, 184, 0, .2), transparent 65%),
                radial-gradient(420px 320px at -10% 105%, rgba(255, 255, 255, .1), transparent 65%),
                linear-gradient(155deg, #091d2c 0%, color-mix(in srgb, var(--adm-primary) 58%, #071926) 56%, var(--adm-primary) 100%);
        }

        .adm-side::before {
            content: "";
            position: absolute;
            inset: 0;
            z-index: -1;
            pointer-events: none;
            opacity: .24;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='40' height='40' viewBox='0 0 40 40'%3E%3Cg fill='white' fill-opacity='.05' stroke='white' stroke-width='.9' stroke-opacity='.55'%3E%3Crect x='5.86' y='5.86' width='28.28' height='28.28'/%3E%3Crect x='5.86' y='5.86' width='28.28' height='28.28' transform='rotate(45 20 20)'/%3E%3C/g%3E%3Cg fill='none' stroke='white' stroke-width='.9' stroke-opacity='.5'%3E%3Ccircle cx='20' cy='20' r='4.5'/%3E%3C/g%3E%3C/svg%3E");
            background-size: 54px 54px;
            -webkit-mask-image: linear-gradient(160deg, rgba(0, 0, 0, .9) 0%, transparent 72%);
            mask-image: linear-gradient(160deg, rgba(0, 0, 0, .9) 0%, transparent 72%);
        }

        .adm-brand-row {
            display: flex;
            align-items: center;
            gap: .9rem;
            margin-bottom: 2rem;
        }

        .adm-logo-box {
            width: 56px;
            height: 56px;
            border-radius: 16px;
            flex: none;
            display: grid;
            place-items: center;
            padding: 6px;
            background: rgba(255, 255, 255, .95);
            box-shadow: 0 10px 24px rgba(0, 0, 0, .22);
        }

        .adm-logo-box img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: block;
        }

        .adm-pill {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            padding: .3rem .75rem;
            border-radius: 999px;
            font-size: .72rem;
            font-weight: 700;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: #fef08a;
            background: rgba(245, 184, 0, .16);
            border: 1px solid rgba(245, 184, 0, .35);
        }

        .adm-side h2 {
            margin: 0 0 .65rem;
            font-size: clamp(1.45rem, 2.5vw, 1.8rem);
            font-weight: 800;
            line-height: 1.2;
            letter-spacing: -.02em;
            color: #fff;
        }

        .adm-side-lead {
            margin: 0 0 2rem;
            font-size: .94rem;
            line-height: 1.65;
            color: rgba(255, 255, 255, .82);
        }

        .adm-features {
            list-style: none;
            margin: 0;
            padding: 0;
            display: grid;
            gap: 1rem;
        }

        .adm-features li {
            display: flex;
            align-items: flex-start;
            gap: .8rem;
            font-size: .9rem;
            line-height: 1.45;
            color: rgba(255, 255, 255, .92);
        }

        .adm-feat-ic {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            flex: none;
            display: grid;
            place-items: center;
            color: var(--adm-gold);
            background: rgba(255, 255, 255, .1);
            border: 1px solid rgba(255, 255, 255, .15);
        }

        .adm-feat-ic svg { width: 17px; height: 17px; }

        .adm-side-foot {
            margin-top: auto;
            padding-top: 2rem;
            border-top: 1px solid rgba(255, 255, 255, .14);
            font-size: .78rem;
            color: rgba(255, 255, 255, .65);
        }

        /* ---------- Panel Kanan (Form Login) ---------- */
        .adm-main {
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 3rem 2.8rem;
            background: #fff;
        }

        .adm-kicker {
            display: inline-flex;
            align-items: center;
            gap: .45rem;
            align-self: flex-start;
            margin-bottom: .75rem;
            padding: .28rem .75rem;
            border-radius: 999px;
            font-size: .74rem;
            font-weight: 700;
            letter-spacing: .06em;
            text-transform: uppercase;
            color: var(--adm-primary);
            background: color-mix(in srgb, var(--adm-primary) 10%, #fff);
        }

        .adm-kicker svg { width: 14px; height: 14px; }

        .adm-main h1 {
            margin: 0 0 .35rem;
            font-size: clamp(1.55rem, 2.8vw, 1.9rem);
            font-weight: 800;
            letter-spacing: -.025em;
            color: var(--adm-ink);
        }

        .adm-sub {
            margin: 0 0 1.75rem;
            font-size: .94rem;
            line-height: 1.55;
            color: var(--adm-muted);
        }

        .adm-alert {
            display: flex;
            align-items: flex-start;
            gap: .65rem;
            margin-bottom: 1.25rem;
            padding: .85rem 1rem;
            border-radius: 12px;
            font-size: .88rem;
            line-height: 1.5;
        }

        .adm-alert svg { width: 18px; height: 18px; flex: none; margin-top: 2px; }

        .adm-alert.err {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .adm-alert.info {
            background: #eff6ff;
            color: #1e40af;
            border: 1px solid #bfdbfe;
        }

        .adm-field {
            margin-bottom: 1.15rem;
        }

        .adm-field label {
            display: block;
            margin-bottom: .42rem;
            font-size: .88rem;
            font-weight: 700;
            color: var(--adm-ink);
        }

        .adm-input-wrap {
            position: relative;
            display: flex;
            align-items: center;
        }

        .adm-input-ic {
            position: absolute;
            left: .95rem;
            display: grid;
            place-items: center;
            color: #94a3b8;
            pointer-events: none;
            transition: color .18s;
        }

        .adm-input-ic svg { width: 18px; height: 18px; }

        .adm-input-wrap input {
            width: 100%;
            height: 48px;
            padding: 0 1rem 0 2.75rem;
            font: 500 .95rem/1 inherit;
            color: var(--adm-text);
            background: #f8fafc;
            border: 1.5px solid var(--adm-line);
            border-radius: 12px;
            transition: background .18s, border-color .18s, box-shadow .18s;
        }

        .adm-input-wrap.has-toggle input {
            padding-right: 4.5rem;
        }

        .adm-input-wrap input::placeholder {
            color: #94a3b8;
            font-weight: 400;
        }

        .adm-input-wrap input:hover {
            border-color: #cbd5e1;
        }

        .adm-input-wrap input:focus {
            outline: none;
            background: #fff;
            border-color: var(--adm-primary);
            box-shadow: 0 0 0 4px color-mix(in srgb, var(--adm-primary) 14%, transparent);
        }

        .adm-input-wrap:focus-within .adm-input-ic {
            color: var(--adm-primary);
        }

        .adm-toggle {
            position: absolute;
            right: .5rem;
            padding: .42rem .65rem;
            border: 0;
            border-radius: 8px;
            background: transparent;
            color: var(--adm-muted);
            font: 700 .78rem/1 inherit;
            cursor: pointer;
            transition: background .15s, color .15s;
        }

        .adm-toggle:hover {
            background: rgba(15, 23, 42, .06);
            color: var(--adm-ink);
        }

        .adm-toggle:focus-visible,
        .adm-submit:focus-visible,
        .adm-back:focus-visible {
            outline: 3px solid var(--adm-gold);
            outline-offset: 2px;
        }

        .adm-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: .2rem 0 1.5rem;
        }

        .adm-check {
            display: inline-flex;
            align-items: center;
            gap: .55rem;
            font-size: .88rem;
            font-weight: 500;
            color: #475569;
            cursor: pointer;
            user-select: none;
        }

        .adm-check input {
            width: 17px;
            height: 17px;
            accent-color: var(--adm-primary);
            cursor: pointer;
        }

        .adm-submit {
            width: 100%;
            height: 50px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: .55rem;
            border: 0;
            border-radius: 12px;
            font: 700 .98rem/1 inherit;
            color: #fff;
            background: linear-gradient(135deg, var(--adm-primary), color-mix(in srgb, var(--adm-primary) 78%, #062825));
            box-shadow: 0 12px 26px -10px color-mix(in srgb, var(--adm-primary) 75%, transparent);
            cursor: pointer;
            transition: transform .18s ease, box-shadow .18s ease, filter .18s ease;
        }

        .adm-submit:hover {
            transform: translateY(-1px);
            filter: brightness(1.06);
            box-shadow: 0 16px 32px -10px color-mix(in srgb, var(--adm-primary) 85%, transparent);
        }

        .adm-submit:active {
            transform: translateY(0) scale(.99);
        }

        .adm-submit:disabled {
            opacity: .75;
            cursor: wait;
            transform: none;
        }

        .adm-submit svg { width: 18px; height: 18px; }

        .adm-foot {
            margin-top: 1.65rem;
            padding-top: 1.25rem;
            border-top: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .adm-back {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            font-size: .86rem;
            font-weight: 600;
            color: var(--adm-muted);
            text-decoration: none;
            border-radius: 6px;
            transition: color .15s;
        }

        .adm-back:hover { color: var(--adm-primary); }
        .adm-back svg { width: 16px; height: 16px; }

        .adm-sec-note {
            display: inline-flex;
            align-items: center;
            gap: .35rem;
            font-size: .78rem;
            color: #94a3b8;
        }

        .adm-sec-note svg { width: 14px; height: 14px; }

        @media (max-width: 840px) {
            body { padding: 1rem; }
            .adm-card { grid-template-columns: 1fr; max-width: 480px; margin-inline: auto; }
            .adm-side { padding: 1.75rem 1.5rem 1.5rem; }
            .adm-brand-row { margin-bottom: 1rem; }
            .adm-logo-box { width: 46px; height: 46px; border-radius: 12px; }
            .adm-side-lead { margin-bottom: 0; font-size: .88rem; }
            .adm-features, .adm-side-foot { display: none; }
            .adm-main { padding: 2rem 1.5rem 1.8rem; }
        }
    </style>
</head>
<body>
<main class="adm-wrap">
    <div class="adm-card">

        <aside class="adm-side">
            <div class="adm-brand-row">
                <div class="adm-logo-box">
                    <img src="{{ $brandLogo ?: asset('favicon.svg') }}" alt="Logo {{ $brandName }}">
                </div>
                <span class="adm-pill">Portal Manajemen</span>
            </div>

            <h2>{{ $brandName }}</h2>
            <p class="adm-side-lead">Pusat kendali terpadu untuk mengelola informasi akademik, berita, galeri, serta penerimaan peserta didik baru di seluruh jenjang.</p>

            <ul class="adm-features">
                <li>
                    <span class="adm-feat-ic" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
                    </span>
                    <span>Keamanan berbasis peran untuk Super Admin, Admin Jenjang, dan Operator.</span>
                </li>
                <li>
                    <span class="adm-feat-ic" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
                    </span>
                    <span>Verifikasi PPDB, kartu ujian seleksi, dan ekspor data pendaftar secara langsung.</span>
                </li>
                <li>
                    <span class="adm-feat-ic" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="3" rx="2"/><path d="M3 9h18"/><path d="M9 21V9"/></svg>
                    </span>
                    <span>Publikasi berita, galeri kegiatan, slider beranda, dan profil sekolah dalam satu panel.</span>
                </li>
            </ul>

            <div class="adm-side-foot">
                © {{ now()->year }} {{ $brandName }} · Sistem Informasi Sekolah
            </div>
        </aside>

        <section class="adm-main">
            <span class="adm-kicker">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="18" height="11" x="3" y="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                Akses Pengelola
            </span>
            <h1>Masuk Panel Admin</h1>
            <p class="adm-sub">Gunakan email dan kata sandi akun pengelola Anda untuk melanjutkan.</p>

            @error('email')
                <div class="adm-alert err" role="alert">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    <span>{{ $message }}</span>
                </div>
            @enderror

            @if (auth()->check() && auth()->user()->isParent())
                <div class="adm-alert info" role="status">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>
                    <span>Saat ini Anda masuk sebagai akun pendaftar (<strong>{{ auth()->user()->email }}</strong>). Masuk di bawah untuk beralih ke sesi Panel Admin.</span>
                </div>
            @endif

            <form method="post" action="{{ route('admin.login.submit') }}" id="admLoginForm">
                @csrf

                <div class="adm-field">
                    <label for="admin-email">Alamat Email</label>
                    <div class="adm-input-wrap">
                        <span class="adm-input-ic" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                        </span>
                        <input id="admin-email" type="email" name="email" value="{{ old('email') }}"
                               placeholder="admin@sekolah.sch.id" required autocomplete="username"
                               @if (! old('email')) autofocus @endif>
                    </div>
                </div>

                <div class="adm-field">
                    <label for="admin-password">Kata Sandi</label>
                    <div class="adm-input-wrap has-toggle">
                        <span class="adm-input-ic" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="11" x="3" y="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        </span>
                        <input id="admin-password" type="password" name="password"
                               placeholder="Masukkan kata sandi" required autocomplete="current-password"
                               @if (old('email')) autofocus @endif>
                        <button type="button" class="adm-toggle" data-toggle-pass aria-label="Tampilkan kata sandi">Lihat</button>
                    </div>
                </div>

                <div class="adm-row">
                    <label class="adm-check">
                        <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
                        <span>Ingat sesi saya</span>
                    </label>
                </div>

                <button type="submit" class="adm-submit" id="admSubmit">
                    <span id="admSubmitText">Masuk ke Dashboard</span>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                </button>
            </form>

            <div class="adm-foot">
                <a class="adm-back" href="{{ url('/') }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 19-7-7 7-7"/><path d="M19 12H5"/></svg>
                    <span>Kembali ke situs utama</span>
                </a>
                <span class="adm-sec-note">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                    Koneksi aman
                </span>
            </div>
        </section>

    </div>
</main>

<script>
    (function () {
        var btn = document.querySelector('[data-toggle-pass]');
        var inp = document.getElementById('admin-password');
        if (btn && inp) {
            btn.addEventListener('click', function () {
                var show = inp.type === 'password';
                inp.type = show ? 'text' : 'password';
                btn.textContent = show ? 'Tutup' : 'Lihat';
                btn.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
            });
        }

        var form = document.getElementById('admLoginForm');
        var submitBtn = document.getElementById('admSubmit');
        var submitText = document.getElementById('admSubmitText');
        if (form && submitBtn && submitText) {
            form.addEventListener('submit', function () {
                submitBtn.disabled = true;
                submitText.textContent = 'Memverifikasi...';
            });
        }
    })();
</script>
</body>
</html>
