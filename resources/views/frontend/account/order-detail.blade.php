@extends('layouts.frontend.app')

@section('title', 'Order #' . $order->order_number . ' | Purusham Gold')

@section('content')

<div class="container py-5">

    {{-- PAGE HEADER --}}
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

            {{-- ORDER STATUS --}}
            <div class="col-md-4">

                <small>
                    ORDER STATUS
                </small>

                <h5 class="mt-2">

                    {{ ucwords(
                        str_replace(
                            '_',
                            ' ',
                            $order->status
                        )
                    ) }}

                </h5>

            </div>


            {{-- PAYMENT STATUS --}}
            <div class="col-md-4">

                <small>
                    PAYMENT STATUS
                </small>

                <h5 class="mt-2">
                  @if($order->payment_method === 'cod' && ($order->advance_amount ?? 0) > 0)
                    Advance Paid
                @else
                    {{ ucfirst($order->payment_status ?? '-') }}
                @endif
                </h5>

            </div>


            {{-- PAYMENT METHOD --}}
            <div class="col-md-4">

                <small>
                    PAYMENT METHOD
                </small>

                <h5 class="mt-2">
                    {{ strtoupper($order->payment_method ?? '-') }}
                </h5>

            </div>

        </div>

    </div>


    {{-- ORDER ITEMS --}}
    <div class="account-card mb-4">

        <h4 class="mb-4">
            Items
        </h4>

        @forelse($order->items as $item)

            <div class="d-flex gap-3
                        align-items-center
                        border-bottom
                        border-secondary
                        py-3">

                {{-- PRODUCT IMAGE --}}
                <div style="width:70px; min-width:70px;">

                    @if($item->product?->featured_image)

                        <img
                            src="{{ asset(
                                'storage/' .
                                $item->product->featured_image
                            ) }}"
                            alt="{{ $item->product_name }}"
                            class="img-fluid rounded"
                        >

                    @else

                        <div
                            class="d-flex
                                   align-items-center
                                   justify-content-center
                                   bg-dark
                                   rounded"
                            style="width:70px;height:70px;"
                        >
                            <span class="text-secondary">
                                No Image
                            </span>
                        </div>

                    @endif

                </div>


                {{-- PRODUCT INFO --}}
                <div class="flex-grow-1">

                    <h6 class="mb-1">
                        {{ $item->product_name }}
                    </h6>

                    <small class="text-secondary">

                        Weight:
                        {{ $item->weight ?? '-' }}

                        · Qty:
                        {{ $item->quantity }}

                    </small>

                    @if($item->sku)

                        <br>

                        <small class="text-secondary">
                            SKU:
                            {{ $item->sku }}
                        </small>

                    @endif

                </div>


                {{-- ITEM TOTAL --}}
                <div class="text-end">

                    <strong>
                        ₹{{ number_format(
                            $item->total_price ?? 0,
                            2
                        ) }}
                    </strong>

                </div>

            </div>

        @empty

            <p class="text-secondary mb-0">
                No items found for this order.
            </p>

        @endforelse

    </div>


    {{-- DELIVERY + ORDER SUMMARY --}}
    <div class="row g-4">

        {{-- DELIVERY ADDRESS --}}
        <div class="col-md-7">

            <div class="account-card h-100">

                <h4 class="mb-4">
                    Delivery Address
                </h4>


                <h6>
                    {{ $order->customer_name ?? '-' }}
                </h6>


                <p class="text-secondary mb-0">

                    {{ $order->customer_mobile ?? '-' }}

                    <br>

                    {{ $order->shipping_address ?? '-' }}


                    @if($order->shipping_landmark)

                        <br>

                        Landmark:
                        {{ $order->shipping_landmark }}

                    @endif


                    <br>

                    {{ $order->shipping_city ?? '-' }},
                    {{ $order->shipping_state ?? '-' }}

                    -

                    {{ $order->shipping_pincode ?? '-' }}

                    <br>

                    {{ $order->shipping_country ?? 'India' }}

                </p>


                @if($order->customer_email)

                    <div class="mt-3">

                        <small class="text-secondary">
                            Email
                        </small>

                        <div>
                            {{ $order->customer_email }}
                        </div>

                    </div>

                @endif

            </div>

        </div>


        {{-- ORDER SUMMARY --}}
        <div class="col-md-5">

            <div class="account-card h-100">

                <h4 class="mb-4">
                    Order Summary
                </h4>


                {{-- SUBTOTAL --}}
                <div class="summary-row">

                    <span>
                        Subtotal
                    </span>

                    <strong>
                        ₹{{ number_format(
                            $order->subtotal ?? 0,
                            2
                        ) }}
                    </strong>

                </div>


                {{-- DISCOUNT --}}
                @if(($order->discount_amount ?? 0) > 0)

                    <div class="summary-row">

                        <span>

                            Discount

                            @if($order->coupon_code)

                                <small class="text-secondary">
                                    ({{ $order->coupon_code }})
                                </small>

                            @endif

                        </span>

                        <strong class="text-success">

                            - ₹{{ number_format(
                                $order->discount_amount,
                                2
                            ) }}

                        </strong>

                    </div>

                @endif


                {{-- SHIPPING --}}
                <div class="summary-row">

                    <span>
                        Shipping
                    </span>

                    <strong>
                        ₹{{ number_format(
                            $order->shipping_amount ?? 0,
                            2
                        ) }}
                    </strong>

                </div>


                <hr>


                {{-- ORDER TOTAL --}}
                <div class="summary-row total-row">

                    <strong>
                        Order Total
                    </strong>

                    <strong class="gold-text">

                        ₹{{ number_format(
                            $order->total_amount ?? 0,
                            2
                        ) }}

                    </strong>

                </div>


                {{-- COD BREAKUP --}}
                @if($order->payment_method === 'cod')

                    <div class="cod-payment-breakup">

                        <div class="cod-payment-row">

                            <span>
                                Advance Paid
                            </span>

                            <strong class="text-success">

                                ₹{{ number_format(
                                    $order->advance_amount ?? 0,
                                    2
                                ) }}

                            </strong>

                        </div>


                        <div class="cod-payment-row">

                            <span>
                                Remaining COD
                            </span>

                            <strong>

                                ₹{{ number_format(
                                    $order->cod_amount ?? 0,
                                    2
                                ) }}

                            </strong>

                        </div>

                    </div>


                    <div class="cod-collect-note">

                        <small>
                            Remaining amount to be collected
                            on delivery
                        </small>

                        <strong>
                            ₹{{ number_format(
                                $order->cod_amount ?? 0,
                                2
                            ) }}
                        </strong>

                    </div>

                @else

                    {{-- FULL PAYMENT --}}
                    <div class="paid-note">

                        <span>
                            Paid Amount
                        </span>

                        <strong class="text-success">

                            ₹{{ number_format(
                                $order->total_amount ?? 0,
                                2
                            ) }}

                        </strong>

                    </div>

                @endif

            </div>

        </div>

    </div>

