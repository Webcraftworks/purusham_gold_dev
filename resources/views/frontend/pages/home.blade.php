@extends('layouts.frontend.app')

@section('title', 'Purusham Gold | Premium Ayurvedic Wellness')

@section('content')

{{-- ========== HERO ============ --}}
<section class="pg-hero">
    <div class="pg-hero-glow"></div>

    <div class="container">
        <div class="row align-items-center pg-hero-row">

            {{-- LEFT CONTENT --}}
            <div class="col-lg-7">
                <div class="pg-hero-content">

                    <div class="pg-hero-kicker">
                        <span></span>
                        PURUSHAM GOLD
                        <span></span>
                    </div>

                    <h1>
                        Strength.<br>
                        Stamina.<br>
                        <strong>Vitality.</strong>
                    </h1>

                    <h2>
                        12 Powerful Herbs Enriched With Shilajit
                    </h2>

                    <p>
                        A premium Ayurvedic blend crafted for men's
                        daily wellness, energy and vitality.
                    </p>

                    <div class="pg-hero-actions">

                        <a href="{{ route('products.index') }}"
                           class="pg-btn pg-btn-primary">
                            SHOP NOW
                            <i class="bi bi-arrow-right"></i>
                        </a>

                        <a href="{{ route('products.index') }}"
                           class="pg-btn pg-btn-secondary">
                            EXPLORE PRODUCT
                            <i class="bi bi-arrow-up-right"></i>
                        </a>

                    </div>

                    <div class="pg-hero-trust">

                        <div>
                            <i class="bi bi-leaf"></i>
                            <span>12 Powerful Herbs</span>
                        </div>

                        <div>
                            <i class="bi bi-gem"></i>
                            <span>Premium Blend</span>
                        </div>

                        <div>
                            <i class="bi bi-shield-check"></i>
                            <span>Secure Checkout</span>
                        </div>

                    </div>

                </div>
            </div>


            {{-- RIGHT CIRCLE --}}
            <div class="col-lg-5">

                <div class="pg-hero-visual">

                    <div class="pg-orbit pg-orbit-outer"></div>
                    <div class="pg-orbit pg-orbit-middle"></div>

                    <div class="pg-logo-circle">

                        <div class="pg-logo-inner">

                            <div class="pg-crown">♛</div>

                            <div class="pg-letter">P</div>

                            <div class="pg-brand">
                                PURUSHAM
                                <span>GOLD</span>
                            </div>

                            <div class="pg-brand-divider">
                                <span></span>
                                <i class="bi bi-stars"></i>
                                <span></span>
                            </div>

                            <small>
                                PREMIUM AYURVEDIC WELLNESS
                            </small>

                        </div>

                    </div>

                    <div class="pg-circle-tag">
                        <i class="bi bi-leaf"></i>
                        12 POWERFUL HERBS
                    </div>

                </div>

            </div>

        </div>
    </div>
</section>
<section class="pg-benefits">
    <div class="container-fluid px-0">
        <div class="row g-0">

            <div class="col-6 col-lg-3">
                <div class="pg-benefit-item">
                    <div class="pg-benefit-icon">
                        <i class="bi bi-lightning-charge"></i>
                    </div>

                    <div>
                        <strong>BOOSTS STAMINA</strong>
                        <span>Daily vitality support</span>
                    </div>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="pg-benefit-item">
                    <div class="pg-benefit-icon">
                        <i class="bi bi-activity"></i>
                    </div>

                    <div>
                        <strong>ENHANCES VITALITY</strong>
                        <span>Made for men's wellness</span>
                    </div>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="pg-benefit-item">
                    <div class="pg-benefit-icon">
                        <i class="bi bi-leaf"></i>
                    </div>

                    <div>
                        <strong>AYURVEDIC BLEND</strong>
                        <span>12 powerful herbs</span>
                    </div>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="pg-benefit-item">
                    <div class="pg-benefit-icon">
                        <i class="bi bi-shield-check"></i>
                    </div>

                    <div>
                        <strong>QUALITY & TRUST</strong>
                        <span>Secure online ordering</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
{{-- STEP 3 : PRODUCTS --}}
<!-- <section class="pg-products">
    <div class="container">

        <div class="pg-section-head">
            <div>
                <span class="pg-section-kicker">PURUSHAM GOLD</span>
                <h2>Our Premium Products</h2>
            </div>

            <a href="{{ route('products.index') }}" class="pg-view-all">
                VIEW ALL
                <i class="bi bi-arrow-up-right"></i>
            </a>
        </div>

        <div class="row g-4">

            @foreach($homeProducts as $product)
                @php
                    $variant = $product->variants->sortBy(function ($item) {
                        return $item->sale_price ?? $item->price;
                    })->first();

                    $sellingPrice = $variant
                        ? ($variant->sale_price ?? $variant->price)
                        : 0;

                    $regularPrice = $variant
                        ? $variant->price
                        : 0;

                    $hasSale = $variant
                        && $variant->sale_price
                        && $variant->sale_price < $variant->price;
                @endphp

                <div class="col-12 col-sm-6 col-lg-3">

                    <div class="pg-product-card">

                        {{-- IMAGE --}}
                        <div class="pg-product-image">

                            @if($hasSale)
                                <span class="pg-sale-badge">SALE</span>
                            @endif

                            @if($product->featured_image)
                                <img src="{{ asset('storage/' . $product->featured_image) }}"
                                     alt="{{ $product->name }}">
                            @else
                                <div class="pg-product-placeholder">
                                    <i class="bi bi-box-seam"></i>
                                </div>
                            @endif

                        </div>

                        {{-- CONTENT --}}
                        <div class="pg-product-content">

                            <h3>{{ $product->name }}</h3>

                            @if($product->reviews->count())
                                <div class="pg-product-rating">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="bi bi-star-fill"></i>
                                    @endfor

                                    <span>
                                        ({{ $product->reviews->where('is_approved', 1)->count() }})
                                    </span>
                                </div>
                            @endif

                            <div class="pg-product-price">

                                <strong>
                                    ₹{{ number_format($sellingPrice, 2) }}
                                </strong>

                                @if($hasSale)
                                    <del>
                                        ₹{{ number_format($regularPrice, 2) }}
                                    </del>
                                @endif

                            </div>

                            <a href="{{ route('products.show', $product->slug) }}"
                               class="pg-product-btn">
                                VIEW PRODUCT
                                <i class="bi bi-arrow-right"></i>
                            </a>

                        </div>

                    </div>

                </div>
            @endforeach

        </div>

    </div>
