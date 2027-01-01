@extends('layouts.frontend.app')

@section('title', __('Page not found | Purusham Gold'))

@section('content')

<div class="pdp home">
    <div class="container home-narrow shop-empty">
        <h1>{{ __('Page not found') }}</h1>
        <p>{{ __('This page does not exist or has moved.') }}</p>
        <div class="home-actions justify-content-center">
            <a href="{{ route('products.index') }}" class="btn btn-gold btn-lg">{{ __('See products') }}</a>
            <a href="{{ route('home') }}" class="home-link">{{ __('Go to home page') }} <i class="bi bi-arrow-right"></i></a>
        </div>
    </div>
</div>

@endsection

@push('styles')
@foreach(['product', 'home'] as $sheet)
<link rel="stylesheet" href="{{ asset("assets/frontend/css/{$sheet}.css") }}?v={{ filemtime(public_path("assets/frontend/css/{$sheet}.css")) }}">
@endforeach
@endpush
