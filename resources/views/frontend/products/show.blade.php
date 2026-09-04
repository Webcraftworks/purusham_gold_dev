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

            <div class="product-detail-image-wrapper">

                <span class="product-image-label">
                    <i class="bi bi-patch-check-fill"></i>
                    Premium Wellness
                </span>

                <img
                    id="mainProductImage"
                    src="{{ asset('storage/' . $product->featured_image) }}"
                    alt="{{ $product->name }}"
                    class="product-detail-image"
                >

            </div>


            @if($product->images->count())

                <div class="row g-2 mt-3">

                    @foreach($product->images as $image)

                        <div class="col-3 col-md-2">

                            <button
                                type="button"
                                class="product-thumb"
                                data-image="{{ asset('storage/' . $image->image) }}"
                            >

                                <img
                                    src="{{ asset('storage/' . $image->image) }}"
                                    alt="{{ $image->alt_text }}"
                                >

                            </button>

                        </div>

                    @endforeach

                </div>

            @endif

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

                <h1 class="mb-3">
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


                @if($product->short_description)

                    <p class="text-muted">
                        {{ $product->short_description }}
                    </p>

                @endif


                {{-- Variant Selection --}}
                <div class="product-purchase-panel mt-4">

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


                {{-- Price --}}
                <div class="product-purchase-panel mt-4">

                    <span class="product-detail-price"
                          id="productPrice">

                        @php
                            $firstVariant = $product->variants->first();

                            $firstPrice = $firstVariant
                                ? (
                                    $firstVariant->sale_price !== null
                                        ? $firstVariant->sale_price
                                        : $firstVariant->price
                                )
                                : 0;
                        @endphp

                        ₹{{ number_format($firstPrice, 2) }}

                    </span>

                </div>


                {{-- Stock --}}
                <div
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

                </div>


                {{-- Quantity --}}
                <div class="mt-4">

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


                {{-- Add To Cart --}}
                <div class="mt-4">

                    @if($product->status === 'coming_soon')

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


                {{-- COD Info --}}
                <div
                    id="codInfo"
                    class="cod-info mt-3"
                >
                </div>


                {{-- Description --}}
                @if($product->description)

                    <div class="product-description mt-5">

                        <h4>
                            Description
                        </h4>

                        <div class="mt-3">
                            {!! nl2br(e($product->description)) !!}
                        </div>

                    </div>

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
                    <div class="review-summary mb-5">

                        <div class="rating-number">
                            {{ number_format($averageRating, 1) }}
                        </div>

                        <div>
                            <div class="rating-stars">
                                @for($i = 1; $i <= 5; $i++)
                                    {{ $i <= round($averageRating) ? '★' : '☆' }}
                                @endfor
                            </div>

                            <small>
                                {{ $approvedReviewsCount }} reviews
                            </small>
                        </div>

                    </div>


                    {{-- Review List --}}
                    <div class="review-list">

                        @forelse($product->reviews as $review)

                            <div class="review-item mb-4">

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

                            </div>

                        @empty

                            <p class="text-muted">
                                No reviews yet. Be the first to review this product.
                            </p>

                        @endforelse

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

            </div>

        </div>

    </div>

</div>

@endsection
@push('scripts')

<script>

$(document).ready(function () {

    let selectedVariant = null;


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


        /*
        |--------------------------------------------------------------------------
        | Quantity
        |--------------------------------------------------------------------------
        */

        $('#productQuantity')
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

                window.location.href = "{{ route('cart.index') }}";


                /*
                | Header Cart Count
                */

                if (
                    typeof response.cart_count !== 'undefined'
                ) {

                    $('.cart-count')
                        .text(response.cart_count)
                        .toggle(response.cart_count > 0);
                }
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


        button.prop('disabled', true);


        $.ajax({

            url:
                "{{ route('products.reviews.store', $product) }}",

            type: "POST",

            data:
                form.serialize(),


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

});

</script>

@endpush