</section> -->
{{-- STEP 4 : WHY CHOOSE PURUSHAM GOLD --}}
<section class="pg-why">
    <div class="container">

        <div class="pg-why-head">
            <span class="pg-section-kicker">WHY PURUSHAM GOLD</span>

            <h2>
                Crafted For Your
                <span>Daily Wellness</span>
            </h2>

            <p>
                A premium Ayurvedic wellness blend made with carefully
                selected ingredients and crafted for everyday use.
            </p>
        </div>

        <div class="row g-4">

            {{-- CARD 1 --}}
            <div class="col-12 col-md-4">
                <div class="pg-why-card">

                    <div class="pg-why-number">01</div>

                    <div class="pg-why-icon">
                        <i class="bi bi-leaf"></i>
                    </div>

                    <h3>12 Powerful Herbs</h3>

                    <p>
                        A carefully crafted blend featuring 12 selected
                        herbs enriched with Shilajit.
                    </p>

                </div>
            </div>

            {{-- CARD 2 --}}
            <div class="col-12 col-md-4">
                <div class="pg-why-card">

                    <div class="pg-why-number">02</div>

                    <div class="pg-why-icon">
                        <i class="bi bi-gem"></i>
                    </div>

                    <h3>Premium Quality</h3>

                    <p>
                        Made with attention to quality, presentation and
                        a premium everyday wellness experience.
                    </p>

                </div>
            </div>

            {{-- CARD 3 --}}
            <div class="col-12 col-md-4">
                <div class="pg-why-card">

                    <div class="pg-why-number">03</div>

                    <div class="pg-why-icon">
                        <i class="bi bi-shield-check"></i>
                    </div>

                    <h3>Trusted Experience</h3>

                    <p>
                        Simple online ordering with secure checkout and
                        reliable order tracking.
                    </p>

                </div>
            </div>

        </div>

    </div>
</section>
{{-- STEP 5 : AYURVEDIC POWER --}}
<section class="pg-power">
    <div class="container">

        <div class="row align-items-center g-5">

            {{-- PRODUCT IMAGE --}}
            <div class="col-lg-6">
                <div class="pg-power-image">

                    <div class="pg-power-glow"></div>

                    <div class="pg-power-frame">
                        <img src="{{ asset('assets/frontend/images/purusham-gold-home-hero.png') }}"
                             alt="Purusham Gold">
                    </div>

                    <div class="pg-power-badge">
                        <strong>12</strong>
                        <span>POWERFUL<br>HERBS</span>
                    </div>

                </div>
            </div>

            {{-- CONTENT --}}
            <div class="col-lg-6">
                <div class="pg-power-content">

                    <span class="pg-section-kicker">
                        THE PURUSHAM GOLD FORMULA
                    </span>

                    <h2>
                        Ancient Ayurveda.
                        <span>Premium Wellness.</span>
                    </h2>

                    <p class="pg-power-intro">
                        Purusham Gold brings together a carefully selected
                        blend of powerful Ayurvedic herbs enriched with
                        Shilajit for a premium daily wellness experience.
                    </p>

                    <div class="pg-power-points">

                        <div class="pg-power-point">
                            <div class="pg-power-point-icon">
                                <i class="bi bi-leaf"></i>
                            </div>

                            <div>
                                <strong>12 Powerful Herbs</strong>
                                <span>
                                    Carefully selected Ayurvedic ingredients.
                                </span>
                            </div>
                        </div>

                        <div class="pg-power-point">
                            <div class="pg-power-point-icon">
                                <i class="bi bi-lightning-charge"></i>
                            </div>

                            <div>
                                <strong>Daily Vitality Support</strong>
                                <span>
                                    Crafted for everyday men's wellness.
                                </span>
                            </div>
                        </div>

                        <div class="pg-power-point">
                            <div class="pg-power-point-icon">
                                <i class="bi bi-gem"></i>
                            </div>

                            <div>
                                <strong>Premium Blend</strong>
                                <span>
                                    A refined wellness formula with a premium feel.
                                </span>
                            </div>
                        </div>

                    </div>

                    <a href="{{ route('products.index') }}"
                       class="pg-power-btn">
                        DISCOVER PURUSHAM GOLD
                        <i class="bi bi-arrow-right"></i>
                    </a>

                </div>
            </div>

        </div>

    </div>
