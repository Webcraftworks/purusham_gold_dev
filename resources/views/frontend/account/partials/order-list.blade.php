@if($orders->count())

    <div class="row g-4">

        @foreach($orders as $order)

            <div class="col-12">

                <div class="account-card">

                    <div class="row align-items-center g-3">

                        <div class="col-md-3">

                            <small>
                                ORDER
                            </small>

                            <h5 class="mb-0">
                                #{{ $order->order_number }}
                            </h5>

                        </div>


                        <div class="col-md-2">

                            <small>
                                DATE
                            </small>

                            <div>
                                {{ $order->created_at->format('d M Y') }}
                            </div>

                        </div>


                        <div class="col-md-2">

                            <small>
                                TOTAL
                            </small>

                            <div>
                                ₹{{ number_format($order->total, 2) }}
                            </div>

                        </div>


                        <div class="col-md-2">

                            <small>
                                PAYMENT
                            </small>

                            <div>
                                {{ ucfirst($order->payment_status) }}
                            </div>

                        </div>


                        <div class="col-md-2">

                            <small>
                                STATUS
                            </small>

                            <div>

                                <span class="order-status">
                                    {{ ucwords(str_replace('_', ' ', $order->order_status)) }}
                                </span>

                            </div>

                        </div>


                        <div class="col-md-1">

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
            Your orders will appear here after you place your first order.
        </p>

        <a
            href="{{ route('products.index') }}"
            class="btn btn-gold"
        >
            Continue Shopping
        </a>

    </div>

@endif
