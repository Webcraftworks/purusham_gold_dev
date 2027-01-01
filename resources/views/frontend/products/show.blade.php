@extends('layouts.frontend.app')

@section('title', $product->meta_title ?: $product->name)
@section('meta_description', $product->meta_description ?: $product->short_description)
@section('meta_keywords', $product->meta_keywords)
@section('og_title', $product->og_title ?: $product->meta_title ?: $product->name)
@section('og_description', $product->og_description ?: $product->meta_description ?: $product->short_description)
@section('og_image', $product->og_image ? asset('storage/' . ltrim($product->og_image, '/')) : '')
@section('canonical_url', $product->canonical_url ?: url()->current())
@section('robots', $product->robots ?: 'index,follow')

@php
    $productImages = collect([$product->featured_image])
        ->merge($product->images->pluck('image'))
        ->filter()
        ->unique()
        ->values()
        ->map(fn ($path) => asset('storage/' . ltrim($path, '/')));

    $firstVariant = $product->variants->first();
    $firstPrice = (float) ($firstVariant?->price ?? 0);
    $firstSellingPrice = $firstVariant ? \App\Support\WhatsAppOrder::price($firstVariant) : 0;
    $descriptionBlocks = \App\Support\ProductDescription::blocks($product->description);

    $howToUse = collect(\App\Support\ProductDescription::steps($product->how_to_use));

    if ($howToUse->isEmpty()) {
        $howToUse = collect([
            __('Take one tablespoon of powder once a day, after a meal.'),
            __('Place it directly in your mouth.'),
            __('Follow with milk or water. Milk works best.'),
        ]);
    }
@endphp

@section('content')