</section>
{{-- STEP 6 : CUSTOMER REVIEWS --}}
<section class="pg-reviews">
    <div class="container">

        <div class="pg-reviews-head">
            <span class="pg-section-kicker">CUSTOMER REVIEWS</span>

            <h2>
                What Our Customers
                <span>Say About Us</span>
            </h2>

            <p>
                Real experiences from customers who chose Purusham Gold
                for their daily wellness routine.
            </p>
        </div>

        <div class="row g-4">

            @php
                $homeReviews = \App\Models\Review::with('product')
                    ->where('is_approved', 1)
                    ->latest()
                    ->take(4)
                    ->get();
            @endphp

            @forelse($homeReviews as $review)

                <div class="col-12 col-md-4">

                    <div class="pg-review-card">

                        <div class="pg-review-top">

                            <div class="pg-review-avatar">
                                @if($review->image)
                                    <img src="{{ asset('storage/' . $review->image) }}"
                                         alt="{{ $review->name }}">
                                @else
                                    {{ strtoupper(substr($review->name, 0, 1)) }}
                                @endif
                            </div>

                            <div>
                                <h3>{{ $review->name }}</h3>

                                <span class="pg-review-product">
                                    {{ $review->product->name ?? 'Purusham Gold' }}
                                </span>
                            </div>

                        </div>

                        <div class="pg-review-stars">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="bi bi-star-fill"
                                   style="{{ $i <= $review->rating ? '' : 'opacity:.25;' }}"></i>
                            @endfor
                        </div>

                        <p class="pg-review-text">
                            “{{ $review->review }}”
                        </p>

                        <div class="pg-review-footer">
                            <span>
                                <i class="bi bi-patch-check-fill"></i>
                                Verified Review
                            </span>

                            <span>
                                {{ $review->created_at->format('d M Y') }}
                            </span>
                        </div>

                    </div>

                </div>

            @empty

                <div class="col-12">
                    <div class="pg-review-empty">
                        <i class="bi bi-chat-quote"></i>
                        <p>Customer reviews will appear here.</p>
                    </div>
                </div>

            @endforelse

        </div>

    </div>
</section>
{{-- STEP 9 : PREMIUM CTA --}}
<section class="pg-cta">
    <div class="container">

        <div class="pg-cta-box">

            <div class="pg-cta-glow"></div>

            <div class="pg-cta-content">

                <span class="pg-section-kicker">
                    PURUSHAM GOLD
                </span>

                <h2>
                    Make Wellness A
                    <span>Daily Ritual.</span>
                </h2>

                <p>
                    Discover our premium Ayurvedic wellness range
                    crafted for men's daily vitality.
                </p>

                <a href="{{ route('products.index') }}"
                   class="pg-cta-btn">
                    SHOP NOW
                    <i class="bi bi-arrow-right"></i>
                </a>

            </div>

            <div class="pg-cta-circle">
                <span>12</span>
                <small>POWERFUL<br>HERBS</small>
            </div>

        </div>

    </div>
</section>
{{-- STEP 10 : NEWSLETTER --}}
<section class="pg-newsletter">
    <div class="container">

        <div class="pg-newsletter-box">

            <div class="pg-newsletter-content">

                <span class="pg-section-kicker">
                    STAY CONNECTED
                </span>

                <h2>
                    Join The
                    <span>Purusham Community</span>
                </h2>

                <p>
                    Get product updates, wellness insights and exclusive
                    offers directly in your inbox.
                </p>

            </div>

            <form class="pg-newsletter-form"
                  action="#"
                  method="POST">

                @csrf

                <div class="pg-newsletter-input">
                    <i class="bi bi-envelope"></i>

                    <input type="email"
                           name="email"
                           placeholder="Enter your email address"
                           required>

                </div>

                <button type="submit">
                    SUBSCRIBE
                    <i class="bi bi-arrow-right"></i>
                </button>

            </form>

        </div>

    </div>
</section>

@endsection