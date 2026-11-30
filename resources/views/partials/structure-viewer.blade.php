{{-- Penampil bagan struktur organisasi dengan pratinjau lightbox di halaman yang sama (tanpa membuka tab/halaman baru). Variabel: $entity --}}
@php
    $imageUrl = $entity->structureImageUrl();
@endphp

@if ($imageUrl)
<style>
    .struct-wrap {
        max-width: 980px;
        margin-inline: auto;
        text-align: center;
    }
    .struct-trigger {
        position: relative;
        display: block;
        width: 100%;
        padding: 0;
        border: 0;
        background: transparent;
        border-radius: 18px;
        overflow: hidden;
        cursor: zoom-in;
        box-shadow: var(--shadow-card, 0 8px 24px -8px rgba(16, 24, 40, .12));
        transition: transform .3s var(--ease-out, cubic-bezier(.22, 1, .36, 1)),
                    box-shadow .3s var(--ease-out, cubic-bezier(.22, 1, .36, 1));
    }
    .struct-trigger:hover {
        transform: translateY(-3px);
        box-shadow: var(--shadow-lg, 0 24px 60px -12px rgba(16, 24, 40, .2));
    }
    .struct-trigger .structure-img {
        width: 100%;
        border-radius: 18px;
        transition: transform .45s var(--ease-out, cubic-bezier(.22, 1, .36, 1));
    }
    .struct-trigger:hover .structure-img {
        transform: scale(1.012);
    }
    .struct-zoom-pill {
        position: absolute;
        right: 1rem;
        bottom: 1rem;
        display: inline-flex;
        align-items: center;
        gap: .45rem;
        padding: .48rem .92rem;
        border-radius: 999px;
        background: rgba(11, 20, 30, .74);
        border: 1px solid rgba(255, 255, 255, .24);
        color: #fff;
        font-size: .82rem;
        font-weight: 700;
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        pointer-events: none;
        transition: background .2s ease;
    }
    .struct-trigger:hover .struct-zoom-pill {
        background: var(--ink, #163b4d);
    }
    .struct-zoom-pill .ico {
        width: .98rem;
        height: .98rem;
    }
    .struct-hint {
        margin: .95rem 0 0;
        font-size: .88rem;
        color: var(--muted);
    }

    /* Lightbox di halaman yang sama */
    .struct-dialog {
        width: min(1180px, 96vw);
        height: min(92vh, 880px);
        margin: auto;
        padding: 0;
        border: 0;
        border-radius: 20px;
        overflow: hidden;
        background: #0b141e;
        color: #fff;
        box-shadow: 0 32px 96px rgba(0, 0, 0, .62);
    }
    .struct-dialog[open] {
        display: flex;
        flex-direction: column;
        animation: structDlgIn .24s var(--ease-out, cubic-bezier(.22, 1, .36, 1));
    }
    .struct-dialog::backdrop {
        background: rgba(6, 15, 25, .84);
        backdrop-filter: blur(7px);
        -webkit-backdrop-filter: blur(7px);
    }
    @keyframes structDlgIn {
        from { opacity: 0; transform: scale(.97); }
        to { opacity: 1; transform: none; }
    }
    .struct-bar {
        flex: none;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: .8rem 1rem;
        flex-wrap: wrap;
        padding: .8rem 1.15rem;
        background: rgba(15, 26, 38, .96);
        border-bottom: 1px solid rgba(255, 255, 255, .12);
    }
    .struct-bar-title {
        font-size: .95rem;
        font-weight: 700;
        color: #fff;
        min-width: 0;
    }
    .struct-tools {
        display: inline-flex;
        align-items: center;
        gap: .4rem;
    }
    .struct-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 36px;
        height: 36px;
        padding: 0 .65rem;
        border-radius: 10px;
        border: 1px solid rgba(255, 255, 255, .2);
        background: rgba(255, 255, 255, .08);
        color: #fff;
        font: 700 .84rem/1 inherit;
        cursor: pointer;
        transition: background .18s ease, border-color .18s ease;
    }
    .struct-btn:hover:not(:disabled) {
        background: rgba(255, 255, 255, .2);
        border-color: rgba(255, 255, 255, .38);
    }
    .struct-btn:disabled {
        opacity: .4;
        cursor: not-allowed;
    }
    .struct-btn--close {
        padding: 0;
        width: 36px;
        border-radius: 50%;
        margin-left: .25rem;
    }
    .struct-btn .ico {
        width: 1.05rem;
        height: 1.05rem;
    }
    .struct-zoom-val {
        min-width: 3.4rem;
        text-align: center;
        font-size: .82rem;
        font-weight: 700;
        font-variant-numeric: tabular-nums;
        color: rgba(255, 255, 255, .85);
    }

    .struct-viewport {
        flex: 1;
        overflow: auto;
        display: grid;
        place-items: center;
        padding: 1.1rem;
        background: #070e16;
        cursor: zoom-in;
    }
    .struct-viewport.is-zoomed {
        display: block;
        cursor: grab;
    }
    .struct-viewport.is-dragging {
        cursor: grabbing;
        user-select: none;
    }
    .struct-canvas {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 100%;
        min-height: 100%;
    }
    .struct-viewport img {
        display: block;
        max-width: 100%;
        max-height: calc(92vh - 120px);
        width: auto;
        height: auto;
        border-radius: 10px;
        background: #fff;
        box-shadow: 0 18px 48px rgba(0, 0, 0, .45);
        transition: width .2s ease;
    }
    .struct-viewport.is-zoomed img {
        max-width: none;
        max-height: none;
    }

    .struct-foot {
        flex: none;
        padding: .62rem 1.15rem;
        background: rgba(15, 26, 38, .96);
        border-top: 1px solid rgba(255, 255, 255, .1);
        font-size: .8rem;
        color: rgba(255, 255, 255, .68);
        text-align: center;
    }

    @media (max-width: 640px) {
        .struct-dialog { width: 98vw; height: 92vh; border-radius: 14px; }
        .struct-bar { padding: .65rem .8rem; }
        .struct-bar-title { font-size: .86rem; width: 100%; }
        .struct-zoom-pill { right: .65rem; bottom: .65rem; font-size: .76rem; padding: .4rem .75rem; }
    }
