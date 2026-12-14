@extends('layouts.admin')

@section('title', $parent ? 'Ubah Data Orang Tua / Wali' : 'Tambah Orang Tua / Wali')

@section('content')
<div class="page-head">
    <h1>{{ $parent ? 'Ubah' : 'Tambah' }} Data Orang Tua / Wali <small>· {{ $school->name }}</small></h1>
    <a href="{{ route('admin.parents.index') }}">← Kembali ke Data Orang Tua</a>
</div>

@if ($parent)
    <div class="panel" style="display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:.75rem;">
        <div>
            <strong>Anak (Siswa) Terhubung ({{ $parent->students->count() }})</strong>
            @if ($parent->students->isNotEmpty())
                <div style="display:flex; flex-wrap:wrap; gap:.4rem; margin-top:.45rem;">
                    @foreach ($parent->students as $child)
                        <a href="{{ route('admin.students.edit', $child->id) }}" class="pill-badge pill-teal" style="text-decoration:none;">
                            {{ $child->name }}@if ($child->class_name) · {{ $child->class_name }}@endif ({{ $child->statusLabel() }})
                        </a>
                    @endforeach
                </div>
            @else
                <div class="small muted" style="margin-top:.2rem;">Belum ada siswa yang ditautkan ke orang tua ini.</div>
            @endif
        </div>
        <a class="btn btn-sm" href="{{ route('admin.students.create', ['parent_id' => $parent->id]) }}">
            + Tambah Anak (Siswa)
        </a>
    </div>
@endif

