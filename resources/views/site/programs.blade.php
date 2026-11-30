@extends('layouts.site')

@section('title', $title.' — '.$school->name)
@section('description', $title.' di '.$school->name.'. Kurikulum terpadu, program unggulan, dan kegiatan ekstrakurikuler siswa.')

@section('content')
<section class="page-title">
    <div class="wrap">
        <p class="crumb"><a href="{{ route('home', $school) }}">Beranda</a> / Program Akademik</p>
        <h1>{{ $title }}</h1>
    </div>
</section>

@if ($page === 'kurikulum')
    <section class="section">
        <div class="wrap narrow">
            @if ($school->curriculum)
                <div class="prose">{!! nl2br(e($school->curriculum)) !!}</div>
            @else
                <p class="muted center" style="padding:2rem 0">Informasi kurikulum sedang dalam proses pembaruan.</p>
            @endif
        </div>
    </section>
@else
    <section class="section">
        <div class="wrap">
            @if ($items->isEmpty())
                <p class="muted center" style="padding:2rem 0">Data {{ mb_strtolower($title) }} sedang dalam proses pembaruan.</p>
            @else
                <div class="cards cols-3">
                    @foreach ($items as $p)
                        <article class="card">
                            @if ($p->image)
                                <img class="cover" src="{{ asset('storage/'.$p->image) }}" alt="{{ $p->title }}" loading="lazy">
                            @endif
                            <div class="body">
                                <h3>{{ $p->title }}</h3>
                                <p>{!! nl2br(e($p->description)) !!}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endif
@endsection