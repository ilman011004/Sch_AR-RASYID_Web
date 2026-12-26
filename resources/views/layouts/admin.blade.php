@php
    $me = auth()->user();
    $currentSchool = \App\Support\AdminContext::school();
    $isSuper = $me->isSuperAdmin();
    $canManage = in_array($me->role, ['super_admin', 'admin'], true);
@endphp
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Panel Admin') — Admin</title>
    @vite('resources/css/admin.css')
</head>
<body class="admin">

<aside class="sidebar">
    <div class="side-brand">Panel Admin</div>

    @if ($isSuper)
        <form method="post" action="{{ route('admin.switch-school') }}" class="school-switch">
            @csrf
            <label>Sekolah yang dikelola
                <select name="school_id" onchange="this.form.submit()">
                    @foreach (\App\Models\School::orderBy('sort')->orderBy('id')->get() as $s)
                        <option value="{{ $s->id }}" @selected($s->id === $currentSchool->id)>
                            {{ $s->name }}{{ $s->is_active || $s->isFoundation() ? '' : ' (nonaktif)' }}
                        </option>
                    @endforeach
                </select>
            </label>
        </form>
    @else
        <div class="school-switch"><small>Sekolah</small><strong>{{ $currentSchool->name }}</strong></div>
    @endif

    <nav>
        <a href="{{ route('admin.dashboard') }}" @class(['active' => request()->routeIs('admin.dashboard')])>Ringkasan</a>

        @foreach (config('admin.resources') as $key => $r)
            @if (in_array($me->role, $r['roles'], true) && (($r['only'] ?? null) !== 'foundation' || $currentSchool->isFoundation()))
                <a href="{{ route('admin.resource.index', $key) }}"
                   @class(['active' => request()->route('resource') === $key])>{{ $r['label'] }}</a>
            @endif
            @if ($key === 'guru' && $canManage && ! $currentSchool->isFoundation())
                <a href="{{ route('admin.rules.index') }}" @class(['active' => request()->routeIs('admin.rules.*')])>Tata Tertib</a>
            @endif
            @if ($key === 'program' && $canManage && ! $currentSchool->isFoundation())
                <a href="{{ route('admin.surahs.index') }}" @class(['active' => request()->routeIs('admin.surahs.*')])>Hafalan Surah</a>
            @endif
        @endforeach

        @if ($canManage && ! $isSuper)
            <a href="{{ route('admin.ppdb.index') }}" @class(['active' => request()->routeIs('admin.ppdb.index') || (! $isSuper && request()->routeIs('admin.ppdb.show'))])>Pendaftar PPDB</a>
            @unless ($currentSchool->isFoundation())
                <a href="{{ route('admin.ppdb.form-builder') }}" @class(['active' => request()->routeIs('admin.ppdb.form-builder*')])>Pengaturan Formulir PPDB</a>
            @endunless
        @endif

        @if ($isSuper)
            <a href="{{ route('admin.ppdb.all') }}" @class(['active' => request()->routeIs('admin.ppdb.all*') || ($isSuper && request()->routeIs('admin.ppdb.show'))])>Semua Pendaftar (Yayasan)</a>
            @unless ($currentSchool->isFoundation())
                <a href="{{ route('admin.ppdb.form-builder') }}" @class(['active' => request()->routeIs('admin.ppdb.form-builder*')])>Pengaturan Formulir PPDB</a>
            @endunless
        @endif

        @if ($canManage && ! $currentSchool->isFoundation())
            <a href="{{ route('admin.students.index') }}" @class(['active' => request()->routeIs('admin.students.*')])>Data Siswa</a>
            <a href="{{ route('admin.parents.index') }}" @class(['active' => request()->routeIs('admin.parents.*')])>Data Orang Tua</a>
        @endif

        @if ($canManage)
            <a href="{{ route('admin.messages.index') }}" @class(['active' => request()->routeIs('admin.messages.*')])>Pesan Masuk</a>
            <a href="{{ route('admin.settings') }}" @class(['active' => request()->routeIs('admin.settings*')])>Pengaturan Sekolah</a>
            <a href="{{ route('admin.users.index') }}" @class(['active' => request()->routeIs('admin.users.*')])>Akun Pengguna</a>
        @endif

        @if ($isSuper)
            <a href="{{ route('admin.schools.index') }}" @class(['active' => request()->routeIs('admin.schools.*')])>Daftar Sekolah</a>
        @endif
    </nav>

    <div class="side-foot">
        @if ($currentSchool->isFoundation())
            <a href="{{ route('portal') }}" target="_blank" rel="noopener">Lihat situs yayasan ↗</a>
        @elseif ($currentSchool->is_active)
            <a href="{{ route('home', $currentSchool) }}" target="_blank" rel="noopener">Lihat situs ↗</a>
        @endif
        <div class="who">{{ $me->name }}<br><small>{{ $me->roleLabel() }}</small></div>
        <form method="post" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit" class="link-btn">Keluar</button>
        </form>
    </div>
