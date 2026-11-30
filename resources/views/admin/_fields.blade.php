{{-- Dipakai bersama oleh form modul CRUD dan halaman Pengaturan Sekolah.
     Variabel: $fields (array definisi), $model (model atau null) --}}
@foreach ($fields as $f)
    @php
        $n = $f['name'];
        $current = $model ? $model->{$n} : ($f['default'] ?? null);
        $val = old($n, $current);
        if ($val instanceof \DateTimeInterface) {
            $val = $val->format($f['type'] === 'datetime' ? 'Y-m-d\TH:i' : 'Y-m-d');
        }
        $inputType = ['date' => 'date', 'datetime' => 'datetime-local', 'number' => 'number', 'color' => 'color', 'url' => 'url'][$f['type']] ?? 'text';
        $hasFile = $model && $model->{$n};
        $showIf = $f['show_if'] ?? null;
        $showIfName = $showIf ? array_key_first($showIf) : null;
        $showIfValue = $showIf ? $showIf[$showIfName] : null;
    @endphp

    <div class="field"
         @if ($showIf) data-show-if-name="{{ $showIfName }}" data-show-if-value="{{ $showIfValue }}" @endif>
        <label for="f_{{ $n }}">{{ $f['label'] }}</label>

        @if ($f['type'] === 'textarea')
            <textarea id="f_{{ $n }}" name="{{ $n }}" rows="{{ $f['rows'] ?? 4 }}">{{ $val }}</textarea>

        @elseif ($f['type'] === 'select')
            <select id="f_{{ $n }}" name="{{ $n }}">
                @foreach ($f['options'] as $key => $label)
                    <option value="{{ $key }}" @selected((string) $val === (string) $key)>{{ $label }}</option>
                @endforeach
            </select>

        @elseif ($f['type'] === 'image')
            <div class="upload" data-upload>
                <img class="thumb" data-preview @if ($hasFile) src="{{ asset('storage/'.$model->{$n}) }}" @else hidden @endif alt="">
                <div class="upload-row">
                    <input class="upload-input" id="f_{{ $n }}" type="file" name="{{ $n }}"
                           accept="image/jpeg,image/png,image/webp,image/gif,image/avif,.jpg,.jpeg,.png,.webp,.jfif"
                           data-max-dim="{{ in_array($n, ['structure_image', 'ppdb_poster'], true) ? 2000 : 1600 }}">
                    <label class="upload-btn" for="f_{{ $n }}">
                        <span aria-hidden="true">⬆</span>
                        {{ $hasFile ? 'Ganti '.($f['label']) : ($f['button'] ?? 'Pilih Foto') }}
                    </label>
                    <span class="upload-name" data-name>{{ $hasFile ? 'Sudah ada. Pilih lagi hanya jika ingin mengganti.' : 'Belum ada file dipilih' }}</span>
                </div>
            </div>
            <small>Format JPG, PNG, atau WebP, maksimal 5 MB (foto besar dioptimalkan otomatis agar aman diunggah).</small>

        @elseif ($f['type'] === 'video')
            <div class="upload" data-upload>
                @if ($hasFile)
                    <video class="thumb" src="{{ asset('storage/'.$model->{$n}) }}" muted controls preload="metadata" style="max-height:140px"></video>
                @endif
                <div class="upload-row">
                    <input class="upload-input" id="f_{{ $n }}" type="file" name="{{ $n }}" accept="video/mp4,video/webm">
                    <label class="upload-btn" for="f_{{ $n }}">
                        <span aria-hidden="true">⬆</span>
                        {{ $hasFile ? 'Ganti Video' : ($f['button'] ?? 'Pilih Video') }}
                    </label>
                    <span class="upload-name" data-name>{{ $hasFile ? 'Sudah ada. Pilih lagi hanya jika ingin mengganti.' : 'Belum ada file dipilih' }}</span>
                </div>
            </div>
            <small>Format MP4 atau WebM, maksimal {{ round(($f['max_kb'] ?? 51200) / 1024) }} MB.</small>

        @elseif ($f['type'] === 'checkbox')
            <input type="hidden" name="{{ $n }}" value="0">
            <label class="check"><input id="f_{{ $n }}" type="checkbox" name="{{ $n }}" value="1" @checked($val)> {{ $f['help'] ?? 'Aktif' }}</label>

        @else
            <input id="f_{{ $n }}" type="{{ $inputType }}" name="{{ $n }}" value="{{ $val }}"
                   @if ($f['type'] === 'number') min="0" @endif>
        @endif

        @if (! empty($f['help']) && $f['type'] !== 'checkbox')
            <small>{{ $f['help'] }}</small>
        @endif
    </div>
