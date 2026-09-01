@extends('layouts.frontend.app')

@section('title', 'Order #{{ $order->order_number }} | Purusham Gold')

@section('content')

<div class="container py-5">

    <div class="mb-4">

        <small class="gold-text">
            ORDER DETAILS
        </small>

        <h1>
            #{{ $order->order_number }}
        </h1>

        <p class="text-secondary mb-0">
            Placed on
            {{ $order->created_at->format('d M Y, h:i A') }}
        </p>

    </div>


    {{-- STATUS --}}

    <div class="account-card mb-4">

        <div class="row g-4">

            <div class="col-md-4">

                <small>
                    ORDER STATUS
                </small>

                <h5 class="mt-2">

                    {{ ucwords(
                        str_replace(
                            '_',
                            ' ',
                            $order->order_status
                        )
                    ) }}

                </h5>

            </div>


            <div class="col-md-4">

                <small>
                    PAYMENT STATUS
                </small>

                <h5 class="mt-2">
                    {{ ucfirst($order->payment_status) }}
                </h5>

            </div>


            <div class="col-md-4">

                <small>
                    PAYMENT METHOD
                </small>

                <h5 class="mt-2">
                    {{ strtoupper($order->payment_method) }}
                </h5>

            </div>

        </div>

    </div>


    {{-- ITEMS --}}

    <div class="account-card mb-4">

        <h4 class="mb-4">
            Items
        </h4>

        @foreach($order->items as $item)

            <div class="d-flex gap-3
                        align-items-center
                        border-bottom
                        border-secondary
                        py-3">

                <div style="width:70px">

                    @if($item->product?->featured_image)

                        <img
                            src="{{ asset(
                                'storage/' .
                                $item->product->featured_image
                            ) }}"
                            alt="{{ $item->product_name }}"
                            class="img-fluid rounded"
                        >

                    @endif

                </div>


                <div class="flex-grow-1">

                    <h6 class="mb-1">
                        {{ $item->product_name }}
                    </h6>

                    <small class="text-secondary">

                        Weight:
                        {{ $item->weight }}

                        · Qty:
                        {{ $item->quantity }}

                    </small>

                </div>


                <div>

                    ₹{{ number_format(
                        $item->total_price,
                        2
                    ) }}

                </div>

            </div>

        @endforeach

    </div>


    {{-- SHIPPING --}}

    <div class="row g-4">

        <div class="col-md-7">

            <div class="account-card">

                <h4 class="mb-4">
                    Delivery Address
                </h4>

                <h6>
                    {{ $order->shipping_name }}
                </h6>

                <p class="text-secondary mb-0">

                    {{ $order->shipping_phone }}

                    <br>

                    {{ $order->shipping_address }}

                    <br>

                    {{ $order->shipping_city }},
                    {{ $order->shipping_state }}

                    -
                    {{ $order->shipping_pincode }}

                </p>

            </div>

        </div>


        <div class="col-md-5">

            <div class="account-card">

                <h4 class="mb-4">
                    Order Summary
                </h4>

                <div class="d-flex justify-content-between mb-2">

                    <span>
                        Subtotal
                    </span>

                    <span>
                        ₹{{ number_format($order->subtotal, 2) }}
                    </span>

                </div>


                <div class="d-flex justify-content-between mb-2">

                    <span>
                        Discount
                    </span>

                    <span>
                        - ₹{{ number_format(
                            $order->discount ?? $order->discount_amount,
                            2
                        ) }}
                    </span>

                </div>


                <div class="d-flex justify-content-between mb-2">

                    <span>
                        Shipping
                    </span>

                    <span>
                        ₹{{ number_format(
                            $order->shipping_amount,
                            2
                        ) }}
                    </span>

                </div>


                <hr>


                <div class="d-flex justify-content-between">

                    <strong>
                        Total
                    </strong>

                    <strong>
                        ₹{{ number_format($order->total, 2) }}
                    </strong>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection