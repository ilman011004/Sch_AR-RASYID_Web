@extends('layouts.site')

@section('title', 'Galeri Kegiatan — '.$school->name)
@section('description', 'Dokumentasi foto kegiatan pembelajaran, acara sekolah, dan prestasi siswa '.$school->name.'.')

@section('content')
<section class="page-title">
    <div class="wrap">
        <nav class="crumb" aria-label="Breadcrumb"><a href="{{ route('home', $school) }}">Beranda</a> / <span aria-current="page">Galeri</span></nav>
        <h1>Galeri Kegiatan</h1>
    </div>
</section>

<style>
    .gal-badge {
        display: inline-block; margin-left: .35rem; padding: .12rem .5rem; border-radius: 999px;
        font-size: .72rem; font-weight: 700; color: #fff; background: var(--accent, #157a55); vertical-align: middle;
    }
    .gal-dialog {
        width: min(980px, 96vw); max-height: 92vh; padding: 0; border: 0; border-radius: 18px;
        overflow: hidden; background: #0b141e; color: #fff; box-shadow: 0 30px 90px rgba(0, 0, 0, .6);
    }
    .gal-dialog::backdrop { background: rgba(6, 15, 25, .82); backdrop-filter: blur(6px); }
    .gal-stage { position: relative; display: grid; place-items: center; background: #070e16; min-height: 280px; max-height: 74vh; }
    .gal-stage img { display: block; max-width: 100%; max-height: 74vh; width: auto; height: auto; object-fit: contain; }
    .gal-ctrl {
        position: absolute; top: 50%; transform: translateY(-50%); width: 44px; height: 44px; border-radius: 50%;
        border: 1px solid rgba(255, 255, 255, .3); background: rgba(0, 0, 0, .48); color: #fff;
        font-size: 1.5rem; line-height: 1; display: grid; place-items: center; cursor: pointer;
    }
    .gal-ctrl:hover { background: rgba(0, 0, 0, .78); }
    .gal-ctrl.prev { left: .9rem; }
    .gal-ctrl.next { right: .9rem; }
    .gal-close {
        position: absolute; top: .9rem; right: .9rem; width: 40px; height: 40px; border-radius: 50%;
        border: 1px solid rgba(255, 255, 255, .3); background: rgba(0, 0, 0, .55); color: #fff;
        display: grid; place-items: center; cursor: pointer;
    }
    .gal-close:hover { background: rgba(0, 0, 0, .85); }
    .gal-bar { padding: 1rem 1.4rem; display: flex; justify-content: space-between; align-items: baseline; gap: 1rem; flex-wrap: wrap; }
    .gal-bar strong { font-size: 1rem; color: #fff; }
    .gal-bar p { margin: .25rem 0 0; font-size: .88rem; color: rgba(255, 255, 255, .78); }
    .gal-count { font-size: .8rem; font-weight: 700; color: rgba(255, 255, 255, .65); white-space: nowrap; }
</style>

<section class="section">
    <div class="wrap">
        <div class="filters">
            <a href="{{ route('gallery', $school) }}" @class(['active' => ! $category])>Semua</a>
            @foreach (['pembelajaran' => 'Pembelajaran', 'acara' => 'Acara sekolah', 'prestasi' => 'Perlombaan & prestasi'] as $key => $label)
                <a href="{{ route('gallery', ['school' => $school, 'kategori' => $key]) }}" @class(['active' => $category === $key])>{{ $label }}</a>
            @endforeach
        </div>

        @if ($photos->isEmpty())
            <p class="muted center" style="padding:2rem 0">Dokumentasi galeri untuk kategori ini belum tersedia.</p>
        @else
            <div class="photo-grid" data-gallery>
                @foreach ($photos as $p)
                    <figure>
                        <a href="{{ asset('storage/'.$p->image) }}" data-gal-item
                           data-title="{{ $p->title }}" data-caption="{{ $p->caption ?? '' }}"
                           aria-label="Perbesar foto: {{ $p->title }}">
                            <img src="{{ asset('storage/'.$p->image) }}" alt="{{ $p->title }}" loading="lazy">
                        </a>
                        <figcaption>
                            <span>{{ $p->title }}</span>
                            @if ($p->school && $p->school->isFoundation())
                                <span class="gal-badge">Yayasan</span>
                            @endif
                            @if ($p->caption)<small>{{ $p->caption }}</small>@endif
                        </figcaption>
                    </figure>
                @endforeach
            </div>
            {{ $photos->links('partials.pager') }}
        @endif
    </div>
</section>

<dialog class="gal-dialog" id="galDialog" aria-label="Pratinjau foto galeri">
    <div class="gal-stage">
        <img id="galImg" src="" alt="">
        <button type="button" class="gal-ctrl prev" id="galPrev" aria-label="Foto sebelumnya">‹</button>
        <button type="button" class="gal-ctrl next" id="galNext" aria-label="Foto berikutnya">›</button>
        <button type="button" class="gal-close" id="galClose" aria-label="Tutup pratinjau">@include('partials.icon', ['name' => 'x'])</button>
    </div>
    <div class="gal-bar">
        <div>
            <strong id="galTitle"></strong>
            <p id="galCap"></p>
        </div>
        <span class="gal-count" id="galCount"></span>
    </div>
</dialog>

<script>
    (function () {
        var links = [].slice.call(document.querySelectorAll('[data-gal-item]'));
        var dlg = document.getElementById('galDialog');
        if (!links.length || !dlg || !dlg.showModal) return;

        var img = document.getElementById('galImg');
        var title = document.getElementById('galTitle');
        var cap = document.getElementById('galCap');
        var count = document.getElementById('galCount');
        var prev = document.getElementById('galPrev');
        var next = document.getElementById('galNext');
        var closeBtn = document.getElementById('galClose');
        var idx = 0;

        function render(k) {
            idx = (k + links.length) % links.length;
            var a = links[idx];
            img.src = a.getAttribute('href');
            img.alt = a.dataset.title || '';
            title.textContent = a.dataset.title || '';
            cap.textContent = a.dataset.caption || '';
            cap.style.display = a.dataset.caption ? '' : 'none';
            count.textContent = (idx + 1) + ' / ' + links.length;
            var multi = links.length > 1;
            prev.style.display = multi ? '' : 'none';
            next.style.display = multi ? '' : 'none';
        }

        links.forEach(function (a, k) {
            a.addEventListener('click', function (e) {
                e.preventDefault();
                render(k);
                dlg.showModal();
            });
        });

        prev.addEventListener('click', function () { render(idx - 1); });
        next.addEventListener('click', function () { render(idx + 1); });
        closeBtn.addEventListener('click', function () { dlg.close(); });
        dlg.addEventListener('click', function (e) { if (e.target === dlg) dlg.close(); });
        dlg.addEventListener('keydown', function (e) {
            if (e.key === 'ArrowLeft') render(idx - 1);
            if (e.key === 'ArrowRight') render(idx + 1);
        });
    })();
</script>
@endsection
