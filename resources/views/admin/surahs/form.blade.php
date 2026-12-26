@extends('layouts.admin')

@section('title', $surah ? 'Ubah Target Hafalan Surah' : 'Tambah Target Hafalan Surah')

@section('content')
<div class="page-head">
    <h1>{{ $surah ? 'Ubah' : 'Tambah' }} Target Hafalan Surah <small>· {{ $school->name }}</small></h1>
    <a href="{{ route('admin.surahs.index') }}">← Kembali ke Hafalan Surah</a>
</div>

<form method="post"
      class="panel"
      action="{{ $surah ? route('admin.surahs.update', $surah->id) : route('admin.surahs.store') }}">
    @csrf
    @if ($surah) @method('PUT') @endif

    <div class="form-grid-2">
        <div class="field">
            <label for="grade">Kelas / Tingkat *</label>
            <input id="grade"
                   type="text"
                   name="grade"
                   list="gradeList"
                   required
                   maxlength="60"
                   value="{{ old('grade', $surah?->grade ?? ($defaultGrade ?? '')) }}"
                   placeholder="Contoh: Kelas VII, Kelas I, Kelompok A">
            <datalist id="gradeList">
                @foreach ($gradeSuggestions as $g)
                    <option value="{{ $g }}"></option>
                @endforeach
            </datalist>
            <small>Pilih dari saran sesuai jenjang atau ketik nama kelas lainnya.</small>
        </div>

        <div class="field">
            <label for="semester">Semester *</label>
            <input id="semester"
                   type="text"
                   name="semester"
                   list="semesterList"
                   required
                   maxlength="40"
                   value="{{ old('semester', $surah?->semester ?? ($defaultSemester ?? '')) }}"
                   placeholder="Contoh: Semester Ganjil, Semester Genap">
            <datalist id="semesterList">
                @foreach ($semesterSuggestions as $sem)
                    <option value="{{ $sem }}"></option>
                @endforeach
            </datalist>
        </div>
    </div>

    <div class="form-grid-2">
        <div class="field">
            <label for="surah_number">Nomor Surah (Q.S.) *</label>
            <input id="surah_number"
                   type="number"
                   name="surah_number"
                   min="1"
                   max="114"
                   required
                   value="{{ old('surah_number', $surah?->surah_number) }}"
                   placeholder="1 sampai 114 (contoh: 93 untuk Adh-Duha)">
        </div>

        <div class="field">
            <label for="name">Nama Surah (Latin) *</label>
            <input id="name"
                   type="text"
                   name="name"
                   required
                   maxlength="120"
                   value="{{ old('name', $surah?->name) }}"
                   placeholder="Contoh: Adh-Duha, Al-Mulk, Al-Fatihah">
        </div>
    </div>

    <div class="form-grid-2">
        <div class="field">
            <label for="arabic_name">Nama Surah (Arab)</label>
            <input id="arabic_name"
                   type="text"
                   name="arabic_name"
                   dir="rtl"
                   maxlength="120"
                   value="{{ old('arabic_name', $surah?->arabic_name) }}"
                   placeholder="Contoh: الضحى">
            <small>Opsional. Ditampilkan sebagai aksen kaligrafi pada kartu surah di situs publik.</small>
        </div>

        <div class="field">
            <label for="meaning">Arti Surah</label>
            <input id="meaning"
                   type="text"
                   name="meaning"
                   maxlength="180"
                   value="{{ old('meaning', $surah?->meaning) }}"
                   placeholder="Contoh: Waktu Dhuha, Kerajaan, Pembukaan">
        </div>
    </div>

    <div class="form-grid-2">
        <div class="field">
            <label for="juz">Juz</label>
            <input id="juz"
                   type="text"
                   name="juz"
                   list="juzList"
                   maxlength="30"
                   value="{{ old('juz', $surah?->juz) }}"
                   placeholder="Contoh: Juz 30, Juz 29, Juz 1">
            <datalist id="juzList">
                @foreach ($juzSuggestions as $j)
                    <option value="{{ $j }}"></option>
                @endforeach
            </datalist>
        </div>

        <div class="field">
            <label for="ayat_count">Jumlah Ayat</label>
            <input id="ayat_count"
                   type="number"
                   name="ayat_count"
                   min="1"
                   max="300"
                   value="{{ old('ayat_count', $surah?->ayat_count) }}"
                   placeholder="Contoh: 11">
        </div>
    </div>

    <div class="field">
        <label for="verses_text">Teks Ayat Arab (Opsional — untuk Mode Baca &amp; Hafalan)</label>
        <textarea id="verses_text"
                  name="verses_text"
                  dir="rtl"
                  rows="8"
                  maxlength="60000"
                  style="font-size:1.15rem; line-height:2;"
                  placeholder="Tempel teks ayat Arab di sini, pisahkan tiap ayat dengan baris baru...">{{ old('verses_text', $surah?->verses_text) }}</textarea>
        <small>Satu baris per ayat/potongan bacaan. Jika diisi, siswa dan orang tua dapat mengklik kartu surah untuk membaca penuh maupun berlatih dengan Mode Hafalan.</small>
    </div>

    <div class="form-grid-2">
        <div class="field">
            <label for="notes">Catatan / Panduan Guru (Opsional)</label>
            <input id="notes"
                   type="text"
                   name="notes"
                   maxlength="1000"
                   value="{{ old('notes', $surah?->notes) }}"
                   placeholder="Contoh: Target setoran bulan Oktober, fokus tajwid ikhfa">
        </div>

        <div class="field">
            <label for="sort">Urutan Tampil (per Kelas &amp; Semester)</label>
            <input id="sort"
                   type="number"
                   name="sort"
                   min="0"
                   max="9999"
                   value="{{ old('sort', $surah?->sort ?? $nextSort) }}">
            <small>Mulai dari 1 pada setiap kombinasi Kelas &amp; Semester. Kosongkan untuk otomatis melanjutkan nomor terakhir.</small>
        </div>
    </div>

    <div style="display:flex; gap:.75rem; align-items:center; margin-top:.5rem;">
        <button type="submit" class="btn">Simpan Surah</button>
        <a href="{{ route('admin.surahs.index') }}">Batal</a>
    </div>
</form>

@if (! $surah)
<script>
document.addEventListener('DOMContentLoaded', function () {
    var gradeInput = document.getElementById('grade');
    var semInput = document.getElementById('semester');
    var sortInput = document.getElementById('sort');
    if (!gradeInput || !semInput || !sortInput) return;

    var nextMap = @json($nextSortByGroup ?? []);
    var sortTouched = {{ old('sort') !== null ? 'true' : 'false' }};

    sortInput.addEventListener('input', function () {
        sortTouched = sortInput.value.trim() !== '';
    });

    function suggestSort() {
        if (sortTouched) return;
        var key = gradeInput.value.trim().toLowerCase() + '|' + semInput.value.trim().toLowerCase();
        sortInput.value = String(nextMap[key] || 1);
    }

    gradeInput.addEventListener('input', suggestSort);
    gradeInput.addEventListener('change', suggestSort);
    semInput.addEventListener('input', suggestSort);
    semInput.addEventListener('change', suggestSort);
});
</script>
@endif
@endsection