<div class="pdp">
    <div class="container">

        <nav class="pdp-breadcrumb" aria-label="{{ __('Breadcrumb') }}">
            <a href="{{ route('products.index') }}"><i class="bi bi-chevron-left"></i> {{ __('All products') }}</a>
        </nav>

        <div class="pdp-top">

            {{-- Photo slider: moves on its own, swipe or tap to zoom --}}
            <div class="pdp-gallery">
                @include('frontend.products.partials.badge', [
                    'product' => $product,
                    'class' => 'pdp-badge',
                ])

                @if($productImages->count())
                    <div
                        id="productImageCarousel"
                        class="carousel slide"
                        data-bs-ride="carousel"
                        data-bs-interval="3500"
                        data-bs-touch="true"
                    >
                        <div class="carousel-inner">
                            @foreach($productImages as $src)
                                <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                                    <img
                                        src="{{ $src }}"
                                        alt="{{ $product->name }}, photo {{ $loop->iteration }}"
                                        class="pdp-photo product-media-trigger"
                                        data-media-src="{{ $src }}"
                                        data-media-alt="{{ $product->name }}"
                                        fetchpriority="{{ $loop->first ? 'high' : 'low' }}"
                                    >
                                </div>
                            @endforeach
                        </div>

                        @if($productImages->count() > 1)
                            <div class="carousel-indicators pdp-dots">
                                @foreach($productImages as $src)
                                    <button
                                        type="button"
                                        class="{{ $loop->first ? 'active' : '' }}"
                                        data-bs-target="#productImageCarousel"
                                        data-bs-slide-to="{{ $loop->index }}"
                                        aria-label="Show photo {{ $loop->iteration }}"
                                    ></button>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @else
                    <div class="pdp-photo pdp-no-photo"><i class="bi bi-image"></i></div>
                @endif
            </div>

            <div class="pdp-info">
                <h1>{{ $product->name }}</h1>

                @if($approvedReviewsCount)
                    <p class="pdp-rating">
                        <i class="bi bi-star-fill"></i>
                        {{ number_format($averageRating, 1) }}
                        <span>({{ $approvedReviewsCount }})</span>
                    </p>
                @endif

                <div class="pdp-price">
                    <strong id="productPrice">₹{{ number_format($firstSellingPrice, 2) }}</strong>
                    <del id="productOriginalPrice" @if($firstSellingPrice >= $firstPrice) style="display:none" @endif>₹{{ number_format($firstPrice, 2) }}</del>
                    <span>{{ __('Inclusive of all taxes') }}</span>
                </div>

                @if($product->variants->count() > 1)
                    <div class="pdp-packs">
                        <p>{{ __('Choose pack') }}</p>
                        <div>
                            @foreach($product->variants as $variant)
                                <button
                                    type="button"
                                    class="pdp-pack {{ $loop->first ? 'active' : '' }}"
                                    data-price="{{ \App\Support\WhatsAppOrder::price($variant) }}"
                                    data-original-price="{{ $variant->price }}"
                                    data-whatsapp-url="{{ \App\Support\WhatsAppOrder::productUrl($product, $variant) }}"
                                >{{ $variant->weight }}</button>
                            @endforeach
                        </div>
                    </div>
                @elseif(filled($firstVariant?->weight))
                    <p class="pdp-single-pack">{{ __('Pack size:') }} <strong>{{ $firstVariant->weight }}</strong></p>
                @endif

                @include('frontend.partials.whatsapp-button', [
                    'product' => $product,
                    'variant' => $firstVariant,
                    'class' => 'btn-lg w-100 js-whatsapp-order',
                ])

                @if($product->status !== 'coming_soon')
                    <p class="pdp-note">{{ __('WhatsApp opens with your product details filled in. Just press send.') }}</p>
                @endif

                <ul class="pdp-trust">
                    <li><i class="bi bi-chat-dots"></i> {{ __('Talk to us before you order') }}</li>
                    <li><i class="bi bi-truck"></i> {{ __('Delivered to your address') }}</li>
                    <li><i class="bi bi-arrow-counterclockwise"></i> <a href="{{ route('refund') }}">{{ __('Damaged or wrong product policy') }}</a></li>
                </ul>
            </div>

        </div>

        <div class="pdp-body">

            @if($descriptionBlocks)
                <div class="pdp-block">
                    <h2>{{ __('About this product') }}</h2>

                    @foreach($descriptionBlocks as $block)
                        @if($block['type'] === 'heading')
                            <h3>{{ $block['text'] }}</h3>
                        @elseif($block['type'] === 'paragraph')
                            <p>{{ $block['text'] }}</p>
                        @elseif($block['type'] === 'bullets')
                            <ul class="pdp-ticks">
                                @foreach($block['items'] as $item)
                                    <li><i class="bi bi-check2"></i> <span>{{ $item }}</span></li>
                                @endforeach
                            </ul>
                        @else
                            <dl class="pdp-points">
                                @foreach($block['items'] as $item)
                                    <div>
                                        <dt>{{ $item['title'] }}</dt>
                                        <dd>{{ $item['text'] }}</dd>
                                    </div>
                                @endforeach
                            </dl>
                        @endif
                    @endforeach
                </div>
            @endif

            <div class="pdp-block">
                <h2>{{ __('How to use') }}</h2>
                <ol class="pdp-steps">
                    @foreach($howToUse as $step)
                        <li>{{ $step }}</li>
                    @endforeach
                </ol>
                <p class="pdp-caution">{{ __('Always follow the directions on the label. Ask a doctor first if you take medicine or have a health condition.') }}</p>
            </div>

            @if($product->faqs->count())
                <div class="pdp-block">
                    <h2>{{ __('Common questions') }}</h2>
                    @foreach($product->faqs as $faq)
                        <details class="pdp-faq">
                            <summary>{{ \App\Support\Translate::text(preg_replace('/^Q[.:)]\s*/', '', $faq->question)) }} <i class="bi bi-plus-lg"></i></summary>
                            <p>{{ \App\Support\Translate::text($faq->answer) }}</p>
                        </details>
                    @endforeach
                </div>
            @endif

        </div>

        @if($product->reviews->count())
            <div class="pdp-block">
                <h2>{{ __('What customers say') }}</h2>
                <div class="home-reviews">
                    @foreach($product->reviews as $review)
                        <figure>
                            <p class="home-stars" aria-hidden="true">{{ str_repeat('★', (int) $review->rating) }}</p>
                            <blockquote>{{ $review->review }}</blockquote>
                            @if($review->image && $review->media_type !== 'video')
                                <img src="{{ asset('storage/' . ltrim($review->image, '/')) }}" alt="" loading="lazy" class="review-photo">
                            @endif
                            <figcaption>{{ $review->name }}</figcaption>
                        </figure>
                    @endforeach
                </div>
            </div>
        @endif

        @if($similarProducts->count())
            <div class="pdp-similar">
                <h2>{{ __('You may also like') }}</h2>
                <div class="pdp-similar-grid">
                    @foreach($similarProducts as $similarProduct)
                        @php
                            $similarImage = $similarProduct->featured_image ?: $similarProduct->images->first()?->image;
                            $similarPrice = $similarProduct->variants
                                ->map(fn ($variant) => \App\Support\WhatsAppOrder::price($variant))
                                ->min();
                        @endphp
                        <a href="{{ route('products.show', $similarProduct->slug) }}">
                            @if($similarImage)
                                <img src="{{ asset('storage/' . ltrim($similarImage, '/')) }}" alt="" loading="lazy">
                            @endif
                            <span>{{ $similarProduct->name }}</span>
                            @if($similarPrice !== null)
                                <strong>₹{{ number_format($similarPrice, 2) }}</strong>
                            @endif
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

    </div>
