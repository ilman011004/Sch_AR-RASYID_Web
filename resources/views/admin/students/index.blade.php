@extends('layouts.admin')

@section('title', 'Data Siswa')

@section('content')
@php
    $resetUrl = route('admin.students.index');
@endphp

<div class="admin-page-header">
    <div class="admin-page-header-info">
        <div class="admin-page-icon" style="background: rgba(14, 165, 233, 0.16); color: #0284c7;">
            🎒
        </div>
        <div>
            <div class="admin-page-title-row">
                <h1>Data Siswa</h1>
                <span class="badge-total">{{ $items->total() }} Siswa</span>
            </div>
            <p class="admin-page-desc">Daftar siswa {{ $school->name }} — terhubung otomatis dari pendaftar PPDB yang diterima</p>
        </div>
    </div>
    <div style="display:flex; flex-wrap:wrap; align-items:center; gap:.55rem;">
        @if ($pendingSyncCount > 0)
            <form method="post" action="{{ route('admin.students.sync-ppdb') }}" style="margin:0;">
                @csrf
                <button type="submit" class="btn btn-sm" style="background:#0284c7;">
                    ⟳ Sinkron PPDB Diterima ({{ $pendingSyncCount }})
                </button>
            </form>
        @endif
        <a class="btn btn-sm" style="background:#334155;" href="{{ route('admin.students.export', request()->query()) }}">
            ⬇ Unduh CSV
        </a>
        <a class="btn btn-add" href="{{ route('admin.students.create') }}">
            <span>+ Tambah Siswa</span>
        </a>
    </div>
</div>

