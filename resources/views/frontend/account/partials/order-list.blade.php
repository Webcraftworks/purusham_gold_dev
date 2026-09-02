@if($orders->count())

    <div class="row g-4">

        @foreach($orders as $order)

            <div class="col-12">

                <div class="account-card">

                    <div class="row align-items-center g-3">

                        {{-- ORDER --}}
                        <div class="col-12 col-md-3">

                            <small>
                                ORDER
                            </small>

                            <h5 class="mb-0">
                                #{{ $order->order_number }}
                            </h5>

                        </div>


                        {{-- DATE --}}
                        <div class="col-6 col-md-2">

                            <small>
                                DATE
                            </small>

                            <div>
                                {{ $order->created_at->format('d M Y') }}
                            </div>

                        </div>


                        {{-- AMOUNT --}}
                        <div class="col-6 col-md-2">

                            <small>
                                TOTAL
                            </small>

                            <div class="order-list-total">

                                <strong>
                                    ₹{{ number_format(
                                        $order->total_amount ?? 0,
                                        2
                                    ) }}
                                </strong>

                            </div>


                            {{-- COD BREAKUP --}}
                            @if($order->payment_method === 'cod')

                                <div class="order-list-cod">

                                    <div>
                                        <span>
                                            Advance
                                        </span>

                                        <strong class="text-success">
                                            ₹{{ number_format(
                                                $order->advance_amount ?? 0,
                                                2
                                            ) }}
                                        </strong>
                                    </div>

                                    <div>
                                        <span>
                                            COD
                                        </span>

                                        <strong>
                                            ₹{{ number_format(
                                                $order->cod_amount ?? 0,
                                                2
                                            ) }}
                                        </strong>
                                    </div>

                                </div>

                            @endif

                        </div>


                        {{-- PAYMENT --}}
                        <div class="col-6 col-md-2">

                            <small>
                                PAYMENT
                            </small>

                            <div>

                                @if(
                                    $order->payment_method === 'cod' &&
                                    ($order->advance_amount ?? 0) > 0
                                )

                                    Advance Paid

                                @else

                                    {{ ucfirst(
                                        $order->payment_status ?? '-'
                                    ) }}

                                @endif

                            </div>

                            <small class="text-secondary">

                                {{ strtoupper(
                                    $order->payment_method ?? '-'
                                ) }}

                            </small>

                        </div>


                        {{-- STATUS --}}
                        <div class="col-6 col-md-2">

                            <small>
                                STATUS
                            </small>

                            <div>

                                <span class="order-status">

                                    {{ ucwords(
                                        str_replace(
                                            '_',
                                            ' ',
                                            $order->status
                                        )
                                    ) }}

                                </span>

                            </div>

                        </div>


                        {{-- ACTION --}}
                        <div class="col-12 col-md-1 text-md-end">

                            <a
                                href="{{ route(
                                    'account.orders.detail',
                                    $order->order_number
                                ) }}"
                                class="btn btn-sm btn-gold"
                            >
                                View
                            </a>

                        </div>

                    </div>

                </div>

            </div>

        @endforeach

    </div>


@else

    <div class="account-card text-center">

        <h4>
            No Orders Yet
        </h4>

        <p class="text-secondary">
            Your orders will appear here after you place
            your first order.
        </p>

        <a
            href="{{ route('products.index') }}"
            class="btn btn-gold"
        >
            Continue Shopping
        </a>

    </div>

@endif


@push('styles')

<style>

    /* ================================
       ORDER LIST TOTAL
    ================================= */

    .order-list-total strong {
        color: #d4af37;
        white-space: nowrap;
    }


    /* ================================
       COD BREAKUP
    ================================= */

    .order-list-cod {

        margin-top: 8px;

        padding: 7px 9px;

        border: 1px solid
            rgba(212, 175, 55, 0.20);

        border-radius: 7px;

        background:
            rgba(212, 175, 55, 0.04);

        font-size: 12px;

    }


    .order-list-cod > div {

        display: flex;

        align-items: center;

        justify-content: space-between;

        gap: 8px;

        line-height: 1.5;

    }


    .order-list-cod > div + div {

        margin-top: 3px;

        padding-top: 3px;

        border-top: 1px solid
            rgba(255, 255, 255, 0.06);

    }


    .order-list-cod span {

        color: #888;

    }


    .order-list-cod strong {

        white-space: nowrap;

    }


    /* ================================
       MOBILE
    ================================= */

    @media (max-width: 767.98px) {

        .order-list-cod {

            max-width: 180px;

        }

    }

</style>

@endpush