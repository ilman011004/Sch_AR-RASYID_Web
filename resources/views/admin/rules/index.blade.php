@extends('layouts.admin')

@section('title', 'Tata Tertib')

@section('content')
@php
    $resetUrl = route('admin.rules.index');
@endphp

<div class="admin-page-header">
    <div class="admin-page-header-info">
        <div class="admin-page-icon" style="background: rgba(245, 158, 11, 0.16); color: #d97706;">
            📜
        </div>
        <div>
            <div class="admin-page-title-row">
                <h1>Tata Tertib</h1>
                <span class="badge-total">{{ $items->total() }} Aturan</span>
            </div>
            <p class="admin-page-desc">Kelola komponen, pelanggaran, skor poin, dan sanksi tata tertib {{ $school->name }}</p>
        </div>
    </div>
    <div style="display:flex; flex-wrap:wrap; align-items:center; gap:.55rem;">
        @if ($totalAll === 0 && $isSmp)
            <form method="post" action="{{ route('admin.rules.load-template') }}" style="margin:0;">
                @csrf
                <button type="submit" class="btn btn-sm" style="background:#0284c7;">
                    Muat Data Bawaan SMP ({{ $defaultCount }})
                </button>
            </form>
        @elseif ($totalAll > 0)
            <a class="btn btn-sm" style="background:#334155;" href="{{ route('admin.rules.export', request()->query()) }}">
                ⬇ Unduh CSV
            </a>
        @endif
        <a class="btn btn-add" href="{{ route('admin.rules.create', $filters['component'] !== '' ? ['component' => $filters['component']] : []) }}">
            <span>+ Tambah Aturan</span>
        </a>
    </div>
</div>

