{{-- Needs $product with variants and images loaded --}}
@php
    $variant = $product->variants->sortBy(fn ($item) => \App\Support\WhatsAppOrder::price($item))->first();
    $price = $variant ? \App\Support\WhatsAppOrder::price($variant) : null;
    $photo = $product->featured_image ?: $product->images->first()?->image;
    $reviewCount = (int) ($product->approved_reviews_count ?? 0);
@endphp
<article class="home-product">
    <a href="{{ route('products.show', $product->slug) }}" class="home-product-photo" tabindex="-1" aria-hidden="true">
        @include('frontend.products.partials.badge', ['product' => $product, 'class' => 'pdp-badge'])
        @if($photo)
            <img src="{{ asset('storage/' . ltrim($photo, '/')) }}" alt="" loading="lazy">
        @else
            <i class="bi bi-image"></i>
        @endif
    </a>
    <div class="home-product-info">
        <h3><a href="{{ route('products.show', $product->slug) }}">{{ $product->name }}</a></h3>
        @if($reviewCount)
            <p class="pdp-rating">
                <i class="bi bi-star-fill"></i>
                {{ number_format((float) $product->approved_reviews_average, 1) }}
                <span>({{ $reviewCount }})</span>
            </p>
        @endif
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
        <a href="{{ route('products.show', $product->slug) }}" class="home-link">{{ __('See details') }} <i class="bi bi-arrow-right"></i></a>
    </div>
</article>
