@extends('layouts.site')

@section('title', 'Pendaftaran Berhasil — '.$school->name)
@section('robots', 'noindex, nofollow')

@section('content')
<section class="section">
    <div class="wrap narrow center">
        <div class="icon big" style="color:var(--accent, #157a55);background:color-mix(in srgb, var(--accent, #157a55) 14%, #fff);margin-inline:auto">
            @include('partials.icon', ['name' => 'check-circle'])
        </div>
        <h1>Pendaftaran berhasil dikirim</h1>
        <p>Terima kasih. Data atas nama <strong>{{ $reg['name'] }}</strong> sudah kami terima.</p>

        <div class="reg-box">
            <div class="muted small">Nomor pendaftaran Anda</div>
            <div class="reg-number">{{ $reg['number'] }}</div>
        </div>

        <p>Catat nomor ini. Untuk melihat status pendaftaran, gunakan nomor tersebut bersama tanggal lahir calon siswa.</p>

        <p style="display:flex;gap:.8rem;justify-content:center;flex-wrap:wrap;margin-top:1.5rem">
            <a class="btn" href="{{ route('ppdb.print', [$school, $reg['number']]) }}" target="_blank" rel="noopener">
                @include('partials.icon', ['name' => 'printer'])
                <span>Cetak / Simpan Bukti Pendaftaran</span>
            </a>
            <a class="btn btn-outline" href="{{ route('ppdb.status', $school) }}">Cek status pendaftaran</a>
            <a class="btn btn-outline" href="{{ route('home', $school) }}">Kembali ke beranda</a>
        </p>
    </div>
</section>

@auth
<script>
    try { localStorage.removeItem('ppdb_draft_s{{ $school->id }}_u{{ auth()->id() }}'); } catch (_) {}
</script>
@endauth
@endsection
