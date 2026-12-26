@php
    $surahsTotal = $surahs->count();
    $allGrades = $surahsByGroup->keys()->values();
    $allSemesters = $surahs->pluck('semester')->unique()->values();

    $modalPayload = $surahs->values()->map(fn ($s, $idx) => [
        'index' => $idx,
        'id' => $s->id,
        'grade' => $s->grade,
        'semester' => $s->semester,
        'surah_number' => $s->surah_number,
        'name' => $s->name,
        'arabic_name' => $s->arabic_name,
        'meaning' => $s->meaning,
        'juz' => $s->juz,
        'ayat_count' => $s->ayat_count,
        'notes' => $s->notes,
        'verses' => $s->versesList(),
    ])->all();

    $indexById = [];
    foreach ($modalPayload as $entry) {
        $indexById[$entry['id']] = $entry['index'];
    }
@endphp

@push('head')
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&display=swap" rel="stylesheet">
@endpush

<style>
    /* ---------- Hafalan Surah: Kurikulum Tahfidz Sekolah AR-Rasyid ---------- */
    .hf-section {
        background:
            radial-gradient(760px 360px at 96% 0%, color-mix(in srgb, var(--primary) 7%, transparent), transparent 64%),
            radial-gradient(540px 320px at 0% 35%, color-mix(in srgb, var(--accent-2, #f5b800) 6%, transparent), transparent 68%),
            linear-gradient(180deg, #f8fafc 0%, #ffffff 24%, #f8fafc 100%);
    }

    .hf-arabic {
        font-family: "Amiri", "Traditional Arabic", "Scheherazade New", serif;
    }

    /* Editorial Intro + Search & Dropdown Filter Panel */
    .hf-hero {
        display: grid;
        grid-template-columns: minmax(0, 1.05fr) minmax(360px, 1fr);
        gap: clamp(1.5rem, 3.8vw, 3rem);
        align-items: center;
        margin-bottom: clamp(1.85rem, 3.6vw, 2.5rem);
    }
    .hf-eyebrow {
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
    .hf-eyebrow::before {
        content: "";
        width: 28px;
        height: 2.5px;
        border-radius: 999px;
        background: var(--accent-2, #f5b800);
        flex: none;
    }
    .hf-hero-copy h2 {
        margin: 0 0 .8rem;
        font-size: clamp(1.7rem, 2.9vw, 2.3rem);
        font-weight: 800;
        line-height: 1.16;
        letter-spacing: -.028em;
        color: var(--ink);
        text-wrap: balance;
    }
    .hf-hero-copy p {
        margin: 0;
        max-width: 54ch;
        font-size: .98rem;
        line-height: 1.76;
        color: var(--text);
        text-wrap: pretty;
    }

    /* Search & Dropdown Card */
    .hf-filter-card {
        background: #fff;
        border: 1px solid color-mix(in srgb, var(--line) 88%, transparent);
        border-top: 3px solid var(--primary);
        border-radius: 18px;
        padding: 1.25rem 1.35rem 1.1rem;
        box-shadow: var(--shadow-card, 0 1px 2px rgba(16, 24, 40, .04), 0 8px 24px -8px rgba(16, 24, 40, .09));
        display: grid;
        gap: .9rem;
    }
    .hf-search {
        position: relative;
        width: 100%;
    }
    .hf-search > .ico {
        position: absolute;
        left: .95rem;
        top: 50%;
        transform: translateY(-50%);
        width: 1.05rem;
        height: 1.05rem;
        color: var(--muted);
        pointer-events: none;
    }
    .hf-search input {
        width: 100%;
        padding: .7rem 2.45rem .7rem 2.65rem;
        border-radius: 12px;
        border: 1.5px solid #dbe2ea;
        background: #f8fafc;
        color: var(--ink);
        font: 500 .93rem/1.35 inherit;
        transition: background .18s ease, border-color .18s ease, box-shadow .18s ease;
    }
    .hf-search input::placeholder { color: #7b8794; }
    .hf-search input:focus {
        background: #fff;
        border-color: var(--primary);
        box-shadow: 0 0 0 3px color-mix(in srgb, var(--primary) 14%, transparent);
        outline: none;
    }
    .hf-search-clear {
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
    .hf-search-clear.show { display: grid; }
    .hf-search-clear:hover { background: #e2e8f0; color: var(--ink); }
    .hf-search-clear .ico { width: .9rem; height: .9rem; }

    .hf-select-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: .75rem;
    }
    .hf-field {
        display: grid;
        gap: .32rem;
        min-width: 0;
    }
    .hf-field label {
        font-size: .72rem;
        font-weight: 800;
        letter-spacing: .08em;
        text-transform: uppercase;
        color: #64748b;
    }
    .hf-select {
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
    .hf-select:hover { border-color: #94a3b8; }
    .hf-select:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px color-mix(in srgb, var(--primary) 14%, transparent);
        outline: none;
    }

    .hf-filter-foot {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: .5rem .85rem;
        padding-top: .75rem;
        border-top: 1px solid #f1f5f9;
    }
    .hf-count-note {
        font-size: .84rem;
        color: var(--muted);
        font-weight: 500;
        font-variant-numeric: tabular-nums;
    }
    .hf-count-note strong { color: var(--ink); font-weight: 700; }

    .hf-foot-actions {
        display: inline-flex;
        flex-wrap: wrap;
        align-items: center;
        gap: .5rem .7rem;
    }
    .hf-text-btn {
        border: 0;
        background: none;
        padding: .24rem .35rem;
        font: 700 .82rem/1.2 inherit;
        color: var(--ink);
        cursor: pointer;
        border-radius: 6px;
        transition: color .15s, background .15s;
    }
    .hf-text-btn:hover { color: var(--primary); background: color-mix(in srgb, var(--primary) 8%, #fff); }
    .hf-text-btn[hidden] { display: none; }

    .hf-print-btn {
        border: 1px solid #cbd5e1;
        background: #fff;
        color: var(--ink);
        padding: .36rem .78rem;
        border-radius: 9px;
        font: 700 .8rem/1.2 inherit;
        cursor: pointer;
        transition: border-color .15s, background .15s, color .15s;
    }
    .hf-print-btn:hover { border-color: var(--ink); background: var(--ink); color: #fff; }

    /* Two-Column Curriculum Layout */
    .hf-layout {
        display: grid;
        grid-template-columns: 248px minmax(0, 1fr);
        gap: 1.85rem;
        align-items: start;
    }

    /* Sticky Left Rail */
    .hf-rail {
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
    .hf-rail-title {
        font-size: .7rem;
        font-weight: 800;
        letter-spacing: .14em;
        text-transform: uppercase;
        color: var(--muted);
        padding: 0 .45rem .7rem;
        margin: 0 0 .65rem;
        border-bottom: 1px solid #f1f5f9;
    }
    .hf-rail-group { margin-bottom: .9rem; }
    .hf-rail-group:last-child { margin-bottom: 0; }
    .hf-rail-grade {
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
        font: 800 .84rem/1.3 inherit;
        color: var(--ink);
        cursor: pointer;
        transition: background .15s, color .15s;
    }
    .hf-rail-grade:hover { background: color-mix(in srgb, var(--primary) 8%, #fff); color: var(--primary); }
    .hf-rail-grade small {
        font-size: .72rem;
        font-weight: 700;
        font-variant-numeric: tabular-nums;
        color: var(--muted);
    }
    .hf-rail-semlist {
        list-style: none;
        margin: .22rem 0 0 .45rem;
        padding: 0 0 0 .65rem;
        border-left: 1.5px solid #e2e8f0;
        display: grid;
        gap: .16rem;
    }
    .hf-rail-sem {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: .4rem;
        padding: .28rem .45rem;
        border-radius: 6px;
        font-size: .8rem;
        font-weight: 500;
        color: #475569;
        text-decoration: none;
        transition: background .15s, color .15s;
    }
    .hf-rail-sem:hover { background: #f1f5f9; color: var(--primary); }
    .hf-rail-sem small {
        font-size: .72rem;
        font-weight: 700;
        font-variant-numeric: tabular-nums;
        color: #94a3b8;
    }

    /* Main Column */
    .hf-main {
        display: grid;
        gap: 1.75rem;
        min-width: 0;
    }

    .hf-grade-card {
        background: #fff;
        border: 1px solid color-mix(in srgb, var(--line) 88%, transparent);
        border-top: 3px solid var(--primary);
        border-radius: 18px;
        overflow: hidden;
        scroll-margin-top: 108px;
        box-shadow: var(--shadow-card, 0 8px 24px -8px rgba(16, 24, 40, .09));
    }
    .hf-grade-head {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end;
        justify-content: space-between;
        gap: .75rem 1rem;
        padding: 1.3rem 1.55rem 1.15rem;
        background: linear-gradient(180deg, color-mix(in srgb, var(--primary) 4.5%, #fff), #fff);
        border-bottom: 1px solid #eef2f6;
    }
    .hf-grade-kicker {
        display: block;
        font-size: .72rem;
        font-weight: 800;
        letter-spacing: .16em;
        text-transform: uppercase;
        color: var(--primary);
        margin-bottom: .28rem;
    }
    .hf-grade-head h2 {
        margin: 0;
        font-size: clamp(1.22rem, 2vw, 1.48rem);
        font-weight: 800;
        letter-spacing: -.02em;
        color: var(--ink);
    }
    .hf-grade-meta {
        font-size: .82rem;
        font-weight: 600;
        color: var(--muted);
        font-variant-numeric: tabular-nums;
        white-space: nowrap;
    }

    .hf-grade-body {
        padding: 1.35rem 1.55rem 1.55rem;
        display: grid;
        gap: 1.65rem;
    }

    /* Semester Sub-block */
    .hf-sem-block {
        scroll-margin-top: 112px;
        border-radius: 12px;
        transition: box-shadow .25s ease;
    }
    .hf-sem-block.is-highlight {
        box-shadow: 0 0 0 4px color-mix(in srgb, var(--accent-2, #f5b800) 28%, transparent);
    }
    .hf-sem-head {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: .5rem 1rem;
        padding-bottom: .72rem;
        margin-bottom: 1rem;
        border-bottom: 1px solid #eef2f6;
    }
    .hf-sem-title {
        display: inline-flex;
        align-items: center;
        gap: .65rem;
    }
    .hf-sem-title::before {
        content: "";
        width: 4px;
        height: 18px;
        border-radius: 999px;
        background: var(--accent-2, #f5b800);
        flex: none;
    }
    .hf-sem-title h3 {
        margin: 0;
        font-size: 1.03rem;
        font-weight: 800;
        color: var(--ink);
    }
    .hf-sem-meta {
        display: inline-flex;
        align-items: center;
        gap: .5rem;
        font-size: .79rem;
        font-weight: 600;
        color: var(--muted);
        font-variant-numeric: tabular-nums;
    }
    .hf-juz-tag {
        padding: .16rem .58rem;
        border-radius: 999px;
        background: #f1f5f9;
        color: var(--ink);
        font-size: .73rem;
        font-weight: 700;
    }

    /* Surah Card Grid */
    .hf-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: .85rem;
    }
    .hf-surah {
        width: 100%;
        display: flex;
        align-items: center;
        gap: .9rem;
        padding: .95rem 1.05rem;
        border-radius: 14px;
        border: 1px solid #e6ecf2;
        background: #fff;
        text-align: left;
        font: inherit;
        color: inherit;
        transition: transform .22s var(--ease-out, cubic-bezier(.22, 1, .36, 1)),
                    border-color .2s ease,
                    box-shadow .22s ease,
                    background .2s ease;
    }
    button.hf-surah { cursor: pointer; }
    button.hf-surah:hover {
        transform: translateY(-2px);
        border-color: color-mix(in srgb, var(--primary) 48%, #fff);
        box-shadow: 0 12px 28px -12px rgba(15, 23, 42, .16);
        background: #fcfefe;
    }
    .hf-surah.is-match {
        background: #fffdf4;
        border-color: color-mix(in srgb, var(--accent-2, #f5b800) 65%, #e2e8f0);
    }

    /* Architectural Surah Number Emblem */
    .hf-num {
        position: relative;
        flex: none;
        width: 42px;
        height: 42px;
        border-radius: 12px;
        display: grid;
        place-items: center;
        background: color-mix(in srgb, var(--primary) 8%, #fff);
        border: 1px solid color-mix(in srgb, var(--primary) 20%, #fff);
        color: var(--primary);
        font-size: .84rem;
        font-weight: 800;
        font-variant-numeric: tabular-nums;
        transition: background .2s ease, color .2s ease, border-color .2s ease;
    }
    button.hf-surah:hover .hf-num {
        background: var(--primary);
        border-color: var(--primary);
        color: #fff;
    }

    .hf-info {
        flex: 1;
        min-width: 0;
    }
    .hf-name {
        display: block;
        font-size: .96rem;
        font-weight: 800;
        color: var(--ink);
        line-height: 1.3;
        letter-spacing: -.01em;
        transition: color .18s ease;
    }
    button.hf-surah:hover .hf-name { color: var(--primary); }
    .hf-meaning {
        display: block;
        margin-top: .14rem;
        font-size: .81rem;
        color: #5b6776;
        line-height: 1.4;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .hf-meta-line {
        display: flex;
        flex-wrap: wrap;
        gap: .25rem .45rem;
        margin-top: .34rem;
        font-size: .73rem;
        font-weight: 600;
        color: #8492a6;
        font-variant-numeric: tabular-nums;
    }

    .hf-right {
        flex: none;
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: .22rem;
        text-align: right;
    }
    .hf-ar-title {
        font-size: 1.42rem;
        font-weight: 700;
        line-height: 1.25;
        color: var(--ink);
        transition: color .18s ease;
    }
    button.hf-surah:hover .hf-ar-title { color: var(--primary); }
    .hf-read-cue {
        font-size: .72rem;
        font-weight: 700;
        color: var(--primary);
        opacity: .85;
        transition: transform .18s ease, opacity .18s ease;
    }
    button.hf-surah:hover .hf-read-cue { transform: translateX(2px); opacity: 1; }

    /* Empty Box */
    .hf-empty {
        text-align: center;
        padding: 3.2rem 1.5rem;
        background: #fff;
        border: 1px dashed #cbd5e1;
        border-radius: 18px;
    }
    .hf-empty[hidden] { display: none; }
    .hf-empty h3 { margin: 0 0 .45rem; font-size: 1.12rem; color: var(--ink); }
    .hf-empty p { margin: 0 auto 1.2rem; max-width: 48ch; color: var(--muted); font-size: .94rem; line-height: 1.65; }

    /* Serene Mushaf & Mode Hafalan Dialog */
    .hf-dialog {
        width: min(780px, calc(100% - 1.5rem));
        max-height: min(88vh, 840px);
        margin: auto;
        padding: 0;
        border: 0;
        border-radius: 22px;
        background: #fff;
        color: var(--ink);
        box-shadow: 0 32px 80px -16px rgba(10, 22, 36, .42);
        overflow: hidden;
    }
    .hf-dialog[open] {
        display: flex;
        flex-direction: column;
    }
    .hf-dialog::backdrop {
        background: rgba(15, 23, 42, .56);
        backdrop-filter: blur(4px);
    }

    .hf-dlg-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 1rem;
        padding: 1.3rem 1.5rem 1.05rem;
        background: linear-gradient(180deg, color-mix(in srgb, var(--primary) 6%, #fff), #fff);
        border-top: 4px solid var(--primary);
        border-bottom: 1px solid #eef2f6;
        flex: none;
    }
    .hf-dlg-title-row {
        display: flex;
        flex-wrap: wrap;
        align-items: baseline;
        gap: .4rem .85rem;
    }
    .hf-dlg-head h3 {
        margin: 0;
        font-size: 1.25rem;
        font-weight: 800;
        color: var(--ink);
    }
    .hf-dlg-ar {
        font-size: 1.65rem;
        font-weight: 700;
        color: var(--primary);
        line-height: 1.2;
    }
    .hf-dlg-sub {
        margin: .3rem 0 0;
        font-size: .84rem;
        color: var(--muted);
        font-weight: 500;
    }
    .hf-dlg-close {
        flex: none;
        width: 36px;
        height: 36px;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        background: #fff;
        color: #475569;
        display: grid;
        place-items: center;
        cursor: pointer;
        padding: 0;
        transition: background .15s, color .15s, border-color .15s;
    }
    .hf-dlg-close:hover { background: #f1f5f9; color: var(--ink); border-color: #cbd5e1; }
    .hf-dlg-close .ico { width: 1.1rem; height: 1.1rem; }

    /* Mode Switch Bar */
    .hf-dlg-bar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: .75rem;
        padding: .75rem 1.5rem;
        background: #f8fafc;
        border-bottom: 1px solid #eef2f6;
        flex: none;
    }
    .hf-mode-tabs {
        display: inline-flex;
        padding: .22rem;
        border-radius: 11px;
        background: #e9eef4;
        gap: .2rem;
    }
    .hf-mode-tab {
        border: 0;
        background: transparent;
        color: #475569;
        padding: .42rem .92rem;
        border-radius: 9px;
        font: 700 .82rem/1.2 inherit;
        cursor: pointer;
        transition: background .16s, color .16s, box-shadow .16s;
    }
    .hf-mode-tab.is-active {
        background: #fff;
        color: var(--ink);
        box-shadow: 0 1px 4px rgba(15, 23, 42, .1);
    }
    .hf-dlg-hint {
        font-size: .78rem;
        color: var(--muted);
        font-weight: 500;
    }

    /* Dialog Body */
    .hf-dlg-body {
        flex: 1;
        overflow-y: auto;
        padding: 1.45rem 1.5rem 1.6rem;
        background: #fff;
    }

    /* Full Mushaf Paper */
    .hf-mushaf {
        background: #fdfcf7;
        border: 1px solid #ebe3ce;
        border-radius: 16px;
        padding: clamp(1.35rem, 3vw, 2.1rem);
        box-shadow: inset 0 0 0 4px #fdfcf7, inset 0 0 0 5px #f1ead6;
    }
    .hf-basmalah {
        text-align: center;
        font-size: clamp(1.45rem, 2.5vw, 1.85rem);
        line-height: 2;
        color: var(--primary);
        padding-bottom: .9rem;
        margin-bottom: 1.1rem;
        border-bottom: 1px dashed #e6dcc0;
    }
    .hf-verses-list {
        list-style: none;
        margin: 0;
        padding: 0;
        display: grid;
        gap: .65rem;
    }
    .hf-verse-line {
        direction: rtl;
        text-align: right;
        font-size: clamp(1.5rem, 2.7vw, 1.95rem);
        line-height: 2.3;
        color: #152230;
        padding: .45rem .6rem;
        border-radius: 10px;
        transition: background .15s ease;
    }
    .hf-verse-line:hover { background: rgba(245, 184, 0, .09); }

    /* Mode Hafalan (Step-by-step Muroja'ah) */
    .hf-practice[hidden],
    .hf-mushaf-wrap[hidden] { display: none; }

    .hf-progress-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: .75rem;
        margin-bottom: .55rem;
        font-size: .82rem;
        font-weight: 700;
        color: var(--muted);
        font-variant-numeric: tabular-nums;
    }
    .hf-progress-track {
        height: 6px;
        border-radius: 999px;
        background: #e9eef4;
        overflow: hidden;
        margin-bottom: 1.25rem;
    }
    .hf-progress-fill {
        height: 100%;
        width: 0;
        border-radius: 999px;
        background: linear-gradient(90deg, var(--primary), var(--accent-2, #f5b800));
        transition: width .25s ease;
    }

    .hf-flashcard {
        min-height: 210px;
        display: grid;
        place-items: center;
        padding: 2rem 1.5rem;
        border-radius: 18px;
        background: #fdfcf7;
        border: 1px solid #ebe3ce;
        text-align: center;
        cursor: pointer;
        user-select: none;
    }
    .hf-flashcard-text {
        direction: rtl;
        font-size: clamp(1.75rem, 3.4vw, 2.35rem);
        line-height: 2.3;
        color: #152230;
        transition: filter .22s ease, opacity .22s ease;
    }
    .hf-flashcard.is-masked .hf-flashcard-text {
        filter: blur(10px);
        opacity: .42;
    }
    .hf-flashcard-tip {
        margin-top: .75rem;
        font-size: .78rem;
        font-weight: 600;
        color: var(--muted);
    }

    .hf-practice-ctrl {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: .75rem;
        margin-top: 1.15rem;
    }
    .hf-step-btn {
        border: 1px solid #cbd5e1;
        background: #fff;
        color: var(--ink);
        padding: .55rem 1.05rem;
        border-radius: 11px;
        font: 700 .86rem/1.2 inherit;
        cursor: pointer;
        transition: background .16s, border-color .16s, color .16s;
    }
    .hf-step-btn:hover:not(:disabled) { background: var(--ink); border-color: var(--ink); color: #fff; }
    .hf-step-btn:disabled { opacity: .4; cursor: not-allowed; }
    .hf-step-btn--primary {
        background: var(--primary);
        border-color: var(--primary);
        color: #fff;
    }
    .hf-step-btn--primary:hover:not(:disabled) {
        background: color-mix(in srgb, var(--primary) 86%, #000);
        border-color: color-mix(in srgb, var(--primary) 86%, #000);
    }
    .hf-mask-btn {
        border: 1px solid color-mix(in srgb, var(--accent-2, #f5b800) 65%, #cbd5e1);
        background: #fffbeb;
        color: #92400e;
        padding: .52rem .95rem;
        border-radius: 11px;
        font: 700 .83rem/1.2 inherit;
        cursor: pointer;
        transition: background .15s;
    }
    .hf-mask-btn:hover { background: #fef3c7; }

    .hf-dlg-note {
        margin-top: 1.1rem;
        padding: .85rem 1.05rem;
        border-radius: 12px;
        background: #f8fafc;
        border-left: 3px solid var(--accent-2, #f5b800);
        font-size: .86rem;
        color: var(--text);
        line-height: 1.6;
    }
    .hf-dlg-note[hidden] { display: none; }

    /* Modal Footer */
    .hf-dlg-foot {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: .75rem;
        padding: .9rem 1.5rem;
        background: #f8fafc;
        border-top: 1px solid #eef2f6;
        flex: none;
    }
    .hf-nav-surah {
        border: 1px solid #dbe2ea;
        background: #fff;
        color: var(--ink);
        padding: .46rem .9rem;
        border-radius: 10px;
        font: 700 .82rem/1.2 inherit;
        cursor: pointer;
        transition: border-color .15s, color .15s, background .15s;
    }
    .hf-nav-surah:hover { border-color: var(--primary); color: var(--primary); }

    /* Responsive (screen only so print never shrinks to mobile layout) */
    @media screen and (max-width: 1024px) {
        .hf-hero { grid-template-columns: 1fr; }
        .hf-layout { grid-template-columns: 1fr; }
        .hf-rail { display: none; }
    }
    @media screen and (max-width: 680px) {
        .hf-filter-card { padding: 1.05rem; }
        .hf-select-grid { grid-template-columns: 1fr; }
        .hf-grade-head { padding: 1.1rem 1.1rem .95rem; }
        .hf-grade-body { padding: 1.05rem 1rem 1.2rem; }
        .hf-grid { grid-template-columns: 1fr; }
        .hf-dlg-head, .hf-dlg-bar, .hf-dlg-body, .hf-dlg-foot { padding-inline: 1rem; }
    }

    /* Formal Print Stylesheet (tanpa halaman kosong, tanpa skip-link) */
    @page {
        size: A4 portrait;
        margin: 14mm 12mm;
    }
    @media print {
        .skip-link,
        .site-top,
        .prg-tabs,
        .cta-band,
        .site-footer,
        .back-top,
        .hf-filter-card,
        .hf-rail,
        .hf-dialog,
        .hf-read-cue,
        .hf-empty,
        .page-title .crumb,
        .page-title::before,
        .page-title::after {
            display: none !important;
        }
        body { background: #fff !important; color: #0f172a !important; }
        .wrap { width: 100% !important; max-width: none !important; margin: 0 !important; }
        .hero-page .page-title,
        .page-title {
            padding: 0 0 10px !important;
            margin: 0 0 12px !important;
            background: #fff !important;
            color: #0f172a !important;
            border-bottom: 2px solid #0f172a !important;
        }
        .page-title h1 { color: #0f172a !important; font-size: 17pt !important; }
        .hf-section { background: #fff !important; padding: 0 !important; }
        .hf-hero { display: block !important; margin-bottom: 14px !important; }
        .hf-hero-copy h2 { font-size: 13pt !important; margin-bottom: 4px !important; }
        .hf-hero-copy p { font-size: 9pt !important; line-height: 1.45 !important; max-width: none !important; }

        .hf-layout,
        .hf-main,
        .hf-grade-card,
        .hf-grade-body,
        .hf-sem-block {
            display: block !important;
            overflow: visible !important;
            break-inside: auto !important;
            page-break-inside: auto !important;
        }
        .hf-grade-card {
            border: 0 !important;
            border-radius: 0 !important;
            box-shadow: none !important;
            margin: 0 0 16px !important;
        }
        .hf-grade-head {
            display: flex !important;
            padding: 0 0 6px !important;
            margin: 0 0 10px !important;
            background: none !important;
            border: 0 !important;
            border-bottom: 1.5px solid #0f172a !important;
            break-after: avoid !important;
            page-break-after: avoid !important;
        }
        .hf-grade-body { padding: 0 !important; }
        .hf-sem-block { margin: 0 0 12px !important; }
        .hf-sem-head {
            padding-bottom: 4px !important;
            margin-bottom: 8px !important;
            break-after: avoid !important;
            page-break-after: avoid !important;
        }
        .hf-grid {
            display: grid !important;
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            gap: 6px !important;
        }
        .hf-surah {
            padding: 6px 8px !important;
            border-radius: 6px !important;
            border: 1px solid #cbd5e1 !important;
            box-shadow: none !important;
            break-inside: avoid !important;
            page-break-inside: avoid !important;
        }
        .hf-num { width: 30px !important; height: 30px !important; font-size: 8pt !important; border-radius: 6px !important; }
        .hf-name { font-size: 9pt !important; }
        .hf-meaning { font-size: 7.5pt !important; }
        .hf-meta-line { font-size: 7pt !important; margin-top: 2px !important; }
        .hf-ar-title { font-size: 12pt !important; }
    }
</style>

<section class="section hf-section">
    <div class="wrap" id="hfWrap">
        @if ($surahsTotal === 0)
            <div class="hf-empty">
                <h3>Target Hafalan Surah Sedang Disiapkan</h3>
                <p>Daftar target hafalan surah Al-Qur'an untuk {{ $school->name }} sedang dalam proses penyusunan oleh tim kurikulum dan tahfidz.</p>
            </div>
        @else
            <header class="hf-hero">
                <div class="hf-hero-copy">
                    <span class="hf-eyebrow">Program Tahfidz</span>
                    <h2>Target Hafalan Al-Qur'an</h2>
                    <p>
                        Kurikulum hafalan surah Al-Qur'an {{ $school->name }} yang disusun bertahap per kelas dan semester
                        untuk membimbing siswa menghafal secara terukur, tartil, dan berkesinambungan.
                    </p>
                </div>

                <div class="hf-filter-card" role="region" aria-label="Pencarian dan filter hafalan surah">
                    <div class="hf-search">
                        @include('partials.icon', ['name' => 'search'])
                        <input type="search"
                               id="hfSearchInput"
                               placeholder="Cari nama surah, arti, juz, atau nomor Q.S...."
                               aria-label="Cari surah hafalan">
                        <button type="button" class="hf-search-clear" id="hfSearchClear" aria-label="Hapus pencarian">
                            @include('partials.icon', ['name' => 'x'])
                        </button>
                    </div>

                    <div class="hf-select-grid">
                        <div class="hf-field">
                            <label for="hfGradeSelect">Kelas</label>
                            <select id="hfGradeSelect" class="hf-select" aria-label="Filter kelas">
                                <option value="">Semua Kelas ({{ $surahsTotal }})</option>
                                @foreach ($surahsByGroup as $gradeName => $semGroups)
                                    @php $gradeCount = $semGroups->sum(fn ($rows) => $rows->count()); @endphp
                                    <option value="{{ $gradeName }}">{{ $gradeName }} ({{ $gradeCount }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="hf-field">
                            <label for="hfSemSelect">Semester</label>
                            <select id="hfSemSelect" class="hf-select" aria-label="Filter semester">
                                <option value="">Semua Semester</option>
                                @foreach ($allSemesters as $semName)
                                    <option value="{{ $semName }}">{{ $semName }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="hf-filter-foot">
                        <span class="hf-count-note">
                            Menampilkan <strong id="hfVisibleCount">{{ $surahsTotal }}</strong> dari <strong>{{ $surahsTotal }}</strong> surah
                        </span>
                        <div class="hf-foot-actions">
                            <button type="button" class="hf-text-btn" id="hfResetInlineBtn" hidden>Reset</button>
                            <button type="button" class="hf-print-btn" id="hfPrintBtn">Cetak</button>
                        </div>
                    </div>
                </div>
            </header>

            <div class="hf-layout">
                {{-- Sticky Rail Daftar Kelas & Semester --}}
                <nav class="hf-rail" aria-label="Daftar kelas hafalan">
                    <p class="hf-rail-title">Daftar Kelas</p>
                    @foreach ($surahsByGroup as $gradeName => $semGroups)
                        @php
                            $gNum = $loop->iteration;
                            $gCount = $semGroups->sum(fn ($rows) => $rows->count());
                        @endphp
                        <div class="hf-rail-group" data-hf-nav-grade="{{ $gradeName }}">
                            <button type="button" class="hf-rail-grade" data-hf-jump="hf-grade-{{ $gNum }}">
                                <span>{{ $gradeName }}</span>
                                <small data-hf-nav-grade-count>{{ $gCount }}</small>
                            </button>
                            <ul class="hf-rail-semlist">
                                @foreach ($semGroups as $semName => $rows)
                                    @php $semId = 'hf-sem-'.$gNum.'-'.$loop->iteration; @endphp
                                    <li data-hf-nav-sem="{{ $semId }}">
                                        <a href="#{{ $semId }}" class="hf-rail-sem" data-hf-jump-sem="{{ $semId }}">
                                            <span>{{ $semName }}</span>
                                            <small data-hf-nav-sem-count>{{ $rows->count() }}</small>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endforeach
                </nav>

                {{-- Daftar Target Surah per Kelas & Semester --}}
                <div class="hf-main" id="hfList">
                    @foreach ($surahsByGroup as $gradeName => $semGroups)
                        @php
                            $gNum = $loop->iteration;
                            $gPadded = str_pad((string) $gNum, 2, '0', STR_PAD_LEFT);
                            $gCount = $semGroups->sum(fn ($rows) => $rows->count());
                            $gradeJuz = $semGroups->flatten(1)->pluck('juz')->filter()->unique()->values()->implode(', ');
                        @endphp
                        <article class="hf-grade-card" id="hf-grade-{{ $gNum }}" data-hf-grade-card="{{ $gradeName }}">
                            <div class="hf-grade-head">
                                <div>
                                    <span class="hf-grade-kicker">Tahap {{ $gPadded }}</span>
                                    <h2>{{ $gradeName }}</h2>
                                </div>
                                <span class="hf-grade-meta">
                                    <span data-hf-grade-count>{{ $gCount }}</span> surah{{ $gradeJuz !== '' ? ' · '.$gradeJuz : '' }}
                                </span>
                            </div>

                            <div class="hf-grade-body">
                                @foreach ($semGroups as $semName => $rows)
                                    @php
                                        $semId = 'hf-sem-'.$gNum.'-'.$loop->iteration;
                                        $semJuz = $rows->pluck('juz')->filter()->unique()->values()->implode(' & ');
                                    @endphp
                                    <section class="hf-sem-block" id="{{ $semId }}" data-hf-sem-block="{{ $semId }}" data-hf-sem-name="{{ $semName }}">
                                        <div class="hf-sem-head">
                                            <div class="hf-sem-title">
                                                <h3>{{ $semName }}</h3>
                                            </div>
                                            <div class="hf-sem-meta">
                                                <span><span data-hf-sem-count>{{ $rows->count() }}</span> surah</span>
                                                @if ($semJuz !== '')
                                                    <span class="hf-juz-tag">{{ $semJuz }}</span>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="hf-grid">
                                            @foreach ($rows as $surah)
                                                @php
                                                    $idx = $indexById[$surah->id];
                                                    $hasVerses = $surah->hasVerses();
                                                    $searchBlob = mb_strtolower(trim(
                                                        $surah->grade.' '.$surah->semester.' '.$surah->surah_number.' '.
                                                        'qs '.$surah->surah_number.' '.$surah->name.' '.
                                                        ($surah->arabic_name ?? '').' '.($surah->meaning ?? '').' '.($surah->juz ?? '')
                                                    ));
                                                @endphp

                                                @if ($hasVerses)
                                                    <button type="button"
                                                            class="hf-surah"
                                                            data-hf-item
                                                            data-hf-open="{{ $idx }}"
                                                            data-hf-search="{{ $searchBlob }}">
                                                @else
                                                    <div class="hf-surah"
                                                         data-hf-item
                                                         data-hf-search="{{ $searchBlob }}">
                                                @endif
                                                        <span class="hf-num" aria-label="Surah nomor {{ $surah->surah_number }}">
                                                            {{ str_pad((string) $surah->surah_number, 2, '0', STR_PAD_LEFT) }}
                                                        </span>

                                                        <span class="hf-info">
                                                            <span class="hf-name">{{ $surah->name }}</span>
                                                            @if ($surah->meaning)
                                                                <span class="hf-meaning">{{ $surah->meaning }}</span>
                                                            @endif
                                                            <span class="hf-meta-line">
                                                                <span>Q.S. {{ $surah->surah_number }}</span>
                                                                @if ($surah->ayat_count)
                                                                    <span>· {{ $surah->ayat_count }} Ayat</span>
                                                                @endif
                                                                @if ($surah->juz)
                                                                    <span>· {{ $surah->juz }}</span>
                                                                @endif
                                                            </span>
                                                        </span>

                                                        <span class="hf-right">
                                                            @if ($surah->arabic_name)
                                                                <span class="hf-ar-title hf-arabic" dir="rtl">{{ $surah->arabic_name }}</span>
                                                            @endif
                                                            @if ($hasVerses)
                                                                <span class="hf-read-cue">Baca ayat ›</span>
                                                            @endif
                                                        </span>
                                                @if ($hasVerses)
                                                    </button>
                                                @else
                                                    </div>
                                                @endif
                                            @endforeach
                                        </div>
                                    </section>
                                @endforeach
                            </div>
                        </article>
                    @endforeach

                    <div class="hf-empty" id="hfEmptySearch" hidden>
                        <h3>Surah Tidak Ditemukan</h3>
                        <p>Tidak ada target hafalan surah yang sesuai dengan kata kunci atau filter kelas dan semester saat ini.</p>
                        <button type="button" class="btn btn-sm" id="hfResetBtn">Tampilkan Semua Surah</button>
                    </div>
                </div>
            </div>

            {{-- Modal Baca Mushaf & Mode Hafalan --}}
            <dialog class="hf-dialog" id="hfDialog" aria-labelledby="hfDlgTitle">
                <div class="hf-dlg-head">
                    <div>
                        <div class="hf-dlg-title-row">
                            <h3 id="hfDlgTitle">Al-Fatihah</h3>
                            <span class="hf-dlg-ar hf-arabic" id="hfDlgArabic" dir="rtl"></span>
                        </div>
                        <p class="hf-dlg-sub" id="hfDlgSub"></p>
                    </div>
                    <button type="button" class="hf-dlg-close" id="hfDlgClose" aria-label="Tutup jendela baca">
                        @include('partials.icon', ['name' => 'x'])
                    </button>
                </div>

                <div class="hf-dlg-bar">
                    <div class="hf-mode-tabs" role="tablist" aria-label="Mode tampilan bacaan">
                        <button type="button" class="hf-mode-tab is-active" data-hf-mode="full" aria-selected="true">Baca Penuh</button>
                        <button type="button" class="hf-mode-tab" data-hf-mode="practice" aria-selected="false">Mode Hafalan</button>
                    </div>
                    <span class="hf-dlg-hint" id="hfDlgHint">Tampilan penuh untuk membaca &amp; menyimak bacaan</span>
                </div>

                <div class="hf-dlg-body">
                    <div class="hf-mushaf-wrap" id="hfFullWrap">
                        <div class="hf-mushaf">
                            <div class="hf-basmalah hf-arabic" id="hfBasmalah" dir="rtl" hidden></div>
                            <ol class="hf-verses-list" id="hfVersesList"></ol>
                        </div>
                    </div>

                    <div class="hf-practice" id="hfPracticeWrap" hidden>
                        <div class="hf-progress-row">
                            <span id="hfStepLabel">Bagian 1 dari 1</span>
                            <span id="hfStepPct">100%</span>
                        </div>
                        <div class="hf-progress-track">
                            <div class="hf-progress-fill" id="hfProgressFill"></div>
                        </div>

                        <div class="hf-flashcard" id="hfFlashcard" title="Klik untuk menyamarkan atau menampilkan ayat">
                            <div>
                                <div class="hf-flashcard-text hf-arabic" id="hfFlashText" dir="rtl"></div>
                                <div class="hf-flashcard-tip" id="hfFlashTip">Gunakan tombol panah kiri/kanan atau klik untuk uji hafalan</div>
                            </div>
                        </div>

                        <div class="hf-practice-ctrl">
                            <button type="button" class="hf-step-btn" id="hfPrevVerse">‹ Sebelumnya</button>
                            <button type="button" class="hf-mask-btn" id="hfMaskToggle">Samarkan Ayat</button>
                            <button type="button" class="hf-step-btn hf-step-btn--primary" id="hfNextVerse">Berikutnya ›</button>
                        </div>
                    </div>

                    <div class="hf-dlg-note" id="hfDlgNote" hidden></div>
                </div>

                <div class="hf-dlg-foot" id="hfDlgFoot">
                    <button type="button" class="hf-nav-surah" id="hfPrevSurah">‹ Surah Sebelumnya</button>
                    <button type="button" class="hf-nav-surah" id="hfNextSurah">Surah Berikutnya ›</button>
                </div>
            </dialog>

            <script id="hfSurahsPayload" type="application/json">{!! json_encode($modalPayload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
            <script>
                (function () {
                    var payloadEl = document.getElementById('hfSurahsPayload');
                    var surahs = payloadEl ? JSON.parse(payloadEl.textContent || '[]') : [];

                    var searchInput = document.getElementById('hfSearchInput');
                    var searchClear = document.getElementById('hfSearchClear');
                    var gradeSelect = document.getElementById('hfGradeSelect');
                    var semSelect = document.getElementById('hfSemSelect');
                    var gradeCards = document.querySelectorAll('[data-hf-grade-card]');
                    var countEl = document.getElementById('hfVisibleCount');
                    var resetInlineBtn = document.getElementById('hfResetInlineBtn');
                    var resetBtn = document.getElementById('hfResetBtn');
                    var emptyBox = document.getElementById('hfEmptySearch');
                    var printBtn = document.getElementById('hfPrintBtn');

                    var cssEsc = (window.CSS && typeof window.CSS.escape === 'function')
                        ? window.CSS.escape
                        : function (s) { return String(s).replace(/["\\]/g, '\\$&'); };

                    function applyFilter() {
                        var rawQ = searchInput ? searchInput.value : '';
                        var q = rawQ.trim().toLowerCase();
                        var activeGrade = gradeSelect ? gradeSelect.value : '';
                        var activeSem = semSelect ? semSelect.value : '';
                        var hasFilter = q !== '' || activeGrade !== '' || activeSem !== '';
                        var visibleTotal = 0;

                        if (searchClear) searchClear.classList.toggle('show', rawQ.length > 0);
                        if (resetInlineBtn) resetInlineBtn.hidden = !hasFilter;

                        gradeCards.forEach(function (card) {
                            var grade = card.dataset.hfGradeCard || '';
                            var navGrade = document.querySelector('[data-hf-nav-grade="' + cssEsc(grade) + '"]');

                            if (activeGrade !== '' && grade !== activeGrade) {
                                card.style.display = 'none';
                                if (navGrade) navGrade.style.display = 'none';
                                return;
                            }

                            var gradeVisible = 0;
                            card.querySelectorAll('[data-hf-sem-block]').forEach(function (semBlock) {
                                var semId = semBlock.dataset.hfSemBlock || '';
                                var semName = semBlock.dataset.hfSemName || '';
                                var navSem = document.querySelector('[data-hf-nav-sem="' + cssEsc(semId) + '"]');

                                if (activeSem !== '' && semName !== activeSem) {
                                    semBlock.style.display = 'none';
                                    if (navSem) navSem.style.display = 'none';
                                    return;
                                }

                                var semVisible = 0;
                                semBlock.querySelectorAll('[data-hf-item]').forEach(function (item) {
                                    var ok = q === '' || (item.dataset.hfSearch || '').indexOf(q) > -1;
                                    item.style.display = ok ? '' : 'none';
                                    item.classList.toggle('is-match', q !== '' && ok);
                                    if (ok) {
                                        semVisible++;
                                        gradeVisible++;
                                        visibleTotal++;
                                    }
                                });

                                semBlock.style.display = semVisible > 0 ? '' : 'none';
                                if (navSem) {
                                    navSem.style.display = semVisible > 0 ? '' : 'none';
                                    var navSemCount = navSem.querySelector('[data-hf-nav-sem-count]');
                                    if (navSemCount) navSemCount.textContent = String(semVisible);
                                }
                                var semCountEl = semBlock.querySelector('[data-hf-sem-count]');
                                if (semCountEl) semCountEl.textContent = String(semVisible);
                            });

                            card.style.display = gradeVisible > 0 ? '' : 'none';
                            if (navGrade) {
                                navGrade.style.display = gradeVisible > 0 ? '' : 'none';
                                var navGradeCount = navGrade.querySelector('[data-hf-nav-grade-count]');
                                if (navGradeCount) navGradeCount.textContent = String(gradeVisible);
                            }
                            var gradeCountEl = card.querySelector('[data-hf-grade-count]');
                            if (gradeCountEl) gradeCountEl.textContent = String(gradeVisible);
                        });

                        if (countEl) countEl.textContent = String(visibleTotal);
                        if (emptyBox) emptyBox.hidden = visibleTotal > 0;
                    }

                    function resetAll() {
                        if (searchInput) searchInput.value = '';
                        if (gradeSelect) gradeSelect.value = '';
                        if (semSelect) semSelect.value = '';
                        applyFilter();
                    }

                    if (searchInput) searchInput.addEventListener('input', applyFilter);
                    if (gradeSelect) gradeSelect.addEventListener('change', applyFilter);
                    if (semSelect) semSelect.addEventListener('change', applyFilter);
                    if (searchClear) {
                        searchClear.addEventListener('click', function () {
                            if (searchInput) {
                                searchInput.value = '';
                                searchInput.focus();
                            }
                            applyFilter();
                        });
                    }
                    if (resetInlineBtn) resetInlineBtn.addEventListener('click', resetAll);
                    if (resetBtn) resetBtn.addEventListener('click', resetAll);
                    if (printBtn) printBtn.addEventListener('click', function () { window.print(); });

                    // Jump links di rail kiri
                    document.querySelectorAll('[data-hf-jump]').forEach(function (btn) {
                        btn.addEventListener('click', function () {
                            var target = document.getElementById(btn.dataset.hfJump);
                            if (target) target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                        });
                    });
                    document.querySelectorAll('[data-hf-jump-sem]').forEach(function (link) {
                        link.addEventListener('click', function (e) {
                            var target = document.getElementById(link.dataset.hfJumpSem);
                            if (!target) return;
                            e.preventDefault();
                            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                            target.classList.remove('is-highlight');
                            void target.offsetWidth;
                            target.classList.add('is-highlight');
                            window.setTimeout(function () { target.classList.remove('is-highlight'); }, 1500);
                        });
                    });

                    // ---------- Modal Baca Mushaf & Mode Hafalan ----------
                    var dialog = document.getElementById('hfDialog');
                    if (!dialog || !surahs.length) return;

                    var dlgTitle = document.getElementById('hfDlgTitle');
                    var dlgArabic = document.getElementById('hfDlgArabic');
                    var dlgSub = document.getElementById('hfDlgSub');
                    var dlgHint = document.getElementById('hfDlgHint');
                    var dlgNote = document.getElementById('hfDlgNote');
                    var dlgClose = document.getElementById('hfDlgClose');
                    var dlgFoot = document.getElementById('hfDlgFoot');
                    var modeTabs = document.querySelectorAll('[data-hf-mode]');
                    var fullWrap = document.getElementById('hfFullWrap');
                    var basmalahEl = document.getElementById('hfBasmalah');
                    var versesList = document.getElementById('hfVersesList');
                    var practiceWrap = document.getElementById('hfPracticeWrap');
                    var stepLabel = document.getElementById('hfStepLabel');
                    var stepPct = document.getElementById('hfStepPct');
                    var progressFill = document.getElementById('hfProgressFill');
                    var flashcard = document.getElementById('hfFlashcard');
                    var flashText = document.getElementById('hfFlashText');
                    var flashTip = document.getElementById('hfFlashTip');
                    var prevVerseBtn = document.getElementById('hfPrevVerse');
                    var nextVerseBtn = document.getElementById('hfNextVerse');
                    var maskBtn = document.getElementById('hfMaskToggle');
                    var prevSurahBtn = document.getElementById('hfPrevSurah');
                    var nextSurahBtn = document.getElementById('hfNextSurah');

                    var currentSurahIdx = 0;
                    var currentMode = 'full';
                    var verseIdx = 0;
                    var isMasked = false;

                    function setMode(mode) {
                        currentMode = mode;
                        modeTabs.forEach(function (t) {
                            var active = t.dataset.hfMode === mode;
                            t.classList.toggle('is-active', active);
                            t.setAttribute('aria-selected', active ? 'true' : 'false');
                        });
                        if (fullWrap) fullWrap.hidden = mode !== 'full';
                        if (practiceWrap) practiceWrap.hidden = mode !== 'practice';
                        if (dlgHint) {
                            dlgHint.textContent = mode === 'full'
                                ? 'Tampilan penuh untuk membaca & menyimak bacaan'
                                : 'Latihan hafalan bertahap — gunakan panah kiri/kanan';
                        }
                    }

                    function setMask(masked) {
                        isMasked = masked;
                        if (flashcard) flashcard.classList.toggle('is-masked', masked);
                        if (maskBtn) maskBtn.textContent = masked ? 'Tampilkan Ayat' : 'Samarkan Ayat';
                        if (flashTip) {
                            flashTip.textContent = masked
                                ? 'Klik kartu atau tekan Spasi untuk melihat ayat'
                                : 'Gunakan tombol panah kiri/kanan atau klik untuk menyamarkan ayat';
                        }
                    }

                    function renderPractice() {
                        var s = surahs[currentSurahIdx];
                        var list = (s && s.verses) ? s.verses : [];
                        if (!list.length) return;
                        if (verseIdx < 0) verseIdx = 0;
                        if (verseIdx >= list.length) verseIdx = list.length - 1;

                        var pct = Math.round(((verseIdx + 1) / list.length) * 100);
                        if (stepLabel) stepLabel.textContent = 'Bagian ' + (verseIdx + 1) + ' dari ' + list.length;
                        if (stepPct) stepPct.textContent = pct + '%';
                        if (progressFill) progressFill.style.width = pct + '%';
                        if (flashText) flashText.textContent = list[verseIdx];
                        if (prevVerseBtn) prevVerseBtn.disabled = verseIdx <= 0;
                        if (nextVerseBtn) nextVerseBtn.disabled = verseIdx >= list.length - 1;
                    }

                    function openableIndexes() {
                        var out = [];
                        document.querySelectorAll('[data-hf-open]').forEach(function (el) {
                            if (el.style.display === 'none') return;
                            var sem = el.closest('[data-hf-sem-block]');
                            var card = el.closest('[data-hf-grade-card]');
                            if ((sem && sem.style.display === 'none') || (card && card.style.display === 'none')) return;
                            var idx = parseInt(el.dataset.hfOpen, 10);
                            if (!isNaN(idx)) out.push(idx);
                        });
                        return out;
                    }

                    function renderSurah(idx) {
                        var s = surahs[idx];
                        if (!s || !s.verses || !s.verses.length) return;
                        currentSurahIdx = idx;
                        verseIdx = 0;
                        setMask(false);

                        if (dlgTitle) dlgTitle.textContent = 'Q.S. (' + s.surah_number + ') ' + s.name;
                        if (dlgArabic) dlgArabic.textContent = s.arabic_name || '';

                        var parts = [];
                        if (s.meaning) parts.push(s.meaning);
                        parts.push(s.grade + ' · ' + s.semester);
                        if (s.ayat_count) parts.push(s.ayat_count + ' Ayat');
                        if (s.juz) parts.push(s.juz);
                        if (dlgSub) dlgSub.textContent = parts.join(' · ');

                        // Pisahkan basmalah pembuka pada surah selain Al-Fatihah agar mushaf terlihat rapi
                        var verses = s.verses.slice();
                        var firstLine = verses[0] || '';
                        var isSeparateBasmalah = s.surah_number !== 1 && firstLine.indexOf('بِسۡمِ') === 0 && !/[١1]/.test(firstLine);
                        if (basmalahEl) {
                            if (isSeparateBasmalah) {
                                basmalahEl.textContent = verses.shift();
                                basmalahEl.hidden = false;
                            } else {
                                basmalahEl.textContent = '';
                                basmalahEl.hidden = true;
                            }
                        }

                        if (versesList) {
                            versesList.innerHTML = '';
                            verses.forEach(function (line) {
                                var li = document.createElement('li');
                                li.className = 'hf-verse-line hf-arabic';
                                li.textContent = line;
                                versesList.appendChild(li);
                            });
                        }

                        if (dlgNote) {
                            if (s.notes) {
                                dlgNote.textContent = 'Catatan guru: ' + s.notes;
                                dlgNote.hidden = false;
                            } else {
                                dlgNote.textContent = '';
                                dlgNote.hidden = true;
                            }
                        }

                        renderPractice();

                        var vis = openableIndexes();
                        if (dlgFoot) dlgFoot.style.display = vis.length > 1 ? 'flex' : 'none';
                    }

                    function stepSurah(delta) {
                        var vis = openableIndexes();
                        if (vis.length < 2) return;
                        var pos = vis.indexOf(currentSurahIdx);
                        var nextPos = (pos < 0 ? 0 : (pos + delta + vis.length) % vis.length);
                        renderSurah(vis[nextPos]);
                    }

                    document.querySelectorAll('[data-hf-open]').forEach(function (btn) {
                        btn.addEventListener('click', function () {
                            var idx = parseInt(btn.dataset.hfOpen, 10);
                            if (isNaN(idx)) return;
                            setMode('full');
                            renderSurah(idx);
                            if (typeof dialog.showModal === 'function') {
                                dialog.showModal();
                            } else {
                                dialog.setAttribute('open', '');
                            }
                        });
                    });

                    modeTabs.forEach(function (tab) {
                        tab.addEventListener('click', function () {
                            setMode(tab.dataset.hfMode);
                        });
                    });

                    if (prevVerseBtn) prevVerseBtn.addEventListener('click', function () { verseIdx--; setMask(false); renderPractice(); });
                    if (nextVerseBtn) nextVerseBtn.addEventListener('click', function () { verseIdx++; setMask(false); renderPractice(); });
                    if (maskBtn) maskBtn.addEventListener('click', function () { setMask(!isMasked); });
                    if (flashcard) flashcard.addEventListener('click', function () { setMask(!isMasked); });
                    if (prevSurahBtn) prevSurahBtn.addEventListener('click', function () { stepSurah(-1); });
                    if (nextSurahBtn) nextSurahBtn.addEventListener('click', function () { stepSurah(1); });
                    if (dlgClose) dlgClose.addEventListener('click', function () { dialog.close(); });
                    dialog.addEventListener('click', function (e) { if (e.target === dialog) dialog.close(); });

                    dialog.addEventListener('keydown', function (e) {
                        if (currentMode === 'practice') {
                            if (e.key === 'ArrowLeft') { e.preventDefault(); verseIdx--; setMask(false); renderPractice(); }
                            if (e.key === 'ArrowRight') { e.preventDefault(); verseIdx++; setMask(false); renderPractice(); }
                            if (e.key === ' ') { e.preventDefault(); setMask(!isMasked); }
                        }
                    });
                })();
            </script>
        @endif
    </div>
</section>