<form id="studentsFilterForm" method="get" action="{{ $resetUrl }}" data-table-filter>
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
                           form="studentsFilterForm"
                           value="{{ $filters['q'] }}"
                           placeholder="Cari cepat nama / NIS / kelas / orang tua...">
                </div>
                <button type="submit" form="studentsFilterForm" class="btn-filter-apply">Terapkan</button>
                @if ($hasActiveFilters)
                    <a href="{{ $resetUrl }}" class="btn-filter-reset">✕ Reset</a>
                @endif
            </div>
            <div class="table-card-stat">
                Menampilkan <strong>{{ $items->count() }}</strong> dari <strong>{{ $items->total() }}</strong> siswa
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
                    @include('admin._th-sort', ['col' => 'nis', 'label' => 'NIS / NISN', 'type' => 'code', 'activeSort' => $activeSort, 'activeDir' => $activeDir])
                    @include('admin._th-sort', ['col' => 'name', 'label' => 'Nama Siswa', 'type' => 'text', 'activeSort' => $activeSort, 'activeDir' => $activeDir])
                    @include('admin._th-sort', ['col' => 'gender', 'label' => 'L/P', 'type' => 'text', 'class' => 'center', 'activeSort' => $activeSort, 'activeDir' => $activeDir])
                    @include('admin._th-sort', ['col' => 'class_name', 'label' => 'Kelas', 'type' => 'text', 'activeSort' => $activeSort, 'activeDir' => $activeDir])
                    @include('admin._th-sort', ['col' => 'entry_year', 'label' => 'Tahun', 'type' => 'number', 'class' => 'center', 'activeSort' => $activeSort, 'activeDir' => $activeDir])
                    @include('admin._th-sort', ['col' => 'parent', 'label' => 'Orang Tua / Wali', 'type' => 'text', 'activeSort' => $activeSort, 'activeDir' => $activeDir])
                    @include('admin._th-sort', ['col' => 'status', 'label' => 'Status', 'type' => 'text', 'activeSort' => $activeSort, 'activeDir' => $activeDir])
                    <th class="right">Aksi</th>
                </tr>

                @if ($totalAll > 0 || $hasActiveFilters)
                    <tr class="table-filter-row">
                        <th>
                            <input type="text"
                                   name="nis"
                                   form="studentsFilterForm"
                                   value="{{ $filters['nis'] }}"
                                   placeholder="NIS/NISN..."
                                   aria-label="Filter NIS atau NISN"
                                   class="col-filter-input {{ $filters['nis'] !== '' ? 'has-value' : '' }}">
                        </th>
                        <th>
                            <input type="text"
                                   name="name"
                                   form="studentsFilterForm"
                                   value="{{ $filters['name'] }}"
                                   placeholder="Nama / NIK..."
                                   aria-label="Filter nama siswa"
                                   class="col-filter-input {{ $filters['name'] !== '' ? 'has-value' : '' }}">
                        </th>
                        <th class="center">
                            <select name="gender"
                                    form="studentsFilterForm"
                                    data-auto-submit
                                    aria-label="Filter jenis kelamin"
                                    class="col-filter-select {{ $filters['gender'] !== '' ? 'has-value' : '' }}">
                                <option value="">Semua</option>
                                @foreach ($genders as $k => $lbl)
                                    <option value="{{ $k }}" @selected($filters['gender'] === $k)>{{ $k }}</option>
                                @endforeach
                            </select>
                        </th>
                        <th>
                            <input type="text"
                                   name="class_name"
                                   form="studentsFilterForm"
                                   value="{{ $filters['class_name'] }}"
                                   placeholder="Kelas..."
                                   aria-label="Filter kelas"
                                   class="col-filter-input {{ $filters['class_name'] !== '' ? 'has-value' : '' }}">
                        </th>
                        <th class="center">
                            <select name="entry_year"
                                    form="studentsFilterForm"
                                    data-auto-submit
                                    aria-label="Filter tahun masuk"
                                    class="col-filter-select {{ $filters['entry_year'] > 0 ? 'has-value' : '' }}">
                                <option value="">Semua</option>
                                @foreach ($years as $y)
                                    <option value="{{ $y }}" @selected($filters['entry_year'] === (int) $y)>{{ $y }}</option>
                                @endforeach
                            </select>
                        </th>
                        <th>
                            <input type="text"
                                   name="parent"
                                   form="studentsFilterForm"
                                   value="{{ $filters['parent'] }}"
                                   placeholder="Nama / HP ortu..."
                                   aria-label="Filter orang tua atau wali"
                                   class="col-filter-input {{ $filters['parent'] !== '' ? 'has-value' : '' }}">
                        </th>
                        <th>
                            <select name="status"
                                    form="studentsFilterForm"
                                    data-auto-submit
                                    aria-label="Filter status siswa"
                                    class="col-filter-select {{ $filters['status'] !== '' ? 'has-value' : '' }}">
                                <option value="">Semua</option>
                                @foreach ($statuses as $k => $lbl)
                                    <option value="{{ $k }}" @selected($filters['status'] === $k)>{{ $lbl }}</option>
                                @endforeach
                            </select>
                        </th>
                        <th class="right">
                            <div class="col-filter-actions">
                                <button type="submit" form="studentsFilterForm" class="btn-col-go">Filter</button>
                            </div>
                        </th>
                    </tr>
                @endif
            </thead>
            <tbody>
                @forelse ($items as $s)
                    <tr>
                        <td>
                            @if ($s->nis || $s->nisn)
                                @if ($s->nis)<span class="pill-badge pill-neutral">{{ $s->nis }}</span>@endif
                                @if ($s->nisn)<div><small>NISN: {{ $s->nisn }}</small></div>@endif
                            @else
                                <span class="muted">—</span>
                            @endif
                        </td>
                        <td>
                            <div class="cell-media">
                                @if ($s->photo)
                                    <img src="{{ route('admin.students.photo', $s->id) }}" alt="" class="cell-thumb" loading="lazy">
                                @endif
                                <div>
                                    <strong class="cell-title">{{ $s->name }}</strong>
                                    @if ($s->nik)
                                        <div><small>NIK: {{ $s->nik }}</small></div>
                                    @elseif ($s->registration)
                                        <div><small>PPDB: {{ $s->registration->reg_number }}</small></div>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="center">
                            <span class="pill-badge {{ $s->gender === 'P' ? 'pill-rose' : 'pill-blue' }}">{{ $s->gender }}</span>
                        </td>
                        <td>
                            @if ($s->class_name)
                                <span class="pill-badge pill-teal">{{ $s->class_name }}</span>
                            @else
                                <span class="muted">—</span>
                            @endif
                        </td>
                        <td class="center">
                            <span class="cell-text">{{ $s->entry_year ?? '—' }}</span>
                        </td>
                        <td>
                            @if ($s->parent)
                                <a href="{{ route('admin.parents.edit', $s->parent->id) }}" style="font-weight:600; text-decoration:none;">
                                    {{ $s->parent->primaryName() }}
                                </a>
                                @if ($s->parent->phone)
                                    <div><small>{{ $s->parent->phone }}</small></div>
                                @endif
                            @else
                                <span class="muted">Belum terhubung</span>
                            @endif
                        </td>
                        <td>
                            @if ($s->status === 'aktif')
                                <span class="pill-badge pill-green"><span class="dot"></span> Aktif</span>
                            @elseif ($s->status === 'lulus')
                                <span class="pill-badge pill-blue"><span class="dot"></span> Lulus</span>
                            @elseif ($s->status === 'pindah')
                                <span class="pill-badge pill-yellow"><span class="dot"></span> Pindah</span>
                            @else
                                <span class="pill-badge pill-gray"><span class="dot"></span> Nonaktif</span>
                            @endif
                        </td>
                        <td class="right actions-cell">
                            <div class="actions-group">
                                <a class="btn-action-edit" href="{{ route('admin.students.edit', $s->id) }}" title="Ubah data siswa">
                                    <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                    <span>Ubah</span>
                                </a>
                                <form method="post" action="{{ route('admin.students.destroy', $s->id) }}" onsubmit="return confirm('Hapus data siswa ini? Data arsip PPDB dan orang tua tidak ikut terhapus.')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-action-delete" title="Hapus data siswa">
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
                                    <h3>Tidak Ada Siswa yang Cocok</h3>
                                    <p>Coba ubah kata kunci atau reset filter untuk melihat seluruh data siswa.</p>
                                    <a class="btn btn-sm" href="{{ $resetUrl }}">Reset Semua Filter</a>
                                </div>
                            @else
                                <div class="empty-state-card">
                                    <div class="empty-icon">🎒</div>
                                    <h3>Belum Ada Data Siswa</h3>
                                    <p>Data siswa akan terisi otomatis saat pendaftar PPDB dinyatakan Diterima, atau Anda bisa menambahkannya secara manual.</p>
                                    <div style="display:inline-flex; flex-wrap:wrap; gap:.6rem; justify-content:center;">
                                        @if ($pendingSyncCount > 0)
                                            <form method="post" action="{{ route('admin.students.sync-ppdb') }}" style="margin:0;">
                                                @csrf
                                                <button type="submit" class="btn" style="background:#0284c7;">⟳ Sinkron {{ $pendingSyncCount }} Siswa PPDB Diterima</button>
                                            </form>
                                        @endif
                                        <a class="btn btn-add" href="{{ route('admin.students.create') }}">+ Tambah Siswa Manual</a>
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
