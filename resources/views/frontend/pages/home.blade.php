@extends('layouts.frontend.app')

@section('title', 'Purusham Gold | Premium Herbal Wellness')

@php
    $photosOf = fn ($product) => collect([$product->featured_image])
        ->merge($product->images->pluck('image'))
        ->filter()
        ->unique();

    // One slide per product. With a single product, show its own photos.
    $heroSlides = $homeProducts->count() > 1
        ? $homeProducts->map(fn ($product) => ['product' => $product, 'image' => $photosOf($product)->first()])
        : $homeProducts->flatMap(fn ($product) => $photosOf($product)->take(4)
            ->map(fn ($image) => ['product' => $product, 'image' => $image]));
    $heroSlides = $heroSlides->filter(fn ($slide) => $slide['image'])->values();

    $blocks = collect(\App\Support\ProductDescription::blocks($featuredProduct?->description))->values();
    $ingredientHeading = $blocks->search(
        fn ($block) => $block['type'] === 'heading' && preg_match('/ingredient|inside/i', $block['text'])
    );
    $ingredientBlock = $ingredientHeading === false ? null : $blocks->get($ingredientHeading + 1);
    $ingredients = ($ingredientBlock['type'] ?? null) === 'points' ? $ingredientBlock['items'] : [];

    $faqs = $featuredProduct?->faqs->take(5) ?? collect();
@endphp

@section('content')

