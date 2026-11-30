{{-- Latar hero berupa slider foto/video/YouTube. Variabel: $slides. Kosong = tidak menampilkan apa pun. --}}
@if ($slides->isNotEmpty())
<style>
    .hero:has(.hbg) { min-height: clamp(620px, 100svh, 880px); display: flex; align-items: center; background: var(--primary); }
    .hero:has(.hbg) .hero-grid { grid-template-columns: 1fr; width: min(1160px, 100% - 2.5rem); }
    .hero:has(.hbg) .hero-text { position: relative; z-index: 2; max-width: 720px; text-shadow: 0 2px 16px rgba(0, 0, 0, .35); }
    .hero:has(.hbg) .hero-text h1,
    .hero:has(.hbg) .hero-text .lead { color: #fff !important; }
    .hero:has(.hbg) .btn { text-shadow: none; }

    .hbg { position: absolute; inset: 0; z-index: 1; overflow: hidden; background: var(--primary); }
    .hbg-slide { position: absolute; inset: 0; opacity: 0; transition: opacity 1s ease; }
    .hbg-slide.on { opacity: 1; }
    .hbg-slide img, .hbg-slide video { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; display: block; }
    .hbg-slide img { transform: scale(1); transition: transform 8s ease-out; }
    .hbg-slide.on img { transform: scale(1.07); }

    /* Thumbnail cadangan untuk slide YouTube: tanpa efek zoom */
    .hbg-slide img.yt-thumb { transform: none; transition: none; }
    .hbg-slide.on img.yt-thumb { transform: none; }

    /* iframe YouTube dibuat "cover" seperti object-fit: cover */
    .hbg-slide iframe {
        position: absolute; top: 50%; left: 50%; border: 0; pointer-events: none;
        width: max(100%, 177.78vh); height: max(100%, 56.25vw);
        transform: translate(-50%, -50%);
    }

    /* Gelapkan foto secara rata (tanpa gradasi) agar teks dan navbar terbaca.
       Ubah angka 50% di bawah: makin besar = makin gelap, makin kecil = makin terang. */
    .hbg::after {
        content: ""; position: absolute; inset: 0; pointer-events: none;
        background: color-mix(in srgb, color-mix(in srgb, var(--primary) 40%, #000) 50%, transparent);
    }

    .hbg-btn {
        position: absolute; z-index: 3; top: 50%; transform: translateY(-50%); width: 46px; height: 46px; border-radius: 50%;
        border: 1px solid rgba(255, 255, 255, .4); background: rgba(255, 255, 255, .16); color: #fff; font-size: 1.7rem; line-height: 1;
        cursor: pointer; backdrop-filter: blur(4px); display: grid; place-items: center; transition: background .2s;
    }
    .hbg-btn:hover { background: rgba(255, 255, 255, .32); }
    .hbg-btn.prev { left: 1.2rem; }
    .hbg-btn.next { right: 1.2rem; }

    .hbg-dots { position: absolute; z-index: 3; left: 0; right: 0; bottom: 5rem; display: flex; justify-content: center; gap: .5rem; pointer-events: none; }
    .hbg-dots button { pointer-events: auto; width: 10px; height: 10px; padding: 0; border: 0; border-radius: 999px; cursor: pointer; background: rgba(255, 255, 255, .5); transition: width .25s, background .25s; }
    .hbg-dots button.on { width: 30px; background: #fff; }

    .hbg-sound {
        position: absolute; z-index: 4; left: 1.4rem; bottom: 5rem;
        display: none; align-items: center; gap: .45rem;
        height: 42px; padding: 0 .95rem 0 .75rem; border-radius: 999px;
        border: 1px solid rgba(255, 255, 255, .45);
        background: rgba(0, 0, 0, .34); color: #fff;
        font-family: inherit; font-size: .82rem; font-weight: 600; line-height: 1;
        cursor: pointer; -webkit-backdrop-filter: blur(6px); backdrop-filter: blur(6px);
        transition: background .2s, border-color .2s;
    }
    .hbg-sound.on { display: inline-flex; }
    .hbg-sound:hover { background: rgba(0, 0, 0, .55); border-color: rgba(255, 255, 255, .75); }
    .hbg-sound svg { width: 18px; height: 18px; flex: none; }
    .hbg-sound .ico-on { display: none; }
    .hbg-sound.unmuted .ico-off { display: none; }
    .hbg-sound.unmuted .ico-on { display: block; }

    .hbg-cap { position: absolute; z-index: 3; right: 1.6rem; bottom: 5rem; max-width: 320px; text-align: right; color: #fff; text-shadow: 0 2px 12px rgba(0, 0, 0, .5); display: none; }
    .hbg-cap.on { display: block; }
    .hbg-cap b { display: block; font-size: 1rem; }
    .hbg-cap span { font-size: .85rem; opacity: .9; }

    @media (max-width: 1000px) {
        .hero:has(.hbg) { min-height: 560px; }
        .hbg-btn { display: none; }
        .hbg-cap { display: none !important; }
        .hbg-sound { left: 1rem; bottom: 4.6rem; }
    }
    @media (max-width: 520px) {
        .hbg-sound { width: 40px; height: 40px; padding: 0; justify-content: center; }
        .hbg-sound span { display: none; }
    }
    @media (prefers-reduced-motion: reduce) {
        .hbg-slide, .hbg-slide img { transition: none; }
        .hbg-slide.on img { transform: none; }
    }
</style>

<div class="hbg" data-hbg>
    @foreach ($slides as $s)
        @php
            $yt     = method_exists($s, 'youtubeId') ? $s->youtubeId() : null;
            $stype  = $s->type ?? null;
            $svid   = $s->video ?? null;
            $stitle = $s->title ?? null;
            $scap   = $s->caption ?? null;
            $simg   = $s->image ?? null;
        @endphp
        <div class="hbg-slide {{ $loop->first ? 'on' : '' }}">
            @if ($yt)
                {{-- Gambar cadangan: tampil sampai video YouTube termuat. Kalau foto diunggah, foto itu yang dipakai. --}}
                @if ($simg)
                    <img class="yt-thumb" src="{{ asset('storage/'.$simg) }}" alt="" aria-hidden="true">
                @else
                    <img class="yt-thumb" src="https://i.ytimg.com/vi/{{ $yt }}/hqdefault.jpg" alt="" aria-hidden="true">
                @endif

                <iframe data-yt
                        data-src="https://www.youtube-nocookie.com/embed/{{ $yt }}?autoplay=1&mute=1&controls=0&playsinline=1&rel=0&modestbranding=1&enablejsapi=1{{ $slides->count() === 1 ? '&loop=1&playlist='.$yt : '' }}"
                        allow="autoplay; encrypted-media"
                        referrerpolicy="strict-origin-when-cross-origin"
                        title="{{ $stitle ?: 'Video '.$loop->iteration }}"></iframe>
            @elseif ($stype === 'video' && $svid)
                <video muted playsinline preload="{{ $loop->first ? 'auto' : 'metadata' }}"
                       @if ($simg) poster="{{ asset('storage/'.$simg) }}" @endif
                       @if ($slides->count() === 1) loop @endif>
                    <source src="{{ asset('storage/'.$svid) }}">
                </video>
            @elseif ($simg)
                <img src="{{ asset('storage/'.$simg) }}" alt="{{ $stitle ?: ($scap ?: 'Foto '.$loop->iteration) }}"
                     @if (! $loop->first) loading="lazy" @endif>
            @endif
        </div>
    @endforeach

    @foreach ($slides as $s)
        @php $ct = $s->title ?? null; $cc = $s->caption ?? null; @endphp
        @if ($ct || $cc)
            <div class="hbg-cap {{ $loop->first ? 'on' : '' }}" data-cap>
                @if ($ct)<b>{{ $ct }}</b>@endif
                @if ($cc)<span>{{ $cc }}</span>@endif
            </div>
        @else
            <div class="hbg-cap" data-cap></div>
        @endif
    @endforeach

    @if ($slides->count() > 1)
        <button type="button" class="hbg-btn prev" data-prev aria-label="Sebelumnya">‹</button>
        <button type="button" class="hbg-btn next" data-next aria-label="Berikutnya">›</button>
        <div class="hbg-dots">
            @foreach ($slides as $s)
                <button type="button" class="{{ $loop->first ? 'on' : '' }}" aria-label="Slide {{ $loop->iteration }}"></button>
            @endforeach
        </div>
    @endif

    <button type="button" class="hbg-sound" data-sound aria-label="Nyalakan suara video" aria-pressed="false" title="Nyalakan suara video">
        <svg class="ico-off" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M11 5 6 9H2v6h4l5 4V5z"/>
            <line x1="22" y1="9" x2="16" y2="15"/>
            <line x1="16" y1="9" x2="22" y2="15"/>
        </svg>
        <svg class="ico-on" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M11 5 6 9H2v6h4l5 4V5z"/>
            <path d="M15.54 8.46a5 5 0 0 1 0 7.07"/>
            <path d="M19.07 4.93a10 10 0 0 1 0 14.14"/>
        </svg>
        <span data-sound-label>Nyalakan suara</span>
    </button>
</div>

<script>
    (function () {
        document.querySelectorAll('[data-hbg]').forEach(function (root) {
            var slides = [].slice.call(root.querySelectorAll('.hbg-slide'));
            var caps = [].slice.call(root.querySelectorAll('[data-cap]'));
            var dots = [].slice.call(root.querySelectorAll('.hbg-dots button'));
            var soundBtn = root.querySelector('[data-sound]');
            var soundLabel = root.querySelector('[data-sound-label]');
            var n = slides.length, i = 0, timer = null, ytPoll = null, ytConnected = false, initialized = false;
            var userMuted = false, isMuted = true, autoUnmuteTried = false, tryingAutoUnmute = false, autoUnmuteTimer = null;

            function stopYtPoll() {
                if (ytPoll) {
                    clearInterval(ytPoll);
                    ytPoll = null;
                }
            }

            function sendYtCommand(f, id, func, args) {
                if (!f || !f.contentWindow) return;
                try {
                    f.contentWindow.postMessage(JSON.stringify({
                        event: 'command',
                        func: func,
                        args: args || [],
                        id: id,
                        channel: 'widget'
                    }), '*');
                } catch (_) {}
            }

            function sendYtSubscribe(f, id) {
                if (!f || !f.contentWindow) return;
                try {
                    f.contentWindow.postMessage(JSON.stringify({ event: 'listening', id: id, channel: 'widget' }), '*');
                } catch (_) {}
                sendYtCommand(f, id, 'addEventListener', ['onStateChange']);
                sendYtCommand(f, id, 'addEventListener', ['onError']);
            }

            function startYtHandshake(f, id) {
                stopYtPoll();
                ytConnected = false;
                if (!f) return;
                var tries = 0;
                sendYtSubscribe(f, id);
                ytPoll = setInterval(function () {
                    tries++;
                    if (ytConnected || slides[i].querySelector('[data-yt]') !== f || tries > 40) {
                        stopYtPoll();
                        return;
                    }
                    sendYtSubscribe(f, id);
                }, 400);
            }

            function updateSoundBtn() {
                if (!soundBtn) return;
                var hasMedia = !!slides[i].querySelector('video, [data-yt]');
                soundBtn.classList.toggle('on', hasMedia);
                soundBtn.classList.toggle('unmuted', !isMuted);
                soundBtn.setAttribute('aria-pressed', isMuted ? 'false' : 'true');
                var label = isMuted ? 'Nyalakan suara' : 'Bisukan';
                var aria = isMuted ? 'Nyalakan suara video' : 'Matikan suara video';
                soundBtn.setAttribute('aria-label', aria);
                soundBtn.setAttribute('title', aria);
                if (soundLabel) soundLabel.textContent = label;
            }

            function tryAutoUnmuteYt(f, id) {
                if (userMuted || autoUnmuteTried || !f) return;
                autoUnmuteTried = true;
                tryingAutoUnmute = true;
                sendYtCommand(f, id, 'unMute');
                sendYtCommand(f, id, 'setVolume', [100]);
                sendYtCommand(f, id, 'playVideo');
                clearTimeout(autoUnmuteTimer);
                autoUnmuteTimer = setTimeout(function () {
                    tryingAutoUnmute = false;
                }, 1800);
            }

            function ytSrc(f) {
                var src = f.dataset.src;
                if (window.location.origin && window.location.origin.indexOf('http') === 0) {
                    src += '&origin=' + encodeURIComponent(window.location.origin);
                }
                return src;
            }

            function schedule() {
                clearTimeout(timer);
                if (n < 2) return;
                // Foto: 5,5 detik. Video/YouTube: tidak dibatasi timer, pindah otomatis setelah durasi penuh selesai.
                var hasMedia = slides[i].querySelector('video, [data-yt]');
                if (!hasMedia) {
                    timer = setTimeout(next, 5500);
                }
            }

            function show(k) {
                var target = (k + n) % n;
                if (initialized && target === i) return;
                initialized = true;
                i = target;
                clearTimeout(timer);
                clearTimeout(autoUnmuteTimer);
                stopYtPoll();
                ytConnected = false;
                autoUnmuteTried = false;
                tryingAutoUnmute = false;

                slides.forEach(function (s, j) {
                    s.classList.toggle('on', j === i);

                    var f = s.querySelector('[data-yt]');
                    if (f) {
                        if (j === i) {
                            isMuted = true;
                            f.style.visibility = '';
                            if (f.dataset.loaded !== '1') {
                                f.dataset.loaded = '1';
                                f.setAttribute('src', ytSrc(f));
                            }
                            startYtHandshake(f, j + 1);
                        } else if (f.dataset.loaded === '1') {
                            f.dataset.loaded = '';
                            f.style.visibility = 'hidden';
                            f.setAttribute('src', 'about:blank'); // hentikan video yang tidak tampil
                        }
                        return;
                    }

                    var v = s.querySelector('video');
                    if (!v) return;
                    if (j === i) {
                        try { v.currentTime = 0; } catch (_) {}
                        v.muted = userMuted;
                        if (!userMuted) v.volume = 1;
                        isMuted = v.muted;
                        var p = v.play();
                        if (p && p.then) {
                            p.then(function () {
                                if (slides[i] === s) {
                                    isMuted = v.muted;
                                    updateSoundBtn();
                                }
                            }).catch(function () {
                                if (slides[i] !== s) return;
                                if (!v.muted && !v.error) {
                                    // Browser memblokir autoplay bersuara: putar senyap dulu, tombol suara siap diklik
                                    v.muted = true;
                                    isMuted = true;
                                    updateSoundBtn();
                                    var p2 = v.play();
                                    if (p2 && p2.catch) p2.catch(function () {});
                                } else if (v.error && n > 1) {
                                    clearTimeout(timer);
                                    timer = setTimeout(next, 5500);
                                }
                            });
                        }
                    } else {
                        v.pause();
                    }
                });
                caps.forEach(function (c, j) { c.classList.toggle('on', j === i && c.textContent.trim() !== ''); });
                dots.forEach(function (d, j) { d.classList.toggle('on', j === i); });
                updateSoundBtn();
                schedule();
            }

            function next() { show(i + 1); }

            if (soundBtn) {
                soundBtn.addEventListener('click', function () {
                    var s = slides[i];
                    var f = s && s.querySelector('[data-yt]');
                    var v = s && s.querySelector('video');

                    if (f) {
                        tryingAutoUnmute = false;
                        autoUnmuteTried = true;
                        if (isMuted) {
                            userMuted = false;
                            isMuted = false;
                            sendYtCommand(f, i + 1, 'unMute');
                            sendYtCommand(f, i + 1, 'setVolume', [100]);
                            sendYtCommand(f, i + 1, 'playVideo');
                        } else {
                            userMuted = true;
                            isMuted = true;
                            sendYtCommand(f, i + 1, 'mute');
                        }
                        updateSoundBtn();
                        return;
                    }

                    if (v) {
                        if (v.muted) {
                            userMuted = false;
                            v.muted = false;
                            v.volume = 1;
                            if (v.paused) {
                                var p = v.play();
                                if (p && p.catch) p.catch(function () {});
                            }
                        } else {
                            userMuted = true;
                            v.muted = true;
                        }
                        isMuted = v.muted;
                        updateSoundBtn();
                    }
                });
            }

            slides.forEach(function (s, idx) {
                var v = s.querySelector('video');
                if (v) {
                    if (n > 1) {
                        v.addEventListener('ended', function () {
                            if (slides[i] === s) next();
                        });
                        var onVideoError = function () {
                            if (slides[i] === s) {
                                clearTimeout(timer);
                                timer = setTimeout(next, 5500);
                            }
                        };
                        v.addEventListener('error', onVideoError);
                        var srcEl = v.querySelector('source');
                        if (srcEl) srcEl.addEventListener('error', onVideoError);
                    }
                }

                var f = s.querySelector('[data-yt]');
                if (f) {
                    f.addEventListener('load', function () {
                        if (f.dataset.loaded === '1' && slides[i] === s && !ytConnected) {
                            startYtHandshake(f, idx + 1);
                        }
                    });
                }
            });

            // Status YouTube: sinkronisasi suara + pindah slide otomatis saat video selesai (state 0)
            window.addEventListener('message', function (e) {
                if (String(e.origin).indexOf('youtube') < 0) return;
                var f = slides[i] && slides[i].querySelector('[data-yt]');
                if (!f || e.source !== f.contentWindow) return;

                var d;
                try { d = typeof e.data === 'string' ? JSON.parse(e.data) : e.data; } catch (_) { return; }
                if (!d) return;

                if (!ytConnected) {
                    ytConnected = true;
                    stopYtPoll();
                }

                if (d.event === 'onReady') {
                    sendYtSubscribe(f, i + 1);
                    tryAutoUnmuteYt(f, i + 1);
                    return;
                }

                var state = null;
                if (d.event === 'onStateChange' && typeof d.info === 'number') {
                    state = d.info;
                } else if ((d.event === 'infoDelivery' || d.event === 'initialDelivery') && d.info) {
                    if (typeof d.info.muted === 'boolean') {
                        isMuted = d.info.muted;
                        if (!isMuted) tryingAutoUnmute = false;
                        updateSoundBtn();
                    }
                    if (typeof d.info.playerState === 'number') {
                        state = d.info.playerState;
                    }
                }

                if (state === 1 && !userMuted && !autoUnmuteTried) {
                    tryAutoUnmuteYt(f, i + 1);
                } else if (state === 2 && tryingAutoUnmute) {
                    // Browser memblokir unmute otomatis: lanjutkan putar senyap agar video tidak berhenti
                    tryingAutoUnmute = false;
                    isMuted = true;
                    sendYtCommand(f, i + 1, 'mute');
                    sendYtCommand(f, i + 1, 'playVideo');
                    updateSoundBtn();
                } else if (state === 0 && n > 1) {
                    next();
                    return;
                }

                if (d.event === 'onError' && n > 1) {
                    clearTimeout(timer);
                    timer = setTimeout(next, 5500);
                }
            });

            var prev = root.querySelector('[data-prev]');
            var nxt = root.querySelector('[data-next]');
            if (prev) prev.addEventListener('click', function () { show(i - 1); });
            if (nxt) nxt.addEventListener('click', function () { show(i + 1); });
            dots.forEach(function (d, j) { d.addEventListener('click', function () { show(j); }); });

            var x0 = null;
            root.addEventListener('touchstart', function (e) { x0 = e.touches[0].clientX; }, { passive: true });
            root.addEventListener('touchend', function (e) {
                if (x0 === null) return;
                var dx = e.changedTouches[0].clientX - x0;
                if (Math.abs(dx) > 50) show(dx < 0 ? i + 1 : i - 1);
                x0 = null;
            });

            show(0);
        });
    })();
</script>
@endif