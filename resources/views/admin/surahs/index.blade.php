@extends('layouts.admin')

@section('title', 'Hafalan Surah')

@section('content')
@php
    $resetUrl = route('admin.surahs.index');
    $createParams = array_filter([
        'grade' => $filters['grade'],
        'semester' => $filters['semester'],
    ], fn ($v) => $v !== '');
@endphp

<div class="admin-page-header">
    <div class="admin-page-header-info">
        <div class="admin-page-icon" style="background: rgba(16, 185, 129, 0.16); color: #059669;">
            📖
        </div>
        <div>
            <div class="admin-page-title-row">
                <h1>Hafalan Surah</h1>
                <span class="badge-total">{{ $items->total() }} Surah</span>
            </div>
            <p class="admin-page-desc">Kelola target hafalan surah Al-Qur'an per kelas dan semester untuk {{ $school->name }}</p>
        </div>
    </div>
    <div style="display:flex; flex-wrap:wrap; align-items:center; gap:.55rem;">
        @if ($totalAll === 0 && $isSmp)
            <form method="post" action="{{ route('admin.surahs.load-template') }}" style="margin:0;">
                @csrf
                <button type="submit" class="btn btn-sm" style="background:#0284c7;">
                    Muat Data Bawaan SMP ({{ $defaultSmpCount }})
                </button>
            </form>
        @elseif ($totalAll > 0)
            <a class="btn btn-sm" style="background:#334155;" href="{{ route('admin.surahs.export', request()->query()) }}">
                ⬇ Unduh CSV
            </a>
        @endif
        <a class="btn btn-add" href="{{ route('admin.surahs.create', $createParams) }}">
            <span>+ Tambah Surah</span>
        </a>
    </div>
</div>

<form id="surahsFilterForm" method="get" action="{{ $resetUrl }}" data-table-filter>
    @if ($isCustomSort)
        <input type="hidden" name="sort" value="{{ $activeSort }}">
        <input type="hidden" name="dir" value="{{ $activeDir }}">
    @endif
</form>

