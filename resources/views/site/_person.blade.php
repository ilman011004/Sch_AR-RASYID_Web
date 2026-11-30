{{-- Kartu pegawai: bingkai potret seragam dengan penyelarasan tinggi postur otomatis. Variabel: $name, $role, $photo, $subject (opsional), $featured (opsional) --}}
@php
    $photoUrl = ! empty($photo) ? asset('storage/'.$photo) : null;
    $initial = mb_strtoupper(mb_substr(trim((string) ($name ?: '?')), 0, 1));
@endphp
<article @class(['person', 'person--featured' => ! empty($featured)])>
    <div class="person-photo">
        @if ($photoUrl)
            <img src="{{ $photoUrl }}" alt="{{ $name ?: 'Foto pegawai' }}" loading="lazy" data-person-photo
                 onerror="this.style.display='none'; var av=this.nextElementSibling; if(av) av.style.display='grid';">
            <div class="person-avatar" style="display:none" aria-hidden="true"><span>{{ $initial }}</span></div>
        @else
            <div class="person-avatar" aria-hidden="true"><span>{{ $initial }}</span></div>
        @endif
    </div>
    <div class="person-body">
        <strong class="person-name">{{ $name ?: '—' }}</strong>
        @if (! empty($role))
            <span class="person-role">{{ $role }}</span>
        @endif
        @if (! empty($subject))
            <span class="person-subject">{{ $subject }}</span>
        @endif
    </div>
</article>

