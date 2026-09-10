@extends('layouts.frontend.app')

@section('title', $product->meta_title ?: $product->name)
@section('meta_description', $product->meta_description ?: $product->short_description)
@section('meta_keywords', $product->meta_keywords)
@section('og_title', $product->og_title ?: $product->meta_title ?: $product->name)
@section('og_description', $product->og_description ?: $product->meta_description ?: $product->short_description)
@section('og_image', $product->og_image ? asset('storage/' . ltrim($product->og_image, '/')) : '')
@section('canonical_url', $product->canonical_url ?: url()->current())
@section('robots', $product->robots ?: 'index,follow')

@section('content')

<div class="container product-detail-page py-5">

    <div class="product-breadcrumb">
        <a href="{{ route('products.index') }}">Shop</a>
        <i class="bi bi-chevron-right"></i>
        <span>{{ $product->name }}</span>
    </div>

    <div class="row g-5">

        {{-- Product Images --}}
        <div class="col-lg-6">

            @php
                $productImages = collect();

                if ($product->featured_image) {
                    $productImages->push([
                        'src' => asset('storage/' . $product->featured_image),
                        'alt' => $product->name,
                    ]);
                }

                foreach ($product->images as $image) {
                    $productImages->push([
                        'src' => asset('storage/' . $image->image),
                        'alt' => $image->alt_text ?: $product->name,
                    ]);
                }
            @endphp

            @if($productImages->count())
                @include('frontend.products.partials.badge', [
                    'product' => $product,
                    'class' => 'product-detail-image-badge',
                ])

                <div id="productImageCarousel" class="product-image-carousel carousel slide" data-bs-ride="false">
                    <div class="carousel-inner">
                        @foreach($productImages as $index => $image)
                            <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                <div class="product-detail-image-wrapper">
                                    @if($index === 0)
                                        <span class="product-image-label">
                                            <i class="bi bi-patch-check-fill"></i>
                                            Premium Wellness
                                        </span>
                                    @endif

                                    <img
                                        src="{{ $image['src'] }}"
                                        alt="{{ $image['alt'] }}"
                                        class="product-detail-image product-media-trigger"
                                        data-media-type="image"
                                        data-media-src="{{ $image['src'] }}"
                                        data-media-alt="{{ $image['alt'] }}"
                                    >
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @if($productImages->count() > 1)
                        <button class="carousel-control-prev" type="button" data-bs-target="#productImageCarousel" data-bs-slide="prev" aria-label="Previous product image">
                            <span class="carousel-control-prev-icon"></span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#productImageCarousel" data-bs-slide="next" aria-label="Next product image">
                            <span class="carousel-control-next-icon"></span>
                        </button>

                        <div class="product-image-dots" role="tablist" aria-label="Product images">
                            @foreach($productImages as $index => $image)
                                <button
                                    type="button"
                                    class="{{ $index === 0 ? 'active' : '' }}"
                                    data-bs-target="#productImageCarousel"
                                    data-bs-slide-to="{{ $index }}"
                                    aria-label="Show product image {{ $index + 1 }}"
                                    aria-current="{{ $index === 0 ? 'true' : 'false' }}"
                                ></button>
                            @endforeach
                        </div>
                    @endif
                </div>
                <!-- Thumbnail Images -->
                @if($productImages->count() > 1)
                    <div class="product-image-thumbnails">

                        @foreach($productImages as $index => $image)
                            <button
                                type="button"
                                class="product-image-thumbnail {{ $index === 0 ? 'active' : '' }}"
                                data-bs-target="#productImageCarousel"
                                data-bs-slide-to="{{ $index }}"
                                aria-label="Show product image {{ $index + 1 }}"
                            >
                                <img
                                    src="{{ $image['src'] }}"
                                    alt="{{ $image['alt'] }}"
                                >
                            </button>
                        @endforeach

                    </div>
                @endif
            @endif

            <!-- @if($product->short_description)
            <div class="mt-3">
                <blockquote class="blockquote">
                    <p>{{ $product->short_description }}</p>
                </blockquote>
            </div>
            @endif -->

            {{-- PRODUCT ASSURANCE --}}
            <div class="product-assurance-grid">

                <div class="product-assurance-card">
                    <i class="bi bi-star-fill"></i>
                    <div>
                        <strong>Herbal Blend</strong>
                        <span>12 powerful herbs</span>
                    </div>
                </div>

                <div class="product-assurance-card">
                    <i class="bi bi-gem"></i>
                    <div>
                        <strong>Premium Quality</strong>
                        <span>Carefully crafted formula</span>
                    </div>
                </div>

                <div class="product-assurance-card">
                    <i class="bi bi-shield-lock"></i>
                    <div>
                        <strong>Secure Checkout</strong>
                        <span>Safe online payments</span>
                    </div>
                </div>

                <div class="product-assurance-card">
                    <i class="bi bi-truck"></i>
                    <div>
                        <strong>Reliable Delivery</strong>
                        <span>Order tracking available</span>
                    </div>
                </div>

            </div>
        </div>


        {{-- Product Information --}}
        <div class="col-lg-6">

            <div class="product-detail-content">

                <span class="product-detail-kicker">
                    PURUSHAM GOLD / PREMIUM HERBAL WELLNESS
                </span>

                <h1 class="mb-2">
                    {{ $product->name }}
                </h1>


                @if($approvedReviewsCount)

                    <div class="product-rating mb-3">

                        <span class="stars">
                            @for($i = 1; $i <= 5; $i++)

                                @if($i <= round($averageRating))
                                    ★
                                @else
                                    ☆
                                @endif

                            @endfor
                        </span>

                        <span class="text-muted">
                            {{ number_format($averageRating, 1) }}
                            ({{ $approvedReviewsCount }} reviews)
                        </span>

                    </div>

                @endif

                <div class="productBenefits d-flex flex-wrap align-items-center gap-3 my-3">
                    <div class="product-benefit d-flex align-items-center gap-2">
                        <i class="bi bi-check-circle-fill"></i>
                        <span>Boosts Stamina &amp; Vitality</span>
                    </div>

                    <div class="product-benefit d-flex align-items-center gap-2">
                        <i class="bi bi-check-circle-fill"></i>
                        <span>Clinically Tested Ingredients</span>
                    </div>

                    <div class="product-benefit d-flex align-items-center gap-2">
                        <i class="bi bi-check-circle-fill"></i>
                        <span>Zero Side Effects</span>
                    </div>
                </div>


                {{-- Variant Selection --}}
                @unless($product->enquiry_only)
                <div class="mt-54">

                    <label class="form-label fw-bold">
                        Select Weight
                    </label>

                    <div
                        id="variantOptions"
                        class="d-flex flex-wrap gap-2"
                    >

                        @foreach($product->variants as $index => $variant)

                            @php
                                $variantPrice = $variant->sale_price !== null
                                    ? $variant->sale_price
                                    : $variant->price;
                            @endphp

                            <button type="button"
                                class="variant-btn"
                                data-variant-id="{{ $variant->id }}"
                                data-price="{{ $variant->sale_price ?? $variant->price }}"
                                data-original-price="{{ $variant->price }}"
                                data-stock="{{ $variant->stock }}"
                                data-cod="{{ $variant->cod_available ? 1 : 0 }}"
                                data-advance="{{ $variant->cod_advance_amount ?? 0 }}">

                            {{ $variant->weight }}

                        </button>

                        @endforeach

                    </div>

                </div>
                @endunless


                {{-- Price --}}
                <div class="mt-54">

                    @php
                        $firstVariant = $product->variants->first();
                        $firstPrice = $firstVariant?->price ?? 0;
                        $firstSalePrice = $firstVariant?->sale_price;
                        $firstSellingPrice = $firstSalePrice !== null
                            && (float) $firstSalePrice > 0
                            && (float) $firstSalePrice < (float) $firstPrice
                            ? $firstSalePrice
                            : $firstPrice;
                    @endphp

                    <span
                        class="text-decoration-line-through product-detail-price text-muted opacity-50 me-2 fs-3 fw-medium"
                        id="productOriginalPrice"
                        @if((float) $firstSellingPrice >= (float) $firstPrice) style="display:none" @endif
                    >₹{{ number_format($firstPrice, 2) }}</span>
                    <span class="product-detail-price" id="productPrice">₹{{ number_format($firstSellingPrice, 2) }}</span>
                    <p>MRP incl. of all taxes</p>

                </div>


                <!-- Stock -->
                <!-- <div
                    id="stockMessage"
                    class="mt-2"
                >

                    @if($firstVariant && $firstVariant->stock > 0)

                        <span class="text-success">
                            In Stock
                        </span>

                    @else

                        <span class="text-danger">
                            Out of Stock
                        </span>

                    @endif

                </div> -->


                {{-- Quantity --}}
                <div class="d-flex gap-3 mt-4">
                    @unless($product->enquiry_only)
                    <div class="qty">
                        <label class="form-label fw-bold">
                            Quantity
                        </label>

                        <div class="quantity-control">

                            <button
                                type="button"
                                id="qtyMinus"
                            >
                                −
                            </button>

                            <input
                                type="number"
                                id="productQuantity"
                                value="1"
                                min="1"
                                max="{{ $firstVariant->stock ?? 0 }}"
                            >

                            <button
                                type="button"
                                id="qtyPlus"
                            >
                                +
                            </button>
                        </div>
                    </div>
                    @endunless
                    <div class="cartToAdd flex-grow-1">
                        @if($product->enquiry_only)

                            <button
                                type="button"
                                class="btn btn-gold btn-lg w-100 product-enquiry-trigger"
                                data-product-id="{{ $product->id }}"
                                data-product-name="{{ $product->name }}"
                            >
                                <i class="bi bi-chat-square-text"></i>
                                Enquire Now
                            </button>

                        @elseif($product->status === 'coming_soon')

                            <button
                                type="button"
                                class="btn btn-outline-gold btn-lg w-100"
                                disabled
                            >
                                <i class="bi bi-clock"></i>
                                Coming Soon
                            </button>

                            <div class="coming-soon-message mt-3">
                                This product will be available shortly.
                            </div>

                        @else

                            <button
                                type="button"
                                id="addToCartBtn"
                                class="btn btn-gold btn-lg w-100"
                                data-product-id="{{ $product->id }}"
                            >
                                <i class="bi bi-cart-plus"></i>
                                Add to Cart
                            </button>

                        @endif
                    </div>
                </div>

                @if($product->enquiry_only)
                    <div class="mt-2">
                        <button
                            type="button"
                            class="btn btn-outline-gold w-100 product-enquiry-trigger"
                            data-product-id="{{ $product->id }}"
                            data-product-name="{{ $product->name }}"
                        >
                            <i class="bi bi-envelope"></i> Send Enquiry
                        </button>
                    </div>
                @else
                    <div class="mt-2">
                        <button type="button" id="buyNowBtn" class="btn btn-gold w-100" style="background:#d4af37!important;color:#050505 !important" data-product-id="{{ $product->id }}">
                            <i class="bi bi-lightning-charge"></i> Buy Now
                        </button>
                    </div>
                @endif

                <div class="my-4">
                    <div class="product-delivery-check-heading">
                        <i class="bi bi-truck"></i>
                        <strong>Check delivery availability</strong>
                    </div>
                    <div class="input-group mt-2">
                        <input
                            type="text"
                            id="productDeliveryPincode"
                            class="form-control"
                            inputmode="numeric"
                            maxlength="6"
                            pattern="[1-9][0-9]{5}"
                            placeholder="Enter 6-digit pincode"
                            value="{{ $defaultAddress?->pincode }}"
                        >
                        <button type="button" id="checkProductDeliveryBtn" class="btn btn-outline-light">
                            Check
                        </button>
                    </div>
                    <div id="productDeliveryMessage" class="small mt-2" aria-live="polite"></div>
                    @if($defaultAddress)
                        <div class="small text-muted mt-1">Using your saved address pincode.</div>
                    @endif
                </div>

                <!-- <div class="product-badges d-flex flex-wrap gap-2 mt-3">
                    <span class="trust-badge">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-leaf" viewBox="0 0 16 16">
                        <path d="M1.4 1.7c.216.289.65.84 1.725 1.274 1.093.44 2.884.774 5.834.528l.37-.023c1.823-.06 3.117.598 3.956 1.579C14.16 6.082 14.5 7.41 14.5 8.5c0 .58-.032 1.285-.229 1.997q.198.248.382.54c.756 1.2 1.19 2.563 1.348 3.966a1 1 0 0 1-1.98.198c-.13-.97-.397-1.913-.868-2.77C12.173 13.386 10.565 14 8 14c-1.854 0-3.32-.544-4.45-1.435-1.125-.887-1.89-2.095-2.391-3.383C.16 6.62.16 3.646.509 1.902L.73.806zm-.05 1.39c-.146 1.609-.008 3.809.74 5.728.457 1.17 1.13 2.213 2.079 2.961.942.744 2.185 1.22 3.83 1.221 2.588 0 3.91-.66 4.609-1.445-1.789-2.46-4.121-1.213-6.342-2.68-.74-.488-1.735-1.323-1.844-2.308-.023-.214.237-.274.38-.112 1.4 1.6 3.573 1.757 5.59 2.045 1.227.215 2.21.526 3.033 1.158.058-.39.075-.782.075-1.158 0-.91-.288-1.988-.975-2.792-.626-.732-1.622-1.281-3.167-1.229l-.316.02c-3.05.253-5.01-.08-6.291-.598a5.3 5.3 0 0 1-1.4-.811"/>
                        </svg>
                        Herbal Ingredients
                    </span>

                    <span class="trust-badge">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-flask" viewBox="0 0 16 16">
                        <path d="M4.5 0a.5.5 0 0 0 0 1H5v5.36L.503 13.717A1.5 1.5 0 0 0 1.783 16h12.434a1.5 1.5 0 0 0 1.28-2.282L11 6.359V1h.5a.5.5 0 0 0 0-1zM10 2H9a.5.5 0 0 0 0 1h1v1H9a.5.5 0 0 0 0 1h1v1H9a.5.5 0 0 0 0 1h1.22l.61 1H10a.5.5 0 1 0 0 1h1.442l.611 1H11a.5.5 0 1 0 0 1h1.664l.611 1H12a.5.5 0 1 0 0 1h1.886l.758 1.24a.5.5 0 0 1-.427.76H1.783a.5.5 0 0 1-.427-.76l4.57-7.48A.5.5 0 0 0 6 6.5V1h4z"/>
                        </svg>
                        Quality Tested
                    </span>

                    <span class="trust-badge">
                        <i class="bi bi-shield-check"></i>
                        Safe & Trusted
                    </span>

                    <span class="trust-badge">
                        <i class="bi bi-heart-pulse"></i>
                        Daily Wellness
                    </span>

                    <span class="trust-badge">
                        <i class="bi bi-geo-alt-fill"></i>
                        Made in India
                    </span>

                    <span class="trust-badge">
                        <i class="bi bi-patch-check-fill"></i>
                        Quality Assured
                    </span>

                </div> -->


                <!-- COD Info -->
                <!-- <div
                    id="codInfo"
                    class="cod-info mt-3"
                >
                </div> -->

                @if(false)

                {{-- Description --}}
                @if($product->description)

                    <div class="product-description mt-5">

                        <h4>
                            Purusham Gold {{ $product->name }}
                        </h4>

                        <div class="mt-3">
                            {!! nl2br(e($product->description)) !!}
                        </div>

                    </div>

                @endif

                @if($product->faqs->count())
                    <section class="product-faqs mt-5">
                        <span class="section-subtitle">PRODUCT FAQS</span>
                        <h2 class="section-title">Questions & Answers</h2>

                        <div class="accordion mt-4" id="productFaqAccordion">
                            @foreach($product->faqs as $index => $faq)
                                <div class="accordion-item">
                                    <h3 class="accordion-header" id="productFaqHeading{{ $faq->id }}">
                                        <button class="accordion-button {{ $index ? 'collapsed' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#productFaq{{ $faq->id }}" aria-expanded="{{ $index ? 'false' : 'true' }}" aria-controls="productFaq{{ $faq->id }}">
                                            {{ $faq->question }}
                                        </button>
                                    </h3>
                                    <div id="productFaq{{ $faq->id }}" class="accordion-collapse collapse {{ $index ? '' : 'show' }}" data-bs-parent="#productFaqAccordion">
                                        <div class="accordion-body">{{ $faq->answer }}</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endif


                <section class="product-reviews mt-5">

                    <div class="reviews-header mb-4">

                        <span class="section-subtitle">
                            CUSTOMER REVIEWS
                        </span>

                        <h2 class="section-title">
                            Reviews & Ratings
                        </h2>

                    </div>


                    {{-- Average Rating --}}



                    {{-- Review Slider --}}
                    <div id="productReviewCarousel" class="review-slider carousel slide" data-bs-ride="carousel" data-bs-interval="6000">

                        <div class="carousel-inner">

                            @forelse($product->reviews as $index => $review)

                                <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                    <div class="review-item">

                                <div class="review-top">

                                    <strong>
                                        {{ $review->name }}
                                    </strong>

                                    <span class="review-stars">
                                        @for($i = 1; $i <= 5; $i++)
                                            {{ $i <= $review->rating ? '★' : '☆' }}
                                        @endfor
                                    </span>

                                </div>

                                <p class="mt-2 mb-0">
                                    {{ $review->review }}
                                </p>

                                    @if($review->image)
                                        @if($review->media_type === 'video' || (!$review->media_type && \Illuminate\Support\Str::endsWith(strtolower($review->image), ['.mp4', '.mov', '.webm', '.avi'])))
                                            <video class="review-media mt-3" controls playsinline preload="metadata">
                                                <source src="{{ asset('storage/' . $review->image) }}">
                                            </video>
                                        @else
                                            <img class="review-media mt-3" src="{{ asset('storage/' . $review->image) }}" alt="Review by {{ $review->name }}" loading="lazy">
                                        @endif
                                    @endif

                                    </div>
                                </div>

                            @empty

                                <div class="carousel-item active">
                                    <p class="text-muted mb-0">
                                        No reviews yet. Be the first to review this product.
                                    </p>
                                </div>

                            @endforelse

                        </div>

                        @if($product->reviews->count() > 1)
                            <button class="carousel-control-prev" type="button" data-bs-target="#productReviewCarousel" data-bs-slide="prev" aria-label="Previous review">
                                <span class="carousel-control-prev-icon"></span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#productReviewCarousel" data-bs-slide="next" aria-label="Next review">
                                <span class="carousel-control-next-icon"></span>
                            </button>
                        @endif

                    </div>


                        {{-- Review Form --}}
                        @auth

                            <div class="review-form mt-5">

                                <h3>
                                    Write a Review
                                </h3>

                                <form id="reviewForm">

                                    @csrf

                                    <div class="mb-3">

                                        <label class="form-label">
                                            Rating
                                        </label>

                                        <select name="rating" class="form-select" required>
                                            <option value="">Select Rating</option>
                                            <option value="5">★★★★★ — Excellent</option>
                                            <option value="4">★★★★ — Very Good</option>
                                            <option value="3">★★★ — Good</option>
                                            <option value="2">★★ — Fair</option>
                                            <option value="1">★ — Poor</option>
                                        </select>

                                    </div>

                                    <div class="mb-3">

                                        <label class="form-label">
                                            Your Review
                                        </label>

                                        <textarea
                                            name="review"
                                            class="form-control"
                                            rows="5"
                                            required
                                        ></textarea>

                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Photo or Video <span class="text-muted">(optional)</span></label>
                                        <label class="review-upload-zone" for="reviewMedia">
                                            <i class="bi bi-cloud-arrow-up"></i>
                                            <span class="review-upload-title">Add a photo or video</span>
                                            <span class="review-upload-subtitle">Tap to choose a file</span>
                                            <span class="review-upload-file" id="reviewMediaName">JPG, PNG, WebP up to 1 MB or video up to 15 MB</span>
                                        </label>
                                        <input type="file" name="media" id="reviewMedia" class="visually-hidden" accept="image/jpeg,image/png,image/webp,video/mp4,video/quicktime,video/webm,video/x-msvideo">
                                    </div>

                                    <button type="submit" class="btn btn-gold">
                                        Submit Review
                                    </button>

                                </form>

                            </div>

                        @else

                            <div class="review-login-box mt-5">

                                <p>
                                    Please login to write a review.
                                </p>

                                <a href="{{ route('login') }}" class="btn btn-gold">
                                    Login to Review
                                </a>

                            </div>

                        @endauth

                    </section>

                @endif

            </div>

        </div>

        <div class="col-lg-12 p-0">
            <div class="row">
                @if($product->videos->count())
                    @foreach($product->videos as $index => $video)
                        <div class="col-sm-3 col-6 mb-4">
                            <div class="product-detail-video-wrap">
                                <video
                                    class="product-detail-video product-media-trigger"
                                    autoplay
                                    loop
                                    playsinline
                                    controls
                                    preload="metadata"
                                    data-media-type="video"
                                    data-media-src="{{ asset('storage/' . $video->video) }}"
                                    data-media-alt="{{ $product->name }} video {{ $index + 1 }}"
                                >
                                    <source src="{{ asset('storage/' . $video->video) }}">
                                    Your browser does not support video playback.
                                </video>
                                <div class="product-mobile-video-controls" aria-label="Video controls">
                                    <button type="button" class="product-mobile-video-play" aria-label="Play video">
                                        <i class="bi bi-pause-fill"></i>
                                    </button>
                                    <button type="button" class="product-mobile-video-mute" aria-label="Mute video">
                                        <i class="bi bi-volume-up-fill"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>

        <div class="row align-items-start">
            <div class="text-center">
                <div class="eyebrow">Simple Daily Routine</div>
                <h3 class="main-heading">How to Use Purusham Gold</h3>
            </div>
            <div class="col-lg-12">
                <div class="row g-4">

                    <!-- Step 1 -->
                    <div class="col-md-4">
                    <div class="step-wrapper text-center">
                        <div class="step-number">1</div>

                        <div class="step-icon">
                        <i class="bi bi-box-seam"></i>
                        </div>

                        <h3 class="step-title">Measure</h3>

                        <p class="step-text">
                        Take one tablespoon of Purusham Gold powder as part of your
                        daily wellness routine.
                        </p>

                        <i class="bi bi-arrow-right arrow"></i>
                    </div>
                    </div>

                    <!-- Step 2 -->
                    <div class="col-md-4">
                    <div class="step-wrapper text-center">
                        <div class="step-number">2</div>

                        <div class="step-icon">
                        <i class="bi bi-hand-index-thumb"></i>
                        </div>

                        <h3 class="step-title">Consume Directly</h3>

                        <p class="step-text">
                        Place the measured powder directly into your mouth and
                        consume it comfortably.
                        </p>

                        <i class="bi bi-arrow-right arrow"></i>
                    </div>
                    </div>

                    <!-- Step 3 -->
                    <div class="col-md-4">
                    <div class="step-wrapper text-center">
                        <div class="step-number">3</div>

                        <div class="step-icon">
                        <i class="bi bi-cup-hot"></i>
                        </div>

                        <h3 class="step-title">Drink & Enjoy</h3>

                        <p class="step-text">
                        Follow with milk or water. For the best experience, enjoy
                        milk immediately after consumption.
                        </p>
                    </div>
                    </div>

                </div>
            </div>

            <!-- Benefits Panel -->
            <div class="col-lg-12">
                <div class="benefits-card">
                    <h2 class="benefits-heading text-center">
                        Designed for Men’s Wellness
                    </h2>

                    <div class="row">

                        <div class="col-lg-3 col-md-6">
                            <div class="benefit-item">
                                <div class="benefit-icon">
                                    <i class="bi bi-lightning-charge"></i>
                                </div>

                                <div>
                                    <h3 class="benefit-title">Strength & Stamina</h3>
                                    <p class="benefit-text">
                                        Supports your everyday strength, stamina and active lifestyle.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-6">
                            <div class="benefit-item">
                                <div class="benefit-icon">
                                    <i class="bi bi-fire"></i>
                                </div>

                                <div>
                                    <h3 class="benefit-title">Daily Energy</h3>
                                    <p class="benefit-text">
                                        A convenient daily routine to help you feel energetic and
                                        ready for the day.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-6">
                            <div class="benefit-item">
                                <div class="benefit-icon">
                                    <i class="bi bi-person-check"></i>
                                </div>

                                <div>
                                    <h3 class="benefit-title">Men’s Vitality</h3>
                                    <p class="benefit-text">
                                        Created for men who value confidence, vitality and consistent
                                        wellness.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-6">
                            <div class="benefit-item">
                                <div class="benefit-icon">
                                    <i class="bi bi-arrow-repeat"></i>
                                </div>

                                <div>
                                    <h3 class="benefit-title">Easy Daily Habit</h3>
                                    <p class="benefit-text">
                                        One simple serving after a meal makes it easy to stay
                                        consistent.
                                    </p>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="daily-note">
                        <i class="bi bi-info-circle-fill"></i>
                        Best used consistently once a day after a meal, followed by milk
                        or water.
                    </div>

                </div>
            </div>
        </div>


    </div>

    @include('frontend.products.partials.detail-lower')

    @if($similarProducts->count())
        <section class="similar-products mt-5" aria-labelledby="similarProductsTitle">
            <div class="d-flex align-items-end justify-content-between gap-3 mb-3">
                <div>
                    <span class="section-subtitle">KEEP EXPLORING</span>
                    <h2 id="similarProductsTitle" class="section-title mb-0">You May Also Like</h2>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <button type="button" class="similar-products-arrow" data-direction="prev" aria-label="Previous similar products">
                        <i class="bi bi-chevron-left"></i>
                    </button>
                    <button type="button" class="similar-products-arrow" data-direction="next" aria-label="Next similar products">
                        <i class="bi bi-chevron-right"></i>
                    </button>
                    <a href="{{ route('products.index') }}" class="similar-products-link">View all <i class="bi bi-arrow-up-right"></i></a>
                </div>
            </div>

            <div class="row related-products">
                @foreach($similarProducts as $similarProduct)
                @php
                    $similarImage = $similarProduct->featured_image;
                    if (!$similarImage && $similarProduct->images->count()) {
                        $similarImage = $similarProduct->images->first()->image;
                    }
                    $similarVariant = $similarProduct->variants->sortBy(function ($variant) {
                        return $variant->sale_price ?? $variant->price;
                    })->first();
                    $similarPrice = $similarVariant?->sale_price ?? $similarVariant?->price;
                @endphp
                <div class="col-sm-3">
                    <div class="product-image" onClick="window.location='{{ route('products.show', $similarProduct->slug) }}'">
                        @include('frontend.products.partials.badge', [
                            'product' => $similarProduct,
                            'class' => 'similar-product-badge',
                        ])

                        @if($similarImage)
                            <img class="img-fluid" src="{{ asset('storage/' . ltrim($similarImage, '/')) }}" alt="{{ $similarProduct->name }}" loading="lazy">
                        @else
                            <i class="bi bi-image"></i>
                        @endif
                    </div>
                    <div class="similar-product-body">
                        <h3>{{ $similarProduct->name }}</h3>
                        @if($similarPrice !== null)
                            <p class="fw-bold">₹{{ number_format($similarPrice, 2) }}</p>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </section>
    @endif

