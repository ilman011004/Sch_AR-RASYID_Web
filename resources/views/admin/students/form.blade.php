@extends('layouts.admin')

@section('title', $student ? 'Ubah Data Siswa' : 'Tambah Siswa')

@section('content')
@php
    $selectedParentId = old('student_parent_id', $student?->student_parent_id ?? ($preselectedParent ?: ''));
    $parentMode = old('parent_mode', $selectedParentId ? 'existing' : ($parents->isEmpty() && ! $student ? 'new' : 'existing'));
@endphp

<div class="page-head">
    <h1>{{ $student ? 'Ubah' : 'Tambah' }} Data Siswa <small>· {{ $school->name }}</small></h1>
    <a href="{{ route('admin.students.index') }}">← Kembali ke Data Siswa</a>
</div>

@if ($student?->registration)
    <div class="flash ok" style="display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:.6rem;">
        <span>Siswa ini disalin dari pendaftaran PPDB <strong>{{ $student->registration->reg_number }}</strong> (Tahun {{ $student->registration->year }}).</span>
        <a href="{{ route('admin.ppdb.show', $student->registration->id) }}" style="font-weight:700;">Lihat arsip PPDB →</a>
    </div>
@endif

<form method="post"
      enctype="multipart/form-data"
      action="{{ $student ? route('admin.students.update', $student->id) : route('admin.students.store') }}">
    @csrf

    <fieldset class="panel">
        <legend>Identitas Sekolah &amp; Status</legend>
        <div class="form-grid-2">
            <div class="field">
                <label for="nis">NIS (Nomor Induk Sekolah)</label>
                <input id="nis" type="text" name="nis" maxlength="30" value="{{ old('nis', $student?->nis) }}" placeholder="Opsional, misal: 2026001">
            </div>
            <div class="field">
                <label for="nisn">NISN</label>
                <input id="nisn" type="text" name="nisn" maxlength="20" value="{{ old('nisn', $student?->nisn) }}" placeholder="Opsional, 10 digit NISN">
            </div>
            <div class="field">
                <label for="class_name">Kelas / Rombel</label>
                <input id="class_name" type="text" name="class_name" maxlength="50" value="{{ old('class_name', $student?->class_name) }}" placeholder="Contoh: TK-A, 1A, VII-B, X IPA 1">
            </div>
            <div class="field">
                <label for="entry_year">Tahun Masuk</label>
                <input id="entry_year" type="number" name="entry_year" min="1990" max="2100" value="{{ old('entry_year', $student?->entry_year ?? now()->year) }}">
            </div>
            <div class="field">
                <label for="status">Status Siswa</label>
                <select id="status" name="status" required>
                    @foreach ($statuses as $k => $lbl)
                        <option value="{{ $k }}" @selected(old('status', $student?->status ?? 'aktif') === $k)>{{ $lbl }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </fieldset>

    <fieldset class="panel">
        <legend>Data Diri Siswa (Sesuai Inti Formulir PPDB)</legend>
        <div class="form-grid-2">
            <div class="field">
                <label for="name">Nama Lengkap Siswa *</label>
                <input id="name" type="text" name="name" required maxlength="150" value="{{ old('name', $student?->name) }}">
            </div>
            <div class="field">
                <label for="nik">NIK</label>
                <input id="nik" type="text" name="nik" maxlength="20" value="{{ old('nik', $student?->nik) }}" placeholder="16 digit NIK sesuai KK">
            </div>
            <div class="field">
                <label for="gender">Jenis Kelamin *</label>
                <select id="gender" name="gender" required>
                    @foreach ($genders as $k => $lbl)
                        <option value="{{ $k }}" @selected(old('gender', $student?->gender ?? 'L') === $k)>{{ $lbl }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label for="religion">Agama</label>
                <input id="religion" type="text" name="religion" maxlength="30" value="{{ old('religion', $student?->religion ?? 'Islam') }}">
            </div>
            <div class="field">
                <label for="birth_place">Tempat Lahir</label>
                <input id="birth_place" type="text" name="birth_place" maxlength="100" value="{{ old('birth_place', $student?->birth_place) }}">
            </div>
            <div class="field">
                <label for="birth_date">Tanggal Lahir</label>
                <input id="birth_date" type="date" name="birth_date" value="{{ old('birth_date', $student?->birth_date?->format('Y-m-d')) }}">
            </div>
            <div class="field">
                <label for="previous_school">Asal Sekolah</label>
                <input id="previous_school" type="text" name="previous_school" maxlength="150" value="{{ old('previous_school', $student?->previous_school) }}">
            </div>
        </div>

        <div class="field">
            <label for="address">Alamat Tempat Tinggal</label>
            <textarea id="address" name="address" rows="3" maxlength="1000">{{ old('address', $student?->address) }}</textarea>
        </div>

        <div class="field upload">
            <label for="photo">Pas Foto Siswa (Privat, hanya terlihat di panel admin)</label>
            @if ($student?->photo)
                <img src="{{ route('admin.students.photo', $student->id) }}" alt="Pas foto {{ $student->name }}" class="thumb">
                <label class="check" style="margin-bottom:.6rem;">
                    <input type="checkbox" name="remove_photo" value="1">
                    Hapus foto saat ini
                </label>
            @endif
            <div class="upload-row">
                <input id="photo" type="file" name="photo" accept="image/jpeg,image/png,image/webp" class="upload-input"
                       onchange="document.getElementById('photoName').textContent = this.files[0]?.name || 'Belum ada berkas dipilih'">
                <label for="photo" class="upload-btn">Pilih Pas Foto</label>
                <span id="photoName" class="upload-name">JPG, PNG, atau WebP (maks. 2 MB)</span>
            </div>
        </div>

        <div class="field">
            <label for="notes">Catatan Tambahan (Internal)</label>
            <textarea id="notes" name="notes" rows="2" maxlength="1000">{{ old('notes', $student?->notes) }}</textarea>
        </div>
    </fieldset>

    <fieldset class="panel">
        <legend>Orang Tua / Wali</legend>

        <div class="field">
            <div style="display:flex; flex-wrap:wrap; gap:1rem; margin-bottom:.6rem;">
                <label class="check">
                    <input type="radio" name="parent_mode" value="existing" @checked($parentMode === 'existing') onchange="toggleParentMode()">
                    Pilih dari Data Orang Tua yang sudah ada
                </label>
                <label class="check">
                    <input type="radio" name="parent_mode" value="new" @checked($parentMode === 'new') onchange="toggleParentMode()">
                    + Buat Data Orang Tua Baru sekaligus
                </label>
                <label class="check">
                    <input type="radio" name="parent_mode" value="none" @checked($parentMode === 'none') onchange="toggleParentMode()">
                    Kosongkan dulu
                </label>
            </div>
        </div>

        <div id="parentExistingBox" class="field" @if ($parentMode !== 'existing') hidden @endif>
            <label for="student_parent_id">Pilih Orang Tua / Wali</label>
            <select id="student_parent_id" name="student_parent_id">
                <option value="">— belum dipilih —</option>
                @foreach ($parents as $p)
                    <option value="{{ $p->id }}" @selected((string) $selectedParentId === (string) $p->id)>
                        {{ $p->displayLabel() }}
                    </option>
                @endforeach
            </select>
            @if ($student?->parent)
                <small>
                    Ingin mengubah detail lengkap Ayah/Ibu/Wali?
                    <a href="{{ route('admin.parents.edit', $student->parent->id) }}">Ubah di Data Orang Tua →</a>
                </small>
            @endif
        </div>

        <div id="parentNewBox" @if ($parentMode !== 'new') hidden @endif>
            <div class="form-grid-2">
                <div class="field">
                    <label for="new_father_name">Nama Ayah</label>
                    <input id="new_father_name" type="text" name="new_father_name" maxlength="150" value="{{ old('new_father_name') }}">
                </div>
                <div class="field">
                    <label for="new_father_job">Pekerjaan Ayah</label>
                    <input id="new_father_job" type="text" name="new_father_job" maxlength="150" value="{{ old('new_father_job') }}">
                </div>
                <div class="field">
                    <label for="new_mother_name">Nama Ibu</label>
                    <input id="new_mother_name" type="text" name="new_mother_name" maxlength="150" value="{{ old('new_mother_name') }}">
                </div>
                <div class="field">
                    <label for="new_mother_job">Pekerjaan Ibu</label>
                    <input id="new_mother_job" type="text" name="new_mother_job" maxlength="150" value="{{ old('new_mother_job') }}">
                </div>
                <div class="field">
                    <label for="new_guardian_name">Nama Wali (Opsional)</label>
                    <input id="new_guardian_name" type="text" name="new_guardian_name" maxlength="150" value="{{ old('new_guardian_name') }}">
                </div>
                <div class="field">
                    <label for="new_phone">Nomor HP / WhatsApp</label>
                    <input id="new_phone" type="text" name="new_phone" maxlength="30" value="{{ old('new_phone') }}" placeholder="Contoh: 081234567890">
                </div>
                <div class="field">
                    <label for="new_email">Email Orang Tua (Opsional)</label>
                    <input id="new_email" type="email" name="new_email" maxlength="150" value="{{ old('new_email') }}">
                </div>
            </div>
            <small class="muted">Detail tambahan (NIK, pendidikan, penghasilan) bisa dilengkapi kapan saja di menu Data Orang Tua.</small>
        </div>
    </fieldset>

    <div style="display:flex; gap:.75rem; align-items:center;">
        <button type="submit" class="btn">Simpan Data Siswa</button>
        <a href="{{ route('admin.students.index') }}">Batal</a>
    </div>
</form>

<script>
function toggleParentMode() {
    var checked = document.querySelector('input[name="parent_mode"]:checked');
    var mode = checked ? checked.value : 'existing';
    document.getElementById('parentExistingBox').hidden = mode !== 'existing';
    document.getElementById('parentNewBox').hidden = mode !== 'new';
}
</script>
@endsection
