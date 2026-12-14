@extends('layouts.admin')

@section('title', 'Data Orang Tua / Wali')

@section('content')
@php
    $resetUrl = route('admin.parents.index');
@endphp

<div class="admin-page-header">
    <div class="admin-page-header-info">
        <div class="admin-page-icon" style="background: rgba(16, 185, 129, 0.16); color: #059669;">
            👨‍👩‍👧
        </div>
        <div>
            <div class="admin-page-title-row">
                <h1>Data Orang Tua / Wali</h1>
                <span class="badge-total">{{ $items->total() }} Keluarga</span>
            </div>
            <p class="admin-page-desc">Direktori orang tua / wali siswa {{ $school->name }} — 1 keluarga bisa terhubung ke beberapa anak</p>
        </div>
    </div>
    <div style="display:flex; flex-wrap:wrap; align-items:center; gap:.55rem;">
        <a class="btn btn-sm" style="background:#334155;" href="{{ route('admin.parents.export', request()->query()) }}">
            ⬇ Unduh CSV
        </a>
        <a class="btn btn-add" href="{{ route('admin.parents.create') }}">
            <span>+ Tambah Orang Tua</span>
        </a>
    </div>
</div>

<form id="parentsFilterForm" method="get" action="{{ $resetUrl }}" data-table-filter>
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
                           form="parentsFilterForm"
                           value="{{ $filters['q'] }}"
                           placeholder="Cari cepat ayah / ibu / wali / HP / nama anak...">
                </div>
                <button type="submit" form="parentsFilterForm" class="btn-filter-apply">Terapkan</button>
                @if ($hasActiveFilters)
                    <a href="{{ $resetUrl }}" class="btn-filter-reset">✕ Reset</a>
                @endif
            </div>
            <div class="table-card-stat">
                Menampilkan <strong>{{ $items->count() }}</strong> dari <strong>{{ $items->total() }}</strong> keluarga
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
                    @include('admin._th-sort', ['col' => 'father_name', 'label' => 'Nama Ayah', 'type' => 'text', 'activeSort' => $activeSort, 'activeDir' => $activeDir])
                    @include('admin._th-sort', ['col' => 'mother_name', 'label' => 'Nama Ibu', 'type' => 'text', 'activeSort' => $activeSort, 'activeDir' => $activeDir])
                    @include('admin._th-sort', ['col' => 'guardian_name', 'label' => 'Wali', 'type' => 'text', 'activeSort' => $activeSort, 'activeDir' => $activeDir])
                    @include('admin._th-sort', ['col' => 'phone', 'label' => 'Kontak (HP / Email)', 'type' => 'code', 'activeSort' => $activeSort, 'activeDir' => $activeDir])
                    @include('admin._th-sort', ['col' => 'students_count', 'label' => 'Anak (Siswa)', 'type' => 'number', 'activeSort' => $activeSort, 'activeDir' => $activeDir])
                    <th class="right">Aksi</th>
                </tr>

                @if ($totalAll > 0 || $hasActiveFilters)
                    <tr class="table-filter-row">
                        <th>
                            <input type="text"
                                   name="father_name"
                                   form="parentsFilterForm"
                                   value="{{ $filters['father_name'] }}"
                                   placeholder="Ayah / pekerjaan..."
                                   aria-label="Filter nama atau pekerjaan ayah"
                                   class="col-filter-input {{ $filters['father_name'] !== '' ? 'has-value' : '' }}">
                        </th>
                        <th>
                            <input type="text"
                                   name="mother_name"
                                   form="parentsFilterForm"
                                   value="{{ $filters['mother_name'] }}"
                                   placeholder="Ibu / pekerjaan..."
                                   aria-label="Filter nama atau pekerjaan ibu"
                                   class="col-filter-input {{ $filters['mother_name'] !== '' ? 'has-value' : '' }}">
                        </th>
                        <th>
                            <input type="text"
                                   name="guardian_name"
                                   form="parentsFilterForm"
                                   value="{{ $filters['guardian_name'] }}"
                                   placeholder="Nama wali..."
                                   aria-label="Filter nama wali"
                                   class="col-filter-input {{ $filters['guardian_name'] !== '' ? 'has-value' : '' }}">
                        </th>
                        <th>
                            <input type="text"
                                   name="contact"
                                   form="parentsFilterForm"
                                   value="{{ $filters['contact'] }}"
                                   placeholder="No. HP / email..."
                                   aria-label="Filter nomor HP atau email"
                                   class="col-filter-input {{ $filters['contact'] !== '' ? 'has-value' : '' }}">
                        </th>
                        <th>
                            <input type="text"
                                   name="student_name"
                                   form="parentsFilterForm"
                                   value="{{ $filters['student_name'] }}"
                                   placeholder="Nama anak..."
                                   aria-label="Filter nama anak"
                                   class="col-filter-input {{ $filters['student_name'] !== '' ? 'has-value' : '' }}">
                        </th>
                        <th class="right">
                            <div class="col-filter-actions">
                                <button type="submit" form="parentsFilterForm" class="btn-col-go">Filter</button>
                            </div>
                        </th>
                    </tr>
                @endif
            </thead>
            <tbody>
                @forelse ($items as $p)
                    <tr>
                        <td>
                            @if ($p->father_name)
                                <strong class="cell-title">{{ $p->father_name }}</strong>
                                @if ($p->father_job)<div><small>{{ $p->father_job }}</small></div>@endif
                            @else
                                <span class="muted">—</span>
                            @endif
                        </td>
                        <td>
                            @if ($p->mother_name)
                                <strong class="cell-title">{{ $p->mother_name }}</strong>
                                @if ($p->mother_job)<div><small>{{ $p->mother_job }}</small></div>@endif
                            @else
                                <span class="muted">—</span>
                            @endif
                        </td>
                        <td>
                            @if ($p->guardian_name)
                                <span class="cell-text">{{ $p->guardian_name }}</span>
                                @if ($p->guardian_relation)<div><small>{{ $p->guardian_relation }}</small></div>@endif
                            @else
                                <span class="muted">—</span>
                            @endif
                        </td>
                        <td>
                            @if ($p->phone)
                                <div style="display:flex; align-items:center; gap:.4rem; flex-wrap:wrap;">
                                    <span class="cell-text">{{ $p->phone }}</span>
                                    @if ($wa = $p->waLink())
                                        <a href="{{ $wa }}" target="_blank" rel="noopener" class="pill-badge pill-green" style="text-decoration:none;" title="Chat via WhatsApp">WA ↗</a>
                                    @endif
                                </div>
                            @endif
                            @if ($p->email)
                                <div><small>{{ $p->email }}</small></div>
                            @endif
                            @if (! $p->phone && ! $p->email)
                                <span class="muted">—</span>
                            @endif
                        </td>
                        <td>
                            @if ($p->students->isNotEmpty())
                                <div style="display:flex; flex-wrap:wrap; gap:.3rem;">
                                    @foreach ($p->students as $child)
                                        <a href="{{ route('admin.students.edit', $child->id) }}"
                                           class="pill-badge pill-teal"
                                           style="text-decoration:none;">
                                            {{ $child->name }}@if ($child->class_name) ({{ $child->class_name }})@endif
                                        </a>
                                    @endforeach
                                </div>
                            @else
                                <span class="muted">Belum ada siswa</span>
                            @endif
                        </td>
                        <td class="right actions-cell">
                            <div class="actions-group">
                                <a class="btn-action-edit" href="{{ route('admin.parents.edit', $p->id) }}" title="Ubah data orang tua">
                                    <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                    <span>Ubah</span>
                                </a>
                                <form method="post" action="{{ route('admin.parents.destroy', $p->id) }}"
                                      onsubmit="return confirm('Hapus data orang tua ini?{{ $p->students_count > 0 ? ' Data '.$p->students_count.' siswa tetap aman (hanya tautan orang tua yang dikosongkan).' : '' }}')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-action-delete" title="Hapus data orang tua">
                                        <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        <span>Hapus</span>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            @if ($totalAll > 0 && $hasActiveFilters)
                                <div class="empty-state-card">
                                    <div class="empty-icon">🔍</div>
                                    <h3>Tidak Ada Data Orang Tua yang Cocok</h3>
                                    <p>Coba ubah kata kunci atau reset filter untuk melihat seluruh data orang tua.</p>
                                    <a class="btn btn-sm" href="{{ $resetUrl }}">Reset Semua Filter</a>
                                </div>
                            @else
                                <div class="empty-state-card">
                                    <div class="empty-icon">👨‍👩‍👧</div>
                                    <h3>Belum Ada Data Orang Tua</h3>
                                    <p>Data orang tua akan terisi otomatis saat pendaftar PPDB diterima, atau tambahkan secara manual.</p>
                                    <a class="btn btn-add" href="{{ route('admin.parents.create') }}">+ Tambah Orang Tua Baru</a>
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