@endforeach

@once
<script>
    (function () {
        var uploadSeq = 0;

        // Bersihkan nama file agar hanya huruf kecil, angka, dan tanda hubung (aman dari ModSecurity/WAF 403)
        function safeFileName(original, fallbackExt) {
            var dot = original.lastIndexOf('.');
            var base = dot > 0 ? original.slice(0, dot) : original;
            var ext = dot > 0 ? original.slice(dot + 1).toLowerCase().replace(/[^a-z0-9]/g, '') : '';
            if (!ext) ext = fallbackExt || 'jpg';
            base = base.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '').slice(0, 48) || 'file';
            return base + '.' + ext;
        }

        function formatSize(bytes) {
            if (bytes >= 1048576) return (bytes / 1048576).toFixed(1) + ' MB';
            return Math.max(1, Math.round(bytes / 1024)) + ' KB';
        }

        function replaceInputFile(input, file) {
            if (typeof DataTransfer === 'undefined') return false;
            try {
                var dt = new DataTransfer();
                dt.items.add(file);
                input.files = dt.files;
                return Boolean(input.files && input.files[0] && input.files[0].name === file.name && input.files[0].size === file.size);
            } catch (_) {
                return false;
            }
        }

        function isImageFile(file) {
            if (file.type && file.type.indexOf('image/') === 0) return true;
            return /\.(jpe?g|png|webp|jfif|gif|bmp|avif)$/i.test(file.name || '');
        }

        function hasTransparency(img) {
            try {
                var sw = Math.min(64, img.naturalWidth || img.width || 1);
                var sh = Math.min(64, img.naturalHeight || img.height || 1);
                var c = document.createElement('canvas');
                c.width = sw;
                c.height = sh;
                var ctx = c.getContext('2d');
                if (!ctx) return false;
                ctx.drawImage(img, 0, 0, sw, sh);
                var data = ctx.getImageData(0, 0, sw, sh).data;
                for (var i = 3; i < data.length; i += 4) {
                    if (data[i] < 250) return true;
                }
            } catch (_) {}
            return false;
        }

        function canvasToBlob(canvas, mime, quality) {
            return new Promise(function (resolve) {
                if (canvas.toBlob) {
                    canvas.toBlob(function (b) { resolve(b); }, mime, quality);
                    return;
                }
                try {
                    var dataUrl = canvas.toDataURL(mime, quality);
                    var bin = atob(dataUrl.split(',')[1]);
                    var arr = new Uint8Array(bin.length);
                    for (var i = 0; i < bin.length; i++) arr[i] = bin.charCodeAt(i);
                    resolve(new Blob([arr], { type: mime }));
                } catch (_) {
                    resolve(null);
                }
            });
        }

        // Cek urutan byte 0x3C 0x3F (tag pembuka PHP) yang kadang memicu false-positive di ModSecurity hosting
        function blobHasPhpOpenTag(blob) {
            if (!blob || !blob.arrayBuffer) return Promise.resolve(false);
            return blob.arrayBuffer().then(function (buf) {
                var bytes = new Uint8Array(buf);
                for (var i = 0; i < bytes.length - 1; i++) {
                    if (bytes[i] === 0x3C && bytes[i + 1] === 0x3F) return true;
                }
                return false;
            }).catch(function () { return false; });
        }

        // Re-encode gambar lewat <canvas> untuk menghapus metadata EXIF/XMP/Adobe & mengecilkan ukuran agar tidak diblokir WAF Hostinger (403)
        function sanitizeImageFile(file, maxDim) {
            return new Promise(function (resolve) {
                var fallbackExt = file.type === 'image/png' ? 'png' : (file.type === 'image/webp' ? 'webp' : 'jpg');
                var fallback = function () {
                    var cleaned = 'foto-' + (++uploadSeq) + '.' + fallbackExt;
                    if (typeof File !== 'undefined') {
                        try {
                            return resolve(new File([file], cleaned, { type: file.type || 'image/jpeg', lastModified: Date.now() }));
                        } catch (_) {}
                    }
                    resolve(file);
                };

                var url = URL.createObjectURL(file);
                var img = new Image();
                img.onload = function () {
                    URL.revokeObjectURL(url);

                    var origW = img.naturalWidth || img.width;
                    var origH = img.naturalHeight || img.height;
                    if (!origW || !origH) return fallback();

                    var keepAlpha = (file.type === 'image/png' || file.type === 'image/webp' || /\.(png|webp)$/i.test(file.name || ''))
                        && hasTransparency(img);
                    var mime = keepAlpha ? 'image/png' : 'image/jpeg';
                    var ext = keepAlpha ? 'png' : 'jpg';
                    var limitBytes = 1500 * 1024; // < 1.5 MB agar cepat & selalu aman di WAF + server

                    var scale = Math.min(1, maxDim / Math.max(origW, origH));
                    var w = Math.max(1, Math.round(origW * scale));
                    var h = Math.max(1, Math.round(origH * scale));

                    function render(tw, th) {
                        var canvas = document.createElement('canvas');
                        canvas.width = tw;
                        canvas.height = th;
                        var ctx = canvas.getContext('2d');
                        if (!ctx) return null;
                        if (!keepAlpha) {
                            ctx.fillStyle = '#ffffff';
                            ctx.fillRect(0, 0, tw, th);
                        }
                        ctx.imageSmoothingEnabled = true;
                        ctx.imageSmoothingQuality = 'high';
                        ctx.drawImage(img, 0, 0, tw, th);
                        return canvas;
                    }

                    (async function () {
                        try {
                            var blob = null;
                            var curW = w, curH = h;
                            var qualities = keepAlpha ? [undefined] : [0.86, 0.80, 0.72, 0.64];

                            for (var pass = 0; pass < 3; pass++) {
                                var canvas = render(curW, curH);
                                if (!canvas) return fallback();

                                for (var qi = 0; qi < qualities.length; qi++) {
                                    var q = qualities[qi];
                                    blob = await canvasToBlob(canvas, mime, q);
                                    if (!blob) continue;

                                    // Jika kebetulan bitstream JPEG mengandung byte 0x3C 0x3F, geser kualitas sedikit agar bitstream berubah
                                    if (!keepAlpha && await blobHasPhpOpenTag(blob)) {
                                        for (var tweak = 1; tweak <= 3; tweak++) {
                                            var alt = await canvasToBlob(canvas, mime, Math.max(0.5, q - tweak * 0.01));
                                            if (alt && !(await blobHasPhpOpenTag(alt))) {
                                                blob = alt;
                                                break;
                                            }
                                        }
                                    }

                                    if (blob.size <= limitBytes) break;
                                }

                                if (blob && blob.size <= limitBytes) break;
                                curW = Math.max(320, Math.round(curW * 0.78));
                                curH = Math.max(320, Math.round(curH * 0.78));
                            }

                            if (!blob) return fallback();

                            var cleanName = 'foto-' + (++uploadSeq) + '.' + ext;
                            if (typeof File !== 'undefined') {
                                resolve(new File([blob], cleanName, { type: mime, lastModified: Date.now() }));
                            } else {
                                blob.name = cleanName;
                                resolve(blob);
                            }
                        } catch (_) {
                            fallback();
                        }
                    })();
                };
                img.onerror = function () {
                    URL.revokeObjectURL(url);
                    fallback();
                };
                img.src = url;
            });
        }

        function setFormBusy(form, delta) {
            if (!form) return;
            form._pendingUploads = Math.max(0, (form._pendingUploads || 0) + delta);
            var btns = form.querySelectorAll('button[type="submit"], input[type="submit"]');
            btns.forEach(function (b) { b.disabled = form._pendingUploads > 0; });
            if (form._pendingUploads === 0 && form._submitAfterReady) {
                form._submitAfterReady = false;
                if (form.requestSubmit) form.requestSubmit();
                else form.submit();
            }
        }

        // Tangani pemilihan file: bersihkan metadata & nama file foto, tampilkan pratinjau
        document.addEventListener('change', function (e) {
            var input = e.target;
            if (!input.matches || !input.matches('.upload-input')) return;
            var box = input.closest('[data-upload]');
            var form = input.form;
            var file = input.files && input.files[0];
            var nameEl = box ? box.querySelector('[data-name]') : null;
            var preview = box ? box.querySelector('[data-preview]') : null;

            input._cleanFile = null;
            input._cleanReplaced = true;

            if (!file) {
                if (nameEl) nameEl.textContent = 'Belum ada file dipilih';
                return;
            }

            if (preview && isImageFile(file)) {
                if (preview._objUrl) URL.revokeObjectURL(preview._objUrl);
                preview._objUrl = URL.createObjectURL(file);
                preview.src = preview._objUrl;
                preview.hidden = false;
            }

            if (isImageFile(file)) {
                var jobId = (input._uploadJobId || 0) + 1;
                input._uploadJobId = jobId;
                var maxDim = parseInt(input.getAttribute('data-max-dim') || '1600', 10) || 1600;

                if (nameEl) nameEl.textContent = 'Menyiapkan foto...';
                setFormBusy(form, 1);

                sanitizeImageFile(file, maxDim).then(function (cleanFile) {
                    if (input._uploadJobId === jobId) {
                        var replaced = replaceInputFile(input, cleanFile);
                        input._cleanFile = cleanFile;
                        input._cleanReplaced = replaced;

                        if (nameEl) {
                            nameEl.textContent = cleanFile.name + ' (' + formatSize(cleanFile.size) + ')';
                        }
                        if (preview) {
                            if (preview._objUrl) URL.revokeObjectURL(preview._objUrl);
                            preview._objUrl = URL.createObjectURL(cleanFile);
                            preview.src = preview._objUrl;
                            preview.hidden = false;
                        }
                    }

                    setFormBusy(form, -1);
                });
                return;
            }

            // Non-gambar (mis. video): cukup bersihkan nama file agar aman dari WAF
            var cleaned = safeFileName(file.name, 'mp4');
            if (cleaned !== file.name && typeof File !== 'undefined') {
                try {
                    var renamed = new File([file], cleaned, { type: file.type, lastModified: file.lastModified });
                    input._cleanReplaced = replaceInputFile(input, renamed);
                    input._cleanFile = renamed;
                    file = renamed;
                } catch (_) {}
            }
            if (nameEl) nameEl.textContent = file.name + ' (' + formatSize(file.size) + ')';
        });

        // Pastikan pengiriman form menunggu optimasi foto selesai & tetap memakai file bersih walau DataTransfer tidak didukung browser
        document.addEventListener('submit', function (e) {
            var form = e.target;
            if (!form || !form.querySelector || !form.querySelector('.upload-input')) return;

            if (form._pendingUploads > 0) {
                e.preventDefault();
                form._submitAfterReady = true;
                return;
            }

            var needsFetchFallback = false;
            var inputs = form.querySelectorAll('.upload-input');
            inputs.forEach(function (inp) {
                if (inp._cleanFile && !inp._cleanReplaced) needsFetchFallback = true;
            });

            if (!needsFetchFallback || typeof fetch === 'undefined' || typeof FormData === 'undefined') return;

            e.preventDefault();
            var fd = new FormData(form);
            inputs.forEach(function (inp) {
                if (inp._cleanFile && inp.name) {
                    fd.set(inp.name, inp._cleanFile, inp._cleanFile.name || 'foto.jpg');
                }
            });

            setFormBusy(form, 1);
            fetch(form.action, {
                method: 'POST',
                body: fd,
                credentials: 'same-origin',
                redirect: 'follow'
            }).then(function (res) {
                return res.text().then(function (html) {
                    if (res.url && history && history.replaceState) {
                        history.replaceState(null, '', res.url);
                    }
                    document.open();
                    document.write(html);
                    document.close();
                });
            }).catch(function () {
                setFormBusy(form, -1);
                form.submit();
            });
        });

        // Tampilkan kolom hanya bila field lain bernilai tertentu (mis. Video hanya untuk jenis Video)
        function applyShowIf() {
            document.querySelectorAll('[data-show-if-name]').forEach(function (box) {
                var ctrl = document.querySelector('[name="' + box.dataset.showIfName + '"]');
                if (!ctrl) return;
                box.hidden = String(ctrl.value) !== box.dataset.showIfValue;
            });
        }
        document.addEventListener('change', function (e) {
            if (e.target.name) applyShowIf();
        });
        document.addEventListener('DOMContentLoaded', applyShowIf);
        applyShowIf();
    })();
</script>
@endonce