@once
<script>
    (function () {
        function colorDist(r1, g1, b1, r2, g2, b2) {
            var dr = r1 - r2, dg = g1 - g2, db = b1 - b2;
            return Math.sqrt(dr * dr + dg * dg + db * db);
        }

        function median(arr) {
            if (!arr.length) return 255;
            arr.sort(function (a, b) { return a - b; });
            return arr[Math.floor(arr.length / 2)];
        }

        function applyFallbackPosition(img, natW, natH) {
            var ratio = natW / Math.max(1, natH);
            if (ratio < 0.72) {
                // Foto vertikal tinggi (mis. 9:16 kamera HP): hindari ruang kosong/dinding berlebih di atas kepala
                img.style.objectPosition = '50% 44%';
            } else if (ratio <= 1.05) {
                img.style.objectPosition = '50% 14%';
            } else {
                img.style.objectPosition = '50% 20%';
            }

            // Jika browser mendukung FaceDetector, fokuskan tepat ke wajah agar tinggi kepala seragam
            if (typeof window.FaceDetector === 'function') {
                try {
                    var detector = new window.FaceDetector({ fastMode: true, maxDetectedFaces: 1 });
                    detector.detect(img).then(function (faces) {
                        if (!faces || !faces.length) return;
                        var box = faces[0].boundingBox;
                        var scale = Math.max(4 / natW, 5 / natH);
                        var scaledH = natH * scale;
                        var extraH = scaledH - 5;
                        if (extraH <= 0.01) return;
                        var estHeadTop = Math.max(0, box.y - box.height * 0.45) * scale;
                        var desiredCropTop = Math.max(0, estHeadTop - 5 * 0.11);
                        var pctY = Math.max(0, Math.min(100, (desiredCropTop / extraH) * 100));
                        var cx = ((box.x + box.width / 2) / natW) * 100;
                        var pctX = Math.max(20, Math.min(80, cx));
                        img.style.objectPosition = pctX.toFixed(1) + '% ' + pctY.toFixed(1) + '%';
                    }).catch(function () {});
                } catch (_) {}
            }
        }

        // Menyamakan tinggi kepala & proporsi postur pada foto pegawai berlatar studio/polos/transparan
        function alignPortrait(img) {
            if (!img || img.dataset.aligned === '1' || !img.naturalWidth || !img.naturalHeight) return;
            img.dataset.aligned = '1';

            var natW = img.naturalWidth;
            var natH = img.naturalHeight;

            try {
                var aw = 160;
                var ah = Math.max(1, Math.round(aw * natH / natW));
                var small = document.createElement('canvas');
                small.width = aw;
                small.height = ah;
                var sctx = small.getContext('2d', { willReadFrequently: true });
                if (!sctx) { applyFallbackPosition(img, natW, natH); return; }

                sctx.drawImage(img, 0, 0, aw, ah);
                var data = sctx.getImageData(0, 0, aw, ah).data;

                // Sampel piksel tepi atas & sisi kiri/kanan atas untuk mendeteksi latar studio polos/transparan
                var rs = [], gs = [], bs = [];
                var samples = [];
                var transparentCount = 0;

                function pushSample(x, y) {
                    var idx = (y * aw + x) * 4;
                    var a = data[idx + 3];
                    if (a < 25) {
                        transparentCount++;
                        samples.push([255, 255, 255, a]);
                        return;
                    }
                    var r = data[idx], g = data[idx + 1], b = data[idx + 2];
                    samples.push([r, g, b, a]);
                    rs.push(r); gs.push(g); bs.push(b);
                }

                var topRows = Math.min(3, ah);
                for (var y = 0; y < topRows; y++) {
                    for (var x = 0; x < aw; x++) pushSample(x, y);
                }
                var sideMax = Math.round(ah * 0.55);
                var sideCols = [0, 1, aw - 2, aw - 1];
                for (var sy = topRows; sy < sideMax; sy++) {
                    for (var ci = 0; ci < sideCols.length; ci++) {
                        var sx = sideCols[ci];
                        if (sx >= 0 && sx < aw) pushSample(sx, sy);
                    }
                }

                var totalSamples = Math.max(1, samples.length);
                var isTransparentBg = (transparentCount / totalSamples) >= 0.65;
                var bgR = isTransparentBg ? 255 : median(rs);
                var bgG = isTransparentBg ? 255 : median(gs);
                var bgB = isTransparentBg ? 255 : median(bs);

                var uniformCount = 0;
                for (var si = 0; si < samples.length; si++) {
                    var sp = samples[si];
                    if (isTransparentBg) {
                        if (sp[3] < 25) uniformCount++;
                    } else if (sp[3] >= 25 && colorDist(sp[0], sp[1], sp[2], bgR, bgG, bgB) <= 36) {
                        uniformCount++;
                    }
                }

                // Bukan foto latar studio/polos (mis. latar dinding mural/outdoor): gunakan pemosisian fokus wajah
                if ((uniformCount / totalSamples) < 0.72) {
                    applyFallbackPosition(img, natW, natH);
                    return;
                }

                // Deteksi batas siluet postur orang (atas kepala, bawah badan, lebar bahu, dan pusat kepala)
                var minRowFg = Math.max(3, Math.round(aw * 0.04));
                var rowCounts = new Array(ah);
                var rowMinX = new Array(ah);
                var rowMaxX = new Array(ah);

                for (var ry = 0; ry < ah; ry++) {
                    var cnt = 0, mn = aw, mx = -1;
                    for (var rx = 0; rx < aw; rx++) {
                        var p = (ry * aw + rx) * 4;
                        var pa = data[p + 3];
                        var isFg = isTransparentBg
                            ? (pa > 32)
                            : (pa > 32 && colorDist(data[p], data[p + 1], data[p + 2], bgR, bgG, bgB) > 28);
                        if (isFg) {
                            cnt++;
                            if (rx < mn) mn = rx;
                            if (rx > mx) mx = rx;
                        }
                    }
                    rowCounts[ry] = cnt;
                    rowMinX[ry] = mn;
                    rowMaxX[ry] = mx;
                }

                var topY = -1;
                for (var ty = 0; ty < ah - 1; ty++) {
                    if (rowCounts[ty] >= minRowFg && rowCounts[ty + 1] >= minRowFg) {
                        topY = ty;
                        break;
                    }
                }
                var bottomY = -1;
                for (var by = ah - 1; by >= 1; by--) {
                    if (rowCounts[by] >= minRowFg && rowCounts[by - 1] >= minRowFg) {
                        bottomY = by;
                        break;
                    }
                }

                if (topY < 0 || bottomY <= topY) {
                    applyFallbackPosition(img, natW, natH);
                    return;
                }

                var personSmallH = bottomY - topY + 1;
                var leftX = aw, rightX = 0;
                for (var fy = topY; fy <= bottomY; fy++) {
                    if (rowCounts[fy] >= minRowFg) {
                        if (rowMinX[fy] < leftX) leftX = rowMinX[fy];
                        if (rowMaxX[fy] > rightX) rightX = rowMaxX[fy];
                    }
                }
                var personSmallW = rightX - leftX + 1;

                // Pengaman bila siluet terlalu kecil/tidak wajar
                if (personSmallH < ah * 0.25 || personSmallW < aw * 0.12) {
                    applyFallbackPosition(img, natW, natH);
                    return;
                }

                // Hitung titik tengah horizontal fokus pada area kepala & bahu (35% atas postur)
                var sumX = 0, sumW = 0;
                var headEnd = Math.min(bottomY, topY + Math.round(personSmallH * 0.35));
                for (var hy = topY; hy <= headEnd; hy++) {
                    if (rowCounts[hy] >= minRowFg) {
                        var midX = (rowMinX[hy] + rowMaxX[hy]) / 2;
                        sumX += midX * rowCounts[hy];
                        sumW += rowCounts[hy];
                    }
                }
                var centerX = sumW > 0 ? (sumX / sumW) : ((leftX + rightX) / 2);

                // Render ulang ke kanvas potret 4:5 (520x650) dengan tinggi kepala sejajar di 6.5% dari atas
                var cw = 520, ch = 650;
                var out = document.createElement('canvas');
                out.width = cw;
                out.height = ch;
                var octx = out.getContext('2d');
                if (!octx) return;

                octx.fillStyle = isTransparentBg ? '#ffffff' : ('rgb(' + bgR + ',' + bgG + ',' + bgB + ')');
                octx.fillRect(0, 0, cw, ch);

                var personNatTop = topY * (natH / ah);
                var personNatBot = (bottomY + 1) * (natH / ah);
                var personNatH = Math.max(1, personNatBot - personNatTop);
                var personNatW = Math.max(1, personSmallW * (natW / aw));
                var personNatCX = centerX * (natW / aw);

                var touchesBottom = bottomY >= ah - 4;
                var targetTop = ch * 0.065;
                var targetBottom = touchesBottom ? ch : ch * 0.96;
                var scale = (targetBottom - targetTop) / personNatH;

                var maxW = cw * 1.12;
                var dy;
                if (personNatW * scale > maxW) {
                    scale = maxW / personNatW;
                    dy = touchesBottom ? (ch - personNatBot * scale) : (targetTop - personNatTop * scale);
                } else {
                    dy = targetTop - personNatTop * scale;
                }
                var dx = (cw / 2) - (personNatCX * scale);

                octx.imageSmoothingEnabled = true;
                octx.imageSmoothingQuality = 'high';
                octx.drawImage(img, dx, dy, natW * scale, natH * scale);

                if (out.toBlob) {
                    out.toBlob(function (blob) {
                        if (!blob) return;
                        var objUrl = URL.createObjectURL(blob);
                        img.style.objectPosition = 'center center';
                        img.src = objUrl;
                    }, 'image/jpeg', 0.92);
                } else {
                    img.style.objectPosition = 'center center';
                    img.src = out.toDataURL('image/jpeg', 0.92);
                }
            } catch (_) {
                applyFallbackPosition(img, natW, natH);
            }
        }

        function initPersonPhotos() {
            document.querySelectorAll('img[data-person-photo]').forEach(function (img) {
                if (img.dataset.alignedBound === '1') return;
                img.dataset.alignedBound = '1';
                if (img.complete && img.naturalWidth > 0) {
                    alignPortrait(img);
                } else {
                    img.addEventListener('load', function () { alignPortrait(img); }, { once: true });
                }
            });
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initPersonPhotos);
        } else {
            initPersonPhotos();
        }
    })();
