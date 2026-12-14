@extends('layouts.admin')

@section('title', 'Semua Pendaftar')

@section('content')
@php
    $resetUrl = route('admin.ppdb.all');
@endphp

<div class="admin-page-header">
    <div class="admin-page-header-info">
        <div class="admin-page-icon" style="background: rgba(20, 184, 166, 0.16); color: #14b8a6;">
            🎓
        </div>
        <div>
            <div class="admin-page-title-row">
                <h1>Semua Pendaftar PPDB</h1>
                <span class="badge-total">{{ $items->total() }} Calon Siswa</span>
            </div>
            <p class="admin-page-desc">Rekapitulasi seluruh jenjang sekolah yayasan (PAUD sampai SMA)</p>
        </div>
    </div>
    <a class="btn btn-add" href="{{ route('admin.ppdb.all.export', request()->query()) }}">
        <span>⬇ Unduh CSV Semua Jenjang</span>
    </a>
</div>

{{-- Ringkasan per sekolah --}}
<div class="table-wrapper-card" style="margin-bottom:1.6rem">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Sekolah</th>
                    <th class="right">Total</th>
                    <th class="right">Tahap 1</th>
                    <th class="right">Tahap 2</th>
                    <th class="right">Tahap 3</th>
                    <th class="right">Diterima</th>
                    <th class="right">Tidak diterima</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @php $sum = ['total' => 0, 's1' => 0, 's2' => 0, 's3' => 0, 'diterima' => 0, 'ditolak' => 0]; @endphp
                @foreach ($schools as $s)
                    @php
                        $row = $summary[$s->id];
                        foreach ($sum as $k => $v) { $sum[$k] += $row[$k]; }
                    @endphp
                    <tr>
                        <td>
                            <strong>{{ $s->name }}</strong>
                            <small>{{ $s->levelLabel() }}</small>
                            @unless ($s->ppdbIsOpen())<span class="badge">Ditutup</span>@endunless
                        </td>
                        <td class="right">{{ $row['total'] }}</td>
                        <td class="right">{{ $row['s1'] }}</td>
                        <td class="right">{{ $row['s2'] }}</td>
                        <td class="right">{{ $row['s3'] }}</td>
                        <td class="right">{{ $row['diterima'] }}</td>
                        <td class="right">{{ $row['ditolak'] }}</td>
                        <td class="actions">
                            <a href="{{ route('admin.ppdb.all', array_merge(request()->except('page'), ['school' => $s->id])) }}">Lihat</a>
                        </td>
                    </tr>
                @endforeach
                <tr>
                    <td><strong>Seluruh jenjang</strong></td>
                    <td class="right"><strong>{{ $sum['total'] }}</strong></td>
                    <td class="right"><strong>{{ $sum['s1'] }}</strong></td>
                    <td class="right"><strong>{{ $sum['s2'] }}</strong></td>
                    <td class="right"><strong>{{ $sum['s3'] }}</strong></td>
                    <td class="right"><strong>{{ $sum['diterima'] }}</strong></td>
                    <td class="right"><strong>{{ $sum['ditolak'] }}</strong></td>
                    <td></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<form id="ppdbAllFilterForm" method="get" action="{{ $resetUrl }}" data-table-filter>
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
                       form="ppdbAllFilterForm"
                       value="{{ $filters['q'] }}"
                       placeholder="Cari cepat nama / nomor / orang tua / HP...">
            </div>
            @if ($years->isNotEmpty())
                <select name="year"
                        form="ppdbAllFilterForm"
                        data-auto-submit
                        aria-label="Filter tahun pendaftaran"
                        class="topbar-select {{ $filters['year'] > 0 ? 'has-value' : '' }}">
                    <option value="">Semua tahun</option>
                    @foreach ($years as $y)
                        <option value="{{ $y }}" @selected($filters['year'] === (int) $y)>Tahun {{ $y }}</option>
                    @endforeach
                </select>
            @endif
            <button type="submit" form="ppdbAllFilterForm" class="btn-filter-apply">Terapkan</button>
            @if ($hasActiveFilters)
                <a href="{{ $resetUrl }}" class="btn-filter-reset">✕ Reset</a>
            @endif
        </div>
        <div class="table-card-stat">
            Menampilkan <strong>{{ $items->count() }}</strong> dari <strong>{{ $items->total() }}</strong> pendaftar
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

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    @include('admin._th-sort', ['col' => 'school', 'label' => 'Sekolah', 'type' => 'text', 'activeSort' => $activeSort, 'activeDir' => $activeDir])
                    @include('admin._th-sort', ['col' => 'reg_number', 'label' => 'No. Pendaftaran', 'type' => 'code', 'activeSort' => $activeSort, 'activeDir' => $activeDir])
                    @include('admin._th-sort', ['col' => 'student_name', 'label' => 'Calon siswa', 'type' => 'text', 'activeSort' => $activeSort, 'activeDir' => $activeDir])
                    @include('admin._th-sort', ['col' => 'parent_name', 'label' => 'Orang tua / wali', 'type' => 'text', 'activeSort' => $activeSort, 'activeDir' => $activeDir])
                    @include('admin._th-sort', ['col' => 'stage', 'label' => 'Tahap', 'type' => 'stage', 'activeSort' => $activeSort, 'activeDir' => $activeDir])
                    @include('admin._th-sort', ['col' => 'docs', 'label' => 'Berkas', 'type' => 'docs', 'activeSort' => $activeSort, 'activeDir' => $activeDir])
                    @include('admin._th-sort', ['col' => 'status', 'label' => 'Status', 'type' => 'text', 'activeSort' => $activeSort, 'activeDir' => $activeDir])
                    @include('admin._th-sort', ['col' => 'created_at', 'label' => 'Daftar', 'type' => 'date', 'activeSort' => $activeSort, 'activeDir' => $activeDir])
                    <th class="right">Aksi</th>
                </tr>
                <tr class="table-filter-row">
                    <th>
                        <select name="school"
                                form="ppdbAllFilterForm"
                                data-auto-submit
                                aria-label="Filter sekolah"
                                class="col-filter-select {{ $filters['school'] > 0 ? 'has-value' : '' }}">
                            <option value="">Semua</option>
                            @foreach ($schools as $s)
                                <option value="{{ $s->id }}" @selected($filters['school'] === $s->id)>{{ $s->name }}</option>
                            @endforeach
                        </select>
                    </th>
                    <th>
                        <input type="text"
                               name="reg_number"
                               form="ppdbAllFilterForm"
                               value="{{ $filters['reg_number'] }}"
                               placeholder="Kode..."
                               aria-label="Filter nomor pendaftaran"
                               class="col-filter-input {{ $filters['reg_number'] !== '' ? 'has-value' : '' }}">
                    </th>
                    <th>
                        <input type="text"
                               name="student_name"
                               form="ppdbAllFilterForm"
                               value="{{ $filters['student_name'] }}"
                               placeholder="Nama siswa..."
                               aria-label="Filter nama calon siswa"
                               class="col-filter-input {{ $filters['student_name'] !== '' ? 'has-value' : '' }}">
                    </th>
                    <th>
                        <input type="text"
                               name="parent_name"
                               form="ppdbAllFilterForm"
                               value="{{ $filters['parent_name'] }}"
                               placeholder="Nama / HP..."
                               aria-label="Filter orang tua atau wali"
                               class="col-filter-input {{ $filters['parent_name'] !== '' ? 'has-value' : '' }}">
                    </th>
                    <th>
                        <select name="stage"
                                form="ppdbAllFilterForm"
                                data-auto-submit
                                aria-label="Filter tahap"
                                class="col-filter-select {{ $filters['stage'] !== '' ? 'has-value' : '' }}">
                            <option value="">Semua</option>
                            @foreach ($stages as $n => $label)
                                <option value="{{ $n }}" @selected($filters['stage'] === (string) $n)>{{ $n }}. {{ $label }}</option>
                            @endforeach
                        </select>
                    </th>
                    <th>
                        <select name="docs"
                                form="ppdbAllFilterForm"
                                data-auto-submit
                                aria-label="Filter kelengkapan berkas"
                                class="col-filter-select {{ $filters['docs'] !== '' ? 'has-value' : '' }}">
                            <option value="">Semua</option>
                            @foreach ($docFilters as $key => $label)
                                <option value="{{ $key }}" @selected($filters['docs'] === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </th>
                    <th>
                        <select name="status"
                                form="ppdbAllFilterForm"
                                data-auto-submit
                                aria-label="Filter status"
                                class="col-filter-select {{ $filters['status'] !== '' ? 'has-value' : '' }}">
                            <option value="">Semua</option>
                            @foreach ($statuses as $key => $label)
                                <option value="{{ $key }}" @selected($filters['status'] === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </th>
                    <th>
                        <input type="date"
                               name="date"
                               form="ppdbAllFilterForm"
                               data-auto-submit
                               value="{{ $filters['date'] }}"
                               aria-label="Filter tanggal daftar"
                               class="col-filter-input {{ $filters['date'] !== '' ? 'has-value' : '' }}">
                    </th>
                    <th class="right">
                        <div class="col-filter-actions">
                            <button type="submit" form="ppdbAllFilterForm" class="btn-col-go">Filter</button>
                        </div>
                    </th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $r)
                    <tr>
                        <td><strong>{{ $r->school?->name ?? '-' }}</strong></td>
                        <td><span class="pill-badge pill-neutral">{{ $r->reg_number }}</span></td>
                        <td><strong class="cell-title">{{ $r->student_name }}</strong></td>
                        <td>{{ $r->parent_name }}<br><small>{{ $r->parent_phone }}</small></td>
                        <td><span class="badge stage-{{ $r->stage }}">{{ $r->stage }}. {{ $r->stageLabel() }}</span></td>
                        <td>
                            @if ($r->docs_verified)
                                <span class="badge s-diterima">Lengkap</span>
                            @elseif ($r->docsComplete())
                                <span class="badge s-diproses">Perlu dicek</span>
                            @else
                                <span class="badge s-ditolak">Kurang</span>
                            @endif
                        </td>
                        <td><span class="badge s-{{ $r->status }}">{{ $r->statusLabel() }}</span></td>
                        <td>{{ $r->created_at->format('d/m/Y') }}</td>
                        <td class="right actions-cell">
                            <a class="btn-action-edit" href="{{ route('admin.ppdb.show', $r->id) }}">Detail →</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="muted" style="text-align: center; padding: 2.5rem;">
                            @if ($totalAll > 0 && $hasActiveFilters)
                                Tidak ada pendaftar yang cocok dengan filter saat ini.
                                <div style="margin-top:.75rem">
                                    <a class="btn btn-sm" href="{{ $resetUrl }}">Reset Semua Filter</a>
                                </div>
                            @else
                                Belum ada pendaftar.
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