</style>

<div class="struct-wrap">
    <button type="button"
            class="struct-trigger"
            id="structOpenBtn"
            aria-label="Perbesar bagan struktur organisasi {{ $entity->name }}">
        <img class="structure-img" src="{{ $imageUrl }}" alt="Struktur organisasi {{ $entity->name }}">
        <span class="struct-zoom-pill" aria-hidden="true">
            @include('partials.icon', ['name' => 'search'])
            <span>Perbesar Bagan</span>
        </span>
    </button>
    <p class="struct-hint">Klik gambar untuk melihat bagan struktur organisasi secara penuh.</p>
</div>

<dialog class="struct-dialog" id="structDialog" aria-labelledby="structDialogTitle">
    <div class="struct-bar">
        <strong class="struct-bar-title" id="structDialogTitle">Struktur Organisasi — {{ $entity->name }}</strong>
        <div class="struct-tools">
            <button type="button" class="struct-btn" id="structZoomOut" aria-label="Perkecil" title="Perkecil">−</button>
            <span class="struct-zoom-val" id="structZoomVal">100%</span>
            <button type="button" class="struct-btn" id="structZoomIn" aria-label="Perbesar" title="Perbesar">+</button>
            <button type="button" class="struct-btn" id="structZoomReset" title="Kembalikan ukuran awal">Reset</button>
            <button type="button" class="struct-btn struct-btn--close" id="structCloseBtn" aria-label="Tutup pratinjau" title="Tutup">
                @include('partials.icon', ['name' => 'x'])
            </button>
        </div>
    </div>

    <div class="struct-viewport" id="structViewport">
        <div class="struct-canvas">
            <img id="structModalImg" src="{{ $imageUrl }}" alt="Struktur organisasi {{ $entity->name }}" draggable="false">
        </div>
    </div>

    <div class="struct-foot">Klik gambar atau gunakan tombol + / − untuk memperbesar. Saat diperbesar, seret gambar untuk menggeser.</div>
</dialog>

