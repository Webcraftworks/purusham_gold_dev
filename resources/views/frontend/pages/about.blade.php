@extends('layouts.frontend.app')

@section('title', 'About Us | Purusham Gold')

@section('content')

<div class="pdp home about">

    <div class="home-hero">
        <div class="container">
            <div class="home-hero-text">
                <h1>Wellness inspired by tradition</h1>
                <p>Purusham Gold is a men’s wellness brand. We bring traditionally used Indian herbs into a simple daily routine.</p>
                <div class="home-actions">
                    <a href="{{ route('products.index') }}" class="btn btn-gold btn-lg">See our products</a>
                </div>
            </div>

            @if($photo)
                <div class="pdp-gallery">
                    <div class="carousel-inner">
                        <img src="{{ asset('storage/' . ltrim($photo, '/')) }}" alt="{{ $product->name }}" class="pdp-photo">
                    </div>
                </div>
            @endif
        </div>
    </div>

    <div class="home-part">
        <div class="container about-split">
            <h2>Who we are</h2>
            <div>
                <p>Our products may include herbs such as Ashwagandha, Safed Musli and Shilajit. The exact ingredients are listed on each product page and on the pack.</p>
                <p>We believe wellness should be simple. You should know what you are buying, how to use it, and who to talk to when you have a question.</p>
            </div>
        </div>
    </div>

    <div class="home-part">
        <div class="container about-split">
            <h2>What we care about</h2>
            <dl class="pdp-points">
                <div>
                    <dt>Traditional herbs</dt>
                    <dd>Our blends use herbs and natural ingredients known from Indian wellness traditions.</dd>
                </div>
                <div>
                    <dt>Clear information</dt>
                    <dd>Ingredients, pack size, price and directions are on every product page.</dd>
                </div>
                <div>
                    <dt>Personal service</dt>
                    <dd>You order by talking to us on WhatsApp, and we stay in touch until your parcel arrives.</dd>
                </div>
                <div>
                    <dt>Fair refunds</dt>
                    <dd>If your product arrives damaged or wrong, we replace it or refund you after checking. <a href="{{ route('refund') }}">Read the refund policy</a></dd>
                </div>
            </dl>
        </div>
    </div>

    <div class="home-part home-final">
        <div class="container home-narrow">
            <h2>Talk to us</h2>
            <p>Ask about a product, an order or how to use it.</p>
            <a href="{{ \App\Support\WhatsAppOrder::url('Hi Purusham Gold, I have a question.') }}" target="_blank" rel="noopener" class="btn btn-whatsapp btn-lg">
                <i class="bi bi-whatsapp"></i> Chat on WhatsApp
            </a>
            <p class="about-contact"><a href="{{ route('contact') }}" class="home-link">Phone, email and address <i class="bi bi-arrow-right"></i></a></p>
        </div>
    </div>

</div>

@endsection

@push('styles')
@foreach(['product', 'home'] as $sheet)
<link rel="stylesheet" href="{{ asset("assets/frontend/css/{$sheet}.css") }}?v={{ filemtime(public_path("assets/frontend/css/{$sheet}.css")) }}">
@endforeach
@endpush