</aside>

<main class="content">
    @if (session('status'))
        <div class="flash ok">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="flash bad">
            <strong>Periksa kembali isian Anda:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    function buildFilterUrl(form) {
        var data = new FormData(form);
        var params = new URLSearchParams();

        data.forEach(function (val, key) {
            if (typeof val === 'string' && val.trim() !== '') {
                params.append(key, val.trim());
            }
        });

        var qs = params.toString();
        var base = form.getAttribute('action') || window.location.pathname;
        var raw = qs ? base + '?' + qs : base;

        try {
            return new URL(raw, window.location.href).href;
        } catch (e) {
            return raw;
        }
    }

    function findPagerAfter(el) {
        var sib = el ? el.nextElementSibling : null;
        while (sib) {
            if (sib.matches('nav.pager') || sib.querySelector('nav.pager')) {
                return sib;
            }
            if (sib.matches('script, style')) {
                sib = sib.nextElementSibling;
                continue;
            }
            break;
        }
        return null;
    }

    function syncResetButton(container, newContainer) {
        if (!container || !newContainer) return;
        var oldReset = container.querySelector('.btn-filter-reset');
        var newReset = newContainer.querySelector('.btn-filter-reset');

        if (newReset && !oldReset) {
            container.appendChild(newReset.cloneNode(true));
        } else if (!newReset && oldReset) {
            oldReset.remove();
        } else if (newReset && oldReset) {
            oldReset.setAttribute('href', newReset.getAttribute('href') || '');
        }
    }

    function syncExportLinks(doc) {
        var currentLinks = document.querySelectorAll('.admin-page-header a[href*="export"], .admin-page-header a.btn-add');
        var fetchedLinks = doc.querySelectorAll('.admin-page-header a[href*="export"], .admin-page-header a.btn-add');
        currentLinks.forEach(function (link, idx) {
            if (fetchedLinks[idx]) {
                link.setAttribute('href', fetchedLinks[idx].getAttribute('href') || '');
            }
        });
    }

    document.querySelectorAll('form[data-table-filter]').forEach(function (form) {
        var debounceTimer = null;
        var activeController = null;
        var requestSeq = 0;
        var lastUrl = window.location.href;
        var isComposing = false;

        var tableCard = form.nextElementSibling && form.nextElementSibling.classList.contains('table-wrapper-card')
            ? form.nextElementSibling
            : null;
        var summaryCard = form.previousElementSibling && form.previousElementSibling.classList.contains('table-wrapper-card')
            ? form.previousElementSibling
            : null;

        function setLoading(loading) {
            if (tableCard) {
                tableCard.classList.toggle('is-filtering', loading);
            } else {
                var list = document.querySelector('.ms-list');
                if (list) list.classList.toggle('is-filtering', loading);
            }
        }

        function swapTableCard(doc, url) {
            var newForm = form.id ? doc.getElementById(form.id) : doc.querySelector('form[data-table-filter]');
            var newCard = newForm && newForm.nextElementSibling && newForm.nextElementSibling.classList.contains('table-wrapper-card')
                ? newForm.nextElementSibling
                : null;

            if (!newCard) {
                window.location.assign(url);
                return;
            }

            // 1. Ganti isi tabel tanpa menyentuh baris input filter (fokus ketikan tetap terjaga)
            var oldTbody = tableCard.querySelector('tbody');
            var newTbody = newCard.querySelector('tbody');
            if (oldTbody && newTbody) {
                oldTbody.innerHTML = newTbody.innerHTML;
            }

            // 2. Perbarui tautan sortir di baris judul tabel agar ikut membawa filter terbaru
            var oldSortRow = tableCard.querySelector('thead tr:first-child');
            var newSortRow = newCard.querySelector('thead tr:first-child');
            if (oldSortRow && newSortRow) {
                oldSortRow.innerHTML = newSortRow.innerHTML;
            }

            // 3. Perbarui statistik, lencana jumlah total, dan tombol Reset
            var oldStat = tableCard.querySelector('.table-card-stat');
            var newStat = newCard.querySelector('.table-card-stat');
            if (oldStat && newStat) {
                oldStat.innerHTML = newStat.innerHTML;
            }

            var oldBadge = document.querySelector('.admin-page-header .badge-total');
            var newBadge = doc.querySelector('.admin-page-header .badge-total');
            if (oldBadge && newBadge) {
                oldBadge.textContent = newBadge.textContent;
            }

            syncResetButton(
                tableCard.querySelector('.table-topbar-left'),
                newCard.querySelector('.table-topbar-left')
            );
            syncExportLinks(doc);

            // 4. Perbarui chip "Filter aktif"
            var oldActiveBar = tableCard.querySelector('.active-filter-bar');
            var newActiveBar = newCard.querySelector('.active-filter-bar');
            var topbar = tableCard.querySelector('.table-card-topbar');
            if (newActiveBar && oldActiveBar) {
                oldActiveBar.innerHTML = newActiveBar.innerHTML;
            } else if (newActiveBar && !oldActiveBar && topbar) {
                topbar.insertAdjacentElement('afterend', newActiveBar.cloneNode(true));
            } else if (!newActiveBar && oldActiveBar) {
                oldActiveBar.remove();
            }

            // 5. Perbarui tabel ringkasan di atas form jika ada (halaman Semua Pendaftar PPDB)
            if (summaryCard && newForm.previousElementSibling && newForm.previousElementSibling.classList.contains('table-wrapper-card')) {
                var oldSumBody = summaryCard.querySelector('tbody');
                var newSumBody = newForm.previousElementSibling.querySelector('tbody');
                if (oldSumBody && newSumBody) {
                    oldSumBody.innerHTML = newSumBody.innerHTML;
                }
            }

            // 6. Perbarui paginasi di bawah kartu tabel
            var oldPager = findPagerAfter(tableCard);
            var newPager = findPagerAfter(newCard);
            if (oldPager && newPager) {
                oldPager.innerHTML = newPager.innerHTML;
            } else if (!oldPager && newPager) {
                tableCard.insertAdjacentElement('afterend', newPager.cloneNode(true));
            } else if (oldPager && !newPager) {
                oldPager.remove();
            }
        }

        function swapMessagesList(doc, url) {
            var newForm = doc.querySelector('form[data-table-filter]');
            if (!newForm) {
                window.location.assign(url);
                return;
            }

            var oldCount = document.querySelector('.ms-head p');
            var newCount = doc.querySelector('.ms-head p');
            if (oldCount && newCount) {
                oldCount.innerHTML = newCount.innerHTML;
            }

            syncResetButton(form, newForm);

            // Hapus elemen daftar pesan & paginasi lama setelah form (kecuali pesan flash .ms-alert)
            var sib = form.nextElementSibling;
            while (sib) {
                var next = sib.nextElementSibling;
                if (!sib.classList.contains('ms-alert')) {
                    sib.remove();
                }
                sib = next;
            }

            var parent = form.parentNode;
            var newSib = newForm.nextElementSibling;
            while (newSib) {
                if (!newSib.classList.contains('ms-alert')) {
                    parent.appendChild(newSib.cloneNode(true));
                }
                newSib = newSib.nextElementSibling;
            }
        }

        function applyLiveFilter(force) {
            var url = buildFilterUrl(form);
            if (!force && url === lastUrl) return;

            if (activeController) {
                activeController.abort();
            }

            if (typeof window.fetch !== 'function' || typeof window.AbortController !== 'function') {
                window.location.assign(url);
                return;
            }

            activeController = new AbortController();
            var mySeq = ++requestSeq;
            setLoading(true);

            fetch(url, {
                method: 'GET',
                credentials: 'same-origin',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'text/html'
                },
                signal: activeController.signal
            })
                .then(function (res) {
                    if (!res.ok) {
                        throw new Error('HTTP ' + res.status);
                    }
                    // Jika sesi habis dan diarahkan ke halaman login, lakukan navigasi penuh
                    if (res.redirected && res.url.indexOf('/login') !== -1) {
                        window.location.assign(res.url);
                        return null;
                    }
                    return res.text();
                })
                .then(function (html) {
                    if (html === null || mySeq !== requestSeq) return;

                    var doc = new DOMParser().parseFromString(html, 'text/html');
                    if (tableCard) {
                        swapTableCard(doc, url);
                    } else {
                        swapMessagesList(doc, url);
                    }

                    lastUrl = url;
                    if (window.history && typeof window.history.replaceState === 'function') {
                        window.history.replaceState(null, '', url);
                    }
                })
                .catch(function (err) {
                    if (err && err.name === 'AbortError') return;
                    window.location.assign(url);
                })
                .finally(function () {
                    if (mySeq === requestSeq) {
                        setLoading(false);
                    }
                });
        }

        function scheduleFilter(delayMs) {
            window.clearTimeout(debounceTimer);
            debounceTimer = window.setTimeout(function () {
                applyLiveFilter(false);
            }, delayMs);
        }

        form.addEventListener('submit', function (e) {
            e.preventDefault();
            window.clearTimeout(debounceTimer);
            applyLiveFilter(true);
        });

        Array.prototype.forEach.call(form.elements, function (el) {
            if (!el.name || el.disabled) return;
            var tag = el.tagName.toLowerCase();
            var type = (el.type || '').toLowerCase();

            if (tag === 'select' || type === 'date') {
                el.addEventListener('change', function () {
                    el.classList.toggle('has-value', el.value.trim() !== '');
                    window.clearTimeout(debounceTimer);
                    applyLiveFilter(false);
                });
                return;
            }

            if (tag === 'input' && (type === 'text' || type === 'search' || type === 'number')) {
                var delay = type === 'number' ? 480 : 380;

                el.addEventListener('compositionstart', function () {
                    isComposing = true;
                });
                el.addEventListener('compositionend', function () {
                    isComposing = false;
                    el.classList.toggle('has-value', el.value.trim() !== '');
                    scheduleFilter(delay);
                });
                el.addEventListener('input', function () {
                    el.classList.toggle('has-value', el.value.trim() !== '');
                    if (!isComposing) {
                        scheduleFilter(delay);
                    }
                });
                if (type === 'number') {
                    el.addEventListener('change', function () {
                        el.classList.toggle('has-value', el.value.trim() !== '');
                        scheduleFilter(120);
                    });
                }
            }
        });
    });

    // Fallback untuk kontrol data-auto-submit di luar form[data-table-filter] (misal pemilih sekolah di sidebar)
    document.querySelectorAll('[data-auto-submit]').forEach(function (el) {
        if (el.form && el.form.hasAttribute('data-table-filter')) return;
        el.addEventListener('change', function () {
            if (el.form) {
                if (typeof el.form.requestSubmit === 'function') {
                    el.form.requestSubmit();
                } else {
                    el.form.submit();
                }
            }
        });
    });
});
</script>
</body>
</html>