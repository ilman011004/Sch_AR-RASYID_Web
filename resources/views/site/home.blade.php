@extends('layouts.site')

@section('title', $school->name)
@section('body_class', 'hero-page')

@section('content')

@php
    // ID video YouTube dari link yang diisi di Pengaturan Sekolah (kosong/tidak valid = null)
    $ytId = null;
    if (filled($school->video_url) && preg_match('~(?:youtu\.be/|youtube(?:-nocookie)?\.com/(?:watch\?(?:[^#]*&)?v=|embed/|shorts/|live/))([\w-]{11})~', $school->video_url, $m)) {
        $ytId = $m[1];
    }

    // Kata ber-tanda hubung (Ar-Rasyid, Nilai-Nilai) dijaga utuh supaya tidak terpotong "Ar–" / "Rasyid"
    $nw = fn ($t) => preg_replace_callback('/\S*[-–]\S*/u', fn ($m) => '<span class="nw">'.$m[0].'</span>', e($t));
@endphp

<style>
    .hero .hero-text h1 {
        font-size: clamp(2rem, 1.2rem + 3.6vw, 4rem);
        line-height: 1.1;
        text-wrap: balance;        /* baris dibagi rata, tidak ada baris yatim */
        overflow-wrap: break-word; /* pengaman kalau ada satu kata yang sangat panjang */
    }
    .hero .hero-text .lead {
        font-size: clamp(1rem, .9rem + .5vw, 1.25rem);
        line-height: 1.6;
        text-wrap: pretty;         /* mencegah satu kata sendirian di baris terakhir */
        max-width: 40em;
    }
    .hero .hero-text .nw { white-space: nowrap; }
</style>

{{-- Hero: teks + slider foto --}}
<section class="hero">
    <div class="wrap hero-grid {{ $slides->isEmpty() ? 'no-slider' : '' }}">
        <div class="hero-text">
            @if ($school->ppdbIsOpen())
                <span class="pill">● Pendaftaran siswa baru dibuka</span>
            @endif
            <h1>{!! $nw($school->tagline ?: $school->name) !!}</h1>
            @if ($school->description)
                <p class="lead">{!! $nw($school->description) !!}</p>
            @endif
            <div class="btns">
                <a class="btn" href="{{ route('ppdb', $school) }}">Pendaftaran Siswa</a>
                <a class="btn btn-outline" href="{{ route('profile', ['school' => $school, 'page' => 'sejarah']) }}">Lihat Profil</a>
            </div>
        </div>

        @include('partials.hero-slider', ['slides' => $slides])
    </div>
</section>

{{-- Akses cepat --}}
<div class="quick">
    <div class="wrap quick-grid" data-stagger>
        <a href="{{ route('ppdb', $school) }}">
            <span class="qi">@include('partials.icon', ['name' => 'graduation'])</span>
            <span><b>Pendaftaran Siswa</b><small>{{ $school->ppdbIsOpen() ? 'Sedang dibuka' : 'Lihat informasi' }}</small></span>
            <span class="arrow">@include('partials.icon', ['name' => 'arrow-right'])</span>
        </a>
        <a href="{{ route('profile', ['school' => $school, 'page' => 'visi-misi']) }}">
            <span class="qi">@include('partials.icon', ['name' => 'school'])</span>
            <span><b>Visi dan Misi</b><small>Kenali sekolah kami</small></span>
            <span class="arrow">@include('partials.icon', ['name' => 'arrow-right'])</span>
        </a>
        <a href="{{ route('programs', ['school' => $school, 'page' => 'unggulan']) }}">
            <span class="qi">@include('partials.icon', ['name' => 'star'])</span>
            <span><b>Program Unggulan</b><small>Program akademik</small></span>
            <span class="arrow">@include('partials.icon', ['name' => 'arrow-right'])</span>
        </a>
        <a href="{{ route('contact', $school) }}">
            <span class="qi">@include('partials.icon', ['name' => 'mail'])</span>
            <span><b>Hubungi Kami</b><small>Tanya apa saja</small></span>
            <span class="arrow">@include('partials.icon', ['name' => 'arrow-right'])</span>
        </a>
    </div>
