@extends('layouts.admin')

@section('title', $rule ? 'Ubah Aturan Tata Tertib' : 'Tambah Aturan Tata Tertib')

@section('content')
<div class="page-head">
    <h1>{{ $rule ? 'Ubah' : 'Tambah' }} Aturan Tata Tertib <small>· {{ $school->name }}</small></h1>
    <a href="{{ route('admin.rules.index') }}">← Kembali ke Tata Tertib</a>
</div>

<form method="post"
      class="panel"
      action="{{ $rule ? route('admin.rules.update', $rule->id) : route('admin.rules.store') }}">
    @csrf
    @if ($rule) @method('PUT') @endif

    <div class="form-grid-2">
        <div class="field">
            <label for="component">Komponen *</label>
            <input id="component"
                   type="text"
                   name="component"
                   list="componentList"
                   required
                   maxlength="100"
                   value="{{ old('component', $rule?->component ?? ($defaultComponent ?? '')) }}"
                   placeholder="Contoh: Kedisiplinan, Kerapian, Akhlak dan Perilaku, Kebersihan">
            <datalist id="componentList">
                @foreach ($componentSuggestions as $comp)
                    <option value="{{ $comp }}"></option>
                @endforeach
            </datalist>
            <small>Pilih dari saran yang sudah ada agar otomatis dikelompokkan, atau ketik nama komponen baru.</small>
        </div>

        <div class="field">
            <label for="category">Sub-kategori *</label>
            <input id="category"
                   type="text"
                   name="category"
                   list="categoryList"
                   required
                   maxlength="150"
                   value="{{ old('category', $rule?->category) }}"
                   placeholder="Contoh: Keterlambatan, Ketidakhadiran, Kerapian Berpakaian">
            <datalist id="categoryList">
                @foreach ($categorySuggestions as $cat)
                    <option value="{{ $cat }}"></option>
                @endforeach
            </datalist>
            <small>Sub-bagian di dalam komponen tersebut.</small>
        </div>
    </div>

    <div class="field">
        <label for="violation">Bentuk Pelanggaran *</label>
        <textarea id="violation"
                  name="violation"
                  rows="3"
                  required
                  maxlength="1000"
                  placeholder="Contoh: Terlambat lebih dari 10 menit tanpa keterangan">{{ old('violation', $rule?->violation) }}</textarea>
    </div>

    <div class="field">
        <label for="sanction">Sanksi / Tindakan *</label>
        <textarea id="sanction"
                  name="sanction"
                  rows="3"
                  required
                  maxlength="1000"
                  placeholder="Contoh: Sanksi / tugas dari guru piket atau wali kelas">{{ old('sanction', $rule?->sanction) }}</textarea>
    </div>

    <div class="form-grid-2">
        <div class="field">
            <label for="score">Skor Poin Pelanggaran *</label>
            <input id="score"
                   type="number"
                   name="score"
                   min="0"
                   max="1000"
                   required
                   value="{{ old('score', $rule?->score ?? 5) }}">
            <small>Warna di situs publik otomatis menyesuaikan skor: 0–15 (Ringan), 16–45 (Sedang), 46–75 (Berat), 76–100 (Sangat berat).</small>
        </div>

        <div class="field">
            <label for="sort">Urutan Tampil (per Komponen)</label>
            <input id="sort"
                   type="number"
                   name="sort"
                   min="0"
                   max="9999"
                   value="{{ old('sort', $rule?->sort ?? $nextSort) }}">
            <small>Urutan dihitung mulai dari 1 pada masing-masing komponen. Kosongkan untuk otomatis memakai nomor terakhir komponen tersebut.</small>
        </div>
    </div>

    <div style="display:flex; gap:.75rem; align-items:center; margin-top:.5rem;">
        <button type="submit" class="btn">Simpan Aturan</button>
        <a href="{{ route('admin.rules.index') }}">Batal</a>
    </div>
</form>

@if (! $rule)
<script>
document.addEventListener('DOMContentLoaded', function () {
    var compInput = document.getElementById('component');
    var sortInput = document.getElementById('sort');
    if (!compInput || !sortInput) return;

    var nextMap = @json($nextSortByComponent ?? []);
    var sortTouched = {{ old('sort') !== null ? 'true' : 'false' }};

    sortInput.addEventListener('input', function () {
        sortTouched = sortInput.value.trim() !== '';
    });

    function suggestSort() {
        if (sortTouched) return;
        var key = compInput.value.trim().toLowerCase();
        sortInput.value = String(nextMap[key] || 1);
    }

    compInput.addEventListener('input', suggestSort);
    compInput.addEventListener('change', suggestSort);
});
</script>
@endif
@endsection
