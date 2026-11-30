@extends('layouts.admin')

@section('title', 'Pengaturan Sekolah')

@section('content')
<style>
    .mnt-help { margin: 0 0 1.1rem; font-size: .88rem; color: var(--muted, #64748b); line-height: 1.55; }
    .mnt-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: .75rem; margin-bottom: 1.25rem; }
    .mnt-item {
        display: flex; align-items: center; justify-content: space-between; gap: .8rem;
        padding: .8rem 1rem; border-radius: 12px; border: 1px solid var(--line, #e2e8f0);
        background: #fff; cursor: pointer; transition: border-color .15s, background .15s;
    }
    .mnt-item:has(input:checked) {
        border-color: #f59e0b;
        background: #fffbeb;
    }
    .mnt-info { min-width: 0; }
    .mnt-name { display: block; font-weight: 700; font-size: .9rem; color: #0f172a; line-height: 1.3; }
    .mnt-state { display: block; margin-top: .18rem; font-size: .75rem; font-weight: 600; color: #64748b; }
    .mnt-item:has(input:checked) .mnt-state { color: #b45309; }
    .mnt-switch { position: relative; flex: none; width: 44px; height: 24px; }
    .mnt-switch input { position: absolute; opacity: 0; width: 0; height: 0; }
    .mnt-slider {
        position: absolute; inset: 0; border-radius: 999px; background: #cbd5e1; transition: background .2s;
    }
    .mnt-slider::before {
        content: ""; position: absolute; left: 3px; top: 3px; width: 18px; height: 18px;
        border-radius: 50%; background: #fff; box-shadow: 0 1px 3px rgba(0, 0, 0, .2); transition: transform .2s;
    }
    .mnt-switch input:checked + .mnt-slider { background: #d97706; }
    .mnt-switch input:checked + .mnt-slider::before { transform: translateX(20px); }
    .mnt-switch input:focus-visible + .mnt-slider { outline: 3px solid #f5b800; outline-offset: 2px; }
</style>

<div class="page-head">
    <h1>Pengaturan — {{ $school->name }}</h1>
</div>

<form method="post" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
    @csrf @method('PUT')

    @foreach ($groups as $title => $fields)
        <fieldset class="panel">
            <legend>{{ $title }}</legend>
            @include('admin._fields', ['fields' => $fields, 'model' => $school])
        </fieldset>
    @endforeach

    @php
        $mntOptions = $school->maintenanceOptions();
        $mntSelected = old('maintenance_pages', $school->maintenance_pages ?? []);
        if (! is_array($mntSelected)) {
            $mntSelected = [];
        }
    @endphp
    <fieldset class="panel" id="mode-pemeliharaan">
        <legend>Mode Pemeliharaan Halaman</legend>
        <p class="mnt-help">
            Aktifkan saklar di bawah saat Anda sedang memperbaiki halaman tertentu. Pengunjung publik akan melihat pemberitahuan
            <strong>"Sedang Dalam Pemeliharaan"</strong>, sedangkan <strong>Admin yang sedang login tetap dapat membuka halaman aslinya</strong> untuk mengecek hasil perbaikan.
        </p>

        <div class="mnt-grid">
            @foreach ($mntOptions as $key => $label)
                @php $isOn = in_array($key, $mntSelected, true); @endphp
                <label class="mnt-item">
                    <span class="mnt-info">
                        <span class="mnt-name">{{ $label }}</span>
                        <span class="mnt-state" data-mnt-state>{{ $isOn ? 'Dalam pemeliharaan' : 'Aktif normal' }}</span>
                    </span>
                    <span class="mnt-switch">
                        <input type="checkbox" name="maintenance_pages[]" value="{{ $key }}" @checked($isOn) data-mnt-toggle>
                        <span class="mnt-slider" aria-hidden="true"></span>
                    </span>
                </label>
            @endforeach
        </div>

        <div class="field">
            <label for="f_maintenance_message">Pesan pemberitahuan khusus (opsional)</label>
            <textarea id="f_maintenance_message" name="maintenance_message" rows="2" maxlength="500"
                      placeholder="Contoh: Kami sedang memperbarui halaman berita dan dokumentasi kegiatan terbaru. Silakan kembali beberapa saat lagi.">{{ old('maintenance_message', $school->maintenance_message) }}</textarea>
            <small>Kosongkan untuk menggunakan pesan pemberitahuan standar yang rapi.</small>
        </div>
    </fieldset>

    <button type="submit" class="btn">Simpan semua</button>
</form>

<script>
    (function () {
        document.querySelectorAll('[data-mnt-toggle]').forEach(function (cb) {
            cb.addEventListener('change', function () {
                var state = cb.closest('.mnt-item').querySelector('[data-mnt-state]');
                if (state) state.textContent = cb.checked ? 'Dalam pemeliharaan' : 'Aktif normal';
            });
        });
    })();
</script>
@endsection
