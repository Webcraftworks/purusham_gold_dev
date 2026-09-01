@extends('layouts.frontend.app')

@section('title', $product->meta_title ?: $product->name)

@section('content')

<div class="container py-5">

    <div class="row g-5">

        {{-- Product Images --}}
        <div class="col-lg-6">

            <div class="product-detail-image-wrapper">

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

        </div>


        {{-- Product Information --}}
        <div class="col-lg-6">

            <div class="product-detail-content">

                <h1 class="mb-3">
                    {{ $product->name }}
                </h1>


                @if($product->reviews->count())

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
                            ({{ $product->reviews->count() }} reviews)
                        </span>

                    </div>

                @endif


                @if($product->short_description)

                    <p class="text-muted">
                        {{ $product->short_description }}
                    </p>

                @endif


                {{-- Variant Selection --}}
                <div class="mt-4">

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
                <div class="mt-4">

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

                    <button
                        type="button"
                        id="addToCartBtn"
                        class="btn btn-gold btn-lg w-100"
                        data-product-id="{{ $product->id }}"
                    >
                        <i class="bi bi-cart-plus"></i>
                        Add to Cart
                    </button>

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

            </div>

        </div>

    </div>

</div>

@endsection
@push('scripts')

<script>

$(document).ready(function () {

    let selectedVariant =
        $('#variantOptions .variant-option.active');


    // -----------------------------------------
    // Variant Selection
    // -----------------------------------------

    $(document).on(
        'click',
        '.variant-option',
        function () {

            $('.variant-option')
                .removeClass('active');

            $(this)
                .addClass('active');

            selectedVariant = $(this);

            updateVariantData();
        }
    );


    // -----------------------------------------
    // Update Variant Data
    // -----------------------------------------

    function updateVariantData() {

        if (!selectedVariant.length) {
            return;
        }

        const price =
            parseFloat(
                selectedVariant.data('price')
            ) || 0;

        const stock =
            parseInt(
                selectedVariant.data('stock')
            ) || 0;

        const cod =
            parseInt(
                selectedVariant.data('cod')
            ) || 0;

        const advance =
            parseFloat(
                selectedVariant.data('advance')
            ) || 0;


        $('#productPrice').text(
            '₹' + price.toLocaleString('en-IN', {
                minimumFractionDigits: 2
            })
        );


        $('#productQuantity')
            .attr('max', stock)
            .val(1);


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


        if (cod) {

            let codText =
                'Cash on Delivery available';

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


    // -----------------------------------------
    // Quantity Minus
    // -----------------------------------------

    $('#qtyMinus').on('click', function () {

        let input =
            $('#productQuantity');

        let quantity =
            parseInt(input.val()) || 1;

        if (quantity > 1) {
            input.val(quantity - 1);
        }

    });


    // -----------------------------------------
    // Quantity Plus
    // -----------------------------------------

    $('#qtyPlus').on('click', function () {

        let input =
            $('#productQuantity');

        let quantity =
            parseInt(input.val()) || 1;

        let max =
            parseInt(input.attr('max')) || 0;

        if (quantity < max) {
            input.val(quantity + 1);
        }

    });


    // -----------------------------------------
    // Add To Cart
    // -----------------------------------------

    $('#addToCartBtn').on('click', function () {

        const button = $(this);

        if (!selectedVariant.length) {

            showToast(
                'error',
                'Please select a product variant.'
            );

            return;
        }


        const variantId =
            selectedVariant.data('variant-id');

        const productId =
            button.data('product-id');

        const quantity =
            parseInt(
                $('#productQuantity').val()
            ) || 1;

        const stock =
            parseInt(
                selectedVariant.data('stock')
            ) || 0;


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


                // Update header cart count
                $('.cart-count')
                    .text(response.cart_count)
                    .removeClass('d-none');

            },

            error: function (xhr) {

                let message =
                    'Unable to add product to cart.';

                if (xhr.responseJSON?.errors) {

                    message = Object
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


    // -----------------------------------------
    // Product Thumbnail
    // -----------------------------------------

    $(document).on(
        'click',
        '.product-thumb',
        function () {

            const image =
                $(this).data('image');

            $('#mainProductImage')
                .attr('src', image);
        }
    );


    // Initial variant data
    updateVariantData();

});
$(document).on('click', '.variant-btn', function () {

    $('.variant-btn').removeClass('active');

    $(this).addClass('active');

    const variantId = $(this).data('variant-id');
    const price = parseFloat($(this).data('price')) || 0;
    const stock = parseInt($(this).data('stock')) || 0;
    const codAvailable = parseInt($(this).data('cod')) === 1;
    const advance = parseFloat($(this).data('advance')) || 0;

    $('#selectedVariantId').val(variantId);

    $('#productPrice').text(
        '₹' + price.toLocaleString('en-IN', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        })
    );

    if (stock > 0) {

        $('#stockInfo')
            .text(stock + ' in stock')
            .removeClass('text-danger')
            .addClass('text-success');

        $('#quantity').attr('max', stock);

        $('#addToCartBtn')
            .prop('disabled', false);

    } else {

        $('#stockInfo')
            .text('Out of stock')
            .removeClass('text-success')
            .addClass('text-danger');

        $('#addToCartBtn')
            .prop('disabled', true);
    }


    if (codAvailable) {

        $('#codInfo').html(
            'COD Available — Advance ₹' +
            advance.toLocaleString('en-IN')
        );

    } else {

        $('#codInfo').html(
            'COD not available for this variant.'
        );
    }

});

</script>

@endpush