<div class="table-wrapper-card">
    @if ($totalAll > 0 || $hasActiveFilters)
        <div class="table-card-topbar">
            <div class="table-topbar-left">
                <div class="table-search-box">
                    <span class="search-icon">🔍</span>
                    <input type="text"
                           name="q"
                           form="surahsFilterForm"
                           value="{{ $filters['q'] }}"
                           placeholder="Cari cepat surah, arti, kelas, juz...">
                </div>
                <button type="submit" form="surahsFilterForm" class="btn-filter-apply">Terapkan</button>
                @if ($hasActiveFilters)
                    <a href="{{ $resetUrl }}" class="btn-filter-reset">✕ Reset</a>
                @endif
            </div>
            <div class="table-card-stat">
                Menampilkan <strong>{{ $items->count() }}</strong> dari <strong>{{ $items->total() }}</strong> surah
                @if ($items->total() !== $totalAll)
                    <span class="muted">(total {{ $totalAll }})</span>
                @endif
            </div>
        </div>

        @if ($activeFilters !== [] || $isCustomSort)
            <div class="active-filter-bar">
                <span class="active-filter-label">Filter aktif:</span>
                @if ($isCustomSort && isset($sortLabels[$activeSort]))
                    <span class="filter-chip chip-sort">
                        Urut: {{ $sortLabels[$activeSort]['label'] }} ({{ \App\Support\TableQuery::directionBadge($sortLabels[$activeSort]['type'], $activeDir) }})
                    </span>
                @endif
                @foreach ($activeFilters as $chip)
                    <span class="filter-chip">{{ $chip }}</span>
                @endforeach
            </div>
        @endif
    @endif

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    @include('admin._th-sort', ['col' => 'grade', 'label' => 'Kelas', 'type' => 'text', 'activeSort' => $activeSort, 'activeDir' => $activeDir])
                    @include('admin._th-sort', ['col' => 'semester', 'label' => 'Semester', 'type' => 'text', 'activeSort' => $activeSort, 'activeDir' => $activeDir])
                    @include('admin._th-sort', ['col' => 'surah_number', 'label' => 'Q.S.', 'type' => 'number', 'class' => 'center', 'activeSort' => $activeSort, 'activeDir' => $activeDir])
                    @include('admin._th-sort', ['col' => 'name', 'label' => 'Nama Surah', 'type' => 'text', 'activeSort' => $activeSort, 'activeDir' => $activeDir])
                    @include('admin._th-sort', ['col' => 'juz', 'label' => 'Juz', 'type' => 'text', 'class' => 'center', 'activeSort' => $activeSort, 'activeDir' => $activeDir])
                    @include('admin._th-sort', ['col' => 'ayat_count', 'label' => 'Ayat', 'type' => 'number', 'class' => 'center', 'activeSort' => $activeSort, 'activeDir' => $activeDir])
                    @include('admin._th-sort', ['col' => 'sort', 'label' => 'Urutan', 'type' => 'number', 'class' => 'center', 'activeSort' => $activeSort, 'activeDir' => $activeDir])
                    <th class="right">Aksi</th>
                </tr>

                @if ($totalAll > 0 || $hasActiveFilters)
                    <tr class="table-filter-row">
                        <th>
                            <select name="grade"
                                    form="surahsFilterForm"
                                    data-auto-submit
                                    aria-label="Filter kelas"
                                    class="col-filter-select {{ $filters['grade'] !== '' ? 'has-value' : '' }}">
                                <option value="">Semua</option>
                                @foreach ($grades as $g)
                                    <option value="{{ $g }}" @selected($filters['grade'] === $g)>{{ $g }}</option>
                                @endforeach
                            </select>
                        </th>
                        <th>
                            <select name="semester"
                                    form="surahsFilterForm"
                                    data-auto-submit
                                    aria-label="Filter semester"
                                    class="col-filter-select {{ $filters['semester'] !== '' ? 'has-value' : '' }}">
                                <option value="">Semua</option>
                                @foreach ($semesters as $sem)
                                    <option value="{{ $sem }}" @selected($filters['semester'] === $sem)>{{ $sem }}</option>
                                @endforeach
                            </select>
                        </th>
                        <th class="center">
                            <div class="col-filter-range" title="Filter rentang nomor surah (1 sampai 114)">
                                <input type="number"
                                       min="1"
                                       max="114"
                                       name="num_min"
                                       form="surahsFilterForm"
                                       value="{{ $filters['num_min'] }}"
                                       placeholder="1"
                                       aria-label="No surah minimal"
                                       class="col-filter-input {{ $filters['num_min'] !== '' ? 'has-value' : '' }}">
                                <span class="range-sep">–</span>
                                <input type="number"
                                       min="1"
                                       max="114"
                                       name="num_max"
                                       form="surahsFilterForm"
                                       value="{{ $filters['num_max'] }}"
                                       placeholder="114"
                                       aria-label="No surah maksimal"
                                       class="col-filter-input {{ $filters['num_max'] !== '' ? 'has-value' : '' }}">
                            </div>
                        </th>
                        <th>
                            <input type="text"
                                   name="name"
                                   form="surahsFilterForm"
                                   value="{{ $filters['name'] }}"
                                   placeholder="Nama / arti surah..."
                                   aria-label="Filter nama surah"
                                   class="col-filter-input {{ $filters['name'] !== '' ? 'has-value' : '' }}">
                        </th>
                        <th class="center">
                            <select name="juz"
                                    form="surahsFilterForm"
                                    data-auto-submit
                                    aria-label="Filter juz"
                                    class="col-filter-select {{ $filters['juz'] !== '' ? 'has-value' : '' }}">
                                <option value="">Semua</option>
                                @foreach ($juzList as $j)
                                    <option value="{{ $j }}" @selected($filters['juz'] === $j)>{{ $j }}</option>
                                @endforeach
                            </select>
                        </th>
                        <th class="center"><span class="muted" style="font-size:.75rem;">—</span></th>
                        <th class="center">
                            <div class="col-filter-range" title="Filter rentang urutan per kelas & semester">
                                <input type="number"
                                       min="0"
                                       name="sort_min"
                                       form="surahsFilterForm"
                                       value="{{ $filters['sort_min'] }}"
                                       placeholder="1"
                                       aria-label="Urutan minimal"
                                       class="col-filter-input {{ $filters['sort_min'] !== '' ? 'has-value' : '' }}">
                                <span class="range-sep">–</span>
                                <input type="number"
                                       min="0"
                                       name="sort_max"
                                       form="surahsFilterForm"
                                       value="{{ $filters['sort_max'] }}"
                                       placeholder="Maks"
                                       aria-label="Urutan maksimal"
                                       class="col-filter-input {{ $filters['sort_max'] !== '' ? 'has-value' : '' }}">
                            </div>
                        </th>
                        <th class="right">
                            <div class="col-filter-actions">
                                <button type="submit" form="surahsFilterForm" class="btn-col-go">Filter</button>
                            </div>
                        </th>
                    </tr>
                @endif
            </thead>
            <tbody>
                @forelse ($items as $s)
                    <tr>
                        <td><span class="pill-badge pill-blue">{{ $s->grade }}</span></td>
                        <td><span class="cell-text">{{ $s->semester }}</span></td>
                        <td class="center"><span class="pill-badge pill-teal">{{ $s->surah_number }}</span></td>
                        <td>
                            <div style="display:flex; align-items:baseline; justify-content:space-between; gap:.65rem;">
                                <strong class="cell-title">{{ $s->name }}</strong>
                                @if ($s->arabic_name)
                                    <span dir="rtl" style="font-size:1.05rem; color:#0f766e; font-weight:700;">{{ $s->arabic_name }}</span>
                                @endif
                            </div>
                            <div style="display:flex; flex-wrap:wrap; gap:.35rem .65rem; align-items:center; margin-top:.15rem;">
                                @if ($s->meaning)
                                    <small class="muted">{{ $s->meaning }}</small>
                                @endif
                                @if ($s->hasVerses())
                                    <small style="color:#059669; font-weight:600;">· Teks ayat siap dibaca</small>
                                @endif
                            </div>
                        </td>
                        <td class="center">
                            @if ($s->juz)
                                <span class="pill-badge pill-neutral">{{ $s->juz }}</span>
                            @else
                                <span class="muted">—</span>
                            @endif
                        </td>
                        <td class="center">{{ $s->ayat_count ?: '—' }}</td>
                        <td class="center"><span class="pill-badge pill-neutral">#{{ $s->sort }}</span></td>
                        <td class="right actions-cell">
                            <div class="actions-group">
                                <a class="btn-action-edit" href="{{ route('admin.surahs.edit', $s->id) }}" title="Ubah target surah">
                                    <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                    <span>Ubah</span>
                                </a>
                                <form method="post" action="{{ route('admin.surahs.destroy', $s->id) }}" onsubmit="return confirm('Hapus target hafalan surah ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-action-delete" title="Hapus target surah">
                                        <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        <span>Hapus</span>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8">
                            @if ($totalAll > 0 && $hasActiveFilters)
                                <div class="empty-state-card">
                                    <div class="empty-icon">🔍</div>
                                    <h3>Tidak Ada Surah yang Cocok</h3>
                                    <p>Coba ubah kata kunci atau reset filter untuk melihat seluruh target hafalan surah.</p>
                                    <a class="btn btn-sm" href="{{ $resetUrl }}">Reset Semua Filter</a>
                                </div>
                            @else
                                <div class="empty-state-card">
                                    <div class="empty-icon">📖</div>
                                    <h3>Belum Ada Target Hafalan Surah</h3>
                                    <p>Tambahkan target hafalan surah per kelas dan semester untuk {{ $school->name }}.</p>
                                    <div style="display:inline-flex; flex-wrap:wrap; gap:.6rem; justify-content:center;">
                                        @if ($isSmp)
                                            <form method="post" action="{{ route('admin.surahs.load-template') }}" style="margin:0;">
                                                @csrf
                                                <button type="submit" class="btn" style="background:#0284c7;">Muat Data Bawaan SMP ({{ $defaultSmpCount }} Surah)</button>
                                            </form>
                                        @endif
                                        <a class="btn btn-add" href="{{ route('admin.surahs.create') }}">+ Tambah Surah</a>
                                    </div>
                                </div>
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if ($items->hasPages())
    <div style="margin-top: 1.2rem;">
        {{ $items->links('partials.pager') }}
    </div>
@endif
@endsection
