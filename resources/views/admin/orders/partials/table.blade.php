@if($orders->count())

<div class="table-responsive">

    <table class="table admin-table align-middle mb-0">

        <thead>

            <tr>
                <th>Order</th>
                <th>Customer</th>
                <th>Amount</th>
                <th>Payment</th>
                <th>Status</th>
                <th>Date</th>
                <th class="text-end">Action</th>
            </tr>

        </thead>

        <tbody>

        @foreach($orders as $order)

            <tr>

                <td>

                    <strong>
                        #{{ $order->order_number }}
                    </strong>

                </td>


                <td>

                    <div>
                        {{ $order->user->name ?? 'Guest' }}
                    </div>

                    @if($order->user?->email)

                        <small class="text-muted">
                            {{ $order->user->email }}
                        </small>

                    @endif

                </td>


                <td>

                    <strong>
                        ₹{{ number_format($order->total_amount, 2) }}
                    </strong>

                </td>


                <td>

                    <span class="badge bg-secondary">
                        {{ ucfirst($order->payment_method) }}
                    </span>

                    <br>

                    <small class="
                        {{ $order->payment_status === 'paid'
                            ? 'text-success'
                            : 'text-warning'
                        }}
                    ">
                        {{ ucfirst($order->payment_status) }}
                    </small>

                </td>


                <td>

                    @php

                        $statusClass = match($order->status) {

                            'pending' =>
                                'bg-warning text-dark',

                            'confirmed' =>
                                'bg-info text-dark',

                            'processing' =>
                                'bg-primary',

                            'shipped' =>
                                'bg-secondary',

                            'delivered' =>
                                'bg-success',

                            'cancelled' =>
                                'bg-danger',

                            default =>
                                'bg-secondary',

                        };

                    @endphp

                    <span class="badge {{ $statusClass }}">
                        {{ ucfirst($order->status) }}
                    </span>

                </td>


                <td>

                    {{ $order->created_at->format('d M Y') }}

                    <br>

                    <small class="text-muted">
                        {{ $order->created_at->format('h:i A') }}
                    </small>

                </td>


                <td class="text-end">

                   <a
                        href="{{ route('admin.orders.show', $order) }}"
                        class="btn btn-sm btn-outline-light"
                    >
                        View
                    </a>

                </td>

            </tr>

        @endforeach

        </tbody>

    </table>

</div>

@else

<div class="text-center py-5">

    <div class="fs-1 mb-3">
        📦
    </div>

    <h5>
        No Orders Found
    </h5>

    <p class="text-muted mb-0">
        No orders match your current filters.
    </p>

</div>

@endif