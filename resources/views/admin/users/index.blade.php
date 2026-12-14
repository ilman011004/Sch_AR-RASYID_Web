@extends('layouts.admin')

@section('title', 'Akun Pengguna')

@section('content')
@php
    $resetUrl = route('admin.users.index');
@endphp

<div class="admin-page-header">
    <div class="admin-page-header-info">
        <div class="admin-page-icon" style="background: rgba(139, 92, 246, 0.16); color: #8b5cf6;">
            👥
        </div>
        <div>
            <div class="admin-page-title-row">
                <h1>Akun Pengguna</h1>
                <span class="badge-total">{{ $users->count() }} Akun</span>
            </div>
            <p class="admin-page-desc">Kelola hak akses akun administrator, operator, dan pengelola sekolah</p>
        </div>
    </div>
    <a class="btn btn-add" href="{{ route('admin.users.create') }}">
        <span>+ Tambah Akun Baru</span>
    </a>
</div>

<form id="usersFilterForm" method="get" action="{{ $resetUrl }}" data-table-filter>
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
                       form="usersFilterForm"
                       value="{{ $filters['q'] }}"
                       placeholder="Cari cepat nama atau email akun...">
            </div>
            <button type="submit" form="usersFilterForm" class="btn-filter-apply">Terapkan</button>
            @if ($hasActiveFilters)
                <a href="{{ $resetUrl }}" class="btn-filter-reset">✕ Reset</a>
            @endif
        </div>
        <div class="table-card-stat">
            Menampilkan <strong>{{ $users->count() }}</strong> dari <strong>{{ $totalAll }}</strong> akun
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
                    @include('admin._th-sort', ['col' => 'name', 'label' => 'Nama', 'type' => 'text', 'activeSort' => $activeSort, 'activeDir' => $activeDir])
                    @include('admin._th-sort', ['col' => 'email', 'label' => 'Email', 'type' => 'text', 'activeSort' => $activeSort, 'activeDir' => $activeDir])
                    @include('admin._th-sort', ['col' => 'role', 'label' => 'Peran', 'type' => 'text', 'activeSort' => $activeSort, 'activeDir' => $activeDir])
                    @include('admin._th-sort', ['col' => 'school', 'label' => 'Sekolah', 'type' => 'text', 'activeSort' => $activeSort, 'activeDir' => $activeDir])
                    @include('admin._th-sort', ['col' => 'is_active', 'label' => 'Status', 'type' => 'bool', 'activeSort' => $activeSort, 'activeDir' => $activeDir])
                    <th class="right">Aksi</th>
                </tr>
                <tr class="table-filter-row">
                    <th>
                        <input type="text"
                               name="name"
                               form="usersFilterForm"
                               value="{{ $filters['name'] }}"
                               placeholder="Filter nama..."
                               aria-label="Filter nama akun"
                               class="col-filter-input {{ $filters['name'] !== '' ? 'has-value' : '' }}">
                    </th>
                    <th>
                        <input type="text"
                               name="email"
                               form="usersFilterForm"
                               value="{{ $filters['email'] }}"
                               placeholder="Filter email..."
                               aria-label="Filter email akun"
                               class="col-filter-input {{ $filters['email'] !== '' ? 'has-value' : '' }}">
                    </th>
                    <th>
                        @if ($isSuper)
                            <select name="role"
                                    form="usersFilterForm"
                                    data-auto-submit
                                    aria-label="Filter peran"
                                    class="col-filter-select {{ $filters['role'] !== '' ? 'has-value' : '' }}">
                                <option value="">Semua peran</option>
                                @foreach ($roles as $key => $label)
                                    <option value="{{ $key }}" @selected($filters['role'] === $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                        @endif
                    </th>
                    <th>
                        @if ($isSuper)
                            <select name="school"
                                    form="usersFilterForm"
                                    data-auto-submit
                                    aria-label="Filter sekolah"
                                    class="col-filter-select {{ $filters['school'] !== '' ? 'has-value' : '' }}">
                                <option value="">Semua</option>
                                <option value="none" @selected($filters['school'] === 'none')>Semua Sekolah (Yayasan)</option>
                                @foreach ($schools as $s)
                                    <option value="{{ $s->id }}" @selected($filters['school'] === (string) $s->id)>{{ $s->name }}</option>
                                @endforeach
                            </select>
                        @endif
                    </th>
                    <th>
                        <select name="is_active"
                                form="usersFilterForm"
                                data-auto-submit
                                aria-label="Filter status akun"
                                class="col-filter-select {{ $filters['isActive'] !== '' ? 'has-value' : '' }}">
                            <option value="">Semua</option>
                            <option value="1" @selected($filters['isActive'] === '1')>Aktif</option>
                            <option value="0" @selected($filters['isActive'] === '0')>Nonaktif</option>
                        </select>
                    </th>
                    <th class="right">
                        <div class="col-filter-actions">
                            <button type="submit" form="usersFilterForm" class="btn-col-go">Filter</button>
                        </div>
                    </th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $u)
                    <tr>
                        <td>
                            <strong class="cell-title">{{ $u->name }}</strong>
                        </td>
                        <td><span class="cell-text">{{ $u->email }}</span></td>
                        <td>
                            <span class="pill-badge pill-purple">{{ $u->roleLabel() }}</span>
                        </td>
                        <td>
                            <span class="cell-text">{{ $u->school?->name ?? 'Semua Sekolah' }}</span>
                        </td>
                        <td>
                            @if ($u->is_active)
                                <span class="pill-badge pill-green"><span class="dot"></span> Aktif</span>
                            @else
                                <span class="pill-badge pill-gray"><span class="dot"></span> Nonaktif</span>
                            @endif
                        </td>
                        <td class="right actions-cell">
                            <div class="actions-group">
                                <a class="btn-action-edit" href="{{ route('admin.users.edit', $u) }}" title="Ubah Akun">
                                    <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                    <span>Ubah</span>
                                </a>
                                @unless ($u->is(auth()->user()))
                                    <form method="post" action="{{ route('admin.users.destroy', $u) }}" onsubmit="return confirm('Hapus akun ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn-action-delete" title="Hapus Akun">
                                            <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            <span>Hapus</span>
                                        </button>
                                    </form>
                                @endunless
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="muted" style="text-align: center; padding: 2.5rem;">
                            @if ($totalAll > 0 && $hasActiveFilters)
                                Tidak ada akun yang cocok dengan filter saat ini.
                                <div style="margin-top:.75rem">
                                    <a class="btn btn-sm" href="{{ $resetUrl }}">Reset Semua Filter</a>
                                </div>
                            @else
                                Belum ada akun pengguna.
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