</div>

<div id="productMediaViewer" class="product-media-viewer" aria-hidden="true">
    <button type="button" class="product-media-close" aria-label="Close media viewer">
        <i class="bi bi-x-lg"></i>
    </button>
    <button type="button" class="product-media-nav product-media-prev" aria-label="Previous media">
        <i class="bi bi-chevron-left"></i>
    </button>
    <div class="product-media-viewer-stage">
        <div id="productMediaViewerContent"></div>
        <div id="productMediaViewerCaption" class="product-media-caption"></div>
    </div>
    <button type="button" class="product-media-nav product-media-next" aria-label="Next media">
        <i class="bi bi-chevron-right"></i>
    </button>
</div>

@php
    $stickyProductImage = $product->featured_image;
    if (!$stickyProductImage && $product->images->count()) {
        $stickyProductImage = $product->images->first()->image;
    }
@endphp

<div id="stickyAddToCart" class="sticky-add-to-cart" aria-hidden="true">
    <div class="sticky-add-to-cart-inner">
        <div class="sticky-product-summary">
            @if($stickyProductImage)
                <img
                    src="{{ asset('storage/' . ltrim($stickyProductImage, '/')) }}"
                    alt="{{ $product->name }}"
                    class="sticky-product-image"
                >
            @endif

            <div class="sticky-product-details">
                <strong>{{ $product->name }}</strong>
                <span class="sticky-product-rating" aria-label="Rated {{ number_format($averageRating, 1) }} out of 5">
                    <span aria-hidden="true">★</span>
                    {{ number_format($averageRating, 1) }} ({{ $approvedReviewsCount }} reviews)
                </span>
                <span id="stickyProductPrice" class="sticky-product-price">₹{{ number_format($firstSellingPrice, 2) }}</span>
            </div>
        </div>

        <div class="sticky-purchase-controls">
            @unless($product->enquiry_only)
            <div class="sticky-quantity-control" aria-label="Quantity">
                <button type="button" id="stickyQtyMinus" aria-label="Decrease quantity">−</button>
                <input type="number" id="stickyProductQuantity" value="1" min="1" max="{{ $firstVariant->stock ?? 0 }}" aria-label="Product quantity">
                <button type="button" id="stickyQtyPlus" aria-label="Increase quantity">+</button>
            </div>
            @endunless

            @if($product->enquiry_only)
                <button
                    type="button"
                    class="btn btn-gold sticky-cart-button product-enquiry-trigger"
                    data-product-id="{{ $product->id }}"
                    data-product-name="{{ $product->name }}"
                >
                    <i class="bi bi-chat-square-text"></i>
                    Enquire Now
                </button>
            @elseif($product->status === 'coming_soon')
                <button type="button" class="btn btn-outline-gold sticky-cart-button" disabled>
                    <i class="bi bi-clock"></i>
                    Coming Soon
                </button>
            @else
                <button type="button" id="stickyBuyNowBtn" class="btn btn-gold sticky-cart-button">
                    <i class="bi bi-lightning-charge-fill"></i>
                    <span>Buy Now</span>
                </button>
            @endif
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
.product-media-trigger {
    cursor: zoom-in;
}