</div>

@endsection


@push('styles')

<style>

    /* ================================
       ORDER SUMMARY
    ================================= */

    .summary-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 14px;
    }

    .summary-row span {
        color: #999;
    }

    .summary-row strong {
        white-space: nowrap;
        text-align: right;
    }


    .total-row {
        font-size: 18px;
        margin-bottom: 0;
    }


    .total-row .gold-text {
        color: #d4af37 !important;
    }


    /* ================================
       COD PAYMENT BREAKUP
    ================================= */

    .cod-payment-breakup {

        display: block;

        margin-top: 18px;

        padding: 14px 16px;

        border: 1px solid
            rgba(212, 175, 55, 0.25);

        border-radius: 10px;

        background:
            rgba(212, 175, 55, 0.05);

    }


    .cod-payment-row {

        display: flex !important;

        align-items: center;

        justify-content: space-between;

        width: 100%;

        gap: 20px;

        padding: 9px 0;

    }


    .cod-payment-row + .cod-payment-row {

        border-top: 1px solid
            rgba(255, 255, 255, 0.08);

    }


    .cod-payment-row span {

        flex: 1;

        color: #999;

    }


    .cod-payment-row strong {

        flex-shrink: 0;

        white-space: nowrap;

        text-align: right;

    }


    /* ================================
       COD COLLECT NOTE
    ================================= */

    .cod-collect-note {

        display: flex;

        align-items: center;

        justify-content: space-between;

        gap: 15px;

        margin-top: 12px;

        padding: 12px 14px;

        border-radius: 8px;

        background: rgba(255, 193, 7, 0.08);

        border: 1px solid
            rgba(255, 193, 7, 0.18);

    }


    .cod-collect-note small {

        color: #999;

        line-height: 1.4;

    }


    .cod-collect-note strong {

        white-space: nowrap;

        color: #d4af37;

    }


    /* ================================
       FULL PAYMENT NOTE
    ================================= */

    .paid-note {

        display: flex;

        align-items: center;

        justify-content: space-between;

        gap: 20px;

        margin-top: 16px;

        padding-top: 14px;

        border-top: 1px solid
            rgba(255, 255, 255, 0.08);

    }


    .paid-note span {

        color: #999;

    }


    .paid-note strong {

        white-space: nowrap;

    }


    /* ================================
       MOBILE
    ================================= */

    @media (max-width: 576px) {

        .summary-row {

            gap: 12px;

        }


        .cod-payment-breakup {

            padding: 12px;

        }


        .cod-payment-row {

            gap: 12px;

        }


        .cod-collect-note {

            align-items: flex-start;

            flex-direction: column;

        }


        .cod-collect-note strong {

            font-size: 16px;

        }

    }

</style>

@endpush