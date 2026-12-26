@extends('layouts.site')

@section('title', $title.' — '.$school->name)
@section('description', $page === 'hafalan-surah'
    ? 'Target hafalan surah Al-Qur’an per kelas dan semester di '.$school->name.'.'
    : $title.' di '.$school->name.'. Kurikulum terpadu, program unggulan, ekstrakurikuler, dan target hafalan surah siswa.')

@section('content')
@php
    // Deskripsi: baris diawali "- " / "• " menjadi poin, sisanya paragraf.
    $split = function (?string $text): array {
        $paras = [];
        $points = [];
        foreach (preg_split('/\R+/', trim((string) $text)) as $line) {
            $line = trim($line);
            if ($line === '') continue;
            if (preg_match('/^[-•*]\s+(.+)$/u', $line, $m)) {
                $points[] = $m[1];
            } else {
                $paras[] = $line;
            }
        }
        return [$paras, $points];
    };

    $tabs = [
        'unggulan' => 'Program Unggulan',
        'kurikulum' => 'Kurikulum',
        'ekstrakurikuler' => 'Ekstrakurikuler',
        'hafalan-surah' => 'Hafalan Surah',
    ];
@endphp

<style>
    /* Sub-menu Program Akademik */
    .prg-tabs { background: #fff; border-bottom: 1px solid var(--line); }
    .prg-tabs nav { display: flex; gap: 2rem; overflow-x: auto; }
    .prg-tabs a {
        padding: 1.05rem 0 .95rem; border-bottom: 3px solid transparent;
        color: var(--muted); font-weight: 600; font-size: .95rem; text-decoration: none; white-space: nowrap;
        transition: color .2s, border-color .2s;
    }
    .prg-tabs a:hover { color: var(--ink); }
    .prg-tabs a.active { color: var(--primary); border-bottom-color: var(--primary); }

    .prg-empty { text-align: center; color: var(--muted); padding: 3rem 0; }

    /* ---------- Program Unggulan: baris fitur bergantian ---------- */
    .feat { display: grid; gap: clamp(3.5rem, 7vw, 5.5rem); }
    .feat-row { display: grid; grid-template-columns: 1fr 1fr; gap: clamp(2rem, 5vw, 4.5rem); align-items: center; }
    .feat-row:nth-child(even) .feat-media { order: 2; }

    .feat-media {
        position: relative; aspect-ratio: 4 / 3; border-radius: 18px; overflow: hidden;
        background: color-mix(in srgb, var(--primary) 8%, #fff);
        box-shadow: var(--shadow-card, 0 8px 24px -8px rgba(16, 24, 40, .12));
    }
    .feat-media img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .feat-media .ph { position: absolute; inset: 0; display: grid; place-items: center; color: var(--primary); }
    .feat-media .ph .ico { width: 3rem; height: 3rem; opacity: .55; }

    .feat-no {
        display: block; font-size: .8rem; font-weight: 700; letter-spacing: .14em;
        color: var(--primary); margin-bottom: .6rem;
    }
    .feat-text h2 { font-size: clamp(1.45rem, 2.6vw, 1.95rem); margin: 0 0 1rem; }
    .feat-text p { color: var(--text); line-height: 1.8; margin: 0 0 .9rem; max-width: 60ch; }
    .feat-text ul { list-style: none; margin: 1.1rem 0 0; padding: 0; display: grid; gap: .6rem; }
    .feat-text li { display: flex; gap: .65rem; align-items: flex-start; line-height: 1.6; }
    .feat-text li .ico { flex: none; width: 1.15rem; height: 1.15rem; margin-top: .2rem; color: var(--primary); }

    /* ---------- Kurikulum ---------- */
    .kur { font-size: 1.04rem; line-height: 1.9; }

    @media (max-width: 860px) {
        .feat-row { grid-template-columns: 1fr; gap: 1.5rem; }
        .feat-row:nth-child(even) .feat-media { order: 0; }
    }
</style>

<section class="page-title">
    <div class="wrap">
        <p class="crumb"><a href="{{ route('home', $school) }}">Beranda</a> / Program Akademik</p>
        <h1>{{ $title }}</h1>
    </div>
</section>

<div class="prg-tabs">
    <div class="wrap">
        <nav aria-label="Program Akademik">
            @foreach ($tabs as $key => $label)
                <a href="{{ route('programs', ['school' => $school, 'page' => $key]) }}"
                   @class(['active' => $page === $key])
                   @if ($page === $key) aria-current="page" @endif>{{ $label }}</a>
            @endforeach
        </nav>
    </div>
</div>

@if ($page === 'kurikulum')
    <section class="section">
        <div class="wrap narrow">
            @if ($school->curriculum)
                <div class="prose kur">{!! nl2br(e($school->curriculum)) !!}</div>
            @else
                <p class="prg-empty">Informasi kurikulum sedang dalam proses pembaruan.</p>
            @endif
        </div>
    </section>

@elseif ($page === 'unggulan')
    <section class="section">
        <div class="wrap">
            @if ($items->isEmpty())
                <p class="prg-empty">Data program unggulan sedang dalam proses pembaruan.</p>
            @else
                <div class="feat">
                    @foreach ($items as $i => $p)
                        @php [$paras, $points] = $split($p->description); @endphp
                        <article class="feat-row">
                            <div class="feat-media">
                                @if ($p->image)
                                    <img src="{{ asset('storage/'.$p->image) }}" alt="{{ $p->title }}" loading="lazy">
                                @else
                                    <div class="ph">@include('partials.icon', ['name' => 'star'])</div>
                                @endif
                            </div>
                            <div class="feat-text">
                                <span class="feat-no">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                <h2>{{ $p->title }}</h2>
                                @foreach ($paras as $para)
                                    <p>{{ $para }}</p>
                                @endforeach
                                @if ($points)
                                    <ul>
                                        @foreach ($points as $pt)
                                            <li>@include('partials.icon', ['name' => 'check-circle'])<span>{{ $pt }}</span></li>
                                        @endforeach
                                    </ul>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

@elseif ($page === 'hafalan-surah')
    @include('site._hafalan-surah')

@else
    @php
        $exItems = $items->values()->map(function ($p, $idx) use ($split) {
            [$paras, $points] = $split($p->description);
            $meta = $p->extracurricularMeta();

            return [
                'index' => $idx,
                'number' => str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT),
                'title' => (string) $p->title,
                'initial' => mb_strtoupper(mb_substr(trim((string) $p->title), 0, 1)),
                'image' => $p->image ? asset('storage/'.$p->image) : null,
                'paras' => $paras,
                'points' => $points,
                'meta' => $meta,
                'search' => mb_strtolower(trim($p->title.' '.$p->description.' '.$meta['label'].' '.$meta['en'])),
            ];
        });

        $domainCount = $exItems->pluck('meta.domain')->unique()->count();
        $showSearch = $exItems->count() >= 2;
        $gridModifier = match ($exItems->count()) {
            1 => 'ex-grid--single',
            2 => 'ex-grid--two',
            default => '',
        };

        $exPayload = $exItems->map(fn ($item) => [
            'index' => $item['index'],
            'number' => $item['number'],
            'title' => $item['title'],
            'initial' => $item['initial'],
            'image' => $item['image'],
            'paras' => $item['paras'],
            'points' => $item['points'],
            'domain' => $item['meta']['domain'],
            'label' => $item['meta']['label'],
            'short' => $item['meta']['short'],
            'en' => $item['meta']['en'],
            'tone' => $item['meta']['tone'],
            'icon' => $item['meta']['icon'],
        ])->values()->all();

        $uniqueIcons = $exItems->pluck('meta.icon')->unique()->values();

        $pillars = [
            [
                'no' => '01',
                'icon' => 'shield-check',
                'title' => 'Karakter & Adab',
                'desc' => 'Menanamkan disiplin, sportivitas, kejujuran, dan akhlak mulia dalam setiap proses pembinaan.',
            ],
            [
                'no' => '02',
                'icon' => 'compass',
                'title' => 'Pembinaan Terstruktur',
                'desc' => 'Didampingi pembina kompeten dengan kurikulum latihan bertahap yang selaras dengan usia siswa.',
            ],
            [
                'no' => '03',
                'icon' => 'users',
                'title' => 'Kolaborasi & Kepemimpinan',
                'desc' => 'Mengasah komunikasi efektif, kerja sama tim, empati, dan keberanian tampil di ruang publik.',
            ],
            [
                'no' => '04',
                'icon' => 'award',
                'title' => 'Apresiasi & Prestasi',
                'desc' => 'Membuka panggung ekshibisi karya, pentas bakat, serta pembinaan menuju kompetisi berjenjang.',
            ],
        ];
    @endphp

    <style>
        /* ---------- Ekstrakurikuler: Co-Curricular Showcase (Kelas Internasional) ---------- */
        .ex-showcase {
            position: relative;
            overflow: clip;
            background:
                radial-gradient(760px 380px at 95% 0%, color-mix(in srgb, var(--primary) 8%, transparent), transparent 65%),
                radial-gradient(560px 340px at 0% 42%, color-mix(in srgb, var(--accent-2, #f5b800) 7%, transparent), transparent 70%),
                linear-gradient(180deg, #f8fafc 0%, #ffffff 30%, #f5f7fa 100%);
        }

        /* Editorial Intro Header */
        .ex-hero {
            display: grid;
            grid-template-columns: minmax(0, 1.32fr) minmax(300px, .88fr);
            gap: clamp(1.8rem, 4.5vw, 3.6rem);
            align-items: center;
            margin-bottom: clamp(2.2rem, 4.5vw, 3.4rem);
        }
        .ex-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: .7rem;
            font-size: .74rem;
            font-weight: 800;
            letter-spacing: .16em;
            text-transform: uppercase;
            color: var(--ink);
            margin-bottom: .9rem;
        }
        .ex-eyebrow::before {
            content: "";
            width: 30px;
            height: 2.5px;
            border-radius: 999px;
            background: var(--accent-2, #f5b800);
            flex: none;
        }
        .ex-hero-copy h2 {
            margin: 0 0 1rem;
            font-size: clamp(1.85rem, 3.2vw, 2.6rem);
            font-weight: 800;
            line-height: 1.15;
            letter-spacing: -.03em;
            color: var(--ink);
            text-wrap: balance;
        }
        .ex-hero-copy p {
            margin: 0;
            max-width: 56ch;
            font-size: 1.02rem;
            line-height: 1.78;
            color: var(--text);
            text-wrap: pretty;
        }

        /* Prestige Overview Card */
        .ex-summary {
            position: relative;
            overflow: hidden;
            border-radius: 22px;
            padding: 1.7rem 1.8rem 1.6rem;
            color: #fff;
            border-top: 4px solid var(--accent-2, #f5b800);
            background:
                radial-gradient(280px 180px at 100% 0%, rgba(245, 184, 0, .18), transparent 70%),
                linear-gradient(140deg, color-mix(in srgb, var(--ink) 88%, #07131d), color-mix(in srgb, var(--primary) 72%, #0a1f2e));
            box-shadow: 0 24px 52px -20px rgba(15, 23, 42, .34);
        }
        .ex-summary::after {
            content: "";
            position: absolute;
            inset: 0;
            pointer-events: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='40' height='40' viewBox='0 0 40 40'%3E%3Cg fill='none' stroke='white' stroke-width='.7' stroke-opacity='.22'%3E%3Crect x='5.86' y='5.86' width='28.28' height='28.28'/%3E%3Crect x='5.86' y='5.86' width='28.28' height='28.28' transform='rotate(45 20 20)'/%3E%3C/g%3E%3C/svg%3E");
            background-size: 46px 46px;
            opacity: .35;
            -webkit-mask-image: radial-gradient(circle at 92% 14%, #000 0%, transparent 66%);
            mask-image: radial-gradient(circle at 92% 14%, #000 0%, transparent 66%);
        }
        .ex-summary > * { position: relative; z-index: 1; }
        .ex-metrics {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 1rem;
            padding-bottom: 1.25rem;
            border-bottom: 1px solid rgba(255, 255, 255, .14);
        }
        .ex-metric { min-width: 0; }
        .ex-metric + .ex-metric {
            padding-left: 1.15rem;
            border-left: 1px solid rgba(255, 255, 255, .14);
        }
        .ex-metric-num {
            display: block;
            font-size: clamp(2rem, 3.2vw, 2.55rem);
            font-weight: 800;
            line-height: 1;
            letter-spacing: -.03em;
            font-variant-numeric: tabular-nums;
            color: var(--accent-2, #f5b800);
        }
        .ex-metric-lbl {
            display: block;
            margin-top: .38rem;
            font-size: .82rem;
            font-weight: 600;
            color: rgba(255, 255, 255, .86);
        }
        .ex-badges {
            list-style: none;
            margin: 1.15rem 0 0;
            padding: 0;
            display: grid;
            gap: .58rem;
        }
        .ex-badges li {
            display: flex;
            align-items: center;
            gap: .6rem;
            font-size: .88rem;
            font-weight: 500;
            color: rgba(255, 255, 255, .92);
            line-height: 1.4;
        }
        .ex-badges .ico {
            width: 1rem;
            height: 1rem;
            color: var(--accent-2, #f5b800);
            flex: none;
        }

        /* Quick Search Bar */
        .ex-searchbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: .9rem 1.25rem;
            flex-wrap: wrap;
            margin-bottom: 1.5rem;
        }
        .ex-search-meta {
            display: inline-flex;
            align-items: center;
            gap: .75rem;
            flex-wrap: wrap;
            font-size: .9rem;
            font-weight: 600;
            color: var(--muted);
        }
        .ex-reset-btn {
            border: 0;
            background: none;
            padding: .15rem .35rem;
            color: var(--ink);
            font: 700 .85rem/1.2 inherit;
            text-decoration: underline;
            text-underline-offset: 3px;
            cursor: pointer;
        }
        .ex-reset-btn[hidden] { display: none; }
        .ex-reset-btn:hover { color: var(--primary); }

        .ex-search {
            position: relative;
            flex: 0 1 340px;
            min-width: 240px;
        }
        .ex-search .ico {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            width: 1.05rem;
            height: 1.05rem;
            color: var(--muted);
            pointer-events: none;
        }
        .ex-search input {
            width: 100%;
            padding: .68rem 2.45rem .68rem 2.65rem;
            border-radius: 999px;
            border: 1px solid color-mix(in srgb, var(--line) 90%, transparent);
            background: #fff;
            color: var(--ink);
            font: 500 .9rem/1.3 inherit;
            box-shadow: var(--shadow-card, 0 8px 24px -8px rgba(16, 24, 40, .08));
            transition: border-color .2s, box-shadow .2s;
        }
        .ex-search input::placeholder { color: var(--muted); }
        .ex-search input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px color-mix(in srgb, var(--primary) 14%, transparent), var(--shadow-card);
            outline: none;
        }
        .ex-search-clear {
            position: absolute;
            right: .5rem;
            top: 50%;
            transform: translateY(-50%);
            width: 28px;
            height: 28px;
            border-radius: 50%;
            border: 0;
            background: transparent;
            color: var(--muted);
            display: none;
            place-items: center;
            cursor: pointer;
            padding: 0;
        }
        .ex-search-clear.show { display: grid; }
        .ex-search-clear:hover { background: color-mix(in srgb, var(--ink) 8%, #fff); color: var(--ink); }
        .ex-search-clear .ico { position: static; transform: none; width: .9rem; height: .9rem; }

        /* Editorial Showcase Grid */
        .ex-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 1.55rem;
            align-items: stretch;
        }
        .ex-grid--two {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            max-width: 920px;
            margin-inline: auto;
        }
        .ex-grid--single {
            grid-template-columns: minmax(0, 1fr);
            max-width: 920px;
            margin-inline: auto;
        }

        .ex-card {
            position: relative;
            display: flex;
            flex-direction: column;
            min-width: 0;
            background: #fff;
            border-radius: 20px;
            overflow: hidden;
            border: 1px solid color-mix(in srgb, var(--line) 82%, transparent);
            box-shadow: var(--shadow-card, 0 1px 2px rgba(16, 24, 40, .04), 0 8px 24px -8px rgba(16, 24, 40, .10));
            transition: transform .38s var(--ease-out, cubic-bezier(.22, 1, .36, 1)),
                        box-shadow .38s var(--ease-out, cubic-bezier(.22, 1, .36, 1)),
                        border-color .25s ease;
        }
        .ex-card[hidden] { display: none; }
        .ex-card:hover {
            transform: translateY(-7px);
            border-color: color-mix(in srgb, var(--primary) 35%, var(--line));
            box-shadow: 0 26px 56px -18px rgba(15, 23, 42, .2);
        }

        .ex-grid--single .ex-card {
            display: grid;
            grid-template-columns: minmax(0, 1.08fr) minmax(0, 1fr);
        }
        .ex-grid--single .ex-stage {
            aspect-ratio: auto;
            min-height: 320px;
            height: 100%;
        }
        .ex-grid--single .ex-body {
            padding: 1.75rem 1.85rem 1.35rem;
        }
        .ex-grid--single .ex-body h3 {
            font-size: 1.4rem;
        }
        .ex-grid--single .ex-foot {
            padding: 1rem 1.85rem 1.25rem;
        }
        .ex-card-main {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        /* Visual Stage: Photo or Bespoke Architectural Emblem */
        .ex-stage {
            position: relative;
            aspect-ratio: 16 / 10;
            overflow: hidden;
            cursor: pointer;
            background: linear-gradient(135deg, color-mix(in srgb, var(--primary) 72%, #07131d), color-mix(in srgb, var(--primary) 92%, #0b1c28));
        }
        .ex-tone-emerald { background: linear-gradient(135deg, #0b3a33 0%, #125c4e 55%, #0e4a41 100%); }
        .ex-tone-navy { background: linear-gradient(135deg, #102542 0%, #1c4470 58%, #153356 100%); }
        .ex-tone-plum { background: linear-gradient(135deg, #2a1d47 0%, #48326d 58%, #342355 100%); }
        .ex-tone-sapphire { background: linear-gradient(135deg, #0e2d40 0%, #1b5472 58%, #133c54 100%); }
        .ex-tone-forest { background: linear-gradient(135deg, #18362b 0%, #2b5c46 58%, #1f4535 100%); }
        .ex-tone-brand { background: linear-gradient(135deg, color-mix(in srgb, var(--ink) 88%, #07121b) 0%, color-mix(in srgb, var(--primary) 82%, #091d28) 100%); }

        .ex-stage-photo {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform .78s var(--ease-out, cubic-bezier(.22, 1, .36, 1));
        }
        .ex-card:hover .ex-stage-photo { transform: scale(1.06); }
        .ex-stage-scrim {
            position: absolute;
            inset: 0;
            z-index: 1;
            pointer-events: none;
            background: linear-gradient(180deg, rgba(8, 20, 34, .34) 0%, rgba(8, 20, 34, .06) 44%, rgba(8, 20, 34, .66) 100%);
        }

        .ex-emblem-canvas {
            position: absolute;
            inset: 0;
            display: grid;
            place-items: center;
            overflow: hidden;
        }
        .ex-emblem-canvas::before {
            content: "";
            position: absolute;
            inset: 0;
            background:
                radial-gradient(240px 180px at 50% 48%, rgba(245, 184, 0, .2), transparent 72%),
                radial-gradient(320px 220px at 10% 100%, rgba(255, 255, 255, .1), transparent 68%);
            transition: opacity .35s ease;
        }
        .ex-emblem-canvas::after {
            content: "";
            position: absolute;
            inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='40' height='40' viewBox='0 0 40 40'%3E%3Cg fill='none' stroke='white' stroke-width='.7' stroke-opacity='.22'%3E%3Crect x='5.86' y='5.86' width='28.28' height='28.28'/%3E%3Crect x='5.86' y='5.86' width='28.28' height='28.28' transform='rotate(45 20 20)'/%3E%3C/g%3E%3C/svg%3E");
            background-size: 48px 48px;
            opacity: .34;
            -webkit-mask-image: radial-gradient(circle at 50% 50%, #000 0%, transparent 78%);
            mask-image: radial-gradient(circle at 50% 50%, #000 0%, transparent 78%);
        }
        .ex-monogram {
            position: absolute;
            right: -.06em;
            bottom: -.2em;
            font-size: 8.2rem;
            font-weight: 800;
            line-height: 1;
            color: rgba(255, 255, 255, .07);
            user-select: none;
            pointer-events: none;
        }
        .ex-medallion {
            position: relative;
            z-index: 1;
            width: 74px;
            height: 74px;
            border-radius: 22px;
            display: grid;
            place-items: center;
            color: #fff;
            background: rgba(255, 255, 255, .11);
            border: 1px solid rgba(255, 255, 255, .26);
            box-shadow:
                0 16px 34px rgba(0, 0, 0, .24),
                inset 0 1px 0 rgba(255, 255, 255, .32);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            transition: transform .4s var(--ease-out, cubic-bezier(.22, 1, .36, 1)), border-color .3s ease, background .3s ease;
        }
        .ex-medallion .ico {
            width: 2.05rem;
            height: 2.05rem;
            stroke-width: 1.65;
        }
        .ex-card:hover .ex-medallion {
            transform: translateY(-3px) scale(1.06);
            border-color: rgba(245, 184, 0, .72);
            background: rgba(255, 255, 255, .16);
        }

        .ex-stage-top {
            position: absolute;
            z-index: 2;
            top: .85rem;
            left: .9rem;
            right: .9rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: .5rem;
            pointer-events: none;
        }
        .ex-cat-pill {
            display: inline-flex;
            align-items: center;
            gap: .42rem;
            padding: .28rem .72rem;
            border-radius: 999px;
            font-size: .72rem;
            font-weight: 700;
            letter-spacing: .04em;
            color: #fff;
            background: rgba(10, 22, 36, .52);
            border: 1px solid rgba(255, 255, 255, .2);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
        }
        .ex-cat-pill::before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--accent-2, #f5b800);
            flex: none;
        }
        .ex-index {
            display: inline-grid;
            place-items: center;
            padding: .24rem .58rem;
            border-radius: 999px;
            font-size: .72rem;
            font-weight: 800;
            letter-spacing: .08em;
            font-variant-numeric: tabular-nums;
            color: rgba(255, 255, 255, .92);
            background: rgba(10, 22, 36, .42);
            border: 1px solid rgba(255, 255, 255, .18);
            backdrop-filter: blur(8px);
        }
        .ex-stage-en {
            position: absolute;
            z-index: 2;
            left: 1rem;
            bottom: .75rem;
            font-size: .68rem;
            font-weight: 700;
            letter-spacing: .16em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, .74);
            pointer-events: none;
        }
        .ex-stage-bar {
            position: absolute;
            z-index: 3;
            left: 0;
            bottom: 0;
            width: 44px;
            height: 3.5px;
            background: var(--accent-2, #f5b800);
            transition: width .45s var(--ease-out, cubic-bezier(.22, 1, .36, 1));
        }
        .ex-card:hover .ex-stage-bar { width: 100%; }

        /* Card Body */
        .ex-body {
            flex: 1;
            display: flex;
            flex-direction: column;
            padding: 1.4rem 1.45rem 1.25rem;
            min-width: 0;
        }
        .ex-body h3 {
            margin: 0 0 .55rem;
            font-size: 1.18rem;
            font-weight: 800;
            line-height: 1.3;
            letter-spacing: -.015em;
            color: var(--ink);
            text-wrap: balance;
            transition: color .2s ease;
        }
        .ex-card:hover .ex-body h3 { color: var(--primary); }
        .ex-desc {
            margin: 0;
            color: var(--text);
            font-size: .93rem;
            line-height: 1.7;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
            overflow-wrap: break-word;
        }
        .ex-grid--single .ex-desc { -webkit-line-clamp: 5; }
        .ex-desc--muted { color: var(--muted); }

        .ex-points {
            list-style: none;
            margin: .9rem 0 0;
            padding: .85rem 0 0;
            border-top: 1px dashed color-mix(in srgb, var(--line) 90%, transparent);
            display: grid;
            gap: .45rem;
        }
        .ex-points li {
            display: flex;
            align-items: flex-start;
            gap: .5rem;
            font-size: .86rem;
            line-height: 1.5;
            color: var(--text);
        }
        .ex-points .ico {
            width: .96rem;
            height: .96rem;
            margin-top: .18rem;
            color: var(--primary);
            flex: none;
        }
        .ex-points-more {
            display: inline-block;
            margin-top: .45rem;
            font-size: .78rem;
            font-weight: 700;
            color: var(--muted);
        }

        /* Card Footer */
        .ex-foot {
            margin-top: auto;
            padding: .9rem 1.45rem 1.15rem;
            border-top: 1px solid color-mix(in srgb, var(--line) 72%, transparent);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: .8rem;
        }
        .ex-meta-tag {
            display: inline-flex;
            align-items: center;
            gap: .42rem;
            font-size: .78rem;
            font-weight: 600;
            color: var(--muted);
            min-width: 0;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .ex-meta-tag .ico {
            width: .95rem;
            height: .95rem;
            color: var(--ink);
            opacity: .72;
            flex: none;
        }
        .ex-detail-btn {
            display: inline-flex;
            align-items: center;
            gap: .38rem;
            padding: .36rem .72rem;
            border-radius: 999px;
            border: 1px solid color-mix(in srgb, var(--ink) 16%, transparent);
            background: color-mix(in srgb, var(--ink) 4%, #fff);
            color: var(--ink);
            font: 700 .8rem/1.2 inherit;
            cursor: pointer;
            white-space: nowrap;
            transition: background .2s ease, color .2s ease, border-color .2s ease;
        }
        .ex-detail-btn .ico {
            width: .9rem;
            height: .9rem;
            transition: transform .25s var(--ease-out, cubic-bezier(.22, 1, .36, 1));
        }
        .ex-card:hover .ex-detail-btn,
        .ex-detail-btn:hover {
            background: var(--ink);
            border-color: var(--ink);
            color: #fff;
        }
        .ex-card:hover .ex-detail-btn .ico,
        .ex-detail-btn:hover .ico {
            transform: translateX(3px);
        }

        /* Empty search / Empty state */
        .ex-no-match {
            text-align: center;
            padding: 3rem 1.5rem;
            border-radius: 20px;
            background: #fff;
            border: 1px dashed color-mix(in srgb, var(--line) 90%, var(--ink));
        }
        .ex-no-match[hidden] { display: none; }
        .ex-no-match h3 { margin: 0 0 .4rem; font-size: 1.15rem; color: var(--ink); }
        .ex-no-match p { margin: 0 0 1.2rem; color: var(--muted); font-size: .95rem; }

        .ex-empty-card {
            max-width: 620px;
            margin: 0 auto;
            text-align: center;
            padding: 3.2rem 2rem;
            border-radius: 24px;
            background: #fff;
            border: 1px solid var(--line);
            box-shadow: var(--shadow-card);
        }
        .ex-empty-ico {
            width: 68px;
            height: 68px;
            margin: 0 auto 1.25rem;
            border-radius: 20px;
            display: grid;
            place-items: center;
            color: var(--ink);
            background: color-mix(in srgb, var(--accent-2, #f5b800) 20%, #fff);
            border: 1px solid color-mix(in srgb, var(--accent-2, #f5b800) 38%, transparent);
        }
        .ex-empty-ico .ico { width: 1.8rem; height: 1.8rem; }
        .ex-empty-card h2 { margin: 0 0 .65rem; font-size: 1.5rem; }
        .ex-empty-card p { margin: 0 auto 1.6rem; max-width: 46ch; color: var(--muted); }
        .ex-empty-card .btns { justify-content: center; margin-top: 0; }

        /* Holistic 4-Pillar Co-Curricular Standard Band */
        .ex-pillars {
            margin-top: clamp(3.4rem, 6vw, 5rem);
            padding-top: clamp(2.8rem, 5vw, 3.8rem);
            border-top: 1px solid color-mix(in srgb, var(--line) 85%, transparent);
        }
        .ex-pillars-head {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 1.2rem;
            flex-wrap: wrap;
            margin-bottom: 1.85rem;
        }
        .ex-pillars-head h3 {
            margin: .3rem 0 0;
            font-size: clamp(1.35rem, 2.3vw, 1.75rem);
            font-weight: 800;
            letter-spacing: -.02em;
            color: var(--ink);
        }
        .ex-pillars-head p {
            margin: 0;
            max-width: 44ch;
            font-size: .92rem;
            color: var(--muted);
            line-height: 1.6;
        }
        .ex-pillars-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 1.2rem;
        }
        .ex-pillar {
            position: relative;
            padding: 1.45rem 1.35rem 1.4rem;
            border-radius: 18px;
            background: #fff;
            border: 1px solid color-mix(in srgb, var(--line) 80%, transparent);
            box-shadow: var(--shadow-card);
            transition: transform .3s var(--ease-out, cubic-bezier(.22, 1, .36, 1)), border-color .25s ease;
        }
        .ex-pillar::before {
            content: "";
            position: absolute;
            top: 0;
            left: 1.35rem;
            width: 34px;
            height: 3px;
            border-radius: 0 0 4px 4px;
            background: var(--accent-2, #f5b800);
        }
        .ex-pillar:hover {
            transform: translateY(-4px);
            border-color: color-mix(in srgb, var(--primary) 30%, var(--line));
        }
        .ex-pillar-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1rem;
        }
        .ex-pillar-ico {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            color: var(--ink);
            background: color-mix(in srgb, var(--accent-2, #f5b800) 18%, #fff);
            border: 1px solid color-mix(in srgb, var(--accent-2, #f5b800) 32%, transparent);
        }
        .ex-pillar-ico .ico { width: 1.25rem; height: 1.25rem; }
        .ex-pillar-no {
            font-size: .78rem;
            font-weight: 800;
            letter-spacing: .12em;
            color: color-mix(in srgb, var(--ink) 38%, #fff);
            font-variant-numeric: tabular-nums;
        }
        .ex-pillar h4 {
            margin: 0 0 .4rem;
            font-size: 1rem;
            font-weight: 800;
            color: var(--ink);
        }
        .ex-pillar p {
            margin: 0;
            font-size: .88rem;
            line-height: 1.65;
            color: var(--muted);
        }

        /* Editorial Detail Modal */
        .ex-modal {
            width: min(740px, 94vw);
            max-height: 90vh;
            margin: auto;
            padding: 0;
            border: 0;
            border-radius: 24px;
            overflow: hidden;
            background: #fff;
            color: var(--text);
            box-shadow: 0 34px 96px rgba(6, 15, 28, .48);
        }
        .ex-modal[open] {
            display: flex;
            flex-direction: column;
            animation: exModalIn .28s var(--ease-out, cubic-bezier(.22, 1, .36, 1));
        }
        .ex-modal::backdrop {
            background: rgba(7, 17, 30, .74);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
        }
        @keyframes exModalIn {
            from { opacity: 0; transform: translateY(14px) scale(.97); }
            to { opacity: 1; transform: none; }
        }
        .ex-modal-stage {
            position: relative;
            flex: none;
            aspect-ratio: 16 / 9;
            max-height: 44vh;
            overflow: hidden;
            background: #0b1826;
        }
        .ex-modal-bg {
            position: absolute;
            inset: -12%;
            background-size: cover;
            background-position: center;
            filter: blur(26px) brightness(.6) saturate(1.15);
            display: none;
        }
        .ex-modal-img {
            position: relative;
            z-index: 1;
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: none;
        }
        .ex-modal-emblem {
            position: absolute;
            inset: 0;
            z-index: 1;
            display: none;
            place-items: center;
        }
        .ex-modal-close {
            position: absolute;
            z-index: 4;
            top: .95rem;
            right: .95rem;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, .28);
            background: rgba(8, 20, 34, .6);
            color: #fff;
            display: grid;
            place-items: center;
            cursor: pointer;
            backdrop-filter: blur(8px);
            transition: background .2s ease, transform .2s ease;
        }
        .ex-modal-close:hover { background: rgba(8, 20, 34, .88); transform: scale(1.06); }
        .ex-modal-close .ico { width: 1.15rem; height: 1.15rem; }

        .ex-modal-top {
            position: absolute;
            z-index: 3;
            top: .95rem;
            left: 1rem;
            right: 4rem;
            display: flex;
            align-items: center;
            gap: .5rem;
            flex-wrap: wrap;
            pointer-events: none;
        }
        .ex-modal-body {
            flex: 1;
            overflow-y: auto;
            padding: 1.65rem 1.85rem 1.5rem;
        }
        .ex-modal-kicker {
            display: block;
            font-size: .74rem;
            font-weight: 800;
            letter-spacing: .14em;
            text-transform: uppercase;
            color: var(--primary);
            margin-bottom: .38rem;
        }
        .ex-modal-body h3 {
            margin: 0 0 .95rem;
            font-size: clamp(1.35rem, 2.5vw, 1.75rem);
            font-weight: 800;
            line-height: 1.22;
            letter-spacing: -.02em;
            color: var(--ink);
        }
        .ex-modal-paras p {
            margin: 0 0 .85rem;
            font-size: .98rem;
            line-height: 1.8;
            color: var(--text);
        }
        .ex-modal-paras p:last-child { margin-bottom: 0; }
        .ex-modal-points {
            margin-top: 1.25rem;
            padding: 1.15rem 1.25rem;
            border-radius: 16px;
            background: #f8fafc;
            border: 1px solid var(--line);
        }
        .ex-modal-points[hidden] { display: none; }
        .ex-modal-points-title {
            display: block;
            font-size: .76rem;
            font-weight: 800;
            letter-spacing: .12em;
            text-transform: uppercase;
            color: var(--ink);
            margin-bottom: .75rem;
        }
        .ex-modal-points ul {
            list-style: none;
            margin: 0;
            padding: 0;
            display: grid;
            gap: .58rem;
        }
        .ex-modal-points li {
            display: flex;
            align-items: flex-start;
            gap: .6rem;
            font-size: .93rem;
            line-height: 1.58;
            color: var(--text);
        }
        .ex-modal-points .ico {
            width: 1.05rem;
            height: 1.05rem;
            margin-top: .2rem;
            color: var(--accent, #157a55);
            flex: none;
        }

        .ex-modal-foot {
            flex: none;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: .9rem;
            flex-wrap: wrap;
            padding: 1rem 1.85rem 1.15rem;
            background: #f8fafc;
            border-top: 1px solid var(--line);
        }
        .ex-modal-nav {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
        }
        .ex-nav-btn {
            display: inline-flex;
            align-items: center;
            gap: .35rem;
            padding: .48rem .85rem;
            border-radius: 10px;
            border: 1px solid var(--line);
            background: #fff;
            color: var(--ink);
            font: 700 .84rem/1.2 inherit;
            cursor: pointer;
            transition: border-color .2s, background .2s, color .2s;
        }
        .ex-nav-btn:hover { border-color: var(--ink); background: var(--ink); color: #fff; }
        .ex-nav-btn .ico { width: .95rem; height: .95rem; }
        .ex-modal-cta {
            display: inline-flex;
            align-items: center;
            gap: .45rem;
            padding: .56rem 1.15rem;
            border-radius: 10px;
            background: var(--accent, #157a55);
            color: #fff;
            font-weight: 700;
            font-size: .86rem;
            text-decoration: none;
            transition: filter .2s, transform .2s;
        }
        .ex-modal-cta:hover { filter: brightness(.92); transform: translateY(-1px); color: #fff; }
        .ex-modal-cta .ico { width: .95rem; height: .95rem; }

        /* Responsive */
        @media (max-width: 1040px) {
            .ex-hero { grid-template-columns: 1fr; gap: 1.75rem; }
            .ex-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .ex-pillars-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 760px) {
            .ex-grid--single .ex-card { grid-template-columns: 1fr; }
            .ex-grid--single .ex-stage { aspect-ratio: 16 / 10; min-height: 0; }
            .ex-search { flex: 1 1 100%; min-width: 0; }
        }
        @media (max-width: 640px) {
            .ex-grid,
            .ex-grid--two,
            .ex-pillars-grid { grid-template-columns: 1fr; }
            .ex-summary { padding: 1.45rem 1.35rem; }
            .ex-modal { width: 96vw; max-height: 92vh; border-radius: 20px; }
            .ex-modal-body { padding: 1.3rem 1.25rem; }
            .ex-modal-foot { padding: .85rem 1.25rem 1rem; }
            .ex-modal-cta { width: 100%; justify-content: center; }
        }
    </style>

    <section class="section ex-showcase">
        <div class="wrap">
            @if ($exItems->isEmpty())
                <div class="ex-empty-card">
                    <div class="ex-empty-ico" aria-hidden="true">
                        @include('partials.icon', ['name' => 'sparkles'])
                    </div>
                    <h2>Program Ekstrakurikuler Sedang Disiapkan</h2>
                    <p>Daftar kegiatan ekstrakurikuler {{ $school->name }} sedang dalam tahap pembaruan. Silakan jelajahi program unggulan atau hubungi sekolah untuk informasi jadwal pembinaan.</p>
                    <div class="btns">
                        <a class="btn btn-sm" href="{{ route('programs', ['school' => $school, 'page' => 'unggulan']) }}">Lihat Program Unggulan</a>
                        <a class="btn btn-sm btn-outline" href="{{ route('contact', $school) }}">Hubungi Sekolah</a>
                    </div>
                </div>
            @else
                {{-- Editorial Intro & Overview Panel --}}
                <div class="ex-hero" data-reveal>
                    <div class="ex-hero-copy">
                        <span class="ex-eyebrow">Co-Curricular Excellence · Ekstrakurikuler</span>
                        <h2>Wadah Eksplorasi Minat, Bakat, dan Kepemimpinan</h2>
                        <p>Kegiatan ekstrakurikuler di {{ $school->name }} dirancang sebagai bagian utuh dari pendidikan holistik untuk menumbuhkan karakter, kreativitas, sportivitas, serta kepercayaan diri siswa di luar jam pembelajaran utama.</p>
                    </div>

                    <aside class="ex-summary" aria-label="Ringkasan program ekstrakurikuler">
                        <div class="ex-metrics">
                            <div class="ex-metric">
                                <span class="ex-metric-num">{{ str_pad((string) $exItems->count(), 2, '0', STR_PAD_LEFT) }}</span>
                                <span class="ex-metric-lbl">Pilihan Kegiatan Aktif</span>
                            </div>
                            <div class="ex-metric">
                                <span class="ex-metric-num">{{ str_pad((string) $domainCount, 2, '0', STR_PAD_LEFT) }}</span>
                                <span class="ex-metric-lbl">Bidang Pengembangan</span>
                            </div>
                        </div>
                        <ul class="ex-badges">
                            <li>@include('partials.icon', ['name' => 'check-circle'])<span>Pembinaan terstruktur bersama mentor berpengalaman</span></li>
                            <li>@include('partials.icon', ['name' => 'check-circle'])<span>Menyeimbangkan akademik, karakter, dan bakat</span></li>
                            <li>@include('partials.icon', ['name' => 'check-circle'])<span>Ruang apresiasi karya dan prestasi berjenjang</span></li>
                        </ul>
                    </aside>
                </div>

                {{-- Quick Search Bar --}}
                @if ($showSearch)
                    <div class="ex-searchbar" data-reveal>
                        <div class="ex-search-meta" aria-live="polite">
                            <span id="exStatusText">Menampilkan {{ $exItems->count() }} kegiatan ekstrakurikuler</span>
                            <button type="button" class="ex-reset-btn" id="exResetBtn" hidden>Reset</button>
                        </div>

                        <div class="ex-search">
                            @include('partials.icon', ['name' => 'search'])
                            <input type="search" id="exSearchInput" placeholder="Cari kegiatan ekstrakurikuler..." aria-label="Cari kegiatan ekstrakurikuler" autocomplete="off">
                            <button type="button" class="ex-search-clear" id="exSearchClear" aria-label="Hapus pencarian">
                                @include('partials.icon', ['name' => 'x'])
                            </button>
                        </div>
                    </div>
                @endif

                {{-- Showcase Card Grid --}}
                <div class="ex-grid {{ $gridModifier }}" id="exGrid" data-stagger>
                    @foreach ($exItems as $item)
                        @php
                            $meta = $item['meta'];
                            $leadPara = $item['paras'][0] ?? '';
                            $previewPoints = array_slice($item['points'], 0, 3);
                            $extraPoints = max(count($item['points']) - 3, 0);
                        @endphp
                        <article class="ex-card"
                                 data-ex-card
                                 data-ex-index="{{ $item['index'] }}"
                                 data-ex-search="{{ $item['search'] }}">
                            <div class="ex-stage ex-tone-{{ $meta['tone'] }}" data-ex-open="{{ $item['index'] }}">
                                @if ($item['image'])
                                    <img class="ex-stage-photo"
                                         src="{{ $item['image'] }}"
                                         alt="{{ $item['title'] }}"
                                         loading="lazy"
                                         onerror="this.style.display='none'; var em=this.nextElementSibling; if(em) em.style.display='grid'; var sc=em&&em.nextElementSibling; if(sc) sc.style.display='none';">
                                    <div class="ex-emblem-canvas" style="display:none" aria-hidden="true">
                                        <span class="ex-monogram">{{ $item['initial'] }}</span>
                                        <div class="ex-medallion">@include('partials.icon', ['name' => $meta['icon']])</div>
                                    </div>
                                    <div class="ex-stage-scrim" aria-hidden="true"></div>
                                @else
                                    <div class="ex-emblem-canvas" aria-hidden="true">
                                        <span class="ex-monogram">{{ $item['initial'] }}</span>
                                        <div class="ex-medallion">@include('partials.icon', ['name' => $meta['icon']])</div>
                                    </div>
                                @endif

                                <div class="ex-stage-top">
                                    <span class="ex-cat-pill">{{ $meta['short'] }}</span>
                                    <span class="ex-index">{{ $item['number'] }}</span>
                                </div>
                                <span class="ex-stage-en" aria-hidden="true">{{ $meta['en'] }}</span>
                                <span class="ex-stage-bar" aria-hidden="true"></span>
                            </div>

                            <div class="ex-card-main">
                                <div class="ex-body">
                                    <h3>{{ $item['title'] }}</h3>
                                    @if ($leadPara !== '')
                                        <p class="ex-desc">{{ $leadPara }}</p>
                                    @elseif (empty($previewPoints))
                                        <p class="ex-desc ex-desc--muted">Program pembinaan {{ mb_strtolower($meta['label']) }} yang terarah untuk mengasah kompetensi, disiplin, dan potensi terbaik siswa.</p>
                                    @endif

                                    @if (! empty($previewPoints))
                                        <ul class="ex-points">
                                            @foreach ($previewPoints as $pt)
                                                <li>@include('partials.icon', ['name' => 'check-circle'])<span>{{ $pt }}</span></li>
                                            @endforeach
                                        </ul>
                                        @if ($extraPoints > 0)
                                            <span class="ex-points-more">+{{ $extraPoints }} fokus kegiatan lainnya</span>
                                        @endif
                                    @endif
                                </div>

                                <div class="ex-foot">
                                    <span class="ex-meta-tag">
                                        @include('partials.icon', ['name' => $meta['icon']])
                                        <span>{{ count($item['points']) > 0 ? count($item['points']).' Fokus Pembinaan' : $meta['label'] }}</span>
                                    </span>
                                    <button type="button" class="ex-detail-btn" data-ex-open="{{ $item['index'] }}" aria-label="Lihat detail kegiatan {{ $item['title'] }}">
                                        <span>Detail</span>
                                        @include('partials.icon', ['name' => 'arrow-right'])
                                    </button>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                @if ($showSearch)
                    <div class="ex-no-match" id="exNoMatch" hidden>
                        <h3>Kegiatan tidak ditemukan</h3>
                        <p>Tidak ada ekstrakurikuler yang cocok dengan kata kunci pencarian Anda.</p>
                        <button type="button" class="btn btn-sm" id="exNoMatchReset">Tampilkan Semua Kegiatan</button>
                    </div>
                @endif

                {{-- Holistic Co-Curricular Pillars --}}
                <div class="ex-pillars" data-reveal>
                    <div class="ex-pillars-head">
                        <div>
                            <span class="ex-eyebrow">Pendidikan Holistik</span>
                            <h3>Empat Pilar Pembinaan Ekstrakurikuler</h3>
                        </div>
                        <p>Setiap kegiatan dirancang melampaui sekadar aktivitas rutin—membangun karakter utuh dan kesiapan siswa menghadapi tantangan masa depan.</p>
                    </div>

                    <div class="ex-pillars-grid" data-stagger>
                        @foreach ($pillars as $pillar)
                            <div class="ex-pillar">
                                <div class="ex-pillar-top">
                                    <span class="ex-pillar-ico" aria-hidden="true">@include('partials.icon', ['name' => $pillar['icon']])</span>
                                    <span class="ex-pillar-no">{{ $pillar['no'] }}</span>
                                </div>
                                <h4>{{ $pillar['title'] }}</h4>
                                <p>{{ $pillar['desc'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Editorial Detail Dialog --}}
                <dialog class="ex-modal" id="exDetailModal" aria-labelledby="exModalTitle">
                    <div class="ex-modal-stage" id="exModalStage">
                        <div class="ex-modal-bg" id="exModalBg" aria-hidden="true"></div>
                        <img class="ex-modal-img" id="exModalImg" src="" alt="">
                        <div class="ex-modal-emblem ex-emblem-canvas" id="exModalEmblem" aria-hidden="true">
                            <span class="ex-monogram" id="exModalMonogram"></span>
                            <div class="ex-medallion" id="exModalIconHost"></div>
                        </div>

                        <div class="ex-modal-top">
                            <span class="ex-cat-pill" id="exModalCat"></span>
                            <span class="ex-index" id="exModalCount"></span>
                        </div>
                        <button type="button" class="ex-modal-close" id="exModalClose" aria-label="Tutup detail kegiatan">
                            @include('partials.icon', ['name' => 'x'])
                        </button>
                    </div>

                    <div class="ex-modal-body">
                        <span class="ex-modal-kicker">Ekstrakurikuler · {{ $school->name }}</span>
                        <h3 id="exModalTitle"></h3>
                        <div class="ex-modal-paras" id="exModalParas"></div>
                        <div class="ex-modal-points" id="exModalPointsWrap" hidden>
                            <span class="ex-modal-points-title">Fokus Pembinaan &amp; Materi</span>
                            <ul id="exModalPoints"></ul>
                        </div>
                    </div>

                    <div class="ex-modal-foot">
                        <div class="ex-modal-nav" id="exModalNav">
                            <button type="button" class="ex-nav-btn" id="exModalPrev" aria-label="Kegiatan sebelumnya">
                                @include('partials.icon', ['name' => 'arrow-left'])<span>Sebelumnya</span>
                            </button>
                            <button type="button" class="ex-nav-btn" id="exModalNext" aria-label="Kegiatan berikutnya">
                                <span>Berikutnya</span>@include('partials.icon', ['name' => 'arrow-right'])
                            </button>
                        </div>
                        <a class="ex-modal-cta" href="{{ route('contact', $school) }}">
                            <span>Tanya Jadwal &amp; Pendaftaran</span>
                            @include('partials.icon', ['name' => 'arrow-right'])
                        </a>
                    </div>
                </dialog>

                {{-- Icon templates for safe DOM rendering inside modal --}}
                <template id="exTplCheck">@include('partials.icon', ['name' => 'check-circle'])</template>
                @foreach ($uniqueIcons as $iconName)
                    <template id="exTplIcon-{{ $iconName }}">@include('partials.icon', ['name' => $iconName])</template>
                @endforeach

                <script type="application/json" id="exData">{!! json_encode($exPayload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>

                <script>
                    (function () {
                        // 1. Scroll Reveal
                        var revealEls = [].slice.call(document.querySelectorAll('.ex-showcase [data-reveal], .ex-showcase [data-stagger]'));
                        var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                        if (revealEls.length) {
                            if (!('IntersectionObserver' in window) || reduce) {
                                revealEls.forEach(function (el) { el.classList.add('is-in'); });
                            } else {
                                var io = new IntersectionObserver(function (entries) {
                                    entries.forEach(function (entry) {
                                        if (!entry.isIntersecting) return;
                                        entry.target.classList.add('is-in');
                                        io.unobserve(entry.target);
                                    });
                                }, { threshold: 0.01, rootMargin: '0px 0px -4% 0px' });
                                revealEls.forEach(function (el) { io.observe(el); });
                            }
                        }

                        // 2. Quick Search
                        var cards = [].slice.call(document.querySelectorAll('[data-ex-card]'));
                        var searchInput = document.getElementById('exSearchInput');
                        var searchClear = document.getElementById('exSearchClear');
                        var statusText = document.getElementById('exStatusText');
                        var resetBtn = document.getElementById('exResetBtn');
                        var noMatch = document.getElementById('exNoMatch');
                        var noMatchReset = document.getElementById('exNoMatchReset');

                        function visibleIndexes() {
                            return cards
                                .filter(function (c) { return !c.hidden; })
                                .map(function (c) { return parseInt(c.dataset.exIndex, 10); });
                        }

                        function applySearch() {
                            var q = searchInput ? (searchInput.value || '').trim().toLowerCase() : '';
                            var shown = 0;

                            cards.forEach(function (card) {
                                var isVisible = !q || (card.dataset.exSearch || '').indexOf(q) !== -1;
                                card.hidden = !isVisible;
                                if (isVisible) shown++;
                            });

                            if (statusText) {
                                statusText.textContent = q
                                    ? ('Menampilkan ' + shown + ' dari ' + cards.length + ' kegiatan ekstrakurikuler')
                                    : ('Menampilkan ' + cards.length + ' kegiatan ekstrakurikuler');
                            }
                            if (resetBtn) resetBtn.hidden = q === '';
                            if (searchClear) searchClear.classList.toggle('show', q.length > 0);
                            if (noMatch) noMatch.hidden = shown > 0;
                        }

                        function resetSearch() {
                            if (searchInput) {
                                searchInput.value = '';
                                searchInput.focus();
                            }
                            applySearch();
                        }

                        if (searchInput) searchInput.addEventListener('input', applySearch);
                        if (searchClear) searchClear.addEventListener('click', resetSearch);
                        if (resetBtn) resetBtn.addEventListener('click', resetSearch);
                        if (noMatchReset) noMatchReset.addEventListener('click', resetSearch);

                        // 3. Editorial Detail Modal
                        var dataEl = document.getElementById('exData');
                        var modal = document.getElementById('exDetailModal');
                        if (!dataEl || !modal || !modal.showModal) return;

                        var items = [];
                        try { items = JSON.parse(dataEl.textContent || '[]'); } catch (_) { items = []; }
                        if (!items.length) return;

                        var stage = document.getElementById('exModalStage');
                        var bg = document.getElementById('exModalBg');
                        var img = document.getElementById('exModalImg');
                        var emblem = document.getElementById('exModalEmblem');
                        var monogram = document.getElementById('exModalMonogram');
                        var iconHost = document.getElementById('exModalIconHost');
                        var catEl = document.getElementById('exModalCat');
                        var countEl = document.getElementById('exModalCount');
                        var titleEl = document.getElementById('exModalTitle');
                        var parasEl = document.getElementById('exModalParas');
                        var pointsWrap = document.getElementById('exModalPointsWrap');
                        var pointsList = document.getElementById('exModalPoints');
                        var navBox = document.getElementById('exModalNav');
                        var prevBtn = document.getElementById('exModalPrev');
                        var nextBtn = document.getElementById('exModalNext');
                        var closeBtn = document.getElementById('exModalClose');
                        var checkTpl = document.getElementById('exTplCheck');

                        var currentIdx = 0;
                        var toneClasses = ['ex-tone-emerald', 'ex-tone-navy', 'ex-tone-plum', 'ex-tone-sapphire', 'ex-tone-forest', 'ex-tone-brand'];

                        function showEmblemFallback(item) {
                            img.style.display = 'none';
                            bg.style.display = 'none';
                            emblem.style.display = 'grid';
                            monogram.textContent = item.initial || '';
                            iconHost.textContent = '';
                            var tpl = document.getElementById('exTplIcon-' + item.icon);
                            if (tpl) iconHost.appendChild(tpl.content.cloneNode(true));
                        }

                        function renderModal(idx) {
                            var item = items[idx];
                            if (!item) return;
                            currentIdx = idx;

                            toneClasses.forEach(function (cls) { stage.classList.remove(cls); });
                            stage.classList.add('ex-tone-' + (item.tone || 'brand'));

                            if (item.image) {
                                emblem.style.display = 'none';
                                bg.style.backgroundImage = 'url("' + item.image.replace(/"/g, '\\"') + '")';
                                bg.style.display = 'block';
                                img.onload = null;
                                img.onerror = function () { showEmblemFallback(item); };
                                img.src = item.image;
                                img.alt = item.title;
                                img.style.display = 'block';
                            } else {
                                showEmblemFallback(item);
                            }

                            var vis = visibleIndexes();
                            var pos = vis.indexOf(idx);
                            catEl.textContent = item.label;
                            countEl.textContent = (pos >= 0 ? (pos + 1) : (idx + 1)) + ' / ' + (vis.length || items.length);
                            titleEl.textContent = item.title;

                            parasEl.textContent = '';
                            var paras = (item.paras && item.paras.length)
                                ? item.paras
                                : (item.points && item.points.length
                                    ? []
                                    : ['Program pembinaan ' + (item.label || 'ekstrakurikuler').toLowerCase() + ' yang terarah untuk mengasah kompetensi, disiplin, dan potensi terbaik siswa.']);

                            paras.forEach(function (text) {
                                var p = document.createElement('p');
                                p.textContent = text;
                                parasEl.appendChild(p);
                            });

                            pointsList.textContent = '';
                            if (item.points && item.points.length) {
                                item.points.forEach(function (pt) {
                                    var li = document.createElement('li');
                                    if (checkTpl) li.appendChild(checkTpl.content.cloneNode(true));
                                    var span = document.createElement('span');
                                    span.textContent = pt;
                                    li.appendChild(span);
                                    pointsList.appendChild(li);
                                });
                                pointsWrap.hidden = false;
                            } else {
                                pointsWrap.hidden = true;
                            }

                            if (navBox) navBox.style.display = (vis.length > 1) ? 'inline-flex' : 'none';
                        }

                        function stepModal(delta) {
                            var vis = visibleIndexes();
                            if (vis.length < 2) return;
                            var pos = vis.indexOf(currentIdx);
                            var nextPos = (pos < 0 ? 0 : (pos + delta + vis.length) % vis.length);
                            renderModal(vis[nextPos]);
                        }

                        document.querySelectorAll('[data-ex-open]').forEach(function (trigger) {
                            trigger.addEventListener('click', function () {
                                var idx = parseInt(trigger.dataset.exOpen, 10);
                                if (isNaN(idx)) return;
                                renderModal(idx);
                                modal.showModal();
                            });
                        });

                        if (prevBtn) prevBtn.addEventListener('click', function () { stepModal(-1); });
                        if (nextBtn) nextBtn.addEventListener('click', function () { stepModal(1); });
                        if (closeBtn) closeBtn.addEventListener('click', function () { modal.close(); });
                        modal.addEventListener('click', function (e) { if (e.target === modal) modal.close(); });
                        modal.addEventListener('keydown', function (e) {
                            if (e.key === 'ArrowLeft') stepModal(-1);
                            if (e.key === 'ArrowRight') stepModal(1);
                        });
                    })();
                </script>
            @endif
        </div>
    </section>
@endif
@endsection