</div>

<div id="productMediaViewer" class="product-media-viewer" aria-hidden="true">
    <button type="button" class="product-media-close" aria-label="{{ __('Close photo') }}"><i class="bi bi-x-lg"></i></button>
    @if($productImages->count() > 1)
        <button type="button" class="product-media-nav product-media-prev" aria-label="{{ __('Previous photo') }}"><i class="bi bi-chevron-left"></i></button>
        <button type="button" class="product-media-nav product-media-next" aria-label="{{ __('Next photo') }}"><i class="bi bi-chevron-right"></i></button>
    @endif
    <div class="product-media-viewer-stage">
        <div id="productMediaViewerContent"></div>
        <div id="productMediaViewerCaption" class="product-media-caption"></div>
    </div>
</div>

<div id="stickyAddToCart" class="pdp-sticky" aria-hidden="true">
    <div class="container">
        <div>
            <span>{{ $product->name }}</span>
            <strong id="stickyProductPrice">₹{{ number_format($firstSellingPrice, 2) }}</strong>
        </div>
        @include('frontend.partials.whatsapp-button', [
            'product' => $product,
            'variant' => $firstVariant,
            'class' => 'js-whatsapp-order',
        ])
    </div>
</div>

@endsection

@push('styles')
@foreach(['product', 'home'] as $sheet)
<link rel="stylesheet" href="{{ asset("assets/frontend/css/{$sheet}.css") }}?v={{ filemtime(public_path("assets/frontend/css/{$sheet}.css")) }}">
@endforeach
@endpush

@push('scripts')
<script>
$(document).ready(function () {
    // Show the order bar once the main order button has scrolled away
    const stickyBar = document.getElementById('stickyAddToCart');
    const mainButton = document.querySelector('.pdp-info .js-whatsapp-order');

    if (stickyBar && mainButton && 'IntersectionObserver' in window) {
        new IntersectionObserver(function (entries) {
            const entry = entries[0];
            const show = !entry.isIntersecting && entry.boundingClientRect.top < 0;

            stickyBar.classList.toggle('is-visible', show);
            stickyBar.setAttribute('aria-hidden', String(!show));
        }).observe(mainButton);
    }

    // Selected pack updates the price and the WhatsApp message
    const formatPrice = value => '₹' + Number(value).toLocaleString('en-IN', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    });

    $('.pdp-pack').on('click', function () {
        const pack = $(this);
        const price = parseFloat(pack.data('price')) || 0;
        const originalPrice = parseFloat(pack.data('original-price')) || price;

        $('.pdp-pack').removeClass('active');
        pack.addClass('active');

        $('#productPrice, #stickyProductPrice').text(formatPrice(price));
        $('#productOriginalPrice').text(formatPrice(originalPrice)).toggle(originalPrice > price);
        $('a.js-whatsapp-order').attr('href', pack.data('whatsapp-url'));
    });

    const productMediaViewer = document.getElementById('productMediaViewer');
    const productMediaContent = document.getElementById('productMediaViewerContent');
    const productMediaCaption = document.getElementById('productMediaViewerCaption');
    const productMediaItems = Array.from(document.querySelectorAll('.product-media-trigger'));
    let productMediaIndex = 0;

    function renderProductMedia(index) {
        if (!productMediaViewer || !productMediaContent || !productMediaItems.length) {
            return;
        }

        productMediaIndex = (index + productMediaItems.length) % productMediaItems.length;
        const item = productMediaItems[productMediaIndex];
        const image = document.createElement('img');

        image.src = item.dataset.mediaSrc;
        image.alt = item.dataset.mediaAlt || '';
        productMediaContent.replaceChildren(image);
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