<form id="rulesFilterForm" method="get" action="{{ $resetUrl }}" data-table-filter>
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
                           form="rulesFilterForm"
                           value="{{ $filters['q'] }}"
                           placeholder="Cari cepat pelanggaran, sanksi, kategori...">
                </div>
                <button type="submit" form="rulesFilterForm" class="btn-filter-apply">Terapkan</button>
                @if ($hasActiveFilters)
                    <a href="{{ $resetUrl }}" class="btn-filter-reset">✕ Reset</a>
                @endif
            </div>
            <div class="table-card-stat">
                Menampilkan <strong>{{ $items->count() }}</strong> dari <strong>{{ $items->total() }}</strong> aturan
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
                    @include('admin._th-sort', ['col' => 'component', 'label' => 'Komponen', 'type' => 'text', 'activeSort' => $activeSort, 'activeDir' => $activeDir])
                    @include('admin._th-sort', ['col' => 'category', 'label' => 'Sub-kategori', 'type' => 'text', 'activeSort' => $activeSort, 'activeDir' => $activeDir])
                    @include('admin._th-sort', ['col' => 'violation', 'label' => 'Pelanggaran', 'type' => 'text', 'activeSort' => $activeSort, 'activeDir' => $activeDir])
                    @include('admin._th-sort', ['col' => 'score', 'label' => 'Skor', 'type' => 'number', 'class' => 'center', 'activeSort' => $activeSort, 'activeDir' => $activeDir])
                    @include('admin._th-sort', ['col' => 'sanction', 'label' => 'Sanksi', 'type' => 'text', 'activeSort' => $activeSort, 'activeDir' => $activeDir])
                    @include('admin._th-sort', ['col' => 'sort', 'label' => 'Urutan', 'type' => 'number', 'class' => 'center', 'activeSort' => $activeSort, 'activeDir' => $activeDir])
                    <th class="right">Aksi</th>
                </tr>

                @if ($totalAll > 0 || $hasActiveFilters)
                    <tr class="table-filter-row">
                        <th>
                            <select name="component"
                                    form="rulesFilterForm"
                                    data-auto-submit
                                    aria-label="Filter komponen"
                                    class="col-filter-select {{ $filters['component'] !== '' ? 'has-value' : '' }}">
                                <option value="">Semua</option>
                                @foreach ($components as $comp)
                                    <option value="{{ $comp }}" @selected($filters['component'] === $comp)>{{ $comp }}</option>
                                @endforeach
                            </select>
                        </th>
                        <th>
                            <input type="text"
                                   name="category"
                                   form="rulesFilterForm"
                                   value="{{ $filters['category'] }}"
                                   placeholder="Sub-kategori..."
                                   aria-label="Filter sub-kategori"
                                   class="col-filter-input {{ $filters['category'] !== '' ? 'has-value' : '' }}">
                        </th>
                        <th>
                            <input type="text"
                                   name="violation"
                                   form="rulesFilterForm"
                                   value="{{ $filters['violation'] }}"
                                   placeholder="Filter pelanggaran..."
                                   aria-label="Filter pelanggaran"
                                   class="col-filter-input {{ $filters['violation'] !== '' ? 'has-value' : '' }}">
                        </th>
                        <th class="center">
                            <div class="col-filter-range" title="Filter rentang skor (contoh: 0 sampai 100)">
                                <input type="number"
                                       min="0"
                                       name="score_min"
                                       form="rulesFilterForm"
                                       value="{{ $filters['score_min'] }}"
                                       placeholder="0"
                                       aria-label="Skor minimal"
                                       class="col-filter-input {{ $filters['score_min'] !== '' ? 'has-value' : '' }}">
                                <span class="range-sep">–</span>
                                <input type="number"
                                       min="0"
                                       name="score_max"
                                       form="rulesFilterForm"
                                       value="{{ $filters['score_max'] }}"
                                       placeholder="100"
                                       aria-label="Skor maksimal"
                                       class="col-filter-input {{ $filters['score_max'] !== '' ? 'has-value' : '' }}">
                            </div>
                        </th>
                        <th>
                            <input type="text"
                                   name="sanction"
                                   form="rulesFilterForm"
                                   value="{{ $filters['sanction'] }}"
                                   placeholder="Filter sanksi..."
                                   aria-label="Filter sanksi"
                                   class="col-filter-input {{ $filters['sanction'] !== '' ? 'has-value' : '' }}">
                        </th>
                        <th class="center">
                            <div class="col-filter-range" title="Filter rentang urutan per komponen (mulai dari 1)">
                                <input type="number"
                                       min="0"
                                       name="sort_min"
                                       form="rulesFilterForm"
                                       value="{{ $filters['sort_min'] }}"
                                       placeholder="1"
                                       aria-label="Urutan minimal"
                                       class="col-filter-input {{ $filters['sort_min'] !== '' ? 'has-value' : '' }}">
                                <span class="range-sep">–</span>
                                <input type="number"
                                       min="0"
                                       name="sort_max"
                                       form="rulesFilterForm"
                                       value="{{ $filters['sort_max'] }}"
                                       placeholder="Maks"
                                       aria-label="Urutan maksimal"
                                       class="col-filter-input {{ $filters['sort_max'] !== '' ? 'has-value' : '' }}">
                            </div>
                        </th>
                        <th class="right">
                            <div class="col-filter-actions">
                                <button type="submit" form="rulesFilterForm" class="btn-col-go">Filter</button>
                            </div>
                        </th>
                    </tr>
                @endif
            </thead>
            <tbody>
                @forelse ($items as $r)
                    @php
                        $scoreClass = match ($r->severity()) {
                            'critical' => 'pill-rose',
                            'high' => 'pill-amber',
                            'medium' => 'pill-yellow',
                            default => 'pill-teal',
                        };
                    @endphp
                    <tr>
                        <td><span class="pill-badge pill-blue">{{ $r->component }}</span></td>
                        <td><strong class="cell-title">{{ $r->category }}</strong></td>
                        <td><span class="cell-text">{{ $r->violation }}</span></td>
                        <td class="center">
                            <span class="pill-badge {{ $scoreClass }}" title="{{ $r->severityLabel() }}">{{ $r->score }}</span>
                        </td>
                        <td><span class="cell-text">{{ $r->sanction }}</span></td>
                        <td class="center"><span class="pill-badge pill-neutral">#{{ $r->sort }}</span></td>
                        <td class="right actions-cell">
                            <div class="actions-group">
                                <a class="btn-action-edit" href="{{ route('admin.rules.edit', $r->id) }}" title="Ubah aturan">
                                    <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                    <span>Ubah</span>
                                </a>
                                <form method="post" action="{{ route('admin.rules.destroy', $r->id) }}" onsubmit="return confirm('Hapus aturan tata tertib ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-action-delete" title="Hapus aturan">
                                        <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        <span>Hapus</span>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            @if ($totalAll > 0 && $hasActiveFilters)
                                <div class="empty-state-card">
                                    <div class="empty-icon">🔍</div>
                                    <h3>Tidak Ada Aturan yang Cocok</h3>
                                    <p>Coba ubah kata kunci atau reset filter untuk melihat seluruh aturan tata tertib.</p>
                                    <a class="btn btn-sm" href="{{ $resetUrl }}">Reset Semua Filter</a>
                                </div>
                            @else
                                <div class="empty-state-card">
                                    <div class="empty-icon">📜</div>
                                    <h3>Belum Ada Tata Tertib</h3>
                                    <p>Tambahkan aturan tata tertib untuk {{ $school->name }}.</p>
                                    <div style="display:inline-flex; flex-wrap:wrap; gap:.6rem; justify-content:center;">
                                        @if ($isSmp)
                                            <form method="post" action="{{ route('admin.rules.load-template') }}" style="margin:0;">
                                                @csrf
                                                <button type="submit" class="btn" style="background:#0284c7;">Muat Data Bawaan SMP ({{ $defaultCount }} Aturan)</button>
                                            </form>
                                        @endif
                                        <a class="btn btn-add" href="{{ route('admin.rules.create') }}">+ Tambah Aturan</a>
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