<form method="post" action="{{ $parent ? route('admin.parents.update', $parent->id) : route('admin.parents.store') }}">
    @csrf
    @if ($parent) @method('PUT') @endif

    <fieldset class="panel">
        <legend>Data Ayah (Sesuai Formulir PPDB)</legend>
        <div class="form-grid-2">
            <div class="field">
                <label for="father_name">Nama Lengkap Ayah</label>
                <input id="father_name" type="text" name="father_name" maxlength="150" value="{{ old('father_name', $parent?->father_name) }}">
            </div>
            <div class="field">
                <label for="father_nik">NIK Ayah</label>
                <input id="father_nik" type="text" name="father_nik" maxlength="20" value="{{ old('father_nik', $parent?->father_nik) }}" placeholder="16 digit NIK">
            </div>
            <div class="field">
                <label for="father_job">Pekerjaan Ayah</label>
                <input id="father_job" type="text" name="father_job" maxlength="150" value="{{ old('father_job', $parent?->father_job) }}">
            </div>
            <div class="field">
                <label for="father_education">Pendidikan Terakhir Ayah</label>
                <select id="father_education" name="father_education">
                    <option value="">— pilih —</option>
                    @php $fEdu = old('father_education', $parent?->father_education); @endphp
                    @foreach ($educations as $opt)
                        <option value="{{ $opt }}" @selected($fEdu === $opt)>{{ $opt }}</option>
                    @endforeach
                    @if ($fEdu && ! in_array($fEdu, $educations, true))
                        <option value="{{ $fEdu }}" selected>{{ $fEdu }}</option>
                    @endif
                </select>
            </div>
            <div class="field">
                <label for="father_income">Penghasilan per Bulan Ayah</label>
                <select id="father_income" name="father_income">
                    <option value="">— pilih —</option>
                    @php $fInc = old('father_income', $parent?->father_income); @endphp
                    @foreach ($incomes as $opt)
                        <option value="{{ $opt }}" @selected($fInc === $opt)>{{ $opt }}</option>
                    @endforeach
                    @if ($fInc && ! in_array($fInc, $incomes, true))
                        <option value="{{ $fInc }}" selected>{{ $fInc }}</option>
                    @endif
                </select>
            </div>
        </div>
    </fieldset>

    <fieldset class="panel">
        <legend>Data Ibu (Sesuai Formulir PPDB)</legend>
        <div class="form-grid-2">
            <div class="field">
                <label for="mother_name">Nama Lengkap Ibu</label>
                <input id="mother_name" type="text" name="mother_name" maxlength="150" value="{{ old('mother_name', $parent?->mother_name) }}">
            </div>
            <div class="field">
                <label for="mother_nik">NIK Ibu</label>
                <input id="mother_nik" type="text" name="mother_nik" maxlength="20" value="{{ old('mother_nik', $parent?->mother_nik) }}" placeholder="16 digit NIK">
            </div>
            <div class="field">
                <label for="mother_job">Pekerjaan Ibu</label>
                <input id="mother_job" type="text" name="mother_job" maxlength="150" value="{{ old('mother_job', $parent?->mother_job) }}">
            </div>
            <div class="field">
                <label for="mother_education">Pendidikan Terakhir Ibu</label>
                <select id="mother_education" name="mother_education">
                    <option value="">— pilih —</option>
                    @php $mEdu = old('mother_education', $parent?->mother_education); @endphp
                    @foreach ($educations as $opt)
                        <option value="{{ $opt }}" @selected($mEdu === $opt)>{{ $opt }}</option>
                    @endforeach
                    @if ($mEdu && ! in_array($mEdu, $educations, true))
                        <option value="{{ $mEdu }}" selected>{{ $mEdu }}</option>
                    @endif
                </select>
            </div>
            <div class="field">
                <label for="mother_income">Penghasilan per Bulan Ibu</label>
                <select id="mother_income" name="mother_income">
                    <option value="">— pilih —</option>
                    @php $mInc = old('mother_income', $parent?->mother_income); @endphp
                    @foreach ($incomes as $opt)
                        <option value="{{ $opt }}" @selected($mInc === $opt)>{{ $opt }}</option>
                    @endforeach
                    @if ($mInc && ! in_array($mInc, $incomes, true))
                        <option value="{{ $mInc }}" selected>{{ $mInc }}</option>
                    @endif
                </select>
            </div>
        </div>
    </fieldset>

    <fieldset class="panel">
        <legend>Data Wali (Opsional)</legend>
        <div class="form-grid-2">
            <div class="field">
                <label for="guardian_name">Nama Lengkap Wali</label>
                <input id="guardian_name" type="text" name="guardian_name" maxlength="150" value="{{ old('guardian_name', $parent?->guardian_name) }}">
            </div>
            <div class="field">
                <label for="guardian_relation">Hubungan dengan Siswa</label>
                <input id="guardian_relation" type="text" name="guardian_relation" maxlength="80" value="{{ old('guardian_relation', $parent?->guardian_relation) }}" placeholder="Contoh: Kakek, Paman, Bibi">
            </div>
            <div class="field">
                <label for="guardian_job">Pekerjaan Wali</label>
                <input id="guardian_job" type="text" name="guardian_job" maxlength="150" value="{{ old('guardian_job', $parent?->guardian_job) }}">
            </div>
        </div>
    </fieldset>

    <fieldset class="panel">
        <legend>Kontak &amp; Alamat</legend>
        <div class="form-grid-2">
            <div class="field">
                <label for="phone">Nomor HP / WhatsApp Aktif</label>
                <input id="phone" type="text" name="phone" maxlength="30" value="{{ old('phone', $parent?->phone) }}" placeholder="Contoh: 081234567890">
                @if ($parent && ($wa = $parent->waLink()))
                    <small><a href="{{ $wa }}" target="_blank" rel="noopener">Hubungi via WhatsApp ↗</a></small>
                @endif
            </div>
            <div class="field">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" maxlength="150" value="{{ old('email', $parent?->email) }}">
                @if ($parent?->user)
                    <small>Terhubung ke akun PPDB: <code>{{ $parent->user->email }}</code></small>
                @endif
            </div>
        </div>
        <div class="field">
            <label for="address">Alamat Tempat Tinggal</label>
            <textarea id="address" name="address" rows="3" maxlength="1000">{{ old('address', $parent?->address) }}</textarea>
        </div>
        <div class="field">
            <label for="notes">Catatan Internal</label>
            <textarea id="notes" name="notes" rows="2" maxlength="1000">{{ old('notes', $parent?->notes) }}</textarea>
        </div>
    </fieldset>

    <div style="display:flex; gap:.75rem; align-items:center;">
        <button type="submit" class="btn">Simpan Data Orang Tua</button>
        <a href="{{ route('admin.parents.index') }}">Batal</a>
    </div>
</form>
@endsection
