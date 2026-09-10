@if($products->count())

    <div class="row g-4">

        @foreach($products as $product)

            @php
                $variant = $product->variants
                    ->sortBy(function ($variant) {
                        return $variant->sale_price ?? $variant->price;
                    })
                    ->first();

                $price = $variant
                    ? ($variant->sale_price ?? $variant->price)
                    : null;

                $originalPrice = ($variant && $variant->sale_price)
                    ? $variant->price
                    : null;

                $hasSale = $variant && $variant->sale_price !== null;

                $inStock = $product->variants->sum('stock') > 0;
                $isComingSoon = $product->status === 'coming_soon';
                $canPurchase = $product->status === 'active' && $inStock;
                $image = $product->featured_image;

                if (!$image && $product->images->count()) {
                    $image = $product->images->sortBy('sort_order')->first()->image;
                }

                $reviewCount = (int) ($product->approved_reviews_count ?? 0);
                $averageRating = $reviewCount
                    ? round((float) $product->approved_reviews_average, 1)
                    : 0;
            @endphp


            <div class="col-12 col-md-6 col-xl-3">

                <div class="product-card h-100">

                    {{-- Product Image --}}
                    <div class="product-card-image">

                        <a href="{{ route('products.show', $product->slug) }}">

                          @if($image)

                                <img
                                    src="{{ asset('storage/' . ltrim($image, '/')) }}"
                                    alt="{{ $product->name }}"
                                    class="product-card-img"
                                    loading="lazy"
                                >

                            @else

                                <div class="product-no-image">
                                    <i class="bi bi-image"></i>
                                </div>

                            @endif

                        </a>


                        {{-- Sale Badge --}}
                        @if($hasSale && $product->badge !== 'sale')

                            <span class="product-badge sale-badge">
                                SALE
                            </span>

                        @endif

                        @include('frontend.products.partials.badge', ['product' => $product])


                        {{-- Stock Badge --}}
                        @if($product->enquiry_only)

                            <button
                                type="button"
                                class="btn btn-gold product-view-btn product-enquiry-trigger"
                                data-product-id="{{ $product->id }}"
                                data-product-name="{{ $product->name }}"
                            >
                                Enquire Now
                                <i class="bi bi-chat-square-text"></i>
                            </button>

                        @elseif($isComingSoon)
                            <span class="product-badge coming-soon-badge">
                                COMING SOON
                            </span>
                        @elseif(!$inStock)
                            <span class="product-badge stock-badge">
                                OUT OF STOCK
                            </span>
                        @endif

                    </div>


                    {{-- Product Content --}}
                    <div class="product-card-content">

                        <h3 class="product-card-title">

                            <a href="{{ route('products.show', $product->slug) }}">
                                {{ $product->name }}
                            </a>

                        </h3>


                        {{-- Rating --}}
                        @if($reviewCount > 0)

                            <div class="product-rating">

                                <span class="stars">

                                    @for($i = 1; $i <= 5; $i++)

                                        @if($i <= floor($averageRating))
                                            ★
                                        @elseif($i - $averageRating < 1)
                                            ★
                                        @else
                                            ☆
                                        @endif

                                    @endfor

                                </span>
                                <span class="totalRating">{{ number_format($averageRating, 1) }}</span>
                                <span class="review-count">
                                    ({{ $reviewCount }})
                                </span>

                            </div>

                        @endif


                        {{-- Price --}}
                        @if($price !== null)

                            <div class="product-card-price">

                                ₹{{ number_format($price, 2) }}

                                @if($originalPrice)

                                    <del>
                                        ₹{{ number_format($originalPrice, 2) }}
                                    </del>

                                @endif

                            </div>

                        @endif


                        {{-- Button --}}
                        @if($isComingSoon)

                            <a
                                href="{{ route('products.show', $product->slug) }}"
                                class="btn btn-outline-gold product-view-btn"
                            >
                                Coming Soon
                                <i class="bi bi-clock"></i>
                            </a>

                        @elseif($inStock)

                            <a
                                href="{{ route('products.show', $product->slug) }}"
                                class="btn btn-gold product-view-btn"
                                style="background:#d4af3c !important;color:#000 !important"
                            >
                                View Product
                                <i class="bi bi-arrow-up-right"></i>
                            </a>

                        @else

                            <a
                                href="{{ route('products.show', $product->slug) }}"
                                class="btn btn-outline-secondary product-view-btn"
                            >
                                View Product
                                <i class="bi bi-arrow-up-right"></i>
                            </a>

                        @endif

                    </div>

                </div>

            </div>

        @endforeach

    </div>

@else

    <div class="text-center py-5">

        <div class="empty-products-icon">
            <i class="bi bi-box-seam"></i>
        </div>

        <h3 class="text-white mt-3">
            No Products Found
        </h3>

        <p class="text-muted">
            Try searching with a different keyword.
        </p>

    </div>

@endif
