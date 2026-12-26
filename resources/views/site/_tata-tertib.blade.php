@php
    $severityMeta = [
        'low' => ['label' => 'Ringan', 'range' => '0–15 poin'],
        'medium' => ['label' => 'Sedang', 'range' => '16–45 poin'],
        'high' => ['label' => 'Berat', 'range' => '46–75 poin'],
        'critical' => ['label' => 'Sangat berat', 'range' => '76–100 poin'],
    ];
@endphp

<style>
    /* ---------- Tata Tertib: Pedoman Kesiswaan Sekolah AR-Rasyid ---------- */
    .tt-section {
        background:
            radial-gradient(720px 360px at 96% 0%, color-mix(in srgb, var(--primary) 7%, transparent), transparent 64%),
            radial-gradient(540px 320px at 0% 35%, color-mix(in srgb, var(--accent-2, #f5b800) 6%, transparent), transparent 68%),
            linear-gradient(180deg, #f8fafc 0%, #ffffff 22%, #f8fafc 100%);
    }

    /* Editorial Intro + Compact Search & Dropdown Filter Panel */
    .tt-hero {
        display: grid;
        grid-template-columns: minmax(0, 1.05fr) minmax(360px, 1fr);
        gap: clamp(1.5rem, 3.8vw, 3rem);
        align-items: center;
        margin-bottom: clamp(1.85rem, 3.6vw, 2.5rem);
    }
    .tt-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: .7rem;
        font-size: .74rem;
        font-weight: 800;
        letter-spacing: .16em;
        text-transform: uppercase;
        color: var(--ink);
        margin-bottom: .75rem;
    }
    .tt-eyebrow::before {
        content: "";
        width: 28px;
        height: 2.5px;
        border-radius: 999px;
        background: var(--accent-2, #f5b800);
        flex: none;
    }
    .tt-hero-copy h2 {
        margin: 0 0 .8rem;
        font-size: clamp(1.7rem, 2.9vw, 2.3rem);
        font-weight: 800;
        line-height: 1.16;
        letter-spacing: -.028em;
        color: var(--ink);
        text-wrap: balance;
    }
    .tt-hero-copy p {
        margin: 0;
        max-width: 54ch;
        font-size: .98rem;
        line-height: 1.76;
        color: var(--text);
        text-wrap: pretty;
    }

    /* Search & Dropdown Card */
    .tt-filter-card {
        background: #fff;
        border: 1px solid color-mix(in srgb, var(--line) 88%, transparent);
        border-top: 3px solid var(--primary);
        border-radius: 18px;
        padding: 1.25rem 1.35rem 1.1rem;
        box-shadow: var(--shadow-card, 0 1px 2px rgba(16, 24, 40, .04), 0 8px 24px -8px rgba(16, 24, 40, .09));
        display: grid;
        gap: .9rem;
    }
    .tt-search {
        position: relative;
        width: 100%;
    }
    .tt-search > .ico {
        position: absolute;
        left: .95rem;
        top: 50%;
        transform: translateY(-50%);
        width: 1.05rem;
        height: 1.05rem;
        color: var(--muted);
        pointer-events: none;
    }
    .tt-search input {
        width: 100%;
        padding: .7rem 2.45rem .7rem 2.65rem;
        border-radius: 12px;
        border: 1.5px solid #dbe2ea;
        background: #f8fafc;
        color: var(--ink);
        font: 500 .93rem/1.35 inherit;
        transition: background .18s ease, border-color .18s ease, box-shadow .18s ease;
    }
    .tt-search input::placeholder { color: #7b8794; }
    .tt-search input:focus {
        background: #fff;
        border-color: var(--primary);
        box-shadow: 0 0 0 3px color-mix(in srgb, var(--primary) 14%, transparent);
        outline: none;
    }
    .tt-search-clear {
        position: absolute;
        right: .45rem;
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
    .tt-search-clear.show { display: grid; }
    .tt-search-clear:hover { background: #e2e8f0; color: var(--ink); }
    .tt-search-clear .ico { width: .9rem; height: .9rem; }

    .tt-select-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: .75rem;
    }
    .tt-field {
        display: grid;
        gap: .32rem;
        min-width: 0;
    }
    .tt-field label {
        font-size: .72rem;
        font-weight: 800;
        letter-spacing: .08em;
        text-transform: uppercase;
        color: #64748b;
    }
    .tt-select {
        width: 100%;
        appearance: none;
        -webkit-appearance: none;
        padding: .62rem 2.2rem .62rem .88rem;
        border-radius: 11px;
        border: 1.5px solid #dbe2ea;
        background-color: #fff;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%23475569' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right .75rem center;
        background-size: 15px 15px;
        color: var(--ink);
        font: 600 .88rem/1.35 inherit;
        cursor: pointer;
        transition: border-color .18s ease, box-shadow .18s ease;
    }
    .tt-select:hover { border-color: #94a3b8; }
    .tt-select:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px color-mix(in srgb, var(--primary) 14%, transparent);
        outline: none;
    }

    .tt-filter-foot {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: .5rem .85rem;
        padding-top: .75rem;
        border-top: 1px solid #f1f5f9;
    }
    .tt-count-note {
        font-size: .84rem;
        color: var(--muted);
        font-weight: 500;
        font-variant-numeric: tabular-nums;
    }
    .tt-count-note strong { color: var(--ink); font-weight: 700; }

    .tt-foot-actions {
        display: inline-flex;
        flex-wrap: wrap;
        align-items: center;
        gap: .5rem .7rem;
    }
    .tt-text-btn {
        border: 0;
        background: none;
        padding: .24rem .35rem;
        font: 700 .82rem/1.2 inherit;
        color: var(--ink);
        cursor: pointer;
        border-radius: 6px;
        transition: color .15s, background .15s;
    }
    .tt-text-btn:hover { color: var(--primary); background: color-mix(in srgb, var(--primary) 8%, #fff); }
    .tt-text-btn[hidden] { display: none; }

    .tt-print-btn {
        border: 1px solid #cbd5e1;
        background: #fff;
        color: var(--ink);
        padding: .36rem .78rem;
        border-radius: 9px;
        font: 700 .8rem/1.2 inherit;
        cursor: pointer;
        transition: border-color .15s, background .15s, color .15s;
    }
    .tt-print-btn:hover {
        border-color: var(--ink);
        background: var(--ink);
        color: #fff;
    }

    /* Two-Column Handbook Layout */
    .tt-layout {
        display: grid;
        grid-template-columns: 256px minmax(0, 1fr);
        gap: 1.85rem;
        align-items: start;
    }

    /* Left Sticky Directory Rail */
    .tt-rail {
        position: sticky;
        top: 100px;
        max-height: calc(100vh - 124px);
        overflow-y: auto;
        background: #fff;
        border: 1px solid color-mix(in srgb, var(--line) 88%, transparent);
        border-radius: 16px;
        padding: 1.15rem 1.05rem;
        box-shadow: var(--shadow-card, 0 8px 24px -8px rgba(16, 24, 40, .08));
        scrollbar-width: thin;
        scrollbar-color: #cbd5e1 transparent;
    }
    .tt-rail-title {
        font-size: .7rem;
        font-weight: 800;
        letter-spacing: .14em;
        text-transform: uppercase;
        color: var(--muted);
        padding: 0 .45rem .7rem;
        margin: 0 0 .65rem;
        border-bottom: 1px solid #f1f5f9;
    }
    .tt-rail-group { margin-bottom: .95rem; }
    .tt-rail-group:last-child { margin-bottom: 0; }
    .tt-rail-comp {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: .4rem;
        width: 100%;
        padding: .36rem .5rem;
        border: 0;
        background: none;
        border-radius: 8px;
        text-align: left;
        font: 800 .83rem/1.3 inherit;
        color: var(--ink);
        cursor: pointer;
        text-decoration: none;
        transition: background .15s, color .15s;
    }
    .tt-rail-comp:hover { background: color-mix(in srgb, var(--primary) 8%, #fff); color: var(--primary); }
    .tt-rail-comp small {
        font-size: .72rem;
        font-weight: 700;
        font-variant-numeric: tabular-nums;
        color: var(--muted);
    }
    .tt-rail-sublist {
        list-style: none;
        margin: .22rem 0 0 .45rem;
        padding: 0 0 0 .65rem;
        border-left: 1.5px solid #e2e8f0;
        display: grid;
        gap: .14rem;
    }
    .tt-rail-sub {
        display: block;
        padding: .26rem .45rem;
        border-radius: 6px;
        font-size: .8rem;
        font-weight: 500;
        line-height: 1.38;
        color: #475569;
        text-decoration: none;
        transition: background .15s, color .15s;
    }
    .tt-rail-sub:hover {
        background: #f1f5f9;
        color: var(--primary);
    }

    /* Main Content Column */
    .tt-main {
        display: grid;
        gap: 1.75rem;
        min-width: 0;
    }

    .tt-card {
        background: #fff;
        border: 1px solid color-mix(in srgb, var(--line) 88%, transparent);
        border-top: 3px solid var(--primary);
        border-radius: 18px;
        overflow: hidden;
        scroll-margin-top: 108px;
        box-shadow: var(--shadow-card, 0 8px 24px -8px rgba(16, 24, 40, .09));
    }
    .tt-card-head {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end;
        justify-content: space-between;
        gap: .75rem 1rem;
        padding: 1.3rem 1.55rem 1.15rem;
        background: linear-gradient(180deg, color-mix(in srgb, var(--primary) 4.5%, #fff), #fff);
        border-bottom: 1px solid #eef2f6;
    }
    .tt-part-no {
        display: block;
        font-size: .72rem;
        font-weight: 800;
        letter-spacing: .16em;
        text-transform: uppercase;
        color: var(--primary);
        margin-bottom: .28rem;
    }
    .tt-card-head h2 {
        margin: 0;
        font-size: clamp(1.22rem, 2vw, 1.48rem);
        font-weight: 800;
        letter-spacing: -.02em;
        color: var(--ink);
    }
    .tt-card-meta {
        font-size: .82rem;
        font-weight: 600;
        color: var(--muted);
        font-variant-numeric: tabular-nums;
        white-space: nowrap;
    }

    .tt-card-body {
        padding: 1.25rem 1.55rem 1.5rem;
        display: grid;
        gap: 1rem;
    }

    /* Collapsible Sub-Category Group (non-<details> for rock-solid print pagination) */
    .tt-group {
        border: 1px solid #e6ecf2;
        border-radius: 14px;
        overflow: hidden;
        background: #fff;
        scroll-margin-top: 112px;
        transition: border-color .2s ease, box-shadow .2s ease;
    }
    .tt-group.is-highlight {
        border-color: var(--accent-2, #f5b800);
        box-shadow: 0 0 0 3px color-mix(in srgb, var(--accent-2, #f5b800) 24%, transparent);
    }
    .tt-group-head {
        width: 100%;
        border: 0;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: .9rem 1.15rem;
        background: #f8fafc;
        text-align: left;
        font: inherit;
        cursor: pointer;
        user-select: none;
        transition: background .16s ease;
    }
    .tt-group-head:hover { background: #f1f5f9; }
    .tt-group.is-open .tt-group-head { border-bottom: 1px solid #e6ecf2; }
    .tt-group:not(.is-open) .tt-group-panel { display: none; }

    .tt-group-title {
        display: flex;
        align-items: baseline;
        gap: .65rem;
        min-width: 0;
    }
    .tt-group-idx {
        font-size: .78rem;
        font-weight: 800;
        font-variant-numeric: tabular-nums;
        color: var(--primary);
        flex: none;
    }
    .tt-group-title h3 {
        margin: 0;
        font-size: 1rem;
        font-weight: 700;
        color: var(--ink);
        line-height: 1.35;
    }
    .tt-group-right {
        display: inline-flex;
        align-items: center;
        gap: .85rem;
        flex: none;
    }
    .tt-group-count {
        font-size: .78rem;
        font-weight: 600;
        color: var(--muted);
        font-variant-numeric: tabular-nums;
        white-space: nowrap;
    }
    .tt-group-toggle {
        width: 24px;
        height: 24px;
        border-radius: 6px;
        display: grid;
        place-items: center;
        font-size: 1.15rem;
        font-weight: 500;
        line-height: 1;
        color: var(--ink);
        background: #fff;
        border: 1px solid #e2e8f0;
    }
    .tt-group-toggle::before { content: "+"; }
    .tt-group.is-open .tt-group-toggle::before { content: "−"; }

    /* Clean Scannable Table */
    .tt-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
    }
    .tt-table thead th {
        padding: .68rem 1rem;
        font-size: .72rem;
        font-weight: 800;
        letter-spacing: .07em;
        text-transform: uppercase;
        color: #64748b;
        background: #fcfdff;
        border-bottom: 1px solid #eef2f6;
    }
    .tt-table tbody td {
        padding: .9rem 1rem;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: top;
        font-size: .92rem;
        line-height: 1.62;
    }
    .tt-table tbody tr:last-child td { border-bottom: 0; }
    .tt-table tbody tr { transition: background .14s ease; }
    .tt-table tbody tr:hover { background: #fafcff; }
    .tt-table tbody tr.is-match { background: #fffdf2; }
    .tt-table tbody tr.is-match td:first-child { box-shadow: inset 3px 0 0 var(--accent-2, #f5b800); }

    .tt-col-no {
        width: 48px;
        color: #94a3b8;
        font-size: .8rem !important;
        font-weight: 700;
        font-variant-numeric: tabular-nums;
        white-space: nowrap;
    }
    .tt-col-violation {
        width: 46%;
        color: #0f172a;
        font-weight: 500;
    }
    .tt-col-sanction {
        width: 39%;
        color: #475569;
    }
    .tt-col-score {
        width: 112px;
        text-align: right;
        white-space: nowrap;
    }
    .tt-table thead th.tt-col-score { text-align: right; }

    .tt-mobile-lbl { display: none; }

    /* Refined Tonal Score Pill */
    .tt-score-wrap {
        display: inline-flex;
        flex-direction: column;
        align-items: flex-end;
        gap: .22rem;
    }
    .tt-score {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 48px;
        padding: .22rem .62rem;
        border-radius: 999px;
        font-size: .84rem;
        font-weight: 800;
        font-variant-numeric: tabular-nums;
        line-height: 1.25;
        border: 1px solid transparent;
    }
    .tt-score.is-low { background: #f0f9ff; border-color: #bae6fd; color: #0369a1; }
    .tt-score.is-medium { background: #fffbeb; border-color: #fde68a; color: #b45309; }
    .tt-score.is-high { background: #fff7ed; border-color: #fed7aa; color: #c2410c; }
    .tt-score.is-critical { background: #fef2f2; border-color: #fecaca; color: #b91c1c; }

    .tt-score-sub {
        font-size: .7rem;
        font-weight: 600;
        color: #64748b;
        letter-spacing: .01em;
    }

    /* Empty Search Box */
    .tt-empty {
        text-align: center;
        padding: 3rem 1.5rem;
        background: #fff;
        border: 1px dashed #cbd5e1;
        border-radius: 18px;
    }
    .tt-empty[hidden] { display: none; }
    .tt-empty h3 { margin: 0 0 .45rem; font-size: 1.1rem; color: var(--ink); }
    .tt-empty p { margin: 0 0 1.2rem; color: var(--muted); font-size: .93rem; }

    /* Bottom Partnership Note */
    .tt-footnote {
        margin-top: 2rem;
        padding: 1.35rem 1.6rem;
        border-radius: 16px;
        background: #fff;
        border: 1px solid color-mix(in srgb, var(--line) 88%, transparent);
        border-left: 4px solid var(--accent-2, #f5b800);
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 1rem 1.5rem;
        box-shadow: var(--shadow-card, 0 8px 24px -8px rgba(16, 24, 40, .06));
    }
    .tt-footnote p {
        margin: 0;
        max-width: 66ch;
        font-size: .92rem;
        line-height: 1.68;
        color: var(--text);
    }
    .tt-footnote strong { color: var(--ink); }
    .tt-footnote-link {
        display: inline-flex;
        align-items: center;
        padding: .55rem 1.15rem;
        border-radius: 999px;
        border: 1.5px solid var(--ink);
        color: var(--ink);
        font-size: .86rem;
        font-weight: 700;
        text-decoration: none;
        white-space: nowrap;
        transition: background .18s ease, color .18s ease;
    }
    .tt-footnote-link:hover { background: var(--ink); color: #fff; }

    /* Responsive (screen only — agar tidak memicu layout HP saat dicetak A4) */
    @media screen and (max-width: 1024px) {
        .tt-hero { grid-template-columns: 1fr; }
        .tt-layout { grid-template-columns: 1fr; }
        .tt-rail { display: none; }
    }

    @media screen and (max-width: 720px) {
        .tt-filter-card { padding: 1.05rem; }
        .tt-select-grid { grid-template-columns: 1fr; }
        .tt-card-head { padding: 1.1rem 1.1rem .95rem; }
        .tt-card-body { padding: .85rem .9rem 1.05rem; }
        .tt-group-head { padding: .8rem .95rem; }

        .tt-table thead { display: none; }
        .tt-table, .tt-table tbody { display: block; width: 100%; }
        .tt-table tbody tr {
            display: grid;
            grid-template-columns: auto 1fr;
            grid-template-areas:
                "no score"
                "violation violation"
                "sanction sanction";
            gap: .45rem .65rem;
            padding: .95rem 1rem;
            border-bottom: 1px solid #eef2f6;
        }
        .tt-table tbody tr:last-child { border-bottom: 0; }
        .tt-table tbody td {
            display: block;
            width: auto !important;
            padding: 0;
            border: 0;
        }
        .tt-col-no {
            grid-area: no;
            align-self: center;
        }
        .tt-col-score {
            grid-area: score;
            text-align: right;
        }
        .tt-score-wrap {
            flex-direction: row-reverse;
            align-items: center;
            gap: .45rem;
        }
        .tt-col-violation {
            grid-area: violation;
            font-size: .94rem;
            line-height: 1.55;
        }
        .tt-col-sanction {
            grid-area: sanction;
            margin-top: .2rem;
            padding: .6rem .78rem !important;
            border-radius: 10px;
            background: #f8fafc;
            border: 1px solid #eef2f6;
            font-size: .86rem;
            line-height: 1.52;
        }
        .tt-mobile-lbl {
            display: block;
            font-size: .68rem;
            font-weight: 800;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: #64748b;
            margin-bottom: .18rem;
        }
    }

    /* Formal Print Stylesheet (tanpa halaman kosong, tanpa skip-link, tabel mengalir rapi) */
    @page {
        size: A4 portrait;
        margin: 14mm 12mm;
    }
    @media print {
        .skip-link,
        .site-top,
        .cta-band,
        .site-footer,
        .back-top,
        .tt-filter-card,
        .tt-rail,
        .tt-footnote,
        .tt-group-toggle,
        .tt-empty,
        .page-title .crumb,
        .page-title::before,
        .page-title::after {
            display: none !important;
        }

        body {
            background: #fff !important;
            color: #0f172a !important;
        }

        .wrap {
            width: 100% !important;
            max-width: none !important;
            margin: 0 !important;
        }

        .hero-page .page-title,
        .page-title {
            padding: 0 0 10px !important;
            margin: 0 0 12px !important;
            background: #fff !important;
            color: #0f172a !important;
            border-bottom: 2px solid #0f172a !important;
        }
        .page-title h1 {
            color: #0f172a !important;
            font-size: 17pt !important;
        }

        .tt-section {
            background: #fff !important;
            padding: 0 !important;
        }
        .tt-hero {
            display: block !important;
            margin-bottom: 14px !important;
        }
        .tt-eyebrow {
            font-size: 8pt !important;
            margin-bottom: 4px !important;
        }
        .tt-hero-copy h2 {
            font-size: 13pt !important;
            margin-bottom: 4px !important;
        }
        .tt-hero-copy p {
            font-size: 9pt !important;
            line-height: 1.45 !important;
            max-width: none !important;
        }

        /* Wajib block & overflow:visible agar Chrome tidak memutus halaman kosong */
        .tt-layout,
        .tt-main,
        .tt-card,
        .tt-card-body,
        .tt-group,
        .tt-group-panel {
            display: block !important;
            overflow: visible !important;
            break-inside: auto !important;
            page-break-inside: auto !important;
        }

        .tt-card {
            border: 0 !important;
            border-radius: 0 !important;
            box-shadow: none !important;
            margin: 0 0 18px !important;
        }
        .tt-card-head {
            display: flex !important;
            align-items: baseline !important;
            justify-content: space-between !important;
            padding: 0 0 6px !important;
            margin: 0 0 10px !important;
            background: none !important;
            border: 0 !important;
            border-bottom: 1.5px solid #0f172a !important;
            break-after: avoid !important;
            page-break-after: avoid !important;
        }
        .tt-part-no { font-size: 7.5pt !important; margin-bottom: 2px !important; }
        .tt-card-head h2 { font-size: 12.5pt !important; }
        .tt-card-meta { font-size: 8.5pt !important; }
        .tt-card-body { padding: 0 !important; }

        .tt-group {
            border: 0 !important;
            border-radius: 0 !important;
            margin: 0 0 12px !important;
        }
        .tt-group-head {
            display: flex !important;
            padding: 5px 0 !important;
            margin: 0 !important;
            background: none !important;
            border: 0 !important;
            border-bottom: 1px solid #94a3b8 !important;
            break-after: avoid !important;
            page-break-after: avoid !important;
        }
        .tt-group-title h3 { font-size: 10pt !important; }
        .tt-group-idx, .tt-group-count { font-size: 8.5pt !important; }

        .tt-table {
            display: table !important;
            width: 100% !important;
            border-collapse: collapse !important;
        }
        .tt-table thead { display: table-header-group !important; }
        .tt-table tbody { display: table-row-group !important; }
        .tt-table tr {
            display: table-row !important;
            break-inside: avoid !important;
            page-break-inside: avoid !important;
        }
        .tt-table thead th,
        .tt-table tbody td {
            display: table-cell !important;
            padding: 5px 7px !important;
            font-size: 8.8pt !important;
            line-height: 1.4 !important;
            border-bottom: 1px solid #e2e8f0 !important;
        }
        .tt-table thead th {
            font-size: 7.5pt !important;
            background: #f1f5f9 !important;
            color: #334155 !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .tt-col-no { width: 32px !important; font-size: 8pt !important; }
        .tt-col-violation { width: 47% !important; }
        .tt-col-sanction { width: 38% !important; background: none !important; border-radius: 0 !important; }
        .tt-col-score { width: 82px !important; }
        .tt-mobile-lbl { display: none !important; }
        .tt-score {
            min-width: 34px !important;
            padding: 1px 6px !important;
            font-size: 8.2pt !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .tt-score-sub { font-size: 7pt !important; }
    }
</style>

<section class="section tt-section">
    <div class="wrap" id="ttWrap" data-tt-total="{{ $rulesTotal }}">
        @if ($rulesTotal === 0)
            <div class="tt-empty">
                <h3>Tata Tertib Sedang Diperbarui</h3>
                <p>Data tata tertib {{ $school->name }} sedang disiapkan oleh pihak sekolah. Silakan kunjungi kembali dalam waktu dekat.</p>
            </div>
        @else
            <header class="tt-hero">
                <div class="tt-hero-copy">
                    <span class="tt-eyebrow">Pedoman Kesiswaan</span>
                    <h2>Tata Tertib &amp; Pembinaan Karakter</h2>
                    <p>
                        Pedoman perilaku siswa {{ $school->name }} yang disusun untuk menumbuhkan kedisiplinan,
                        kerapian, kebersihan, dan akhlak mulia dalam lingkungan belajar yang aman serta kondusif.
                    </p>
                </div>

                <div class="tt-filter-card" role="region" aria-label="Pencarian dan filter tata tertib">
                    <div class="tt-search">
                        @include('partials.icon', ['name' => 'search'])
                        <input type="search"
                               id="ttSearchInput"
                               placeholder="Cari pelanggaran, sub-kategori, sanksi, atau skor..."
                               aria-label="Cari aturan tata tertib">
                        <button type="button" class="tt-search-clear" id="ttSearchClear" aria-label="Hapus pencarian">
                            @include('partials.icon', ['name' => 'x'])
                        </button>
                    </div>

                    <div class="tt-select-grid">
                        <div class="tt-field">
                            <label for="ttCompSelect">Kategori</label>
                            <select id="ttCompSelect" class="tt-select" aria-label="Filter kategori tata tertib">
                                <option value="">Semua ({{ $rulesTotal }})</option>
                                @foreach ($rulesByComponent as $compName => $categories)
                                    @php $compCount = $categories->sum(fn ($rows) => $rows->count()); @endphp
                                    <option value="{{ $compName }}">{{ $compName }} ({{ $compCount }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="tt-field">
                            <label for="ttSevSelect">Tingkat Poin</label>
                            <select id="ttSevSelect" class="tt-select" aria-label="Filter tingkat poin">
                                <option value="">Semua tingkat</option>
                                @foreach ($severityMeta as $sevKey => $sevInfo)
                                    <option value="{{ $sevKey }}">{{ $sevInfo['label'] }} ({{ $sevInfo['range'] }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="tt-filter-foot">
                        <span class="tt-count-note">
                            Menampilkan <strong id="ttVisibleCount">{{ $rulesTotal }}</strong> dari <strong>{{ $rulesTotal }}</strong> aturan
                        </span>
                        <div class="tt-foot-actions">
                            <button type="button" class="tt-text-btn" id="ttToggleAllBtn" data-expanded="1">Ringkas semua</button>
                            <button type="button" class="tt-text-btn" id="ttResetInlineBtn" hidden>Reset</button>
                            <button type="button" class="tt-print-btn" id="ttPrintBtn">Cetak</button>
                        </div>
                    </div>
                </div>
            </header>

            <div class="tt-layout">
                {{-- Navigasi Daftar Bagian (Desktop Sticky) --}}
                <nav class="tt-rail" aria-label="Daftar bagian tata tertib">
                    <p class="tt-rail-title">Daftar Bagian</p>
                    @foreach ($rulesByComponent as $compName => $categories)
                        @php
                            $partNum = $loop->iteration;
                            $compCount = $categories->sum(fn ($rows) => $rows->count());
                        @endphp
                        <div class="tt-rail-group" data-tt-nav-comp="{{ $compName }}">
                            <button type="button" class="tt-rail-comp" data-tt-jump-comp="tt-comp-{{ $partNum }}">
                                <span>{{ str_pad((string) $partNum, 2, '0', STR_PAD_LEFT) }}. {{ $compName }}</span>
                                <small data-tt-nav-comp-count>{{ $compCount }}</small>
                            </button>
                            <ul class="tt-rail-sublist">
                                @foreach ($categories as $catName => $rows)
                                    @php $subId = 'tt-sub-'.$partNum.'-'.$loop->iteration; @endphp
                                    <li data-tt-nav-sub="{{ $subId }}">
                                        <a href="#{{ $subId }}" class="tt-rail-sub" data-tt-jump-sub="{{ $subId }}">
                                            {{ $catName }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endforeach
                </nav>

                {{-- Daftar Aturan --}}
                <div class="tt-main" id="ttList">
                    @foreach ($rulesByComponent as $compName => $categories)
                        @php
                            $partNum = $loop->iteration;
                            $partPadded = str_pad((string) $partNum, 2, '0', STR_PAD_LEFT);
                            $compCount = $categories->sum(fn ($rows) => $rows->count());
                        @endphp
                        <article class="tt-card" id="tt-comp-{{ $partNum }}" data-tt-card="{{ $compName }}">
                            <div class="tt-card-head">
                                <div>
                                    <span class="tt-part-no">Bagian {{ $partPadded }}</span>
                                    <h2>{{ $compName }}</h2>
                                </div>
                                <span class="tt-card-meta">
                                    {{ $categories->count() }} sub-kategori · <span data-tt-card-count>{{ $compCount }}</span> aturan
                                </span>
                            </div>

                            <div class="tt-card-body">
                                @foreach ($categories as $catName => $rows)
                                    @php
                                        $subNum = $loop->iteration;
                                        $subId = 'tt-sub-'.$partNum.'-'.$subNum;
                                    @endphp
                                    <section class="tt-group is-open" id="{{ $subId }}" data-tt-subcat="{{ $subId }}">
                                        <button type="button"
                                                class="tt-group-head"
                                                data-tt-group-toggle
                                                aria-expanded="true"
                                                aria-controls="{{ $subId }}-panel">
                                            <span class="tt-group-title">
                                                <span class="tt-group-idx">{{ $partNum }}.{{ $subNum }}</span>
                                                <h3>{{ $catName }}</h3>
                                            </span>
                                            <span class="tt-group-right">
                                                <span class="tt-group-count"><span data-tt-sub-count>{{ $rows->count() }}</span> aturan</span>
                                                <span class="tt-group-toggle" aria-hidden="true"></span>
                                            </span>
                                        </button>

                                        <div class="tt-group-panel" id="{{ $subId }}-panel">
                                            <table class="tt-table">
                                                <thead>
                                                    <tr>
                                                        <th class="tt-col-no">No</th>
                                                        <th class="tt-col-violation">Bentuk Pelanggaran</th>
                                                        <th class="tt-col-sanction">Sanksi &amp; Pembinaan</th>
                                                        <th class="tt-col-score">Skor</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($rows as $rule)
                                                        @php
                                                            $sev = $rule->severity();
                                                            $sevLabel = $rule->severityLabel();
                                                            $searchBlob = mb_strtolower($compName.' '.$catName.' '.$rule->violation.' '.$rule->sanction.' '.$rule->score.' '.$sevLabel);
                                                        @endphp
                                                        <tr data-tt-row data-tt-sev="{{ $sev }}" data-tt-search="{{ $searchBlob }}">
                                                            <td class="tt-col-no">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</td>
                                                            <td class="tt-col-violation">{{ $rule->violation }}</td>
                                                            <td class="tt-col-sanction">
                                                                <span class="tt-mobile-lbl">Sanksi &amp; Pembinaan</span>
                                                                {{ $rule->sanction }}
                                                            </td>
                                                            <td class="tt-col-score">
                                                                <span class="tt-score-wrap">
                                                                    <span class="tt-score is-{{ $sev }}">{{ $rule->score }}</span>
                                                                    <span class="tt-score-sub">{{ $sevLabel }}</span>
                                                                </span>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </section>
                                @endforeach
                            </div>
                        </article>
                    @endforeach

                    <div class="tt-empty" id="ttEmptySearch" hidden>
                        <h3>Aturan Tidak Ditemukan</h3>
                        <p>Tidak ada butir tata tertib yang sesuai dengan kata kunci atau filter yang dipilih.</p>
                        <button type="button" class="btn btn-sm" id="ttResetBtn">Tampilkan Semua Aturan</button>
                    </div>
                </div>
            </div>

            <div class="tt-footnote">
                <p>
                    <strong>Catatan Pembinaan:</strong> Pencatatan skor pelanggaran diterapkan sebagai sarana
                    pendampingan karakter bersama antara pihak sekolah dan orang tua/wali murid.
                </p>
                <a class="tt-footnote-link" href="{{ route('contact', $school) }}">Hubungi Sekolah</a>
            </div>

            <script>
                (function () {
                    var searchInput = document.getElementById('ttSearchInput');
                    var searchClear = document.getElementById('ttSearchClear');
                    var compSelect = document.getElementById('ttCompSelect');
                    var sevSelect = document.getElementById('ttSevSelect');
                    var cards = document.querySelectorAll('[data-tt-card]');
                    var emptyBox = document.getElementById('ttEmptySearch');
                    var resetBtn = document.getElementById('ttResetBtn');
                    var resetInlineBtn = document.getElementById('ttResetInlineBtn');
                    var toggleAllBtn = document.getElementById('ttToggleAllBtn');
                    var printBtn = document.getElementById('ttPrintBtn');
                    var countEl = document.getElementById('ttVisibleCount');

                    var cssEsc = (window.CSS && typeof window.CSS.escape === 'function')
                        ? window.CSS.escape
                        : function (s) { return String(s).replace(/["\\]/g, '\\$&'); };

                    function setGroupOpen(group, isOpen) {
                        group.classList.toggle('is-open', isOpen);
                        var btn = group.querySelector('[data-tt-group-toggle]');
                        if (btn) btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                    }

                    document.querySelectorAll('[data-tt-group-toggle]').forEach(function (btn) {
                        btn.addEventListener('click', function () {
                            var group = btn.closest('[data-tt-subcat]');
                            if (!group) return;
                            setGroupOpen(group, !group.classList.contains('is-open'));
                        });
                    });

                    function applyFilter() {
                        var rawQ = searchInput ? searchInput.value : '';
                        var q = rawQ.trim().toLowerCase();
                        var activeComp = compSelect ? compSelect.value : '';
                        var activeSev = sevSelect ? sevSelect.value : '';
                        var hasFilter = q !== '' || activeComp !== '' || activeSev !== '';
                        var visibleTotal = 0;

                        if (searchClear) {
                            searchClear.classList.toggle('show', rawQ.length > 0);
                        }
                        if (resetInlineBtn) {
                            resetInlineBtn.hidden = !hasFilter;
                        }

                        cards.forEach(function (card) {
                            var comp = card.dataset.ttCard || '';
                            var navComp = document.querySelector('[data-tt-nav-comp="' + cssEsc(comp) + '"]');

                            if (activeComp !== '' && comp !== activeComp) {
                                card.style.display = 'none';
                                if (navComp) navComp.style.display = 'none';
                                return;
                            }

                            var cardVisible = 0;
                            card.querySelectorAll('[data-tt-subcat]').forEach(function (sub) {
                                var subId = sub.dataset.ttSubcat || '';
                                var navSub = document.querySelector('[data-tt-nav-sub="' + cssEsc(subId) + '"]');
                                var subVisible = 0;

                                sub.querySelectorAll('[data-tt-row]').forEach(function (row) {
                                    var sevOk = activeSev === '' || row.dataset.ttSev === activeSev;
                                    var textOk = q === '' || (row.dataset.ttSearch || '').indexOf(q) > -1;
                                    var ok = sevOk && textOk;
                                    row.style.display = ok ? '' : 'none';
                                    row.classList.toggle('is-match', q !== '' && ok);
                                    if (ok) {
                                        subVisible++;
                                        cardVisible++;
                                        visibleTotal++;
                                    }
                                });

                                sub.style.display = subVisible > 0 ? '' : 'none';
                                if (navSub) navSub.style.display = subVisible > 0 ? '' : 'none';

                                var subCountEl = sub.querySelector('[data-tt-sub-count]');
                                if (subCountEl) subCountEl.textContent = String(subVisible);

                                if ((q !== '' || activeSev !== '') && subVisible > 0) {
                                    setGroupOpen(sub, true);
                                }
                            });

                            card.style.display = cardVisible > 0 ? '' : 'none';
                            if (navComp) {
                                navComp.style.display = cardVisible > 0 ? '' : 'none';
                                var navCountEl = navComp.querySelector('[data-tt-nav-comp-count]');
                                if (navCountEl) navCountEl.textContent = String(cardVisible);
                            }
                            var cardCountEl = card.querySelector('[data-tt-card-count]');
                            if (cardCountEl) cardCountEl.textContent = String(cardVisible);
                        });

                        if (countEl) countEl.textContent = String(visibleTotal);
                        if (emptyBox) emptyBox.hidden = visibleTotal > 0;
                    }

                    function resetAll() {
                        if (searchInput) searchInput.value = '';
                        if (compSelect) compSelect.value = '';
                        if (sevSelect) sevSelect.value = '';
                        applyFilter();
                    }

                    if (searchInput) searchInput.addEventListener('input', applyFilter);
                    if (compSelect) compSelect.addEventListener('change', applyFilter);
                    if (sevSelect) sevSelect.addEventListener('change', applyFilter);

                    if (searchClear) {
                        searchClear.addEventListener('click', function () {
                            if (searchInput) {
                                searchInput.value = '';
                                searchInput.focus();
                            }
                            applyFilter();
                        });
                    }

                    if (resetBtn) resetBtn.addEventListener('click', resetAll);
                    if (resetInlineBtn) resetInlineBtn.addEventListener('click', resetAll);

                    if (toggleAllBtn) {
                        toggleAllBtn.addEventListener('click', function () {
                            var expanded = toggleAllBtn.dataset.expanded === '1';
                            document.querySelectorAll('[data-tt-subcat]').forEach(function (g) {
                                if (g.style.display !== 'none') setGroupOpen(g, !expanded);
                            });
                            toggleAllBtn.dataset.expanded = expanded ? '0' : '1';
                            toggleAllBtn.textContent = expanded ? 'Buka semua' : 'Ringkas semua';
                        });
                    }

                    if (printBtn) {
                        printBtn.addEventListener('click', function () {
                            window.print();
                        });
                    }

                    // Lompat ke kategori dari daftar bagian samping
                    document.querySelectorAll('[data-tt-jump-comp]').forEach(function (btn) {
                        btn.addEventListener('click', function () {
                            var target = document.getElementById(btn.dataset.ttJumpComp);
                            if (target) {
                                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                            }
                        });
                    });

                    // Lompat ke sub-kategori dari daftar bagian samping + buka otomatis & sorot lembut
                    document.querySelectorAll('[data-tt-jump-sub]').forEach(function (link) {
                        link.addEventListener('click', function (e) {
                            var target = document.getElementById(link.dataset.ttJumpSub);
                            if (!target) return;
                            e.preventDefault();
                            setGroupOpen(target, true);
                            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                            target.classList.remove('is-highlight');
                            void target.offsetWidth;
                            target.classList.add('is-highlight');
                            window.setTimeout(function () { target.classList.remove('is-highlight'); }, 1500);
                        });
                    });
                })();
            </script>
        @endif
    </div>
</section>