.product-detail-video-wrap {
    position: relative;
}

.product-mobile-video-controls {
    display: none;
}

body.product-media-is-open {
    overflow: hidden;
}

.product-media-viewer {
    position: fixed;
    inset: 0;
    z-index: 3000;
    display: none;
    align-items: center;
    justify-content: center;
    padding: 56px 70px;
    background: rgba(3, 3, 3, .94);
}

.product-media-viewer.is-open {
    display: flex;
}

.product-media-viewer-stage {
    display: flex;
    max-width: min(92vw, 1100px);
    max-height: 88vh;
    flex-direction: column;
    align-items: center;
    justify-content: center;
}

.product-media-viewer-stage img,
.product-media-viewer-stage video {
    display: block;
    max-width: min(88vw, 1050px);
    max-height: 80vh;
    object-fit: contain;
    border: 1px solid rgba(212, 175, 55, .35);
    border-radius: 10px;
    background: #090909;
    box-shadow: 0 24px 70px rgba(0, 0, 0, .55);
}

.product-media-close,
.product-media-nav {
    position: absolute;
    z-index: 1;
    display: grid;
    place-items: center;
    width: 44px;
    height: 44px;
    padding: 0;
    border: 1px solid rgba(212, 175, 55, .45);
    border-radius: 50%;
    color: #f7e6ae;
    background: rgba(17, 16, 12, .9);
    font-size: 20px;
}

