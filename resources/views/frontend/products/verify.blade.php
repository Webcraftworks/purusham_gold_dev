@extends('layouts.frontend.app')

@section('title', __('Product Authenticity | Purusham Gold'))

@section('content')
<section class="pg-verify-page">
    <div class="pg-verify-card">
        <img src="{{ asset('assets/frontend/images/horizontel.png') }}" alt="Purusham Gold" class="pg-verify-logo">

        @if($product)
            <div class="pg-verify-badge"><i class="bi bi-patch-check-fill"></i> {{ __('AUTHENTIC PRODUCT') }}</div>
            <h1>{{ __('Scan Verified') }}</h1>
            <p class="pg-verify-lead">{{ __('This product is genuine and verified by Purusham Gold.') }}</p>
            <div class="pg-verify-product">{{ $product->name }}</div>
            <div class="pg-verify-code">{{ __('Unique Authentication Code:') }} <strong>{{ strtoupper($product->authenticity_code) }}</strong></div>
        @else
            <div class="pg-verify-badge pg-verify-invalid"><i class="bi bi-exclamation-triangle-fill"></i> {{ __('VERIFICATION FAILED') }}</div>
            <h1>{{ __('Code Not Recognized') }}</h1>
            <p class="pg-verify-lead">{{ __('This authentication code could not be verified. Please contact Purusham Gold support.') }}</p>
            <div class="pg-verify-code">{{ __('Code checked:') }} <strong>{{ strtoupper($code) }}</strong></div>
        @endif
    </div>
</section>
@endsection

@push('styles')
<style>
    .pg-verify-page { min-height: calc(100vh - 70px); padding: 70px 15px; display: grid; place-items: center; background: radial-gradient(circle at 78% 20%, rgba(212,175,55,.1), transparent 28%), linear-gradient(135deg, rgba(111,26,43,.48), transparent 76%), #030303; }
    .pg-verify-card { width: min(560px, 100%); padding: 42px 32px; text-align: center; background: #101010; border: 1px solid rgba(212,175,55,.3); border-radius: 10px; box-shadow: 0 24px 70px rgba(0,0,0,.45); }
    .pg-verify-logo { width: min(260px, 80%); height: 82px; object-fit: contain; margin-bottom: 25px; }
    .pg-verify-badge { color: #d4af37; font-size: 12px; font-weight: 900; letter-spacing: .12em; }
    .pg-verify-invalid { color: #d98b8b; }
    .pg-verify-card h1 { margin: 14px 0 10px; color: #f0cf70; }
    .pg-verify-lead { color: #aaa1a5; line-height: 1.7; }
    .pg-verify-product { margin: 25px 0 14px; color: #fff; font-size: 20px; font-weight: 800; }
    .pg-verify-code { padding: 14px; color: #aaa; background: #080808; border: 1px solid rgba(212,175,55,.2); font-size: 12px; }
    .pg-verify-code strong { color: #f0cf70; letter-spacing: .08em; }
</style>
@endpush
