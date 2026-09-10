@extends('layouts.frontend.app')

@section('title', 'Shopping Cart | Purusham Gold')

@section('content')

<div class="container cart-page py-5">

    <div class="mb-4">
        <h1 class="text-gold">
            Shopping Cart
        </h1>

        <p class="text-muted">
            Review your selected products before checkout.
        </p>
    </div>


    @if($cart && $cart->items->count())

        <div class="row g-4">

            {{-- Cart Items --}}
            <div class="col-lg-8">

                @foreach($cart->items as $item)

                    <div
                        class="cart-item"
                        id="cart-item-{{ $item->id }}"
                    >

                        <div class="row align-items-center g-3">

                            <div class="col-3 col-md-2">

                                @if($item->product?->featured_image)

                                    <img
                                        src="{{ asset('storage/' . $item->product->featured_image) }}"
                                        alt="{{ $item->product->name }}"
                                        class="cart-product-image"
                                    >

                                @endif

                            </div>


                            <div class="col-9 col-md-4">

                                <h5 class="mb-1">
                                    {{ $item->product->name }}
                                </h5>

                                @include('frontend.products.partials.badge', [
                                    'product' => $item->product,
                                    'class' => 'cart-product-badge',
                                ])

                                <small class="text-muted">
                                    {{ $item->variant->weight ?? '' }}
                                </small>

                                <div class="mt-2">
                                    SKU:
                                    {{ $item->product->sku ?? '-' }}
                                </div>

                            </div>


                            <div class="col-6 col-md-2">

                                <strong>
                                    ₹{{ number_format($item->price, 2) }}
                                </strong>

                            </div>


                            <div class="col-4 col-md-2">

                                <input
                                    type="number"
                                    class="form-control cart-quantity"
                                    value="{{ $item->quantity }}"
                                    min="1"
                                    max="{{ $item->variant->stock }}"
                                    data-item-id="{{ $item->id }}"
                                >

                            </div>


                            <div class="col-2 col-md-2 text-end">

                                <button
                                    type="button"
                                    class="btn btn-sm btn-outline-danger remove-cart-item"
                                    data-item-id="{{ $item->id }}"
                                >
                                    <i class="bi bi-trash"></i>
                                </button>

                            </div>

                        </div>

                    </div>

                @endforeach


                <button
                    type="button"
                    id="clearCartBtn"
                    class="btn btn-outline-danger mt-3"
                >
                    Clear Cart
                </button>

            </div>


            {{-- Summary --}}
            <div class="col-lg-4">

                <div class="cart-summary">

                    <h4 class="mb-4">
                        Cart Summary
                    </h4>

                    @php
                        $subtotal = $cart->items->sum(
                            fn ($item) => $item->price * $item->quantity
                        );
                    @endphp

                    <div class="d-flex justify-content-between mb-3">

                        <span>
                            Subtotal
                        </span>

                        <strong>
                            ₹{{ number_format($subtotal, 2) }}
                        </strong>

                    </div>


                    <div class="d-flex justify-content-between mb-3">

                        <span>
                            Shipping
                        </span>

                        <strong>
                            Calculated at checkout
                        </strong>

                    </div>


                    <hr>


                    <div class="d-flex justify-content-between mb-4">

                        <strong>
                            Total
                        </strong>

                        <strong class="text-gold fs-5">
                            ₹{{ number_format($subtotal, 2) }}
                        </strong>

                    </div>


                    <a
                        href="{{ route('checkout.index') }}"
                        class="btn btn-gold w-100"
                    >
                        Proceed to Checkout
                    </a>

                </div>

            </div>

        </div>

    @else

        <div class="text-center py-5">

            <div class="fs-1 mb-3">
                🛒
            </div>

            <h3>
                Your cart is empty
            </h3>

            <p class="text-muted">
                Add some beautiful products to continue.
            </p>

            <a
                href="{{route('products.index')}}"
                class="btn btn-gold"
            >
                Continue Shopping
            </a>

        </div>

    @endif

</div>

@endsection
@push('scripts')
<script src="{{ asset('assets/frontend/js/cart.js') }}"></script>
@endpush