</script>
@endonce


@once
<script>
    (function () {
        function colorDist(r1, g1, b1, r2, g2, b2) {
            var dr = r1 - r2, dg = g1 - g2, db = b1 - b2;
            return Math.sqrt(dr * dr + dg * dg + db * db);
        }

        function median(arr) {
            if (!arr.length) return 255;
            arr.sort(function (a, b) { return a - b; });
            return arr[Math.floor(arr.length / 2)];
        }

        function applyFallbackPosition(img, natW, natH) {
            var ratio = natW / Math.max(1, natH);
            if (ratio < 0.72) {
                // Foto vertikal tinggi (mis. 9:16 kamera HP): hindari ruang kosong/dinding berlebih di atas kepala
                img.style.objectPosition = '50% 44%';
            } else if (ratio <= 1.05) {
                img.style.objectPosition = '50% 14%';
            } else {
                img.style.objectPosition = '50% 20%';
            }

            // Jika browser mendukung FaceDetector, fokuskan tepat ke wajah agar tinggi kepala seragam
            if (typeof window.FaceDetector === 'function') {
                try {
                    var detector = new window.FaceDetector({ fastMode: true, maxDetectedFaces: 1 });
                    detector.detect(img).then(function (faces) {
                        if (!faces || !faces.length) return;
                        var box = faces[0].boundingBox;
                        var scale = Math.max(4 / natW, 5 / natH);
                        var scaledH = natH * scale;
                        var extraH = scaledH - 5;
                        if (extraH <= 0.01) return;
                        var estHeadTop = Math.max(0, box.y - box.height * 0.45) * scale;
                        var desiredCropTop = Math.max(0, estHeadTop - 5 * 0.11);
                        var pctY = Math.max(0, Math.min(100, (desiredCropTop / extraH) * 100));
                        var cx = ((box.x + box.width / 2) / natW) * 100;
                        var pctX = Math.max(20, Math.min(80, cx));
                        img.style.objectPosition = pctX.toFixed(1) + '% ' + pctY.toFixed(1) + '%';
                    }).catch(function () {});
                } catch (_) {}
            }
        }

        // Menyamakan tinggi kepala & proporsi postur pada foto pegawai berlatar studio/polos/transparan
        function alignPortrait(img) {
            if (!img || img.dataset.aligned === '1' || !img.naturalWidth || !img.naturalHeight) return;
            img.dataset.aligned = '1';

            var natW = img.naturalWidth;
            var natH = img.naturalHeight;

            try {
                var aw = 160;
                var ah = Math.max(1, Math.round(aw * natH / natW));
                var small = document.createElement('canvas');
                small.width = aw;
                small.height = ah;
                var sctx = small.getContext('2d', { willReadFrequently: true });
                if (!sctx) { applyFallbackPosition(img, natW, natH); return; }

                sctx.drawImage(img, 0, 0, aw, ah);
                var data = sctx.getImageData(0, 0, aw, ah).data;

                // Sampel piksel tepi atas & sisi kiri/kanan atas untuk mendeteksi latar studio polos/transparan
                var rs = [], gs = [], bs = [];
                var samples = [];
                var transparentCount = 0;

                function pushSample(x, y) {
                    var idx = (y * aw + x) * 4;
                    var a = data[idx + 3];
                    if (a < 25) {
                        transparentCount++;
                        samples.push([255, 255, 255, a]);
                        return;
                    }
                    var r = data[idx], g = data[idx + 1], b = data[idx + 2];
                    samples.push([r, g, b, a]);
                    rs.push(r); gs.push(g); bs.push(b);
                }

                var topRows = Math.min(3, ah);
                for (var y = 0; y < topRows; y++) {
                    for (var x = 0; x < aw; x++) pushSample(x, y);
                }
                var sideMax = Math.round(ah * 0.55);
                var sideCols = [0, 1, aw - 2, aw - 1];
                for (var sy = topRows; sy < sideMax; sy++) {
                    for (var ci = 0; ci < sideCols.length; ci++) {
                        var sx = sideCols[ci];
                        if (sx >= 0 && sx < aw) pushSample(sx, sy);
                    }
                }

                var totalSamples = Math.max(1, samples.length);
                var isTransparentBg = (transparentCount / totalSamples) >= 0.65;
                var bgR = isTransparentBg ? 255 : median(rs);
                var bgG = isTransparentBg ? 255 : median(gs);
                var bgB = isTransparentBg ? 255 : median(bs);

                var uniformCount = 0;
                for (var si = 0; si < samples.length; si++) {
                    var sp = samples[si];
                    if (isTransparentBg) {
                        if (sp[3] < 25) uniformCount++;
                    } else if (sp[3] >= 25 && colorDist(sp[0], sp[1], sp[2], bgR, bgG, bgB) <= 36) {
                        uniformCount++;
                    }
                }

                // Bukan foto latar studio/polos (mis. latar dinding mural/outdoor): gunakan pemosisian fokus wajah
                if ((uniformCount / totalSamples) < 0.72) {
                    applyFallbackPosition(img, natW, natH);
                    return;
                }

                // Deteksi batas siluet postur orang (atas kepala, bawah badan, lebar bahu, dan pusat kepala)
                var minRowFg = Math.max(3, Math.round(aw * 0.04));
                var rowCounts = new Array(ah);
                var rowMinX = new Array(ah);
                var rowMaxX = new Array(ah);

                for (var ry = 0; ry < ah; ry++) {
                    var cnt = 0, mn = aw, mx = -1;
                    for (var rx = 0; rx < aw; rx++) {
                        var p = (ry * aw + rx) * 4;
                        var pa = data[p + 3];
                        var isFg = isTransparentBg
                            ? (pa > 32)
                            : (pa > 32 && colorDist(data[p], data[p + 1], data[p + 2], bgR, bgG, bgB) > 28);
                        if (isFg) {
                            cnt++;
                            if (rx < mn) mn = rx;
                            if (rx > mx) mx = rx;
                        }
                    }
                    rowCounts[ry] = cnt;
                    rowMinX[ry] = mn;
                    rowMaxX[ry] = mx;
                }

                var topY = -1;
                for (var ty = 0; ty < ah - 1; ty++) {
                    if (rowCounts[ty] >= minRowFg && rowCounts[ty + 1] >= minRowFg) {
                        topY = ty;
                        break;
                    }
                }
                var bottomY = -1;
                for (var by = ah - 1; by >= 1; by--) {
                    if (rowCounts[by] >= minRowFg && rowCounts[by - 1] >= minRowFg) {
                        bottomY = by;
                        break;
                    }
                }

                if (topY < 0 || bottomY <= topY) {
                    applyFallbackPosition(img, natW, natH);
                    return;
                }

                var personSmallH = bottomY - topY + 1;
                var leftX = aw, rightX = 0;
                for (var fy = topY; fy <= bottomY; fy++) {
                    if (rowCounts[fy] >= minRowFg) {
                        if (rowMinX[fy] < leftX) leftX = rowMinX[fy];
                        if (rowMaxX[fy] > rightX) rightX = rowMaxX[fy];
                    }
                }
                var personSmallW = rightX - leftX + 1;

                // Pengaman bila siluet terlalu kecil/tidak wajar
                if (personSmallH < ah * 0.25 || personSmallW < aw * 0.12) {
                    applyFallbackPosition(img, natW, natH);
                    return;
                }

                // Hitung titik tengah horizontal fokus pada area kepala & bahu (35% atas postur)
                var sumX = 0, sumW = 0;
                var headEnd = Math.min(bottomY, topY + Math.round(personSmallH * 0.35));
                for (var hy = topY; hy <= headEnd; hy++) {
                    if (rowCounts[hy] >= minRowFg) {
                        var midX = (rowMinX[hy] + rowMaxX[hy]) / 2;
                        sumX += midX * rowCounts[hy];
                        sumW += rowCounts[hy];
                    }
                }
                var centerX = sumW > 0 ? (sumX / sumW) : ((leftX + rightX) / 2);

                // Render ulang ke kanvas potret 4:5 (520x650) dengan tinggi kepala sejajar di 6.5% dari atas
                var cw = 520, ch = 650;
                var out = document.createElement('canvas');
                out.width = cw;
                out.height = ch;
                var octx = out.getContext('2d');
                if (!octx) return;

                octx.fillStyle = isTransparentBg ? '#ffffff' : ('rgb(' + bgR + ',' + bgG + ',' + bgB + ')');
                octx.fillRect(0, 0, cw, ch);

                var personNatTop = topY * (natH / ah);
                var personNatBot = (bottomY + 1) * (natH / ah);
                var personNatH = Math.max(1, personNatBot - personNatTop);
                var personNatW = Math.max(1, personSmallW * (natW / aw));
                var personNatCX = centerX * (natW / aw);

                var touchesBottom = bottomY >= ah - 4;
                var targetTop = ch * 0.065;
                var targetBottom = touchesBottom ? ch : ch * 0.96;
                var scale = (targetBottom - targetTop) / personNatH;

                var maxW = cw * 1.12;
                var dy;
                if (personNatW * scale > maxW) {
                    scale = maxW / personNatW;
                    dy = touchesBottom ? (ch - personNatBot * scale) : (targetTop - personNatTop * scale);
                } else {
                    dy = targetTop - personNatTop * scale;
                }
                var dx = (cw / 2) - (personNatCX * scale);

                octx.imageSmoothingEnabled = true;
                octx.imageSmoothingQuality = 'high';
                octx.drawImage(img, dx, dy, natW * scale, natH * scale);

                if (out.toBlob) {
                    out.toBlob(function (blob) {
                        if (!blob) return;
                        var objUrl = URL.createObjectURL(blob);
                        img.style.objectPosition = 'center center';
                        img.src = objUrl;
                    }, 'image/jpeg', 0.92);
                } else {
                    img.style.objectPosition = 'center center';
                    img.src = out.toDataURL('image/jpeg', 0.92);
                }
            } catch (_) {
                applyFallbackPosition(img, natW, natH);
            }
        }

        function initPersonPhotos() {
            document.querySelectorAll('img[data-person-photo]').forEach(function (img) {
                if (img.dataset.alignedBound === '1') return;
                img.dataset.alignedBound = '1';
                if (img.complete && img.naturalWidth > 0) {
                    alignPortrait(img);
                } else {
                    img.addEventListener('load', function () { alignPortrait(img); }, { once: true });
                }
            });
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initPersonPhotos);
        } else {
            initPersonPhotos();
        }
    })();
</script>
@endonce