<script>
    (function () {
        var openBtn = document.getElementById('structOpenBtn');
        var dlg = document.getElementById('structDialog');
        var closeBtn = document.getElementById('structCloseBtn');
        var vp = document.getElementById('structViewport');
        var img = document.getElementById('structModalImg');
        var btnIn = document.getElementById('structZoomIn');
        var btnOut = document.getElementById('structZoomOut');
        var btnReset = document.getElementById('structZoomReset');
        var zoomVal = document.getElementById('structZoomVal');

        if (!openBtn || !dlg || !vp || !img) return;

        var zoom = 1;
        var baseWidth = 0;
        var minZoom = 1;
        var maxZoom = 3;
        var step = 0.25;

        function measureBase() {
            vp.classList.remove('is-zoomed');
            img.style.width = '';
            baseWidth = img.getBoundingClientRect().width || img.naturalWidth || 900;
        }

        function applyZoom(next) {
            zoom = Math.max(minZoom, Math.min(maxZoom, Math.round(next * 100) / 100));
            if (zoom <= 1.001) {
                zoom = 1;
                vp.classList.remove('is-zoomed');
                img.style.width = '';
            } else {
                if (!baseWidth) measureBase();
                vp.classList.add('is-zoomed');
                img.style.width = Math.round(baseWidth * zoom) + 'px';
            }
            if (zoomVal) zoomVal.textContent = Math.round(zoom * 100) + '%';
            if (btnOut) btnOut.disabled = zoom <= minZoom;
            if (btnIn) btnIn.disabled = zoom >= maxZoom;
        }

        function openModal() {
            if (dlg.showModal) {
                dlg.showModal();
            } else {
                dlg.setAttribute('open', 'open');
            }
            requestAnimationFrame(function () {
                measureBase();
                applyZoom(1);
            });
        }

        function closeModal() {
            if (dlg.close) {
                dlg.close();
            } else {
                dlg.removeAttribute('open');
            }
        }

        openBtn.addEventListener('click', openModal);
        if (closeBtn) closeBtn.addEventListener('click', closeModal);
        if (btnIn) btnIn.addEventListener('click', function () { applyZoom(zoom + step); });
        if (btnOut) btnOut.addEventListener('click', function () { applyZoom(zoom - step); });
        if (btnReset) btnReset.addEventListener('click', function () { applyZoom(1); });

        // Klik backdrop luar menutup dialog
        dlg.addEventListener('click', function (e) {
            if (e.target === dlg) closeModal();
        });

        // Pintasan keyboard saat modal terbuka
        dlg.addEventListener('keydown', function (e) {
            if (e.key === '+' || e.key === '=') { e.preventDefault(); applyZoom(zoom + step); }
            else if (e.key === '-') { e.preventDefault(); applyZoom(zoom - step); }
            else if (e.key === '0') { e.preventDefault(); applyZoom(1); }
        });

        // Seret untuk menggeser saat diperbesar, klik biasa untuk toggle perbesar
        var dragging = false, moved = false, capturedId = null, startX = 0, startY = 0, scrollL = 0, scrollT = 0;

        vp.addEventListener('pointerdown', function (e) {
            if (e.button !== 0 || zoom <= 1) return;
            dragging = true;
            moved = false;
            capturedId = e.pointerId;
            startX = e.clientX;
            startY = e.clientY;
            scrollL = vp.scrollLeft;
            scrollT = vp.scrollTop;
        });

        vp.addEventListener('pointermove', function (e) {
            if (!dragging) return;
            var dx = e.clientX - startX;
            var dy = e.clientY - startY;
            if (!moved && (Math.abs(dx) > 4 || Math.abs(dy) > 4)) {
                moved = true;
                vp.classList.add('is-dragging');
                if (vp.setPointerCapture && capturedId !== null) vp.setPointerCapture(capturedId);
            }
            if (moved) {
                vp.scrollLeft = scrollL - dx;
                vp.scrollTop = scrollT - dy;
            }
        });

        function stopDrag() {
            if (!dragging) return;
            dragging = false;
            capturedId = null;
            vp.classList.remove('is-dragging');
        }

        vp.addEventListener('pointerup', stopDrag);
        vp.addEventListener('pointercancel', stopDrag);

        img.addEventListener('click', function () {
            if (moved) { moved = false; return; }
            applyZoom(zoom > 1 ? 1 : 1.75);
        });

        img.addEventListener('load', function () {
            if (dlg.open && zoom === 1) measureBase();
        });

        window.addEventListener('resize', function () {
            if (dlg.open && zoom === 1) measureBase();
        });
    })();
</script>
@else
    <p class="muted center">Gambar struktur organisasi belum diunggah.</p>
@endif
