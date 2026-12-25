@extends('layouts.site')

@section('title', 'Formulir Pendaftaran — '.$school->name)
@section('robots', 'noindex, nofollow')

@section('content')
@php
    $pages = $schema['pages'] ?? [];
    $totalPages = count($pages);
    $draftData = $draftData ?? [];
    $draftFiles = $draftFiles ?? [];
    $draftStep = $draftStep ?? 0;
    $draftUpdatedAt = $draftUpdatedAt ?? 0;
    $latestSubmittedAt = $latestSubmittedAt ?? 0;
    $pageTitles = array_values(array_map(fn ($p) => (string) ($p['title'] ?? 'Halaman'), $pages));
    $serverSavedTime = $draft?->updated_at
        ? $draft->updated_at->timezone(config('school.timezone', 'Asia/Makassar'))->format('H:i')
        : null;
@endphp

{{-- Banner atas: sama dengan halaman Profil (breadcrumb + judul besar) --}}
<section class="page-title">
    <div class="wrap">
        <p class="crumb">
            <a href="{{ route('home', $school) }}">Beranda</a> /
            <a href="{{ route('ppdb', $school) }}">Pendaftaran</a> / Formulir
        </p>
        <h1>Formulir Pendaftaran</h1>
    </div>
</section>

<style>
    /* ---------- Tata letak: langkah di kiri, isian di kanan ---------- */
    .pf-layout { display: grid; grid-template-columns: 290px minmax(0, 1fr); gap: 2rem; align-items: start; }
    @media (max-width: 880px) { .pf-layout { grid-template-columns: 1fr; gap: 1.2rem; } }

    /* ---------- Panel samping ---------- */
    .pf-side { position: sticky; top: 96px; display: grid; gap: 1rem; }
    @media (max-width: 880px) { .pf-side { position: static; } }

    .pf-box { background: #fff; border: 1px solid var(--line); border-radius: 14px; padding: 1.2rem 1.3rem; }
    .pf-box h2 { margin: 0 0 .15rem; font-size: 1.05rem; line-height: 1.3; }
    .pf-box .pf-sub { margin: 0; font-size: .86rem; color: var(--muted); }

    .pf-who { display: flex; align-items: center; gap: .7rem; }
    .pf-avatar {
        width: 40px; height: 40px; border-radius: 50%; flex: none; display: grid; place-items: center;
        background: color-mix(in srgb, var(--primary) 12%, #fff); color: var(--primary); font-weight: 800;
    }
    .pf-who b { display: block; font-size: .92rem; line-height: 1.25; }
    .pf-who span { display: block; font-size: .8rem; color: var(--muted); word-break: break-all; }

    .pf-steps { list-style: none; margin: 0; padding: 0; counter-reset: s; }
    .pf-step { position: relative; display: flex; align-items: center; gap: .75rem; padding: .55rem 0; font-size: .92rem; color: #64748b; font-weight: 600; }
    .pf-step + .pf-step::before {
        content: ""; position: absolute; left: 15px; top: -9px; height: 18px; width: 2px; background: #e2e8f0;
    }
    .pf-step-dot {
        width: 32px; height: 32px; border-radius: 50%; flex: none; display: grid; place-items: center;
        border: 2px solid #cbd5e1; background: #fff; font-size: .85rem; font-weight: 800; color: #64748b; transition: .2s;
    }
    .pf-step.is-active { color: var(--primary); }
    .pf-step.is-active .pf-step-dot { background: var(--primary); border-color: var(--primary); color: #fff; }
    .pf-step.is-done { color: #0f172a; cursor: pointer; }
    .pf-step.is-done .pf-step-dot { background: var(--accent, #22a06b); border-color: var(--accent, #22a06b); color: #fff; }
    .pf-step.is-done:hover { text-decoration: underline; }

    @media (max-width: 880px) {
        .pf-steps { display: flex; gap: .4rem; overflow-x: auto; padding-bottom: .2rem; }
        .pf-step { flex: none; padding: .35rem .8rem .35rem .35rem; border: 1px solid var(--line); border-radius: 999px; background: #fff; }
        .pf-step + .pf-step::before { display: none; }
        .pf-step-dot { width: 26px; height: 26px; font-size: .78rem; }
    }

    /* ---------- Isi utama ---------- */
    .pf-main { background: #fff; border: 1px solid var(--line); border-radius: 14px; padding: 1.8rem 2rem; }
    @media (max-width: 560px) { .pf-main { padding: 1.3rem 1.1rem; } }

    .pf-progress { display: flex; flex-wrap: wrap; align-items: center; gap: .6rem .8rem; margin-bottom: 1.2rem; font-size: .82rem; font-weight: 700; color: var(--muted); }
    .pf-bar { flex: 1 1 160px; height: 6px; border-radius: 999px; background: #e2e8f0; overflow: hidden; }
    .pf-bar i { display: block; height: 100%; width: 0; background: var(--primary); border-radius: 999px; transition: width .3s ease; }

    /* Indikator simpan otomatis & banner lanjut draf */
    .pf-save-pill {
        display: inline-flex; align-items: center; gap: .35rem;
        padding: .24rem .7rem; border-radius: 999px; font-size: .76rem; font-weight: 700;
        background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0; white-space: nowrap;
    }
    .pf-save-pill.is-saved { background: #ecfdf5; color: #047857; border-color: #a7f3d0; }
    .pf-save-pill.is-saving { background: #eff6ff; color: #1d4ed8; border-color: #bfdbfe; }
    .pf-save-pill.is-offline { background: #fffbeb; color: #b45309; border-color: #fde68a; }

    .pf-resume {
        display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: .7rem 1rem;
        margin-bottom: 1.25rem; padding: .85rem 1.1rem; border-radius: 12px;
        background: #f0fdfa; border: 1px solid #99f6e4; color: #115e59; font-size: .86rem;
    }
    .pf-resume[hidden] { display: none; }
    .pf-resume strong { color: #0f766e; }
    .pf-reset-btn {
        background: #fff; color: #b91c1c; border: 1px solid #fecaca; border-radius: 8px;
        padding: .36rem .75rem; font: inherit; font-size: .8rem; font-weight: 700; cursor: pointer;
    }
    .pf-reset-btn:hover { background: #fef2f2; }

    .pf-draft-file {
        display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: .5rem;
        margin-top: .5rem; padding: .55rem .8rem; border-radius: 10px;
        background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; font-size: .82rem; font-weight: 600;
    }
    .pf-draft-file[hidden] { display: none; }
    .pf-draft-file.is-uploading { background: #eff6ff; border-color: #bfdbfe; color: #1e40af; }
    .pf-draft-file.is-warn { background: #fffbeb; border-color: #fde68a; color: #92400e; }
    .pf-draft-file.is-err { background: #fef2f2; border-color: #fecaca; color: #991b1b; }
    .pf-draft-file-del {
        background: #fff; color: #b91c1c; border: 1px solid #fecaca; border-radius: 6px;
        padding: .2rem .55rem; font: inherit; font-size: .75rem; font-weight: 700; cursor: pointer;
    }
    .pf-draft-file-del:hover { background: #fee2e2; }

    .pf-panel { display: none; }
    .pf-panel.is-visible { display: block; animation: pfIn .25s ease; }
    @keyframes pfIn { from { opacity: 0; transform: translateY(6px); } to { opacity: 1; transform: none; } }

    .pf-head { margin-bottom: 1.4rem; padding-bottom: 1rem; border-bottom: 1px solid var(--line); }
    .pf-head h2 { margin: 0 0 .25rem; font-size: 1.4rem; }
    .pf-head p { margin: 0; color: var(--muted); font-size: .94rem; }

    /* Isian: dua kolom pada layar lebar, tanpa kotak per pertanyaan */
    .pf-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1.1rem 1.3rem; }
    @media (max-width: 640px) { .pf-grid { grid-template-columns: 1fr; } }
    .pf-full { grid-column: 1 / -1; }

    .pf-label { display: block; margin-bottom: .35rem; font-size: .9rem; font-weight: 700; color: #1e293b; line-height: 1.35; }
    .pf-req { color: #dc2626; margin-left: 2px; }
    .pf-help { margin: -.15rem 0 .45rem; font-size: .8rem; color: var(--muted); line-height: 1.4; }
    .pf-field input[type="text"], .pf-field input[type="email"], .pf-field input[type="number"], .pf-field input[type="date"],
    .pf-field input[type="file"], .pf-field select, .pf-field textarea { width: 100%; }

    .pf-options { display: grid; gap: .55rem; }
    .pf-opt { display: flex; align-items: center; gap: .6rem; font-size: .94rem; color: #334155; cursor: pointer; }
    .pf-opt input { width: 18px; height: 18px; accent-color: var(--primary); margin: 0; flex: none; }
    .pf-options.is-inline { display: flex; flex-wrap: wrap; gap: .6rem 1.4rem; }

    /* Judul bagian (mis. Data Ayah / Data Ibu) */
    .pf-section { grid-column: 1 / -1; margin-top: .9rem; padding-bottom: .55rem; border-bottom: 2px solid color-mix(in srgb, var(--primary) 30%, #fff); }
    .pf-section:first-child { margin-top: 0; }
    .pf-section h3 { margin: 0; font-size: 1.1rem; color: var(--primary); }
    .pf-section p { margin: .2rem 0 0; font-size: .85rem; color: var(--muted); line-height: 1.45; }

    /* Alamat bertingkat */
    .pf-region-grid { display: grid; grid-template-columns: 1fr 1fr; gap: .9rem; }
    @media (max-width: 560px) { .pf-region-grid { grid-template-columns: 1fr; } }
    .pf-region-lbl { display: block; margin-bottom: .25rem; font-size: .8rem; font-weight: 700; color: #475569; }
    .pf-region select:disabled { background: #f1f5f9; color: #94a3b8; cursor: not-allowed; }
    .pf-region-note { margin: .6rem 0 0; font-size: .8rem; color: #b45309; }

    .pf-hint { display: block; margin-top: .4rem; font-size: .8rem; color: var(--muted); }

    /* Tombol navigasi */
    .pf-nav { display: flex; justify-content: space-between; align-items: center; gap: 1rem; margin-top: 2rem; padding-top: 1.4rem; border-top: 1px solid var(--line); }
    .pf-nav .btn { padding: .75rem 1.7rem; }
    .pf-note { margin: 1rem 0 0; font-size: .82rem; color: var(--muted); }
</style>

<section class="section" style="padding-top: 2rem">
    <div class="wrap">

        @if (session('status'))
            <div class="alert" style="margin-bottom: 1.2rem; background:#ecfdf5; border:1px solid #a7f3d0; color:#065f46;">
                {{ session('status') }}
            </div>
        @endif

        @if (isset($myRegistrations) && $myRegistrations->isNotEmpty())
            <div style="background:#f0fdf4;border:1px solid #86efac;border-radius:12px;padding:1.1rem 1.4rem;margin-bottom:1.5rem;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:1rem">
                <div>
                    <h3 style="margin:0;font-size:1rem;color:#166534">Anda sudah memiliki {{ $myRegistrations->count() }} pendaftaran di {{ $school->name }}</h3>
                    <p style="margin:.25rem 0 0;font-size:.85rem;color:#15803d">
                        Calon siswa terdaftar: <strong>{{ $myRegistrations->pluck('student_name')->implode(', ') }}</strong>.
                        Jika ingin mendaftarkan anak/saudara lainnya, silakan lanjutkan pengisian formulir di bawah ini.
                    </p>
                </div>
                <div>
                    <a href="{{ route('ppdb.status', $school) }}" class="btn btn-sm" style="background:#166534;border-color:#166534;font-size:.82rem;font-weight:700">
                        Lihat Status &amp; Bukti Pendaftaran →
                    </a>
                </div>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert err-box" style="margin-bottom: 1.5rem">
                Ada isian yang belum lengkap atau belum benar. Silakan periksa formulir Anda.
            </div>
        @endif

        <div class="pf-layout">

            {{-- ===== Panel samping ===== --}}
            <aside class="pf-side">
                <div class="pf-box">
                    <h2>{{ $school->name }}</h2>
                    <p class="pf-sub">Penerimaan Peserta Didik Baru{{ $school->ppdb_year ? ' · TA '.$school->ppdb_year : '' }}</p>
                </div>

                <div class="pf-box">
                    <div class="pf-who">
                        <div class="pf-avatar">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</div>
                        <div>
                            <b>{{ auth()->user()->name }}</b>
                            <span>{{ auth()->user()->email }}</span>
                        </div>
                    </div>
                </div>

                @if ($totalPages > 1)
                    <div class="pf-box">
                        <ol class="pf-steps" id="pfSteps">
                            @foreach ($pages as $idx => $p)
                                <li class="pf-step {{ $idx === 0 ? 'is-active' : '' }}" data-step="{{ $idx }}">
                                    <span class="pf-step-dot">{{ $idx + 1 }}</span>
                                    <span>{{ $p['title'] }}</span>
                                </li>
                            @endforeach
                        </ol>
                    </div>
                @endif
            </aside>

            {{-- ===== Formulir ===== --}}
            <div class="pf-main">

                <div class="pf-progress">
                    <span id="pfCount">Langkah 1 dari {{ max($totalPages, 1) }}</span>
                    <div class="pf-bar"><i id="pfBar"></i></div>
                    <span id="pfSaveBadge" class="pf-save-pill {{ $serverSavedTime ? 'is-saved' : '' }}" aria-live="polite">
                        @if ($serverSavedTime)
                            ✓ Tersimpan otomatis ({{ $serverSavedTime }})
                        @else
                            Simpan otomatis aktif
                        @endif
                    </span>
                </div>

                {{-- Banner info saat melanjutkan draf tersimpan --}}
                <div class="pf-resume" id="pfResumeBanner" hidden>
                    <div>
                        <strong id="pfResumeTitle">Melanjutkan dari isian terakhir Anda.</strong>
                        <div id="pfResumeSub" style="margin-top:.15rem;">Semua perubahan tersimpan otomatis, aman meski jaringan terputus atau halaman dimuat ulang.</div>
                    </div>
                    <form method="post" action="{{ route('ppdb.draft.reset', $school) }}" id="pfResetForm" style="margin:0;">
                        @csrf
                        <button type="submit" class="pf-reset-btn">Mulai dari awal</button>
                    </form>
                </div>

                <form method="post" action="{{ route('ppdb.store', $school) }}" enctype="multipart/form-data" class="form" id="ppdbUserForm">
                    @csrf
                    <div class="hp" aria-hidden="true">
                        <label>Jangan diisi <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                    </div>

                    @foreach ($pages as $pIdx => $p)
                        <div class="pf-panel {{ $pIdx === 0 ? 'is-visible' : '' }}" data-page-panel="{{ $pIdx }}">

                            <div class="pf-head">
                                <h2>{{ $p['title'] }}</h2>
                                @if (!empty($p['subtitle']))
                                    <p>{{ $p['subtitle'] }}</p>
                                @endif
                            </div>

                            <div class="pf-grid">
                                @foreach ($p['fields'] ?? [] as $f)
                                    @if (($f['type'] ?? '') === 'section')
                                        <div class="pf-section">
                                            <h3>{{ $f['label'] }}</h3>
                                            @if (!empty($f['help']))
                                                <p>{{ $f['help'] }}</p>
                                            @endif
                                        </div>
                                        @continue
                                    @endif

                                    @php
                                        $fId = $f['id'];
                                        $type = $f['type'] ?? 'text';
                                        $req = !empty($f['required']);
                                        $oldVal = old($fId, $draftData[$fId] ?? null);
                                        $savedFile = $type === 'file' ? ($draftFiles[$fId] ?? null) : null;
                                        $opts = $f['options'] ?? [];
                                        $isFull = in_array($type, ['paragraph', 'checkbox', 'region', 'file'], true)
                                            || ($type === 'radio' && count($opts) > 3);
                                        $isGroup = in_array($type, ['radio', 'checkbox', 'region'], true);

                                        // Aturan isian untuk jawaban singkat / angka (sama dengan yang dicek server).
                                        $fmt = $f['format'] ?? '';
                                        if ($fmt === '') {
                                            $fmt = match ($f['mapping'] ?? null) {
                                                'nik' => 'nik',
                                                'parent_phone' => 'phone',
                                                'parent_email' => 'email',
                                                default => '',
                                            };
                                            if ($fmt === '') {
                                                $lblLower = mb_strtolower(trim($f['label'] ?? ''));
                                                if (preg_match('/\bnik\b/u', $lblLower)) {
                                                    $fmt = 'nik';
                                                } elseif (preg_match('/(nomor|no\.?)\s*(hp|wa|whatsapp|ponsel|telepon|handphone)|(\bhp\b|\bwa\b|\bwhatsapp\b)/u', $lblLower)) {
                                                    $fmt = 'phone';
                                                } elseif (preg_match('/\b(email|surel)\b/u', $lblLower)) {
                                                    $fmt = 'email';
                                                }
                                            }
                                        }
                                        $minLen = !empty($f['min']) ? (int) $f['min'] : null;
                                        $maxLen = !empty($f['max']) ? (int) $f['max'] : 255;
                                    @endphp

                                    <div class="pf-field {{ $isFull ? 'pf-full' : '' }}">
                                        @if ($isGroup)
                                            <span class="pf-label">{{ $f['label'] }}@if ($req)<span class="pf-req">*</span>@endif</span>
                                        @else
                                            <label class="pf-label" for="{{ $fId }}">{{ $f['label'] }}@if ($req)<span class="pf-req">*</span>@endif</label>
                                        @endif

                                        @if (!empty($f['help']))
                                            <div class="pf-help">{{ $f['help'] }}</div>
                                        @endif

                                        @if ($type === 'paragraph')
                                            <textarea id="{{ $fId }}" name="{{ $fId }}" rows="4" @if ($req) required @endif maxlength="2000" placeholder="Tulis jawaban Anda">{{ is_scalar($oldVal) ? $oldVal : '' }}</textarea>

                                        @elseif ($type === 'number' && $fmt === 'nik')
                                            <input type="text" id="{{ $fId }}" name="{{ $fId }}" value="{{ is_scalar($oldVal) ? $oldVal : '' }}" @if ($req) required @endif
                                                   inputmode="numeric" autocomplete="off" minlength="16" maxlength="16" pattern="[0-9]{16}"
                                                   title="NIK harus tepat 16 angka"
                                                   oninput="this.value=this.value.replace(/\D/g,''); validateNikField(this);"
                                                   placeholder="16 digit NIK">
                                            <small class="pf-hint">NIK harus tepat 16 digit angka sesuai KTP / Kartu Keluarga.</small>

                                        @elseif ($type === 'number' && $fmt === 'phone')
                                            <input type="text" id="{{ $fId }}" name="{{ $fId }}" value="{{ is_scalar($oldVal) ? $oldVal : '' }}" @if ($req) required @endif
                                                   inputmode="tel" autocomplete="tel" minlength="10" maxlength="15" pattern="(\+62|62|0)8[0-9]{8,12}"
                                                   title="Nomor HP Indonesia 10-14 digit, contoh: 081234567890"
                                                   oninput="this.value=this.value.replace(/[^0-9+]/g,''); validatePhoneField(this);"
                                                   placeholder="Contoh: 081234567890">
                                            <small class="pf-hint">Nomor HP Indonesia minimal 10 digit dan maksimal 14 digit.</small>

                                        @elseif ($type === 'number')
                                            <input type="number" id="{{ $fId }}" name="{{ $fId }}" value="{{ is_scalar($oldVal) ? $oldVal : '' }}" @if ($req) required @endif>

                                        @elseif ($type === 'date')
                                            <input type="date" id="{{ $fId }}" name="{{ $fId }}" value="{{ is_scalar($oldVal) ? $oldVal : '' }}" @if ($req) required @endif>

                                        @elseif ($type === 'select')
                                            <select id="{{ $fId }}" name="{{ $fId }}" @if ($req) required @endif>
                                                <option value="">— Pilih salah satu —</option>
                                                @foreach ($opts as $opt)
                                                    <option value="{{ $opt }}" @selected($oldVal === $opt)>{{ $opt }}</option>
                                                @endforeach
                                            </select>

                                        @elseif ($type === 'radio')
                                            <div class="pf-options {{ count($opts) <= 3 ? 'is-inline' : '' }}">
                                                @foreach ($opts as $opt)
                                                    <label class="pf-opt">
                                                        <input type="radio" name="{{ $fId }}" value="{{ $opt }}" @checked($oldVal === $opt) @if ($req) required @endif>
                                                        <span>{{ $opt }}</span>
                                                    </label>
                                                @endforeach
                                            </div>

                                        @elseif ($type === 'checkbox')
                                            <div class="pf-options">
                                                @foreach ($opts as $opt)
                                                    @php $checked = is_array($oldVal) && in_array($opt, $oldVal, true); @endphp
                                                    <label class="pf-opt">
                                                        <input type="checkbox" name="{{ $fId }}[]" value="{{ $opt }}" @checked($checked)>
                                                        <span>{{ $opt }}</span>
                                                    </label>
                                                @endforeach
                                            </div>

                                        @elseif ($type === 'region')
                                            @php $oldRegion = is_array($oldVal) ? $oldVal : []; @endphp
                                            <div class="pf-region" data-region="{{ $fId }}" data-base="{{ asset('data/wilayah') }}" data-old="{{ json_encode($oldRegion) }}">
                                                <div class="pf-region-grid">
                                                    <div>
                                                        <label class="pf-region-lbl" for="{{ $fId }}_provinsi">Provinsi</label>
                                                        <select id="{{ $fId }}_provinsi" name="{{ $fId }}[provinsi]" data-level="provinsi" @if ($req) required @endif>
                                                            <option value="">Memuat data…</option>
                                                        </select>
                                                    </div>
                                                    <div>
                                                        <label class="pf-region-lbl" for="{{ $fId }}_kabupaten">Kabupaten / Kota</label>
                                                        <select id="{{ $fId }}_kabupaten" name="{{ $fId }}[kabupaten]" data-level="kabupaten" disabled @if ($req) required @endif>
                                                            <option value="">Pilih kabupaten / kota</option>
                                                        </select>
                                                    </div>
                                                    <div>
                                                        <label class="pf-region-lbl" for="{{ $fId }}_kecamatan">Kecamatan</label>
                                                        <select id="{{ $fId }}_kecamatan" name="{{ $fId }}[kecamatan]" data-level="kecamatan" disabled @if ($req) required @endif>
                                                            <option value="">Pilih kecamatan</option>
                                                        </select>
                                                    </div>
                                                    <div>
                                                        <label class="pf-region-lbl" for="{{ $fId }}_desa">Desa / Kelurahan</label>
                                                        <select id="{{ $fId }}_desa" name="{{ $fId }}[desa]" data-level="desa" disabled @if ($req) required @endif>
                                                            <option value="">Pilih desa / kelurahan</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div style="margin-top:.9rem">
                                                    <label class="pf-region-lbl" for="{{ $fId }}_detail">Nama jalan, RT/RW, nomor rumah</label>
                                                    <input type="text" id="{{ $fId }}_detail" name="{{ $fId }}[detail]" value="{{ $oldRegion['detail'] ?? '' }}" maxlength="255" @if ($req) required @endif placeholder="Contoh: Jl. Mawar No. 5, RT 02 / RW 01">
                                                </div>
                                                <p class="pf-region-note" data-region-note hidden>Data wilayah belum bisa dimuat. Silakan ketik nama wilayah secara manual.</p>
                                            </div>

                                        @elseif ($type === 'file')
                                            <input type="file"
                                                   id="{{ $fId }}"
                                                   name="{{ $fId }}"
                                                   data-draft-file="{{ $fId }}"
                                                   data-orig-required="{{ $req ? '1' : '0' }}"
                                                   @if ($req && ! $savedFile) required @endif
                                                   accept=".jpg,.jpeg,.png,.pdf">
                                            <div class="pf-draft-file" data-draft-file-box="{{ $fId }}" @if (! $savedFile) hidden @endif>
                                                <span data-draft-file-label>
                                                    @if ($savedFile)
                                                        ✓ Tersimpan di draf: {{ $savedFile['name'] }}
                                                        @if (! empty($savedFile['size']))
                                                            ({{ number_format($savedFile['size'] / 1024, 0) }} KB)
                                                        @endif
                                                    @endif
                                                </span>
                                                <button type="button" class="pf-draft-file-del" data-draft-file-delete="{{ $fId }}">Hapus</button>
                                            </div>
                                            <small class="pf-hint">Format file: JPG, PNG, atau PDF (maks. 2 MB). Berkas otomatis tersimpan ke draf setelah dipilih.</small>

                                        @elseif ($fmt === 'nik')
                                            <input type="text" id="{{ $fId }}" name="{{ $fId }}" value="{{ is_scalar($oldVal) ? $oldVal : '' }}" @if ($req) required @endif
                                                   inputmode="numeric" autocomplete="off" minlength="16" maxlength="16" pattern="[0-9]{16}"
                                                   title="NIK harus tepat 16 digit angka"
                                                   oninput="this.value=this.value.replace(/\D/g,''); validateNikField(this);"
                                                   placeholder="16 digit angka NIK">
                                            <small class="pf-hint">NIK harus tepat 16 digit angka sesuai KTP / Kartu Keluarga.</small>

                                        @elseif ($fmt === 'phone')
                                            <input type="text" id="{{ $fId }}" name="{{ $fId }}" value="{{ is_scalar($oldVal) ? $oldVal : '' }}" @if ($req) required @endif
                                                   inputmode="tel" autocomplete="tel" minlength="10" maxlength="15" pattern="(\+62|62|0)8[0-9]{8,12}"
                                                   title="Nomor HP Indonesia 10-14 digit, contoh: 081234567890"
                                                   oninput="this.value=this.value.replace(/[^0-9+]/g,''); validatePhoneField(this);"
                                                   placeholder="Contoh: 081234567890">
                                            <small class="pf-hint">Nomor HP Indonesia minimal 10 digit dan maksimal 14 digit (contoh: 081234567890).</small>

                                        @elseif ($fmt === 'digits')
                                            <input type="text" id="{{ $fId }}" name="{{ $fId }}" value="{{ is_scalar($oldVal) ? $oldVal : '' }}" @if ($req) required @endif
                                                   inputmode="numeric" pattern="[0-9]*" title="Hanya boleh berisi angka"
                                                   @if ($minLen) minlength="{{ $minLen }}" @endif maxlength="{{ $maxLen }}"
                                                   oninput="this.value=this.value.replace(/\D/g,'')">
                                            @if ($minLen || !empty($f['max']))
                                                <small class="pf-hint">Hanya angka{{ $minLen ? ', minimal '.$minLen.' digit' : '' }}{{ !empty($f['max']) ? ', maksimal '.$maxLen.' digit' : '' }}.</small>
                                            @endif

                                        @elseif ($fmt === 'email')
                                            <input type="email" id="{{ $fId }}" name="{{ $fId }}" value="{{ is_scalar($oldVal) ? $oldVal : '' }}" @if ($req) required @endif
                                                   inputmode="email" autocomplete="email" maxlength="{{ $maxLen }}" placeholder="nama@email.com">

                                        @else
                                            <input type="text" id="{{ $fId }}" name="{{ $fId }}" value="{{ is_scalar($oldVal) ? $oldVal : '' }}" @if ($req) required @endif
                                                   @if ($minLen) minlength="{{ $minLen }}" @endif maxlength="{{ $maxLen }}">
                                            @if ($minLen || !empty($f['max']))
                                                <small class="pf-hint">{{ $minLen ? 'Minimal '.$minLen.' karakter' : '' }}{{ $minLen && !empty($f['max']) ? ', ' : '' }}{{ !empty($f['max']) ? ($minLen ? 'maksimal ' : 'Maksimal ').$maxLen.' karakter' : '' }}.</small>
                                            @endif
                                        @endif

                                        @error($fId)
                                            <span class="err" style="display:block;margin-top:.45rem">{{ $message }}</span>
                                        @enderror

                                        @if ($type === 'region' && $errors->has($fId.'.*'))
                                            <span class="err" style="display:block;margin-top:.45rem">{{ collect($errors->get($fId.'.*'))->flatten()->first() }}</span>
                                        @endif
                                    </div>
                                @endforeach
                            </div>

                            {{-- Navigasi halaman --}}
                            <div class="pf-nav">
                                @if ($pIdx > 0)
                                    <button type="button" class="btn btn-outline" onclick="prevGformStep({{ $pIdx }})">← Sebelumnya</button>
                                @else
                                    <a href="{{ route('ppdb', $school) }}" class="btn btn-outline">← Kembali</a>
                                @endif

                                @if ($pIdx < $totalPages - 1)
                                    <button type="button" class="btn" onclick="nextGformStep({{ $pIdx }})">Selanjutnya →</button>
                                @else
                                    <button type="submit" class="btn" id="pfSubmitBtn" style="background:var(--accent,#22a06b);border-color:var(--accent,#22a06b);font-weight:800">Kirim Pendaftaran</button>
                                @endif
                            </div>

                            @if ($pIdx === $totalPages - 1)
                                <p class="pf-note">Pastikan seluruh data sudah benar sebelum dikirim. Nomor pendaftaran akan tampil setelah formulir berhasil dikirim.</p>
                            @endif
                        </div>
                    @endforeach
                </form>
            </div>
        </div>
    </div>
</section>

<script>
    let currentStep = 0;
    let maxReachedStep = 0;
    const totalSteps = {{ $totalPages }};

    const PPDB_DRAFT = {
        key: 'ppdb_draft_s{{ $school->id }}_u{{ auth()->id() }}',
        csrf: @json(csrf_token()),
        saveUrl: @json(route('ppdb.draft.save', $school)),
        fileUrl: @json(route('ppdb.draft.file', $school)),
        deleteFileUrl: @json(route('ppdb.draft.file.delete', $school)),
        hasServerErrors: {{ $errors->any() ? 'true' : 'false' }},
        draftCleared: {{ session('ppdb_draft_cleared') ? 'true' : 'false' }},
        serverHasDraft: {{ $draft ? 'true' : 'false' }},
        serverHasContent: {{ ($draft && (! empty($draftData) || ! empty($draftFiles) || $draftStep > 0)) ? 'true' : 'false' }},
        serverStep: {{ $draftStep }},
        serverUpdatedAt: {{ $draftUpdatedAt }},
        latestSubmittedAt: {{ $latestSubmittedAt }},
        pageTitles: @json($pageTitles),
    };

    const formEl = document.getElementById('ppdbUserForm');
    const saveBadgeEl = document.getElementById('pfSaveBadge');
    const resumeBannerEl = document.getElementById('pfResumeBanner');
    const resumeTitleEl = document.getElementById('pfResumeTitle');

    let isRestoring = true;
    let localTimer = null;
    let serverTimer = null;
    let isSubmitting = false;

    function validateNikField(input) {
        const val = input.value.trim();
        if (val === '') {
            input.setCustomValidity(input.required ? 'NIK wajib diisi.' : '');
            return;
        }
        if (!/^\d+$/.test(val)) {
            input.setCustomValidity('NIK hanya boleh berisi angka.');
        } else if (val.length < 16) {
            input.setCustomValidity('NIK kurang lengkap: baru ' + val.length + ' dari 16 digit angka.');
        } else if (val.length > 16) {
            input.setCustomValidity('NIK terlalu panjang: harus tepat 16 digit angka.');
        } else {
            input.setCustomValidity('');
        }
    }

    function validatePhoneField(input) {
        let val = input.value.trim();
        if (val === '') {
            input.setCustomValidity(input.required ? 'Nomor HP wajib diisi.' : '');
            return;
        }
        const clean = val.replace(/[\s\-]/g, '');
        if (!/^(\+62|62|0)8[0-9]{8,12}$/.test(clean)) {
            if (!/^[0-9+]+$/.test(clean)) {
                input.setCustomValidity('Nomor HP hanya boleh berisi angka.');
            } else if (clean.length < 10) {
                input.setCustomValidity('Nomor HP kurang: baru ' + clean.length + ' digit (minimal 10 digit, contoh: 081234567890).');
            } else if (clean.length > 15) {
                input.setCustomValidity('Nomor HP terlalu panjang: maksimal 14 digit.');
            } else if (!clean.startsWith('08') && !clean.startsWith('628') && !clean.startsWith('+628')) {
                input.setCustomValidity('Nomor HP harus diawali 08... atau +628... (contoh: 081234567890).');
            } else {
                input.setCustomValidity('Format nomor HP tidak valid. Contoh yang benar: 081234567890.');
            }
        } else {
            input.setCustomValidity('');
        }
    }

    function setSaveStatus(state, text) {
        if (!saveBadgeEl) return;
        saveBadgeEl.className = 'pf-save-pill' + (state ? ' is-' + state : '');
        saveBadgeEl.textContent = text;
    }

    function formatTimeNow() {
        const d = new Date();
        return String(d.getHours()).padStart(2, '0') + ':' + String(d.getMinutes()).padStart(2, '0');
    }

    function formatSize(bytes) {
        if (!bytes) return '';
        return Math.max(1, Math.round(bytes / 1024)) + ' KB';
    }

    // Kumpulkan seluruh nilai formulir (selain _token, website, dan input file) dalam format terstruktur.
    function collectFormData() {
        const data = {};
        if (!formEl) return data;

        const elements = formEl.querySelectorAll('input, select, textarea');
        elements.forEach(function (el) {
            const name = el.name;
            if (!name || name === '_token' || name === 'website' || el.type === 'file') return;

            if (el.type === 'radio') {
                if (el.checked) {
                    data[name] = el.value;
                }
                return;
            }

            if (el.type === 'checkbox') {
                if (!el.checked) return;
                if (name.endsWith('[]')) {
                    const key = name.slice(0, -2);
                    if (!Array.isArray(data[key])) data[key] = [];
                    data[key].push(el.value);
                } else {
                    data[name] = el.value;
                }
                return;
            }

            const regionMatch = name.match(/^([^\[]+)\[(provinsi|kabupaten|kecamatan|desa|detail)\]$/);
            if (regionMatch) {
                const key = regionMatch[1];
                const part = regionMatch[2];
                let val = (el.value || '').trim();
                // Saat daftar wilayah bertingkat masih dimuat secara asinkron, pertahankan nilai tersimpan di data-old
                if (val === '' && part !== 'detail') {
                    const box = el.closest('[data-region]');
                    if (box && box.dataset.regionReady !== '1') {
                        try {
                            const pending = JSON.parse(box.dataset.old || '{}') || {};
                            if (typeof pending[part] === 'string' && pending[part].trim() !== '') {
                                val = pending[part].trim();
                            }
                        } catch (_) {}
                    }
                }
                if (val !== '') {
                    if (!data[key] || typeof data[key] !== 'object') data[key] = {};
                    data[key][part] = val;
                }
                return;
            }

            const val = (el.value || '').trim();
            if (val !== '') {
                data[name] = val;
            }
        });

        return data;
    }

    // Terapkan nilai dari localStorage (bila lebih baru daripada draf server, misalnya saat baru saja offline).
    function applyDraftData(data) {
        if (!data || typeof data !== 'object' || !formEl) return;

        // Bersihkan nilai bawaan server dulu agar kolom yang dikosongkan saat offline ikut kosong
        formEl.querySelectorAll('input, select, textarea').forEach(function (el) {
            if (!el.name || el.name === '_token' || el.name === 'website' || el.type === 'file') return;
            if (el.type === 'radio' || el.type === 'checkbox') {
                el.checked = false;
            } else {
                el.value = '';
            }
        });
        formEl.querySelectorAll('[data-region]').forEach(function (box) {
            box.dataset.old = '{}';
        });

        Object.keys(data).forEach(function (fieldId) {
            const val = data[fieldId];
            if (val === null || val === undefined) return;

            // Alamat bertingkat (region)
            const regionBox = formEl.querySelector('[data-region="' + CSS.escape(fieldId) + '"]');
            if (regionBox && typeof val === 'object' && !Array.isArray(val)) {
                regionBox.dataset.old = JSON.stringify(val);
                const detailInput = regionBox.querySelector('input[name="' + fieldId + '[detail]"]');
                if (detailInput && typeof val.detail === 'string') {
                    detailInput.value = val.detail;
                }
                return;
            }

            // Checkbox multi-pilihan
            if (Array.isArray(val)) {
                formEl.querySelectorAll('input[type="checkbox"][name="' + CSS.escape(fieldId) + '[]"]').forEach(function (cb) {
                    cb.checked = val.includes(cb.value);
                });
                return;
            }

            // Radio
            const radios = formEl.querySelectorAll('input[type="radio"][name="' + CSS.escape(fieldId) + '"]');
            if (radios.length > 0) {
                radios.forEach(function (r) {
                    r.checked = (r.value === String(val));
                });
                return;
            }

            // Input teks / angka / tanggal / select / textarea
            const el = formEl.querySelector('[name="' + CSS.escape(fieldId) + '"]');
            if (el && el.type !== 'file') {
                el.value = String(val);
            }
        });
    }

    function readLocalDraft() {
        try {
            const raw = localStorage.getItem(PPDB_DRAFT.key);
            if (!raw) return null;
            const parsed = JSON.parse(raw);
            return parsed && typeof parsed === 'object' ? parsed : null;
        } catch (_) {
            return null;
        }
    }

    function saveLocalDraft() {
        const payload = {
            current_step: currentStep,
            max_step: maxReachedStep,
            data: collectFormData(),
            savedAt: Date.now(),
        };
        try {
            localStorage.setItem(PPDB_DRAFT.key, JSON.stringify(payload));
        } catch (_) {}
        return payload;
    }

    function clearLocalDraft() {
        try {
            localStorage.removeItem(PPDB_DRAFT.key);
        } catch (_) {}
    }

    function syncDraftToServer(keepalive) {
        if (isSubmitting) return;
        const payload = saveLocalDraft();

        if (!navigator.onLine) {
            setSaveStatus('offline', '⚠ Offline — tersimpan di perangkat');
            return;
        }

        if (!keepalive) {
            setSaveStatus('saving', '⟳ Menyimpan draf...');
        }

        fetch(PPDB_DRAFT.saveUrl, {
            method: 'POST',
            credentials: 'same-origin',
            keepalive: !!keepalive,
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': PPDB_DRAFT.csrf,
            },
            body: JSON.stringify({
                current_step: payload.current_step,
                data: payload.data,
            }),
        }).then(function (res) {
            if (res.status === 419 || res.status === 401) {
                setSaveStatus('offline', '⚠ Sesi habis — data aman di perangkat, muat ulang');
                return null;
            }
            if (!res.ok) throw new Error('HTTP ' + res.status);
            return res.json();
        }).then(function (json) {
            if (!json || !json.ok) return;
            const synced = readLocalDraft();
            if (synced && json.updated_at) {
                synced.savedAt = Math.max(synced.savedAt || 0, json.updated_at);
                try { localStorage.setItem(PPDB_DRAFT.key, JSON.stringify(synced)); } catch (_) {}
            }
            setSaveStatus('saved', '✓ Tersimpan otomatis (' + (json.saved_time || formatTimeNow()) + ')');
        }).catch(function () {
            if (!navigator.onLine) {
                setSaveStatus('offline', '⚠ Offline — tersimpan di perangkat');
            } else {
                setSaveStatus('offline', '⚠ Jaringan lambat — tersimpan aman di perangkat');
            }
        });
    }

    function scheduleAutoSave(immediateServer) {
        if (isRestoring || isSubmitting) return;

        clearTimeout(localTimer);
        localTimer = setTimeout(saveLocalDraft, 180);

        clearTimeout(serverTimer);
        if (immediateServer) {
            saveLocalDraft();
            syncDraftToServer(false);
        } else {
            if (!navigator.onLine) {
                saveLocalDraft();
                setSaveStatus('offline', '⚠ Offline — tersimpan di perangkat');
            } else {
                serverTimer = setTimeout(function () { syncDraftToServer(false); }, 900);
            }
        }
    }

    function showResumeBanner(stepIdx) {
        if (!resumeBannerEl) return;
        const title = PPDB_DRAFT.pageTitles[stepIdx] || ('Langkah ' + (stepIdx + 1));
        if (resumeTitleEl) {
            resumeTitleEl.textContent = 'Melanjutkan dari isian terakhir Anda (Langkah ' + (stepIdx + 1) + ' — ' + title + ').';
        }
        resumeBannerEl.hidden = false;
    }

    function showGformStep(index, noScroll) {
        const safeIdx = Math.min(Math.max(index, 0), Math.max(totalSteps - 1, 0));
        if (safeIdx > maxReachedStep) {
            maxReachedStep = safeIdx;
        }

        document.querySelectorAll('.pf-panel').forEach(function (panel, i) {
            panel.classList.toggle('is-visible', i === safeIdx);
        });

        document.querySelectorAll('.pf-step').forEach(function (node, i) {
            node.classList.remove('is-active', 'is-done');
            if (i === safeIdx) {
                node.classList.add('is-active');
            } else if (i <= maxReachedStep) {
                node.classList.add('is-done');
            }
        });

        document.getElementById('pfCount').textContent = 'Langkah ' + (safeIdx + 1) + ' dari ' + Math.max(totalSteps, 1);
        document.getElementById('pfBar').style.width = (((safeIdx + 1) / Math.max(totalSteps, 1)) * 100) + '%';

        currentStep = safeIdx;

        if (!isRestoring) {
            scheduleAutoSave(true);
        }

        if (!noScroll) {
            const top = document.querySelector('.pf-layout').getBoundingClientRect().top + window.scrollY - 90;
            window.scrollTo({ top: top, behavior: 'smooth' });
        }
    }

    function nextGformStep(index) {
        const panel = document.querySelector('.pf-panel[data-page-panel="' + index + '"]');
        const inputs = panel.querySelectorAll('input, select, textarea');
        let isValid = true;

        for (const input of inputs) {
            if (!input.checkValidity()) {
                input.reportValidity();
                isValid = false;
                break;
            }
        }

        if (isValid && index < totalSteps - 1) {
            showGformStep(index + 1);
        }
    }

    function prevGformStep(index) {
        if (index > 0) { showGformStep(index - 1); }
    }

    // Klik langkah yang sudah pernah dicapai di panel samping untuk langsung lompat ke halaman itu.
    document.querySelectorAll('.pf-step').forEach(function (node, i) {
        node.addEventListener('click', function () {
            if (node.classList.contains('is-done')) { showGformStep(i); }
        });
    });

    // ---------- Unggah berkas dokumen ke draf otomatis ----------
    function renderDraftFileBox(fieldId, state, text, showDelete) {
        const box = document.querySelector('[data-draft-file-box="' + CSS.escape(fieldId) + '"]');
        if (!box) return;
        const lbl = box.querySelector('[data-draft-file-label]');
        const delBtn = box.querySelector('[data-draft-file-delete]');
        box.className = 'pf-draft-file' + (state ? ' is-' + state : '');
        if (lbl) lbl.textContent = text;
        if (delBtn) delBtn.hidden = !showDelete;
        box.hidden = !text;
    }

    function uploadFileToDraft(input) {
        const fieldId = input.dataset.draftFile;
        const file = input.files && input.files[0];
        if (!fieldId || !file) return;

        if (file.size > 2 * 1024 * 1024) {
            renderDraftFileBox(fieldId, 'err', '✗ Ukuran berkas melebihi 2 MB. Pilih file yang lebih kecil.', false);
            return;
        }

        if (!navigator.onLine) {
            renderDraftFileBox(fieldId, 'warn', '⚠ Offline — "' + file.name + '" menunggu jaringan untuk diunggah otomatis.', false);
            setSaveStatus('offline', '⚠ Offline — berkas akan diunggah saat online');
            return;
        }

        renderDraftFileBox(fieldId, 'uploading', '⟳ Mengunggah "' + file.name + '" ke draf...', false);
        setSaveStatus('saving', '⟳ Mengunggah berkas...');

        const fd = new FormData();
        fd.append('field_id', fieldId);
        fd.append('file', file);

        fetch(PPDB_DRAFT.fileUrl, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': PPDB_DRAFT.csrf,
            },
            body: fd,
        }).then(function (res) {
            return res.json().then(function (body) { return { status: res.status, ok: res.ok, body: body }; });
        }).then(function (result) {
            if (!result.ok || !result.body || !result.body.ok) {
                const msg = (result.body && result.body.errors && result.body.errors.file && result.body.errors.file[0])
                    || (result.body && result.body.message)
                    || 'Gagal mengunggah berkas ke draf.';
                renderDraftFileBox(fieldId, 'err', '✗ ' + msg, false);
                setSaveStatus('offline', '⚠ Gagal unggah berkas');
                return;
            }

            const sizeText = formatSize(result.body.size);
            renderDraftFileBox(
                fieldId,
                '',
                '✓ Tersimpan di draf: ' + result.body.name + (sizeText ? ' (' + sizeText + ')' : ''),
                true
            );
            input.required = false;
            input.value = '';
            setSaveStatus('saved', '✓ Berkas tersimpan (' + (result.body.saved_time || formatTimeNow()) + ')');
        }).catch(function () {
            renderDraftFileBox(fieldId, 'warn', '⚠ Koneksi terputus saat mengunggah "' + file.name + '". Akan dicoba lagi saat online.', false);
            setSaveStatus('offline', '⚠ Offline — berkas menunggu jaringan');
        });
    }

    document.querySelectorAll('[data-draft-file-delete]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const fieldId = btn.dataset.draftFileDelete;
            if (!fieldId) return;

            fetch(PPDB_DRAFT.deleteFileUrl, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': PPDB_DRAFT.csrf,
                },
                body: JSON.stringify({ field_id: fieldId }),
            }).then(function () {
                renderDraftFileBox(fieldId, '', '', false);
                const inp = formEl.querySelector('input[type="file"][data-draft-file="' + CSS.escape(fieldId) + '"]');
                if (inp && inp.dataset.origRequired === '1') {
                    inp.required = true;
                }
            }).catch(function () {});
        });
    });

    // ---------- Pemulihan draf awal (sebelum inisialisasi alamat bertingkat) ----------
    let initialStep = 0;
    let shouldSyncAfterRestore = false;

    (function restoreInitialState() {
        if (PPDB_DRAFT.draftCleared) {
            clearLocalDraft();
        }

        let localDraft = readLocalDraft();

        // Buang draf lokal lama bila pendaftaran sebelumnya sudah terkirim dari perangkat lain.
        if (!PPDB_DRAFT.serverHasDraft && localDraft && PPDB_DRAFT.latestSubmittedAt > 0 && (localDraft.savedAt || 0) < PPDB_DRAFT.latestSubmittedAt) {
            clearLocalDraft();
            localDraft = null;
        }

        if (PPDB_DRAFT.hasServerErrors) {
            const firstErr = document.querySelector('.pf-panel .err');
            if (firstErr) {
                const panel = firstErr.closest('.pf-panel');
                initialStep = parseInt(panel.dataset.pagePanel, 10) || 0;
                maxReachedStep = Math.max(initialStep, PPDB_DRAFT.serverStep);
            }
            return;
        }

        const localHasContent = !!(localDraft && ((localDraft.data && Object.keys(localDraft.data).length > 0) || (localDraft.current_step || 0) > 0));
        const localIsNewer = localHasContent && ((localDraft.savedAt || 0) > (PPDB_DRAFT.serverUpdatedAt + 1000));

        if (localIsNewer) {
            applyDraftData(localDraft.data);
            initialStep = Math.min(Math.max(parseInt(localDraft.current_step, 10) || 0, 0), Math.max(totalSteps - 1, 0));
            maxReachedStep = Math.min(Math.max(parseInt(localDraft.max_step, 10) || initialStep, initialStep), Math.max(totalSteps - 1, 0));
            shouldSyncAfterRestore = true;
            showResumeBanner(initialStep);
            if (!navigator.onLine) {
                setSaveStatus('offline', '⚠ Offline — dipulihkan dari perangkat ini');
            }
        } else if (PPDB_DRAFT.serverHasContent) {
            initialStep = PPDB_DRAFT.serverStep;
            maxReachedStep = Math.min(Math.max((localDraft && parseInt(localDraft.max_step, 10)) || initialStep, initialStep), Math.max(totalSteps - 1, 0));
            showResumeBanner(initialStep);
        }
    })();

    // ---------- Alamat bertingkat: Provinsi > Kabupaten/Kota > Kecamatan > Desa/Kelurahan ----------
    (function () {
        const cache = {};
        const LEVELS = ['provinsi', 'kabupaten', 'kecamatan', 'desa'];

        function load(url) {
            if (!cache[url]) {
                cache[url] = fetch(url, { credentials: 'same-origin' }).then(function (r) {
                    if (!r.ok) { throw new Error('HTTP ' + r.status); }
                    return r.json();
                });
                cache[url].catch(function () { delete cache[url]; });
            }
            return cache[url];
        }

        function fill(select, items, placeholder, selectedName) {
            select.innerHTML = '';
            const first = document.createElement('option');
            first.value = '';
            first.textContent = placeholder;
            select.appendChild(first);
            let chosen = false;
            items.forEach(function (it) {
                const o = document.createElement('option');
                o.value = it[1];
                o.textContent = it[1];
                o.dataset.code = it[0];
                if (selectedName && it[1] === selectedName) { o.selected = true; chosen = true; }
                select.appendChild(o);
            });
            select.disabled = items.length === 0;
            return chosen;
        }

        function reset(select, placeholder) {
            select.innerHTML = '<option value="">' + placeholder + '</option>';
            select.disabled = true;
        }

        function codeOf(select) {
            const o = select.options[select.selectedIndex];
            return o ? (o.dataset.code || '') : '';
        }

        function enableManualForLevel(select, placeholder, initialVal) {
            if (!select || select.tagName === 'INPUT') return;
            const input = document.createElement('input');
            input.type = 'text';
            input.name = select.name;
            input.id = select.id;
            input.required = select.required;
            input.maxLength = 120;
            input.className = select.className;
            input.placeholder = placeholder || 'Ketik manual...';
            input.value = initialVal || '';
            select.replaceWith(input);
        }

        function toManual(box, old) {
            box.querySelectorAll('select[data-level]').forEach(function (sel) {
                if (sel.tagName === 'INPUT') return;
                const lvl = sel.dataset.level;
                const input = document.createElement('input');
                input.type = 'text';
                input.name = sel.name;
                input.id = sel.id;
                input.required = sel.required;
                input.maxLength = 120;
                input.placeholder = sel.closest('div').querySelector('label') ? sel.closest('div').querySelector('label').textContent : 'Ketik wilayah...';
                input.value = (old && old[lvl]) ? old[lvl] : '';
                sel.replaceWith(input);
            });
            const note = box.querySelector('[data-region-note]');
            if (note) note.hidden = false;
        }

        function initRegion(box) {
            const base = box.dataset.base.replace(/\/$/, '');
            let old = {};
            try { old = JSON.parse(box.dataset.old || '{}') || {}; } catch (e) { old = {}; }
            const s = {};
            LEVELS.forEach(function (l) { s[l] = box.querySelector('[data-level="' + l + '"]'); });

            function loadKabupaten(provCode, keep) {
                return load(base + '/regencies.json').then(function (all) {
                    const list = all[provCode] || [];
                    if (list.length > 0) {
                        fill(s.kabupaten, list, 'Pilih kabupaten / kota', keep);
                    } else {
                        enableManualForLevel(s.kabupaten, 'Ketik nama kabupaten / kota', keep);
                    }
                }).catch(function () {
                    enableManualForLevel(s.kabupaten, 'Ketik nama kabupaten / kota', keep);
                });
            }
            function loadKecamatan(kabCode, keep) {
                return load(base + '/districts/' + kabCode.slice(0, 2) + '.json').then(function (all) {
                    const list = all[kabCode] || [];
                    if (list.length > 0) {
                        fill(s.kecamatan, list, 'Pilih kecamatan', keep);
                    } else {
                        enableManualForLevel(s.kecamatan, 'Ketik nama kecamatan', keep);
                    }
                }).catch(function () {
                    enableManualForLevel(s.kecamatan, 'Ketik nama kecamatan', keep);
                });
            }
            function loadDesa(kecCode, keep) {
                return load(base + '/villages/' + kecCode.slice(0, 4) + '.json').then(function (all) {
                    const list = all[kecCode] || [];
                    if (list.length > 0) {
                        fill(s.desa, list, 'Pilih desa / kelurahan', keep);
                    } else {
                        enableManualForLevel(s.desa, 'Ketik nama desa / kelurahan', keep);
                    }
                }).catch(function () {
                    enableManualForLevel(s.desa, 'Ketik nama desa / kelurahan', keep);
                });
            }

            s.provinsi.addEventListener('change', function () {
                reset(s.kabupaten, 'Pilih kabupaten / kota'); reset(s.kecamatan, 'Pilih kecamatan'); reset(s.desa, 'Pilih desa / kelurahan');
                const code = codeOf(s.provinsi);
                if (code) { loadKabupaten(code); }
            });
            s.kabupaten.addEventListener('change', function () {
                reset(s.kecamatan, 'Pilih kecamatan'); reset(s.desa, 'Pilih desa / kelurahan');
                const code = codeOf(s.kabupaten);
                if (code) { loadKecamatan(code); }
            });
            s.kecamatan.addEventListener('change', function () {
                reset(s.desa, 'Pilih desa / kelurahan');
                const code = codeOf(s.kecamatan);
                if (code) { loadDesa(code); }
            });

            load(base + '/provinces.json').then(function (provs) {
                fill(s.provinsi, provs, 'Pilih provinsi', old.provinsi);
                if (!old.provinsi || !codeOf(s.provinsi)) { return; }
                return loadKabupaten(codeOf(s.provinsi), old.kabupaten).then(function () {
                    if (!old.kabupaten || !codeOf(s.kabupaten)) { return; }
                    return loadKecamatan(codeOf(s.kabupaten), old.kecamatan).then(function () {
                        if (!old.kecamatan || !codeOf(s.kecamatan)) { return; }
                        return loadDesa(codeOf(s.kecamatan), old.desa);
                    });
                });
            }).catch(function () { toManual(box, old); })
            .finally(function () { box.dataset.regionReady = '1'; });
        }

        document.querySelectorAll('[data-region]').forEach(initRegion);
    })();

    // Tampilkan langkah awal (langkah terakhir dari draf, atau langkah error validasi)
    showGformStep(initialStep, true);
    document.querySelectorAll('input[pattern="[0-9]{16}"]').forEach(validateNikField);
    document.querySelectorAll('input[pattern="(\\+62|62|0)8[0-9]{8,12}"]').forEach(validatePhoneField);
    isRestoring = false;

    if (shouldSyncAfterRestore && navigator.onLine) {
        syncDraftToServer(false);
    }

    // ---------- Pendengar perubahan untuk auto-save ----------
    if (formEl) {
        formEl.addEventListener('input', function (e) {
            if (!e.target || e.target.type === 'file') return;
            scheduleAutoSave(false);
        });

        formEl.addEventListener('change', function (e) {
            if (!e.target || e.target.type === 'file') return;
            scheduleAutoSave(false);
        });

        formEl.addEventListener('submit', function (e) {
            if (!navigator.onLine) {
                e.preventDefault();
                saveLocalDraft();
                setSaveStatus('offline', '⚠ Offline — isian aman di perangkat, kirim saat online');
                alert('Koneksi internet sedang terputus. Semua isian Anda sudah tersimpan otomatis di perangkat ini — silakan kirim kembali setelah koneksi tersambung.');
                return;
            }
            isSubmitting = true;
            clearTimeout(localTimer);
            clearTimeout(serverTimer);
            const btn = document.getElementById('pfSubmitBtn');
            if (btn) {
                btn.disabled = true;
                btn.textContent = 'Mengirim pendaftaran...';
            }
        });
    }

    // Bersihkan nama file & langsung unggah ke draf sementara
    document.querySelectorAll('input[type="file"][data-draft-file]').forEach(function (inp) {
        inp.addEventListener('change', function () {
            var file = inp.files && inp.files[0];
            if (!file) return;
            if (typeof File !== 'undefined' && typeof DataTransfer !== 'undefined') {
                var dot = file.name.lastIndexOf('.');
                var base = (dot > 0 ? file.name.slice(0, dot) : file.name)
                    .toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '').slice(0, 60) || 'dokumen';
                var ext = dot > 0 ? file.name.slice(dot + 1).toLowerCase().replace(/[^a-z0-9]/g, '') : '';
                var cleaned = ext ? base + '.' + ext : base;
                if (cleaned !== file.name) {
                    try {
                        var dt = new DataTransfer();
                        dt.items.add(new File([file], cleaned, { type: file.type, lastModified: file.lastModified }));
                        inp.files = dt.files;
                    } catch (_) {}
                }
            }
            uploadFileToDraft(inp);
        });
    });

    // Konfirmasi & bersihkan localStorage saat pengguna menekan "Mulai dari awal"
    const resetFormEl = document.getElementById('pfResetForm');
    if (resetFormEl) {
        resetFormEl.addEventListener('submit', function (e) {
            if (!confirm('Hapus seluruh isian draf dan mulai mengisi formulir dari awal?')) {
                e.preventDefault();
                return;
            }
            isSubmitting = true;
            clearLocalDraft();
        });
    }

    // Deteksi status jaringan (offline -> online otomatis sinkronkan draf & berkas yang tertunda)
    window.addEventListener('offline', function () {
        saveLocalDraft();
        setSaveStatus('offline', '⚠ Offline — isian aman tersimpan di perangkat');
    });

    window.addEventListener('online', function () {
        syncDraftToServer(false);
        document.querySelectorAll('input[type="file"][data-draft-file]').forEach(function (inp) {
            if (inp.files && inp.files.length > 0) {
                uploadFileToDraft(inp);
            }
        });
    });

    // Simpan seketika bila tab ditutup atau halaman dimuat ulang
    window.addEventListener('pagehide', function () {
        if (!isSubmitting) {
            syncDraftToServer(true);
        }
    });
</script>
@endsection