</div>

{{-- Sambutan kepala sekolah: video bila ada, foto bila belum. Angka statistik selalu tampil di sini --}}
@include('partials.welcome-video', ['entity' => $school, 'ytId' => $ytId, 'stats' => $stats])

{{-- Visi & misi --}}
@if ($school->vision || $school->missionList())
<section class="section alt">
    <div class="wrap">
        <div class="sec-head" data-reveal>
            <span class="kicker">Tentang Kami</span>
            <h2>Visi dan Misi</h2>
        </div>
        <div data-reveal>
            @include('partials.vm', ['entity' => $school])
        </div>
        <div class="center" style="margin-top:1.8rem" data-reveal>
            <a class="btn btn-outline" href="{{ route('profile', ['school' => $school, 'page' => 'visi-misi']) }}">Visi, misi, dan tujuan lengkap</a>
        </div>
    </div>
</section>
@endif

{{-- Keunggulan: tata letak kartu seragam, ikon vektor konsisten, baris kedua selalu rata tengah --}}
@if ($advantages->isNotEmpty())
<style>
    .adv .sec-head h2 { text-wrap: balance; }
    .adv .sec-head h2 .adv-name { display: block; margin-top: .15em; text-wrap: balance; }

    .cards.adv-grid {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        align-items: stretch;
        gap: 1.35rem;
    }
    .adv-grid .card {
        flex: 0 1 calc((100% - 4.05rem) / 4);
        min-width: 240px;
        max-width: 310px;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        padding: 1.85rem 1.45rem 1.75rem;
        margin: 0;
        border-radius: 18px;
        overflow-wrap: break-word;
    }
    .adv-grid .card .adv-ico {
        width: 60px;
        height: 60px;
        border-radius: 16px;
        display: grid;
        place-items: center;
        margin: 0 0 1.15rem;
        color: var(--ink);
        background: color-mix(in srgb, var(--accent-2, #f5b800) 20%, #fff);
        border: 1px solid color-mix(in srgb, var(--accent-2, #f5b800) 35%, transparent);
        transition: transform .25s ease, background .25s ease, color .25s ease;
    }
    .adv-grid .card .adv-ico .ico {
        width: 1.65rem;
        height: 1.65rem;
    }
    .adv-grid .card:hover .adv-ico {
        transform: translateY(-2px);
        background: var(--ink);
        color: var(--accent-2, #f5b800);
        border-color: var(--ink);
    }
    .adv-grid .card h3 {
        width: 100%;
        min-height: 2.75em;
        margin: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.08rem;
        line-height: 1.35;
        color: var(--ink);
        text-wrap: balance;
    }
    .adv-grid .card .adv-rule {
        width: 30px;
        height: 3px;
        border-radius: 999px;
        margin: .75rem 0 .85rem;
        background: color-mix(in srgb, var(--accent-2, #f5b800) 80%, #fff);
        flex: none;
    }
    .adv-grid .card p {
        margin: 0;
        font-size: .94rem;
        line-height: 1.68;
        color: var(--muted);
        text-wrap: pretty;
    }

    @media (max-width: 1040px) {
        .adv-grid .card {
            flex: 0 1 calc((100% - 1.35rem) / 2);
            max-width: 360px;
        }
    }
    @media (max-width: 580px) {
        .adv-grid .card {
            flex: 1 1 100%;
            max-width: 440px;
        }
        .adv-grid .card h3 {
            min-height: 0;
        }
    }
</style>

<section class="section adv">
    <div class="wrap">
        <div class="sec-head" data-reveal>
            <span class="kicker">Keunggulan</span>
            <h2>Mengapa Memilih <span class="adv-name">{{ $school->name }}?</span></h2>
        </div>
        <div class="cards adv-grid" data-stagger>
            @foreach ($advantages as $a)
                <article class="card center">
                    <div class="adv-ico" aria-hidden="true">
                        @include('partials.icon', ['name' => $a->resolveIcon()])
                    </div>
                    <h3>{{ $a->formattedTitle() }}</h3>
                    <span class="adv-rule" aria-hidden="true"></span>
                    @if ($a->formattedDescription() !== '')
                        <p>{{ $a->formattedDescription() }}</p>
                    @endif
                </article>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Fasilitas (hanya tampil bila sudah ada datanya) --}}
@include('partials.facilities', ['facilities' => $school->facilities])

{{-- Berita --}}
<section class="section">
    <div class="wrap">
        <div class="section-head" data-reveal>
            <h2>Berita dan Informasi Terbaru</h2>
            <a href="{{ route('news', $school) }}">Lihat semua →</a>
        </div>

        @if ($news->isEmpty())
            <p class="muted">Belum ada berita.</p>
        @else
            <div class="cards cols-3" data-stagger>
                @foreach ($news as $post)
                    @include('site._post-card', ['post' => $post])
                @endforeach
            </div>
        @endif
    </div>
</section>

{{-- Galeri --}}
@if ($photos->isNotEmpty())
<section class="section alt">
    <div class="wrap">
        <div class="section-head" data-reveal>
            <h2>Galeri Kegiatan</h2>
            <a href="{{ route('gallery', $school) }}">Lihat semua →</a>
        </div>
        <div class="photo-grid" data-stagger>
            @foreach ($photos as $p)
                <figure>
                    <a href="{{ route('gallery', $school) }}">
                        <img src="{{ asset('storage/'.$p->image) }}" alt="{{ $p->title }}" loading="lazy">
                    </a>
                    <figcaption>{{ $p->title }}</figcaption>
                </figure>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- FAQ --}}
@if ($faqs->isNotEmpty())
<section class="section">
    <div class="wrap narrow">
        <div class="sec-head" data-reveal>
            <span class="kicker">FAQ</span>
            <h2>Pertanyaan yang Sering Diajukan</h2>
        </div>
        <div data-stagger>
            @foreach ($faqs as $f)
                <details class="faq">
                    <summary>{{ $f->question }}</summary>
                    <p>{!! nl2br(e($f->answer)) !!}</p>
                </details>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Lokasi dan kontak --}}
<div data-reveal>
    @include('partials.location', ['entity' => $school, 'contactUrl' => route('contact', $school)])
</div>

<script>
    (function () {
        var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        var targets = [].slice.call(document.querySelectorAll('[data-reveal], [data-stagger]'));

        // Tanpa dukungan IntersectionObserver atau gerak dikurangi: tampilkan semuanya langsung
        if (!('IntersectionObserver' in window) || reduce) {
            targets.forEach(function (el) { el.classList.add('is-in'); });
            return;
        }

        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (e) {
                if (!e.isIntersecting) return;
                e.target.classList.add('is-in');
                io.unobserve(e.target);
                e.target.querySelectorAll('[data-count]').forEach(countUp);
            });
        }, { threshold: 0.15, rootMargin: '0px 0px -8% 0px' });

        targets.forEach(function (el) { io.observe(el); });

        function countUp(el) {
            var end = parseInt(el.getAttribute('data-count'), 10);
            if (isNaN(end) || end < 1) return;
            var start = null, dur = 1400;
            function step(t) {
                if (start === null) start = t;
                var p = Math.min((t - start) / dur, 1);
                var eased = 1 - Math.pow(1 - p, 3);
                el.textContent = Math.round(end * eased).toLocaleString('id-ID');
                if (p < 1) requestAnimationFrame(step);
            }
            el.textContent = '0';
            requestAnimationFrame(step);
        }
    })();
</script>

@endsection