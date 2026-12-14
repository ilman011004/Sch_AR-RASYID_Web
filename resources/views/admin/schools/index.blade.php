@extends('layouts.admin')

@section('title', 'Daftar Sekolah')

@section('content')
@php
    $resetUrl = route('admin.schools.index');
@endphp

<div class="admin-page-header">
    <div class="admin-page-header-info">
        <div class="admin-page-icon" style="background: rgba(249, 115, 22, 0.16); color: #f97316;">
            🏫
        </div>
        <div>
            <div class="admin-page-title-row">
                <h1>Daftar Sekolah / Jenjang</h1>
                <span class="badge-total">{{ $schools->count() }} Unit</span>
            </div>
            <p class="admin-page-desc">Kelola unit pendidikan (PAUD, SD, SMP, SMA) dan situs yayasan</p>
        </div>
    </div>
    <a class="btn btn-add" href="{{ route('admin.schools.create') }}">
        <span>+ Tambah Sekolah Baru</span>
    </a>
</div>

<form id="schoolsFilterForm" method="get" action="{{ $resetUrl }}" data-table-filter>
    @if ($isCustomSort)
        <input type="hidden" name="sort" value="{{ $activeSort }}">
        <input type="hidden" name="dir" value="{{ $activeDir }}">
    @endif
</form>

<div class="table-wrapper-card">
    <div class="table-card-topbar">
        <div class="table-topbar-left">
            <div class="table-search-box">
                <span class="search-icon">🔍</span>
                <input type="text"
                       name="q"
                       form="schoolsFilterForm"
                       value="{{ $filters['q'] }}"
                       placeholder="Cari cepat nama sekolah atau alamat situs...">
            </div>
            <button type="submit" form="schoolsFilterForm" class="btn-filter-apply">Terapkan</button>
            @if ($hasActiveFilters)
                <a href="{{ $resetUrl }}" class="btn-filter-reset">✕ Reset</a>
            @endif
        </div>
        <div class="table-card-stat">
            Menampilkan <strong>{{ $schools->count() }}</strong> dari <strong>{{ $totalAll }}</strong> unit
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

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    @include('admin._th-sort', ['col' => 'name', 'label' => 'Nama Sekolah', 'type' => 'text', 'activeSort' => $activeSort, 'activeDir' => $activeDir])
                    @include('admin._th-sort', ['col' => 'level', 'label' => 'Jenjang', 'type' => 'text', 'activeSort' => $activeSort, 'activeDir' => $activeDir])
                    @include('admin._th-sort', ['col' => 'slug', 'label' => 'Alamat Situs', 'type' => 'text', 'activeSort' => $activeSort, 'activeDir' => $activeDir])
                    @include('admin._th-sort', ['col' => 'sort', 'label' => 'Urutan', 'type' => 'number', 'class' => 'center', 'activeSort' => $activeSort, 'activeDir' => $activeDir])
                    @include('admin._th-sort', ['col' => 'is_active', 'label' => 'Status', 'type' => 'bool', 'activeSort' => $activeSort, 'activeDir' => $activeDir])
                    <th class="right">Aksi</th>
                </tr>
                <tr class="table-filter-row">
                    <th>
                        <input type="text"
                               name="name"
                               form="schoolsFilterForm"
                               value="{{ $filters['name'] }}"
                               placeholder="Filter nama..."
                               aria-label="Filter nama sekolah"
                               class="col-filter-input {{ $filters['name'] !== '' ? 'has-value' : '' }}">
                    </th>
                    <th>
                        <select name="level"
                                form="schoolsFilterForm"
                                data-auto-submit
                                aria-label="Filter jenjang"
                                class="col-filter-select {{ $filters['level'] !== '' ? 'has-value' : '' }}">
                            <option value="">Semua</option>
                            @foreach ($levels as $key => $label)
                                <option value="{{ $key }}" @selected($filters['level'] === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </th>
                    <th>
                        <input type="text"
                               name="slug"
                               form="schoolsFilterForm"
                               value="{{ $filters['slug'] }}"
                               placeholder="Filter slug..."
                               aria-label="Filter alamat situs"
                               class="col-filter-input {{ $filters['slug'] !== '' ? 'has-value' : '' }}">
                    </th>
                    <th class="center">
                        <div class="col-filter-range" title="Filter rentang urutan (contoh: 0 sampai 10)">
                            <input type="number"
                                   min="0"
                                   name="sort_min"
                                   form="schoolsFilterForm"
                                   value="{{ $filters['sortMin'] }}"
                                   placeholder="0"
                                   aria-label="Urutan minimal"
                                   class="col-filter-input {{ $filters['sortMin'] !== '' ? 'has-value' : '' }}">
                            <span class="range-sep">–</span>
                            <input type="number"
                                   min="0"
                                   name="sort_max"
                                   form="schoolsFilterForm"
                                   value="{{ $filters['sortMax'] }}"
                                   placeholder="Maks"
                                   aria-label="Urutan maksimal"
                                   class="col-filter-input {{ $filters['sortMax'] !== '' ? 'has-value' : '' }}">
                        </div>
                    </th>
                    <th>
                        <select name="is_active"
                                form="schoolsFilterForm"
                                data-auto-submit
                                aria-label="Filter status sekolah"
                                class="col-filter-select {{ $filters['isActive'] !== '' ? 'has-value' : '' }}">
                            <option value="">Semua</option>
                            <option value="1" @selected($filters['isActive'] === '1')>Aktif</option>
                            <option value="0" @selected($filters['isActive'] === '0')>Nonaktif</option>
                        </select>
                    </th>
                    <th class="right">
                        <div class="col-filter-actions">
                            <button type="submit" form="schoolsFilterForm" class="btn-col-go">Filter</button>
                        </div>
                    </th>
                </tr>
            </thead>
            <tbody>
                @forelse ($schools as $s)
                    <tr>
                        <td>
                            <strong class="cell-title">{{ $s->name }}</strong>
                        </td>
                        <td>
                            <span class="pill-badge pill-teal">{{ $s->levelLabel() }}</span>
                        </td>
                        <td>
                            @if ($s->is_active)
                                <a href="{{ route('home', $s) }}" target="_blank" rel="noopener" class="cell-link">
                                    {{ route('home', $s) }} ↗
                                </a>
                            @else
                                <span class="pill-badge pill-gray">{{ $s->slug }} (belum aktif)</span>
                            @endif
                        </td>
                        <td class="center">
                            <span class="pill-badge pill-neutral">#{{ $s->sort }}</span>
                        </td>
                        <td>
                            @if ($s->is_active)
                                <span class="pill-badge pill-green"><span class="dot"></span> Aktif</span>
                            @else
                                <span class="pill-badge pill-gray"><span class="dot"></span> Nonaktif</span>
                            @endif
                        </td>
                        <td class="right actions-cell">
                            <div class="actions-group">
                                <a class="btn-action-edit" href="{{ route('admin.schools.edit', $s->slug) }}" title="Ubah Pengaturan Sekolah">
                                    <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                    <span>Ubah</span>
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="muted" style="text-align: center; padding: 2.5rem;">
                            @if ($totalAll > 0 && $hasActiveFilters)
                                Tidak ada sekolah yang cocok dengan filter saat ini.
                                <div style="margin-top:.75rem">
                                    <a class="btn btn-sm" href="{{ $resetUrl }}">Reset Semua Filter</a>
                                </div>
                            @else
                                Belum ada data sekolah.
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