<div class="pdp home">

    <div class="home-hero">
        <div class="container">
            <div class="home-hero-text">
                <h1>Strength. Stamina. Vitality.</h1>
                <p>Herbal wellness for men, made with traditional Indian herbs. Order in one WhatsApp message.</p>
                <div class="home-actions">
                    <a href="{{ \App\Support\WhatsAppOrder::url() }}" target="_blank" rel="noopener" class="btn btn-whatsapp btn-lg">
                        <i class="bi bi-whatsapp"></i> Order on WhatsApp
                    </a>
                    <a href="{{ route('products.index') }}" class="home-link">See products <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>

            @if($heroSlides->count())
                <div id="homeHero" class="carousel slide pdp-gallery" data-bs-ride="carousel" data-bs-interval="3500" data-bs-touch="true">
                    <div class="carousel-inner">
                        @foreach($heroSlides as $slide)
                            <a href="{{ route('products.show', $slide['product']->slug) }}" class="carousel-item {{ $loop->first ? 'active' : '' }}">
                                <img
                                    src="{{ asset('storage/' . ltrim($slide['image'], '/')) }}"
                                    alt="{{ $slide['product']->name }}"
                                    class="pdp-photo"
                                    fetchpriority="{{ $loop->first ? 'high' : 'low' }}"
                                >
                            </a>
                        @endforeach
                    </div>

                    @if($heroSlides->count() > 1)
                        <div class="carousel-indicators pdp-dots">
                            @foreach($heroSlides as $slide)
                                <button type="button" class="{{ $loop->first ? 'active' : '' }}" data-bs-target="#homeHero" data-bs-slide-to="{{ $loop->index }}" aria-label="Show photo {{ $loop->iteration }}"></button>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </div>

    @if($homeProducts->count())
        <div class="home-part">
            <div class="container">
                <div class="home-head">
                    <h2>Our products</h2>
                    <a href="{{ route('products.index') }}" class="home-link">View all <i class="bi bi-arrow-right"></i></a>
                </div>

                <div class="home-products {{ $homeProducts->count() === 1 ? 'is-single' : '' }}">
                    @foreach($homeProducts as $product)
                        @php
                            $variant = $product->variants->sortBy(fn ($item) => \App\Support\WhatsAppOrder::price($item))->first();
                            $price = $variant ? \App\Support\WhatsAppOrder::price($variant) : null;
                            $photo = $photosOf($product)->first();
                        @endphp
                        <article class="home-product">
                            <a href="{{ route('products.show', $product->slug) }}" class="home-product-photo" tabindex="-1" aria-hidden="true">
                                @if($photo)
                                    <img src="{{ asset('storage/' . ltrim($photo, '/')) }}" alt="" loading="lazy">
                                @else
                                    <i class="bi bi-image"></i>
                                @endif
                            </a>
                            <div class="home-product-info">
                                <h3><a href="{{ route('products.show', $product->slug) }}">{{ $product->name }}</a></h3>
                                @if($price !== null)
                                    <p class="home-price">
                                        <strong>₹{{ number_format($price, 2) }}</strong>
                                        @if($price < (float) $variant->price)
                                            <del>₹{{ number_format($variant->price, 2) }}</del>
                                        @endif
                                        @if(filled($variant->weight))
                                            <span>{{ $variant->weight }}</span>
                                        @endif
                                    </p>
                                @endif
                                @include('frontend.partials.whatsapp-button', [
                                    'product' => $product,
                                    'variant' => $variant,
                                    'class' => 'w-100',
                                ])
                                <a href="{{ route('products.show', $product->slug) }}" class="home-link">See details <i class="bi bi-arrow-right"></i></a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    <div class="home-part home-order">
        <div class="container">
            <h2>How to order</h2>
            <ol class="pdp-steps">
                <li><span><strong>Choose your product</strong> Tap the green WhatsApp button next to it.</span></li>
                <li><span><strong>Press send</strong> The product name and price are already in the message.</span></li>
                <li><span><strong>Share your address</strong> We confirm payment and delivery in the chat.</span></li>
            </ol>
        </div>
    </div>

    @if($ingredients)
        <div class="home-part" id="ingredients">
            <div class="container">
                <div class="home-head">
                    <h2>What’s inside</h2>
                    <a href="{{ route('products.show', $featuredProduct->slug) }}" class="home-link">Full details <i class="bi bi-arrow-right"></i></a>
                </div>
                <dl class="pdp-points home-ingredients">
                    @foreach($ingredients as $ingredient)
                        <div>
                            <dt>{{ $ingredient['title'] }}</dt>
                            <dd>{{ $ingredient['text'] }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>
        </div>
    @endif

    @if($homeReviews->count())
        <div class="home-part">
            <div class="container">
                <h2>What customers say</h2>
                <div class="home-reviews">
                    @foreach($homeReviews->take(6) as $review)
                        <figure>
                            <p class="home-stars" aria-label="{{ $review->rating }} out of 5">{{ str_repeat('★', (int) $review->rating) }}</p>
                            <blockquote>{{ \Illuminate\Support\Str::limit($review->review, 180) }}</blockquote>
                            <figcaption>{{ $review->name }}</figcaption>
                        </figure>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    @if($faqs->count())
        <div class="home-part">
            <div class="container home-narrow">
                <div class="home-head">
                    <h2>Common questions</h2>
                    <a href="{{ route('faq') }}" class="home-link">All FAQs <i class="bi bi-arrow-right"></i></a>
                </div>
                @foreach($faqs as $faq)
                    <details class="pdp-faq">
                        <summary>{{ preg_replace('/^Q[.:)]\s*/', '', $faq->question) }} <i class="bi bi-plus-lg"></i></summary>
                        <p>{{ $faq->answer }}</p>
                    </details>
                @endforeach
            </div>
        </div>
    @endif

    @if($homeBlogs->count())
        <div class="home-part">
            <div class="container">
                <div class="home-head">
                    <h2>Wellness guide</h2>
                    <a href="{{ route('blogs.index') }}" class="home-link">All articles <i class="bi bi-arrow-right"></i></a>
                </div>
                <div class="home-blogs">
                    @foreach($homeBlogs->take(3) as $blog)
                        <a href="{{ route('blogs.show', $blog->slug) }}">
                            @if($blog->featured_image)
                                <img src="{{ asset('storage/' . ltrim($blog->featured_image, '/')) }}" alt="" loading="lazy">
                            @endif
                            <strong>{{ $blog->title }}</strong>
                            <time datetime="{{ $blog->published_at?->toDateString() }}">{{ $blog->published_at?->format('d M Y') }}</time>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    <div class="home-part home-final">
        <div class="container home-narrow">
            <h2>Have a question before you order?</h2>
            <p>Message us on WhatsApp. We will help you choose the right product.</p>
            <a href="{{ \App\Support\WhatsAppOrder::url('Hi Purusham Gold, I have a question.') }}" target="_blank" rel="noopener" class="btn btn-whatsapp btn-lg">
                <i class="bi bi-whatsapp"></i> Chat on WhatsApp
            </a>

            <form class="home-newsletter" id="newsletterForm" action="{{ route('newsletter.subscribe') }}" method="POST">
                @csrf
                <label for="newsletterEmail">Get product updates by email</label>
                <div>
                    <input type="email" id="newsletterEmail" name="email" placeholder="you@example.com" autocomplete="email" required>
                    <button type="submit">Subscribe</button>
                </div>
            </form>
        </div>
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
$('#newsletterForm').on('submit', function (event) {
    event.preventDefault();


    const form = $(this);
    const button = form.find('button[type="submit"]');

    button.prop('disabled', true).html(
        '<span class="spinner-border spinner-border-sm me-2"></span> Subscribing...'
    );

    $.ajax({
        url: form.attr('action'),
        type: 'POST',
        data: form.serialize(),
        success: function (response) {
            if (response.success) {
                showToast('success', response.message);
                form[0].reset();
            }
        },
        error: function (xhr) {
            showToast('error', xhr.responseJSON?.message || 'Unable to subscribe right now.');
        },
        complete: function () {
            button.prop('disabled', false).text('Subscribe');
        }
    });
});
</script>
@endpush
