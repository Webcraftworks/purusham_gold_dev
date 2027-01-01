@extends('layouts.frontend.app')

@section('title', 'How To Order | Purusham Gold')

@section('content')

<div class="pdp home">
    <div class="container home-narrow">

        <div class="page-intro">
            <h1>How to order</h1>
            <p>Order in one WhatsApp message. No account needed.</p>
        </div>

        <div class="order-steps">
            <ol class="pdp-steps">
                <li><span><strong>Choose your product</strong> Open our products page and pick the product and pack you want.</span></li>
                <li><span><strong>Tap Order on WhatsApp</strong> WhatsApp opens with the product name, price and link already filled in. Press send.</span></li>
                <li><span><strong>Share your address</strong> Tell us the quantity, your name and your full address with PIN code.</span></li>
                <li><span><strong>Confirm your order</strong> We confirm the total amount, payment options and delivery in the chat.</span></li>
                <li><span><strong>Get your parcel</strong> We pack your order and ship it to your address.</span></li>
            </ol>
        </div>

        <div class="home-actions order-actions">
            <a href="{{ \App\Support\WhatsAppOrder::url() }}" target="_blank" rel="noopener" class="btn btn-whatsapp btn-lg"><i class="bi bi-whatsapp"></i> Order on WhatsApp</a>
            <a href="{{ route('products.index') }}" class="home-link">See products <i class="bi bi-arrow-right"></i></a>
        </div>

    </div>
</div>

@endsection

@push('styles')
@foreach(['product', 'home'] as $sheet)
<link rel="stylesheet" href="{{ asset("assets/frontend/css/{$sheet}.css") }}?v={{ filemtime(public_path("assets/frontend/css/{$sheet}.css")) }}">
@endforeach
@endpush
