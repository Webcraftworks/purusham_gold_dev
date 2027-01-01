@extends('layouts.frontend.app')

@section('title', __('How To Order | Purusham Gold'))

@section('content')

<div class="pdp home">
    <div class="container home-narrow">

        <div class="page-intro">
            <h1>{{ __('How to order') }}</h1>
            <p>{{ __('Order in one WhatsApp message. No account needed.') }}</p>
        </div>

        <div class="order-steps">
            <ol class="pdp-steps">
                <li><span><strong>{{ __('Choose your product') }}</strong> {{ __('Open our products page and pick the product and pack you want.') }}</span></li>
                <li><span><strong>{{ __('Tap Order on WhatsApp') }}</strong> {{ __('WhatsApp opens with the product name, price and link already filled in. Press send.') }}</span></li>
                <li><span><strong>{{ __('Share your address') }}</strong> {{ __('Tell us the quantity, your name and your full address with PIN code.') }}</span></li>
                <li><span><strong>{{ __('Confirm your order') }}</strong> {{ __('We confirm the total amount, payment options and delivery in the chat.') }}</span></li>
                <li><span><strong>{{ __('Get your parcel') }}</strong> {{ __('We pack your order and ship it to your address.') }}</span></li>
            </ol>
        </div>

        <div class="home-actions order-actions">
            <a href="{{ \App\Support\WhatsAppOrder::url() }}" target="_blank" rel="noopener" class="btn btn-whatsapp btn-lg"><i class="bi bi-whatsapp"></i> {{ __('Order on WhatsApp') }}</a>
            <a href="{{ route('products.index') }}" class="home-link">{{ __('See products') }} <i class="bi bi-arrow-right"></i></a>
        </div>

    </div>
</div>

@endsection

@push('styles')
@foreach(['product', 'home'] as $sheet)
<link rel="stylesheet" href="{{ asset("assets/frontend/css/{$sheet}.css") }}?v={{ filemtime(public_path("assets/frontend/css/{$sheet}.css")) }}">
@endforeach
@endpush
