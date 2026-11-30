@extends('layouts.site')

@section('title', 'Pemeliharaan '.$pageLabel.' — '.$school->name)
@section('robots', 'noindex, nofollow')

@section('content')
    @include('partials.maintenance-content', [
        'entity' => $school,
        'pageKey' => $pageKey,
        'pageLabel' => $pageLabel,
        'customMessage' => $customMessage,
        'homeUrl' => route('home', $school),
        'contactUrl' => route('contact', $school),
    ])
@endsection
