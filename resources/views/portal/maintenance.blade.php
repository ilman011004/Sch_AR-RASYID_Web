@extends('layouts.portal')

@section('title', 'Pemeliharaan '.$pageLabel.' — '.$foundation->name)
@section('robots', 'noindex, nofollow')

@section('content')
    @include('partials.maintenance-content', [
        'entity' => $foundation,
        'pageKey' => $pageKey,
        'pageLabel' => $pageLabel,
        'customMessage' => $customMessage,
        'homeUrl' => route('portal'),
        'contactUrl' => null,
    ])
@endsection
