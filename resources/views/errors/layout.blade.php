<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="referrer" content="strict-origin-when-cross-origin">
    <title>@yield('code') — @yield('title') | {{ config('school.foundation_name', 'Yayasan Ar-Rasyid') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100svh;
            display: grid;
            place-items: center;
            padding: 2rem 1.25rem;
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            color: #1e293b;
            background:
                radial-gradient(800px 420px at 10% -10%, rgba(15, 118, 110, .12), transparent 60%),
                radial-gradient(700px 380px at 95% 110%, rgba(245, 184, 0, .12), transparent 60%),
                #f8fafc;
        }
        .err-card {
            width: min(540px, 100%);
            background: #fff;
            border: 1px solid #e2e8f0;
            border-top: 5px solid #0f766e;
            border-radius: 22px;
            padding: clamp(2rem, 5vw, 3rem);
            text-align: center;
            box-shadow: 0 24px 60px -20px rgba(15, 23, 42, .14);
        }
        .err-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: .4rem 1.1rem;
            border-radius: 999px;
            font-size: .82rem;
            font-weight: 800;
            letter-spacing: .12em;
            text-transform: uppercase;
            color: #0f766e;
            background: rgba(15, 118, 110, .1);
            margin-bottom: 1rem;
        }
        .err-code {
            margin: 0;
            font-size: clamp(3.4rem, 10vw, 4.8rem);
            font-weight: 800;
            line-height: 1;
            letter-spacing: -.04em;
            color: #163b4d;
        }
        h1 {
            margin: .8rem 0 .65rem;
            font-size: clamp(1.3rem, 3.2vw, 1.65rem);
            line-height: 1.25;
            color: #0f172a;
        }
        p {
            margin: 0 auto 1.8rem;
            max-width: 44ch;
            font-size: .98rem;
            line-height: 1.7;
            color: #475569;
        }
        .err-actions {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: .75rem;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: .45rem;
            padding: .78rem 1.45rem;
            border-radius: 12px;
            font: inherit;
            font-size: .93rem;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: transform .18s, background .18s, border-color .18s;
        }
        .btn-primary {
            background: #0f766e;
            color: #fff;
            border: 1.5px solid #0f766e;
        }
        .btn-primary:hover {
            background: #115e59;
            border-color: #115e59;
            transform: translateY(-1px);
        }
        .btn-outline {
            background: #fff;
            color: #163b4d;
            border: 1.5px solid #cbd5e1;
        }
        .btn-outline:hover {
            border-color: #163b4d;
            background: #f8fafc;
            transform: translateY(-1px);
        }
        .err-brand {
            margin-top: 2rem;
            padding-top: 1.2rem;
            border-top: 1px solid #f1f5f9;
            font-size: .82rem;
            color: #64748b;
        }
    </style>
</head>
<body>
    <main class="err-card">
        <span class="err-badge">Kode @yield('code')</span>
        <div class="err-code" aria-hidden="true">@yield('code')</div>
        <h1>@yield('title')</h1>
        <p>@yield('message')</p>
        <div class="err-actions">
            <a class="btn btn-primary" href="{{ url('/') }}">Kembali ke Beranda</a>
            <button type="button" class="btn btn-outline" onclick="if (history.length > 1) { history.back(); } else { location.href = '{{ url('/') }}'; }">Halaman Sebelumnya</button>
        </div>
        <div class="err-brand">{{ config('school.foundation_name', 'Yayasan Ar-Rasyid') }}</div>
    </main>
</body>
</html>