.product-media-close { top: 20px; right: 24px; }
.product-media-prev { top: 50%; left: 22px; transform: translateY(-50%); }
.product-media-next { top: 50%; right: 22px; transform: translateY(-50%); }
.product-media-close:hover,
.product-media-nav:hover { color: #080808; background: var(--pg-gold); }

.product-media-caption {
    max-width: 80vw;
    margin-top: 12px;
    color: #c8c0b2;
    font-size: 12px;
    text-align: center;
}

@media (max-width: 576px) {
    .product-detail-video-wrap video::-webkit-media-controls {
        display: none !important;
    }

    .product-mobile-video-controls {
        position: absolute;
        right: 8px;
        bottom: 8px;
        left: 8px;
        z-index: 3;
        display: flex;
        justify-content: space-between;
        pointer-events: none;
    }

    .product-mobile-video-controls button {
        display: grid;
        width: 34px;
        height: 34px;
        place-items: center;
        padding: 0;
        border: 1px solid rgba(255, 255, 255, .5);
        border-radius: 50%;
        color: #fff;
        background: rgba(0, 0, 0, .68);
        pointer-events: auto;
    }

    .product-media-viewer { padding: 52px 12px 38px; }
    .product-media-viewer-stage img,
    .product-media-viewer-stage video { max-width: 94vw; max-height: 74vh; }
    .product-media-close { top: 12px; right: 12px; }
    .product-media-prev { left: 8px; }
    .product-media-next { right: 8px; }
}

.product-image{
    object-fit: cover;
    width: 100%;
}
.product-video-carousel {
    overflow: hidden;
    border: 1px solid rgba(212, 175, 55, .28);
    border-radius: 12px;
    background: #090909;
}

.product-image-carousel {
    width: 100%;
    max-width: 540px;
    margin: 0 auto;
}

.product-image-carousel .product-detail-image-wrapper {
    padding: 8px;
    border-radius: 12px;
}

.product-image-carousel .product-detail-image {
    height: 410px;
    padding: 14px;
    object-fit: contain;
}

.product-detail-image-badge {
    display: inline-block;
    margin: 0 0 12px 2px;
    padding: 7px 12px;
    color: #080808;
    background: var(--pg-gold);
    border: 1px solid var(--pg-gold);
    border-radius: 4px;
    font-size: 10px;
    font-weight: 900;
    letter-spacing: .08em;
    text-transform: uppercase;
}

.product-image-carousel .carousel-control-prev,
.product-image-carousel .carousel-control-next {
    width: 12%;
}

.product-image-dots {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    min-height: 28px;
    margin-top: -30px;
}

.product-image-dots button {
    width: 8px;
    height: 8px;
    padding: 0;
    border: 0;
    border-radius: 50%;
    background: rgba(212, 175, 55, .35);
    transition: width .2s ease, background .2s ease;
}

.product-image-dots button.active {
    width: 24px;
    border-radius: 999px;
    background: var(--pg-gold);
}

.product-detail-video {
    display: block;
    width: 100%;
    height: 100%;
    /* aspect-ratio: 16 / 9; */
    object-fit: cover;
}

.product-video-carousel .carousel-control-prev,
.product-video-carousel .carousel-control-next {
    width: 12%;
}

.product-faqs .accordion-item {
    overflow: hidden;
    border-color: rgba(212, 175, 55, .2);
    background: #11100c;
}

.product-faqs .accordion-button {
    color: #f5eee2;
    background: #11100c;
    box-shadow: none;
}

.product-faqs .accordion-button:not(.collapsed) {
    color: #080808;
    background: var(--pg-gold);
}

.product-faqs .accordion-body {
    color: var(--pg-muted);
}

.review-media {
    display: block;
    width: min(100%, 230px);
    max-height: 155px;
    object-fit: contain;
    border: 1px solid rgba(212, 175, 55, .2);
    border-radius: 8px;
    background: #090909;
}

.review-slider {
    width: 100%;
    min-height: 170px;
    padding: 0 48px;
    border: 1px solid rgba(212, 175, 55, .18);
    border-radius: 14px;
    background: linear-gradient(145deg, rgba(212, 175, 55, .08), rgba(17, 16, 12, .92));
    box-shadow: 8px 8px 0 rgba(212, 175, 55, .04);
}

.review-slider .carousel-inner {
    width: 100%;
}

.review-slider .review-item {
    min-height: 170px;
    padding: 24px 10px;
}

.review-slider .carousel-control-prev,
.review-slider .carousel-control-next {
    width: 42px;
}

.product-detail-lower {
    width: 100%;
    margin-top: 26px;
}

.product-delivery-check {
    padding: 16px;
    border: 1px solid rgba(212, 164, 60, .28);
    border-radius: 10px;
    background: rgba(0, 0, 0, .18);
}

.product-delivery-check-heading {
    display: flex;
    align-items: center;
    gap: 8px;
}

.product-delivery-check-heading i {
    color: var(--pg-gold);
}

@media (max-width: 991.98px) {
    .product-image-carousel .product-detail-image {
        height: min(72vw, 380px);
        padding: 12px;
    }

    .product-detail-page {
        padding-bottom: 92px !important;
    }
}

@media (max-width: 576px) {
    .product-image-carousel .product-detail-image {
        height: min(84vw, 330px);
        padding: 10px;
    }

    .product-detail-image-badge {
        margin-bottom: 8px;
        padding: 6px 10px;
        font-size: 9px;
    }
}

.review-upload-zone {
    display: flex;
    min-height: 130px;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 4px;
    padding: 18px;
    cursor: pointer;
    border: 1px dashed rgba(212, 175, 55, .55);
    border-radius: 10px;
    color: var(--pg-muted);
    background: rgba(212, 175, 55, .06);
    text-align: center;
    transition: border-color .2s ease, background .2s ease;
}

.review-upload-zone:hover,
.review-upload-zone:focus-within {
    border-color: var(--pg-gold);
    background: rgba(212, 175, 55, .12);
}

.review-upload-zone > i {
    color: var(--pg-gold);
    font-size: 28px;
}

.review-upload-title {
    color: var(--pg-light-gold);
    font-weight: 700;
}

.review-upload-subtitle,
.review-upload-file {
    font-size: 12px;
}

.review-upload-file {
    color: var(--pg-muted);
}

.similar-products {
    padding-top: 28px;
    border-top: 1px solid rgba(212, 175, 55, .14);
}

.similar-products-link {
    flex: 0 0 auto;
    color: var(--pg-gold);
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
}

.similar-products-arrow {
    display: inline-grid;
    width: 32px;
    height: 32px;
    place-items: center;
    padding: 0;
    border: 1px solid rgba(212, 175, 55, .35);
    border-radius: 50%;
    color: var(--pg-light-gold);
    background: #11100c;
    transition: color .2s ease, background .2s ease, border-color .2s ease;
}

.similar-products-arrow:hover {
    border-color: var(--pg-gold);
    color: #080808;
    background: var(--pg-gold);
}

.similar-products-track {
    display: flex;
    gap: 16px;
    overflow-x: auto;
    padding: 4px 2px 14px;
    scroll-snap-type: x mandatory;
    scrollbar-width: none;
    overscroll-behavior-inline: contain;
}

.similar-products-track::-webkit-scrollbar {
    display: none;
}

.similar-product-card {
    flex: 0 0 210px;
    overflow: hidden;
    scroll-snap-align: start;
    border: 1px solid rgba(212, 175, 55, .22);
    border-radius: 10px;
    background: #11100c;
    box-shadow: 5px 5px 0 rgba(212, 175, 55, .04);
}

.similar-product-image {
    display: grid;
    height: 170px;
    place-items: center;
    color: var(--pg-gold);
    background: #181818;
}

.similar-product-image img {
    width: 100%;
    height: 100%;
    object-fit: contain;
}

.similar-product-body {
    padding: 13px 14px 15px;
}

.similar-product-body h3 {
    margin-bottom: 5px;
    font-size: 14px;
}

.similar-product-body h3 a {
    color: #f5eee2;
    text-decoration: none;
}

.similar-product-body strong {
    color: #bcbcbc;
    font-size: 14px;
}

.sticky-add-to-cart {
    position: fixed;
    z-index: 1040;
    right: 0;
    bottom: 0;
    left: 0;
    display: none;
    padding: 10px 16px;
    border-top: 2px solid var(--pg-gold);
    background: linear-gradient(90deg, rgba(38, 29, 8, .98), rgba(9, 9, 9, .98) 42%, rgba(38, 29, 8, .98));
    box-shadow: 0 -8px 28px rgba(212, 175, 55, .2);
    backdrop-filter: blur(12px);
}

.sticky-add-to-cart.is-visible {
    display: block;
    animation: stickyCartReveal .22s ease-out;
}

.sticky-add-to-cart-inner {
    display: flex;
    width: min(100%, 1180px);
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    margin: 0 auto;
}

.sticky-product-summary,
.sticky-purchase-controls {
    display: flex;
    align-items: center;
    gap: 12px;
}

.sticky-product-image {
    width: 52px;
    height: 52px;
    flex: 0 0 52px;
    object-fit: cover;
    border: 2px solid var(--pg-gold);
    border-radius: 8px;
    box-shadow: 0 0 16px rgba(212, 175, 55, .22);
}

.sticky-product-details {
    display: grid;
    gap: 3px;
    min-width: 0;
}

.sticky-product-details strong {
    overflow: hidden;
    max-width: 360px;
    color: #f5eee2;
    font-size: 14px;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.sticky-product-rating {
    color: var(--pg-muted);
    font-size: 12px;
}

.sticky-product-rating span {
    color: var(--pg-gold);
}

.sticky-product-price {
    color: var(--pg-gold);
    font-size: 14px;
    font-weight: 800;
}

.sticky-quantity-control {
    display: flex;
    height: 42px;
    align-items: center;
    border: 1px solid rgba(212, 175, 55, .35);
    border-radius: 6px;
    background: #11100c;
}

.sticky-quantity-control button,
.sticky-quantity-control input {
    width: 34px;
    height: 40px;
    padding: 0;
    border: 0;
    color: #f5eee2;
    background: transparent;
    text-align: center;
}

.sticky-quantity-control button {
    color: var(--pg-gold);
    font-size: 20px;
}

.sticky-quantity-control input {
    width: 38px;
    border-right: 1px solid rgba(212, 175, 55, .2);
    border-left: 1px solid rgba(212, 175, 55, .2);
    -moz-appearance: textfield;
}

.sticky-quantity-control input::-webkit-inner-spin-button,
.sticky-quantity-control input::-webkit-outer-spin-button {
    margin: 0;
    -webkit-appearance: none;
}

.sticky-cart-button {
    min-width: 150px;
    min-height: 42px;
    box-shadow: 0 0 14px rgba(212, 175, 55, .28);
}

@keyframes stickyCartReveal {
    from { transform: translateY(100%); }
    to { transform: translateY(0); }
}

@media (max-width: 575.98px) {
    .similar-products-arrow {
        width: 30px;
        height: 30px;
    }

    .similar-products-link {
        display: none;
    }

    .similar-product-card {
        flex-basis: 182px;
    }

    .similar-product-image {
        height: 145px;
    }
}

@media (max-width: 575.98px) {
    .product-detail-lower {
        margin-top: 18px;
    }

    .product-image-carousel {
        max-width: none;
    }

    .product-image-carousel .product-detail-image {
        height: 330px;
    }

    .product-detail-video {
        aspect-ratio: 4 / 3;
    }

    .product-faqs .accordion-button {
        padding: 14px;
        font-size: 14px;
    }

    .review-slider {
        padding: 0 30px;
    }

    .review-slider .review-item {
        padding: 20px 4px;
    }

    .review-media {
        width: min(100%, 200px);
        max-height: 135px;
    }

    .sticky-add-to-cart {
        padding: 8px 10px;
    }

    .sticky-add-to-cart-inner {
        gap: 8px;
    }

    .sticky-product-image {
        width: 42px;
        height: 42px;
        flex-basis: 42px;
    }

    .sticky-product-details strong {
        max-width: 145px;
        font-size: 12px;
    }

    .sticky-product-rating {
        font-size: 11px;
    }

    .sticky-product-price {
        font-size: 12px;
    }

    .sticky-purchase-controls {
        gap: 6px;
    }

    .sticky-quantity-control {
        height: 38px;
    }

    .sticky-quantity-control button,
    .sticky-quantity-control input {
        width: 27px;
        height: 36px;
    }

    .sticky-quantity-control input {
        width: 30px;
    }

    .sticky-cart-button {
        min-width: 78px;
        min-height: 38px;
        padding: 8px 10px;
        font-size: 12px;
    }

    .sticky-cart-button span {
        display: inline !important;
    }

    .sticky-cart-button i {
        display: none;
    }

    .step-wrapper{padding:14px 8px}.step-number{font-size:12px}.step-icon{width:42px;height:42px;margin:10px auto}.step-icon i{font-size:18px}.step-title{margin:8px 0 5px;font-size:14px}.step-text{margin:0 auto;font-size:11px;line-height:1.5;max-width:220px}.step-wrapper .arrow{display:none}.main-heading{margin-bottom:8px;font-size:21px}.eyebrow{font-size:9px;letter-spacing:.14em}
}

@media (max-width: 767.98px) {
    .product-detail-page{padding-top:24px!important;padding-bottom:28px!important}
    .product-breadcrumb{margin-bottom:14px;font-size:11px}
    .product-detail-page .row.g-5{--bs-gutter-y:1.7rem}
    .product-image-carousel .product-detail-image{height:250px}
    .product-image-thumbnails{gap:6px;margin-top:8px}.product-image-thumbnail{width:54px;height:54px}
    .product-assurance-grid{gap:8px;margin-top:18px}.product-assurance-card{min-height:68px;padding:10px 8px;gap:8px}.product-assurance-card i{font-size:20px}.product-assurance-card strong{font-size:12px}.product-assurance-card span{font-size:10px}
    .product-detail-content{padding-top:0}.product-detail-kicker{font-size:9px;letter-spacing:.12em}.product-detail-content h1{margin-bottom:7px!important;font-size:clamp(1.45rem,7vw,2rem);line-height:1.12}.product-rating{margin-bottom:10px!important;font-size:12px}.productBenefits{gap:7px!important;margin:10px 0!important}.product-benefit{font-size:11px;gap:5px!important}.product-benefit i{font-size:12px}
    .product-detail-content .mt-54{margin-top:18px!important}.product-detail-price{font-size:1.55rem!important}.product-detail-content .mt-54 p{margin-bottom:0;font-size:11px}.quantity-control{height:38px}.quantity-control button,.quantity-control input{height:36px}.cartToAdd .btn{padding:9px 10px;font-size:12px}
    .product-detail-video{aspect-ratio:1.25/1;height:auto}.product-detail-page > .col-lg-12 .row{--bs-gutter-x:.65rem;--bs-gutter-y:.65rem}.product-detail-page > .col-lg-12 .row > .col-sm-3{width:50%;padding-right:calc(var(--bs-gutter-x)*.5);padding-left:calc(var(--bs-gutter-x)*.5)}
    .similar-products{margin-top:28px!important;padding-top:20px}.similar-products .d-flex.align-items-end{align-items:center!important}.similar-products .section-title{font-size:20px}.related-products{--bs-gutter-x:.65rem;--bs-gutter-y:.8rem}.related-products > [class*="col-"]{width:50%;padding-right:calc(var(--bs-gutter-x)*.5);padding-left:calc(var(--bs-gutter-x)*.5)}.related-products .product-image{height:145px}.related-products .similar-product-body{padding:9px 8px}.related-products .similar-product-body h3{font-size:12px;line-height:1.3}.related-products .similar-product-body p{font-size:13px;margin-bottom:0}
    .sticky-add-to-cart{padding:7px 8px}.sticky-add-to-cart-inner{gap:6px}.sticky-product-summary{min-width:0;flex:1;gap:7px}.sticky-product-image{width:36px;height:36px;flex-basis:36px}.sticky-product-details strong{max-width:108px;font-size:10px}.sticky-product-rating,.sticky-product-price{font-size:10px}.sticky-purchase-controls{flex:0 0 auto;gap:4px}.sticky-quantity-control{height:34px}.sticky-quantity-control button,.sticky-quantity-control input{width:23px;height:32px;font-size:16px}.sticky-quantity-control input{width:27px}.sticky-cart-button{min-height:34px;padding:6px 8px;font-size:11px}.sticky-cart-button i{margin:0!important}
}
</style>
@endpush

@push('scripts')

<script>

    document.addEventListener('DOMContentLoaded', function () {

        const carousel = document.getElementById('productImageCarousel');

        if (!carousel) return;

        const thumbnails = document.querySelectorAll('.product-image-thumbnail');

        carousel.addEventListener('slid.bs.carousel', function (event) {

            thumbnails.forEach(function (thumbnail) {
                thumbnail.classList.remove('active');
            });

            const activeThumbnail = thumbnails[event.to];

            if (activeThumbnail) {
                activeThumbnail.classList.add('active');
            }
        });

    });


$(document).ready(function () {

    let selectedVariant = null;
    let productDeliveryRequest = null;

    const stickyAddToCart = $('#stickyAddToCart');
    const stickyQuantity = $('#stickyProductQuantity');
    const productQuantity = $('#productQuantity');

    function syncQuantity(source, target) {
        const max = parseInt(source.attr('max')) || 0;
        let quantity = parseInt(source.val()) || 1;

        quantity = Math.max(1, quantity);
        if (max > 0) {
            quantity = Math.min(quantity, max);
        }

        source.val(quantity);
        target.val(quantity);
    }

    function updateStickyCartVisibility() {
        if (!stickyAddToCart.length) {
            return;
        }

        const scrollableHeight = document.documentElement.scrollHeight - window.innerHeight;
        const scrollProgress = scrollableHeight > 0
            ? window.scrollY / scrollableHeight
            : 0;
        const shouldShow = scrollProgress >= 0.2;

        stickyAddToCart.toggleClass('is-visible', shouldShow).attr('aria-hidden', shouldShow ? 'false' : 'true');
    }

    $(window).on('scroll resize', updateStickyCartVisibility);
    updateStickyCartVisibility();

    $('#stickyQtyMinus').on('click', function () {
        stickyQuantity.val((parseInt(stickyQuantity.val()) || 1) - 1).trigger('input');
    });

    $('#stickyQtyPlus').on('click', function () {
        stickyQuantity.val((parseInt(stickyQuantity.val()) || 1) + 1).trigger('input');
    });

    stickyQuantity.on('input', function () {
        syncQuantity(stickyQuantity, productQuantity);
    });

    productQuantity.on('input', function () {
        syncQuantity(productQuantity, stickyQuantity);
    });

    $('#stickyBuyNowBtn').on('click', function () {
        syncQuantity(stickyQuantity, productQuantity);
        $('#buyNowBtn').trigger('click');
    });

    function checkProductDelivery() {
        const pincode = $('#productDeliveryPincode').val();
        const message = $('#productDeliveryMessage');
        const button = $('#checkProductDeliveryBtn');

        message.removeClass('text-success text-danger text-warning').empty();

        if (!/^[1-9][0-9]{5}$/.test(pincode)) {
            message.addClass('text-danger').text('Enter a valid 6-digit pincode.');
            return;
        }

        if (productDeliveryRequest) {
            productDeliveryRequest.abort();
        }

        button.prop('disabled', true).text('Checking...');
        message.addClass('text-warning').text('Checking delivery availability...');

        productDeliveryRequest = $.ajax({
            url: "{{ route('delivery.check') }}",
            type: 'POST',
            data: {
                _token: "{{ csrf_token() }}",
                pincode: pincode,
                cod: 0
            }
        }).done(function (response) {
            const courier = response.couriers?.[0];
            const courierText = courier?.name ? ` Courier: ${courier.name}.` : '';

            if (response.success && response.serviceable) {
                message.removeClass('text-warning text-danger').addClass('text-success')
                    .text('Delivery available for this pincode.' + courierText);
                return;
            }

            message.removeClass('text-warning text-success').addClass('text-danger')
                .text('Delivery is not available for this pincode.');
        }).fail(function (xhr) {
            if (xhr.statusText === 'abort') return;
            message.removeClass('text-warning text-success').addClass('text-danger')
                .text(xhr.responseJSON?.message || 'Delivery check is unavailable right now.');
        }).always(function () {
            button.prop('disabled', false).text('Check');
        });
    }

    $('#productDeliveryPincode').on('input', function () {
        this.value = this.value.replace(/\D/g, '').slice(0, 6);
        $('#productDeliveryMessage').removeClass('text-success text-danger text-warning').empty();
    });

    $('#checkProductDeliveryBtn').on('click', checkProductDelivery);

    @if($defaultAddress?->pincode)
        checkProductDelivery();
    @endif


    /*
    |--------------------------------------------------------------------------
    | Select Variant
    |--------------------------------------------------------------------------
    */

    $(document).on('click', '.variant-btn', function () {

        $('.variant-btn').removeClass('active');

        $(this).addClass('active');

        selectedVariant = $(this);

        updateVariantData();
    });


    /*
    |--------------------------------------------------------------------------
    | Update Variant Data
    |--------------------------------------------------------------------------
    */

    function updateVariantData() {

        if (!selectedVariant || !selectedVariant.length) {
            return;
        }


        const price =
            parseFloat(selectedVariant.data('price')) || 0;

        const stock =
            parseInt(selectedVariant.data('stock')) || 0;

        const cod =
            parseInt(selectedVariant.data('cod')) === 1;

        const advance =
            parseFloat(selectedVariant.data('advance')) || 0;


        /*
        |--------------------------------------------------------------------------
        | Price
        |--------------------------------------------------------------------------
        */

        $('#productPrice').text(
            '₹' + price.toLocaleString('en-IN', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            })
        );

        $('#stickyProductPrice').text(
            '₹' + price.toLocaleString('en-IN', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            })
        );

        const originalPrice =
            parseFloat(selectedVariant.data('original-price')) || price;

        $('#productOriginalPrice')
            .text('₹' + originalPrice.toLocaleString('en-IN', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }))
            .toggle(originalPrice > price);


        /*
        |--------------------------------------------------------------------------
        | Quantity
        |--------------------------------------------------------------------------
        */

        $('#productQuantity')
            .attr('max', stock)
            .val(1);

        $('#stickyProductQuantity')
            .attr('max', stock)
            .val(1);


        /*
        |--------------------------------------------------------------------------
        | Stock
        |--------------------------------------------------------------------------
        */

        if (stock > 0) {

            $('#stockMessage').html(`
                <span class="text-success">
                    In Stock (${stock} available)
                </span>
            `);

            $('#addToCartBtn')
                .prop('disabled', false);

        } else {

            $('#stockMessage').html(`
                <span class="text-danger">
                    Out of Stock
                </span>
            `);

            $('#addToCartBtn')
                .prop('disabled', true);
        }


        /*
        |--------------------------------------------------------------------------
        | COD
        |--------------------------------------------------------------------------
        */

        if (cod) {

            let codText = 'Cash on Delivery available';

            if (advance > 0) {

                codText +=
                    ' with ₹' +
                    advance.toLocaleString('en-IN') +
                    ' advance payment.';
            }

            $('#codInfo').html(
                '<i class="bi bi-truck"></i> ' +
                codText
            );

        } else {

            $('#codInfo').html(
                '<i class="bi bi-credit-card"></i> ' +
                'Online payment required for this variant.'
            );
        }
    }


    /*
    |--------------------------------------------------------------------------
    | Quantity Minus
    |--------------------------------------------------------------------------
    */

    $('#qtyMinus').on('click', function () {

        const input = $('#productQuantity');

        let quantity =
            parseInt(input.val()) || 1;

        if (quantity > 1) {

            input.val(quantity - 1);
        }
    });


    /*
    |--------------------------------------------------------------------------
    | Quantity Plus
    |--------------------------------------------------------------------------
    */

    $('#qtyPlus').on('click', function () {

        const input = $('#productQuantity');

        let quantity =
            parseInt(input.val()) || 1;

        const max =
            parseInt(input.attr('max')) || 0;

        if (max > 0 && quantity < max) {

            input.val(quantity + 1);
        }
    });


    /*
    |--------------------------------------------------------------------------
    | Quantity Manual Input
    |--------------------------------------------------------------------------
    */

    $('#productQuantity').on('input', function () {

        let quantity =
            parseInt($(this).val()) || 1;

        const max =
            parseInt($(this).attr('max')) || 0;


        if (quantity < 1) {
            quantity = 1;
        }

        if (max > 0 && quantity > max) {
            quantity = max;
        }

        $(this).val(quantity);
    });


    /*
    |--------------------------------------------------------------------------
    | Add To Cart
    |--------------------------------------------------------------------------
    */

    $('#addToCartBtn').on('click', function () {

        const button = $(this);


        if (!selectedVariant || !selectedVariant.length) {

            showToast(
                'error',
                'Please select a product variant.'
            );

            return;
        }


        const productId =
            button.data('product-id');

        const variantId =
            selectedVariant.data('variant-id');

        const quantity =
            parseInt(
                $('#productQuantity').val()
            ) || 1;

        const stock =
            parseInt(
                selectedVariant.data('stock')
            ) || 0;


        if (!variantId) {

            showToast(
                'error',
                'Invalid product variant.'
            );

            return;
        }


        if (stock <= 0) {

            showToast(
                'error',
                'This variant is out of stock.'
            );

            return;
        }


        if (quantity > stock) {

            showToast(
                'error',
                'Requested quantity is not available.'
            );

            return;
        }


        $.ajax({

            url: "{{ route('cart.add') }}",

            type: "POST",

            data: {

                _token:
                    $('meta[name="csrf-token"]').attr('content'),

                product_id:
                    productId,

                variant_id:
                    variantId,

                quantity:
                    quantity
            },


            beforeSend: function () {

                button
                    .prop('disabled', true)
                    .html(
                        '<span class="spinner-border spinner-border-sm me-1"></span> Adding...'
                    );
            },


            success: function (response) {

                if (!response.success) {

                    showToast(
                        'error',
                        response.message ||
                        'Unable to add product.'
                    );

                    return;
                }


                showToast(
                    'success',
                    response.message
                );

                if (
                    typeof response.cart_count !== 'undefined'
                ) {

                    $('.cart-count')
                        .text(response.cart_count)
                        .toggle(response.cart_count > 0);
                }

                    window.location.href = "{{ route('cart.index') }}";
            },


            error: function (xhr) {

                if (xhr.status === 401) {

                    window.location.href = "{{ route('login') }}";

                    return;
                }

                let message =
                    'Unable to add product to cart.';


                if (xhr.responseJSON?.errors) {

                    message =
                        Object
                            .values(xhr.responseJSON.errors)
                            .flat()
                            .join('<br>');

                } else if (xhr.responseJSON?.message) {

                    message =
                        xhr.responseJSON.message;
                }


                showToast(
                    'error',
                    message
                );
            },


            complete: function () {

                button
                    .prop('disabled', false)
                    .html(
                        '<i class="bi bi-cart-plus"></i> Add to Cart'
                    );
            }

        });

    });


    /*
    |--------------------------------------------------------------------------
    | Product Thumbnail
    |--------------------------------------------------------------------------
    */

    $(document).on('click', '.product-thumb', function () {

        const image =
            $(this).data('image');

        $('#mainProductImage')
            .attr('src', image);
    });

    $('#productVideoCarousel').on('slide.bs.carousel', function (event) {
        $(this).find('video').each(function () {
            this.pause();
            this.currentTime = 0;
        });

        const nextVideo = $(event.relatedTarget).find('video')[0];
        if (nextVideo) {
            nextVideo.play().catch(function () {});
        }
    });

    $('#productVideoCarousel .carousel-item.active video').each(function () {
        this.play().catch(function () {});
    });

    $('#reviewMedia').on('change', function () {
        const file = this.files[0];
        const label = $('#reviewMediaName');

        if (!file) {
            label.text('JPG, PNG, WebP up to 1 MB or video up to 15 MB');
            return;
        }

        label.text(file.name);
        $('.review-upload-zone > i')
            .removeClass('bi-cloud-arrow-up')
            .addClass(file.type.startsWith('video/') ? 'bi-film' : 'bi-image');
    });


    /*
    |--------------------------------------------------------------------------
    | Initial Variant
    |--------------------------------------------------------------------------
    */

    const firstVariant =
        $('#variantOptions .variant-btn').first();


    if (firstVariant.length) {

        firstVariant.trigger('click');

    }


    /*
    |--------------------------------------------------------------------------
    | Review Form
    |--------------------------------------------------------------------------
    */

    $(document).on('submit', '#reviewForm', function (e) {

        e.preventDefault();


        const form = $(this);

        const button =
            form.find('button[type="submit"]');

        const media = form.find('input[name="media"]')[0]?.files[0];

        if (media) {
            const maxSize = media.type.startsWith('video/')
                ? 15 * 1024 * 1024
                : 1 * 1024 * 1024;

            if (media.size > maxSize) {
                showToast('error', media.type.startsWith('video/')
                    ? 'Video must be 15 MB or smaller.'
                    : 'Image must be 1 MB or smaller.');
                return;
            }
        }


        button.prop('disabled', true);


        $.ajax({

            url:
                "{{ route('products.reviews.store', $product) }}",

            type: "POST",

            data: new FormData(form[0]),

            processData: false,

            contentType: false,


            success: function (response) {

                if (response.success) {

                    toastr.success(
                        response.message
                    );

                    form[0].reset();
                }
            },


            error: function (xhr) {

                if (
                    xhr.status === 422 &&
                    xhr.responseJSON?.errors
                ) {

                    $.each(
                        xhr.responseJSON.errors,
                        function (field, messages) {

                            toastr.error(messages[0]);
                        }
                    );

                } else {

                    toastr.error(
                        xhr.responseJSON?.message ||
                        'Unable to submit review.'
                    );
                }
            },


            complete: function () {

                button.prop(
                    'disabled',
                    false
                );
            }

        });

    });

    const similarProductsTrack = document.getElementById('similarProductsTrack');
    let similarProductsTimer;

    if (similarProductsTrack) {
        const getSimilarProductsStep = function () {
            const card = similarProductsTrack.querySelector('.similar-product-card');
            return card ? card.getBoundingClientRect().width + 16 : 226;
        };

        const moveSimilarProducts = function (direction) {
            const maxScroll = similarProductsTrack.scrollWidth - similarProductsTrack.clientWidth;
            if (maxScroll <= 0) {
                return;
            }

            if (direction === 'next') {
                if (similarProductsTrack.scrollLeft >= maxScroll - 4) {
                    similarProductsTrack.scrollTo({ left: 0, behavior: 'smooth' });
                } else {
                    similarProductsTrack.scrollBy({ left: getSimilarProductsStep(), behavior: 'smooth' });
                }
            } else if (similarProductsTrack.scrollLeft <= 4) {
                similarProductsTrack.scrollTo({ left: maxScroll, behavior: 'smooth' });
            } else {
                similarProductsTrack.scrollBy({ left: -getSimilarProductsStep(), behavior: 'smooth' });
            }
        };

        const startSimilarProductsSlider = function () {
            clearInterval(similarProductsTimer);
            similarProductsTimer = setInterval(function () {
                moveSimilarProducts('next');
            }, 3500);
        };

        $('.similar-products-arrow').on('click', function () {
            moveSimilarProducts($(this).data('direction'));
            startSimilarProductsSlider();
        });

        $(similarProductsTrack)
            .on('mouseenter focusin touchstart', function () {
                clearInterval(similarProductsTimer);
            })
            .on('mouseleave focusout touchend', function () {
                startSimilarProductsSlider();
            });

        startSimilarProductsSlider();
    }

    $('#buyNowBtn').on('click', function () {

        const button = $(this);

        if (!selectedVariant || !selectedVariant.length) {
            showToast('error', 'Please select a product variant.');
            return;
        }

        const variantId = selectedVariant.data('variant-id');
        const quantity = parseInt($('#productQuantity').val()) || 1;
        const stock = parseInt(selectedVariant.data('stock')) || 0;

        if (!variantId || stock <= 0 || quantity > stock) {
            showToast('error', 'Requested quantity is not available.');
            return;
        }

        $.ajax({
            url: "{{ route('cart.buy-now') }}",
            type: 'POST',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                product_id: button.data('product-id'),
                variant_id: variantId,
                quantity: quantity
            },
            beforeSend: function () {
                button.prop('disabled', true).html(
                    '<span class="spinner-border spinner-border-sm me-1"></span> Processing...'
                );
            },
            success: function (response) {
                if (response.success && response.redirect) {
                    window.location.href = response.redirect;
                    return;
                }

                showToast('error', response.message || 'Unable to continue to checkout.');
            },
            error: function (xhr) {
                showToast('error', xhr.responseJSON?.message || 'Unable to continue to checkout.');
            },
            complete: function () {
                button.prop('disabled', false).html(
                    '<i class="bi bi-lightning-charge"></i> Buy Now'
                );
            }
        });
    });

    const productMediaViewer = document.getElementById('productMediaViewer');
    const productMediaContent = document.getElementById('productMediaViewerContent');
    const productMediaCaption = document.getElementById('productMediaViewerCaption');
    const productMediaItems = Array.from(document.querySelectorAll('.product-media-trigger'));
    let productMediaIndex = 0;

    document.addEventListener('pointerdown', function enableProductVideoSound() {
        document.querySelectorAll('.product-detail-video').forEach(function (video) {
            video.muted = false;
            video.play().catch(function () {});
        });

        document.removeEventListener('pointerdown', enableProductVideoSound);
    }, { once: true });

    if (window.matchMedia('(max-width: 576px)').matches) {
        document.querySelectorAll('.product-detail-video').forEach(function (video) {
            video.controls = false;

            const wrapper = video.closest('.product-detail-video-wrap');
            const playButton = wrapper?.querySelector('.product-mobile-video-play');
            const muteButton = wrapper?.querySelector('.product-mobile-video-mute');

            playButton?.addEventListener('click', function (event) {
                event.preventDefault();
                event.stopPropagation();

                if (video.paused) {
                    video.play().catch(function () {});
                    playButton.innerHTML = '<i class="bi bi-pause-fill"></i>';
                    playButton.setAttribute('aria-label', 'Pause video');
                } else {
                    video.pause();
                    playButton.innerHTML = '<i class="bi bi-play-fill"></i>';
                    playButton.setAttribute('aria-label', 'Play video');
                }
            });

            muteButton?.addEventListener('click', function (event) {
                event.preventDefault();
                event.stopPropagation();
                video.muted = !video.muted;
                muteButton.innerHTML = video.muted
                    ? '<i class="bi bi-volume-mute-fill"></i>'
                    : '<i class="bi bi-volume-up-fill"></i>';
                muteButton.setAttribute('aria-label', video.muted ? 'Unmute video' : 'Mute video');
            });
        });
    }

    function renderProductMedia(index) {
        if (!productMediaViewer || !productMediaContent || !productMediaItems.length) {
            return;
        }

        productMediaIndex = (index + productMediaItems.length) % productMediaItems.length;
        const item = productMediaItems[productMediaIndex];
        const type = item.dataset.mediaType;
        const source = item.dataset.mediaSrc;

        productMediaContent.innerHTML = '';

        if (type === 'video') {
            const video = document.createElement('video');
            video.src = source;
            video.controls = true;
            video.autoplay = true;
            video.playsInline = true;
            productMediaContent.appendChild(video);
        } else {
            const image = document.createElement('img');
            image.src = source;
            image.alt = item.dataset.mediaAlt || '';
            productMediaContent.appendChild(image);
        }

        productMediaCaption.textContent = `${item.dataset.mediaAlt || ''}  |  ${productMediaIndex + 1} / ${productMediaItems.length}`;
    }

    function openProductMedia(item) {
        productMediaIndex = productMediaItems.indexOf(item);
        renderProductMedia(productMediaIndex);
        productMediaViewer.classList.add('is-open');
        productMediaViewer.setAttribute('aria-hidden', 'false');
        document.body.classList.add('product-media-is-open');
    }

    function closeProductMedia() {
        if (!productMediaViewer) {
            return;
        }

        productMediaViewer.classList.remove('is-open');
        productMediaViewer.setAttribute('aria-hidden', 'true');
        productMediaContent.innerHTML = '';
        document.body.classList.remove('product-media-is-open');
    }

    productMediaItems.forEach(function (item) {
        item.addEventListener('click', function (event) {
            event.preventDefault();
            event.stopPropagation();
            openProductMedia(item);
        });
    });

    $('.product-media-close').on('click', closeProductMedia);
    $('.product-media-prev').on('click', function () {
        renderProductMedia(productMediaIndex - 1);
    });
    $('.product-media-next').on('click', function () {
        renderProductMedia(productMediaIndex + 1);
    });

    $('#productMediaViewer').on('click', function (event) {
        if (event.target === this) {
            closeProductMedia();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (!productMediaViewer?.classList.contains('is-open')) {
            return;
        }

        if (event.key === 'Escape') {
            closeProductMedia();
        } else if (event.key === 'ArrowLeft') {
            renderProductMedia(productMediaIndex - 1);
        } else if (event.key === 'ArrowRight') {
            renderProductMedia(productMediaIndex + 1);
        }
    });

});

</script>

@endpush
