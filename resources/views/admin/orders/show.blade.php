@extends('layouts.admin.app')

@section('title', 'Order #' . $order->order_number . ' | Admin Panel')

@section('content')

<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex flex-column flex-md-row
                justify-content-between
                align-items-md-center
                gap-3 mb-4">

        <div>

            <div class="d-flex align-items-center gap-3">

                <h2 class="mb-0">
                    Order #{{ $order->order_number }}
                </h2>

                @php
                    $statusClass = match($order->status) {
                        'pending' => 'bg-warning text-dark',
                        'confirmed' => 'bg-info text-dark',
                        'processing' => 'bg-primary',
                        'shipped' => 'bg-secondary',
                        'delivered' => 'bg-success',
                        'cancelled' => 'bg-danger',
                        default => 'bg-secondary',
                    };
                @endphp

                <span
                    id="orderStatusBadge"
                    class="badge {{ $statusClass }}"
                >
                    {{ ucfirst($order->status) }}
                </span>

            </div>

            <p class="text-muted mb-0 mt-2">
                Placed on
                {{ $order->created_at->format('d M Y, h:i A') }}
            </p>

        </div>


        <a
            href="{{ route('admin.orders.index') }}"
            class="btn btn-outline-light"
        >
            ← Back to Orders
        </a>
        @if(auth('admin')->user()?->hasPermission('orders.invoice'))
        <a
            href="{{ route('admin.orders.invoice', $order) }}"
            class="btn btn-gold"
            title="Download invoice"
        >
            <i class="bi bi-download"></i> Download Invoice
        </a>
        @endif

    </div>


    <div class="row g-4">

        {{-- LEFT --}}
        <div class="col-12 col-xl-8">


            {{-- Order Items --}}
            <div class="admin-card mb-4">

                <div class="admin-section-title">
                    <h5>Order Items</h5>
                </div>


                <div class="table-responsive">

                    <table class="table admin-table align-middle">

                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>SKU</th>
                                <th>Weight</th>
                                <th>Price</th>
                                <th>Qty</th>
                                <th>Total</th>
                            </tr>
                        </thead>

                        <tbody>

                        @foreach($order->items as $item)

                            <tr>

                                <td>

                                    <div class="d-flex align-items-center gap-3">

                                        @if($item->product?->featured_image)

                                            <img
                                                src="{{ asset('storage/' . $item->product->featured_image) }}"
                                                alt="{{ $item->product_name }}"
                                                class="order-product-image"
                                            >

                                        @endif

                                        <div>
                                            <strong>
                                                {{ $item->product_name }}
                                            </strong>
                                        </div>

                                    </div>

                                </td>

                                <td>
                                    {{ $item->sku ?? '-' }}
                                </td>

                                <td>
                                    {{ $item->weight ?? '-' }}
                                </td>

                                <td>
                                   ₹{{ number_format($item->unit_price ?? 0, 2) }}}
                                </td>

                                <td>
                                    {{ $item->quantity }}
                                </td>

                                <td>
                                    <strong>
                                        ₹{{ number_format($item->total_price ?? 0, 2) }}
                                    </strong>
                                </td>

                            </tr>

                        @endforeach

                        </tbody>

                    </table>

                </div>

            </div>


            {{-- Customer --}}
            <div class="admin-card mb-4">

                <div class="admin-section-title">
                    <h5>Customer Information</h5>
                </div>

                <div class="row g-3">

                    <div class="col-md-6">

                        <div class="order-info-box">

                            <small>Customer Name</small>

                            <strong>
                                {{ $order->user->name ?? 'Guest' }}
                            </strong>

                        </div>

                    </div>


                    <div class="col-md-6">

                        <div class="order-info-box">

                            <small>Email</small>

                            <strong>
                                {{ $order->user->email ?? '-' }}
                            </strong>

                        </div>

                    </div>


                    <div class="col-md-6">

                        <div class="order-info-box">

                            <small>Mobile</small>

                            <strong>
                                {{ $order->user->mobile ?? '-' }}
                            </strong>

                        </div>

                    </div>

                </div>

            </div>


            {{-- Shipping Address --}}
            {{-- Shipping Address --}}
<div class="admin-card mb-4">
    <div class="admin-section-title">
        <h5>Shipping Address</h5>
    </div>

    <div class="address-box">

        <strong>
            {{ $order->customer_name ?? '-' }}
            {{ $order->customer_email ?? '-' }}
            {{ $order->customer_email ?? '-' }}
        </strong>

        <br>

        {{ $order->shipping_address ?? '-' }}

        @if($order->shipping_landmark)
            <br>
            <strong>Landmark:</strong>
            {{ $order->shipping_landmark }}
        @endif

        <br>

        {{ $order->shipping_city ?? '-' }},
        {{ $order->shipping_state ?? '-' }}
        -
        {{ $order->shipping_pincode ?? '-' }}

        <br>

        {{ $order->shipping_country ?? 'India' }}

        <br><br>

        <strong>Mobile:</strong>
        {{ $order->customer_mobile ?? '-' }}

        <br>

        <strong>Email:</strong>
        {{ $order->customer_email ?? '-' }}

    </div>
</div>


            {{-- Order Notes --}}
            @if($order->admin_note)
                <div class="admin-card mb-4">
                    <div class="admin-section-title">
                        <h5>Order Notes</h5>
                    </div>

                    <p class="mb-0">
                        {{ $order->admin_note }}
                    </p>
                </div>
            @endif

        </div>


        {{-- RIGHT --}}
        <div class="col-12 col-xl-4">


            {{-- Status --}}
            @if(auth('admin')->user()?->hasPermission('orders.edit'))
            <div class="admin-card mb-4">

                <div class="admin-section-title">
                    <h5>Order Status</h5>
                </div>

                <select
                    id="orderStatusSelect"
                    class="form-select"
                >

                    <option
                        value="pending"
                        @selected($order->status === 'pending')
                    >
                        Pending
                    </option>

                    <option
                        value="confirmed"
                        @selected($order->status === 'confirmed')
                    >
                        Confirmed
                    </option>

                    <option
                        value="processing"
                        @selected($order->status === 'processing')
                    >
                        Processing
                    </option>

                    <option
                        value="shipped"
                        @selected($order->status === 'shipped')
                    >
                        Shipped
                    </option>

                    <option
                        value="delivered"
                        @selected($order->status === 'delivered')
                    >
                        Delivered
                    </option>

                    <option
                        value="cancelled"
                        @selected($order->status === 'cancelled')
                    >
                        Cancelled
                    </option>

                </select>

                <button
                    type="button"
                    id="updateOrderStatusBtn"
                    class="btn btn-gold w-100 mt-3"
                >
                    Update Status
                </button>

            </div>
            @endif


            {{-- Payment --}}
            <div class="admin-card mb-4">

                <div class="admin-section-title">
                    <h5>Payment Details</h5>
                </div>

                <div class="payment-detail">

                    <div>
                        <span>Method</span>
                        <strong>
                            {{ ucfirst($order->payment_method ?? '-') }}
                        </strong>
                    </div>

                    <div>
                        <span>Payment Status</span>
                        <strong>
                            @if($order->payment_method === 'cod' && ($order->advance_amount ?? 0) > 0)
                                Advance Paid
                            @else
                                {{ ucfirst($order->payment_status ?? '-') }}
                            @endif
                        </strong>
                    </div>

                    @if($order->razorpay_order_id)

                        <div>
                            <span>Razorpay Order ID</span>
                            <strong class="small">
                                {{ $order->razorpay_order_id }}
                            </strong>
                        </div>

                    @endif

                    @if($order->razorpay_payment_id)

                        <div>
                            <span>Razorpay Payment ID</span>
                            <strong class="small">
                                {{ $order->razorpay_payment_id }}
                            </strong>
                        </div>

                    @endif

                </div>

            </div>


           {{-- Amount --}}
<div class="admin-card mb-4">

    <div class="admin-section-title">
        <h5>Order Summary</h5>
    </div>

    <div class="order-summary">

        <div>
            <span>Subtotal</span>

            <strong>
                ₹{{ number_format($order->subtotal ?? 0, 2) }}
            </strong>
        </div>

        @if($order->discount_amount > 0)

            <div>

                <span>
                    Discount

                    @if($order->coupon_code)
                        <small>
                            ({{ $order->coupon_code }})
                        </small>
                    @endif

                </span>

                <strong>
                    - ₹{{ number_format($order->discount_amount, 2) }}
                </strong>

            </div>

        @endif

        <div>

            <span>
                Shipping
            </span>

            <strong>
                ₹{{ number_format($order->shipping_amount ?? 0, 2) }}
            </strong>

        </div>

        <hr>

        <div class="total-row">

            <span>
                Order Total
            </span>

            <strong>
                ₹{{ number_format($order->total_amount ?? 0, 2) }}
            </strong>

        </div>

        @if($order->payment_method === 'cod')

            <div class="cod-payment-breakup">

                <div>
                    <span>
                        Advance Paid
                    </span>

                    <strong class="text-success">
                        ₹{{ number_format($order->advance_amount ?? 0, 2) }}
                    </strong>
                </div>

                <div>
                    <span>
                        Remaining COD
                    </span>

                    <strong>
                        ₹{{ number_format($order->cod_amount ?? 0, 2) }}
                    </strong>
                </div>

            </div>

        @endif

    </div>

</div>


            {{-- Shipping Label --}}
            <div class="admin-card">

                <div class="admin-section-title">
                    <h5>Shipping</h5>
                </div>
                <div class="mb-3">
                    <div class="d-grid gap-2 mb-3">
                        @if(auth('admin')->user()?->hasPermission('orders.shiprocket'))
                        <button type="button" class="btn btn-gold shiprocket-action" data-action="create" {{ $order->shippingLabel?->shipment_id ? 'disabled' : '' }}>
                            Create Shiprocket Shipment
                        </button>
                        <button type="button" class="btn btn-outline-light shiprocket-action" data-action="awb" {{ $order->shippingLabel?->shipment_id && !$order->shippingLabel?->awb_code ? '' : 'disabled' }}>
                            Assign AWB / Courier
                        </button>
                        <button type="button" class="btn btn-outline-light shiprocket-action" data-action="label" {{ $order->shippingLabel?->awb_code ? '' : 'disabled' }}>
                            Generate Shiprocket Label
                        </button>
                        <button type="button" class="btn btn-outline-light shiprocket-action" data-action="pickup" {{ $order->shippingLabel?->awb_code ? '' : 'disabled' }}>
                            Request Pickup
                        </button>
                        <button type="button" class="btn btn-outline-light shiprocket-action" data-action="tracking" {{ $order->shippingLabel?->awb_code ? '' : 'disabled' }}>
                            Refresh Tracking / RTO
                        </button>
                        @endif
                    </div>

                    @if($order->shippingLabel?->shipment_id || $order->shippingLabel?->awb_code)
                        <div class="payment-detail mb-3">
                            <div><span>Shiprocket Order</span><strong>{{ $order->shippingLabel->shiprocket_order_id ?? '-' }}</strong></div>
                            <div><span>Shipment ID</span><strong>{{ $order->shippingLabel->shipment_id ?? '-' }}</strong></div>
                            <div><span>AWB</span><strong>{{ $order->shippingLabel->awb_code ?? '-' }}</strong></div>
                            <div><span>Courier</span><strong>{{ $order->shippingLabel->courier_name ?? '-' }}</strong></div>
                            <div><span>Shipping Status</span><strong>{{ $order->shippingLabel->status ?? '-' }}</strong></div>
                            <div><span>RTO Status</span><strong>{{ $order->shippingLabel->rto_status ?? '-' }}</strong></div>
                        </div>
                        @if($order->shippingLabel?->label_url)
                            <a href="{{ $order->shippingLabel->label_url }}" target="_blank" rel="noopener" class="btn btn-gold w-100 mb-2">Open Shiprocket Label</a>
                        @endif
                        @if($order->shippingLabel?->tracking_url)
                            <a href="{{ $order->shippingLabel->tracking_url }}" target="_blank" rel="noopener" class="btn btn-outline-light w-100 mb-2">Track Shipment</a>
                        @endif
                    @endif

                    <button
                        type="button"
                        id="checkDeliveryBtn"
                        class="btn btn-outline-light w-100 mb-2"
                    >
                        Check Delivery Serviceability
                    </button>
                </div>
                @if(!$order->shippingLabel?->shipment_id)
                    <p class="text-muted mb-0">
                        Create a Shiprocket shipment to begin fulfillment.
                    </p>
                @endif

            </div>

        </div>

    </div>

</div>

@endsection


@push('styles')

<style>

.order-product-image {
    width: 55px;
    height: 55px;
    object-fit: cover;
    border-radius: 8px;
}

.order-info-box {
    padding: 15px;
    border: 1px solid rgba(212, 175, 55, 0.15);
    border-radius: 10px;
    background: #0b0b0b;
}

.order-info-box small {
    display: block;
    color: #888;
    margin-bottom: 5px;
}

.order-info-box strong {
    display: block;
}

.address-box {
    padding: 18px;
    border-radius: 10px;
    background: #0b0b0b;
    border: 1px solid rgba(212, 175, 55, 0.15);
    line-height: 1.8;
}

.payment-detail > div,
.order-summary > div {
    display: flex;
    justify-content: space-between;
    gap: 15px;
    padding: 9px 0;
}

.payment-detail span,
.order-summary span {
    color: #999;
}

.payment-detail strong {
    text-align: right;
    word-break: break-word;
}

.total-row {
    font-size: 18px;
}

.total-row strong {
    color: #d4af37;
}

</style>

@endpush


@push('scripts')

<script>

$(document).ready(function () {

    $('#checkDeliveryBtn').on('click', function () {
        const button = $(this);

        button.prop('disabled', true).text('Checking...');

        $.ajax({
            url: "{{ route('admin.orders.check-delivery', $order) }}",
            type: 'POST',
            data: { _token: "{{ csrf_token() }}" },
            success: function (response) {
                const courier = response.couriers?.[0];
                const detail = courier?.name
                    ? ` Courier: ${courier.name}.`
                    : '';

                Swal.fire({
                    icon: response.serviceable ? 'success' : 'error',
                    title: response.serviceable ? 'Delivery Available' : 'Not Serviceable',
                    text: response.serviceable
                        ? `This pincode is serviceable.${detail}`
                        : 'No courier is available for this pincode.',
                    customClass: { popup: 'admin-swal-popup' },
                    confirmButtonColor: '#d4a43c'
                });
            },
            error: function (xhr) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Delivery Check Unavailable',
                    text: xhr.responseJSON?.message || 'Shiprocket is not configured yet.',
                    customClass: { popup: 'admin-swal-popup' },
                    confirmButtonColor: '#d4a43c'
                });
            },
            complete: function () {
                button.prop('disabled', false).text('Check Delivery Serviceability');
            }
        });
    });

    $('#updateOrderStatusBtn').on('click', function () {

        const button = $(this);

        const status =
            $('#orderStatusSelect').val();

        $.ajax({

            url: "{{ route('admin.orders.status.update', $order) }}",

            type: "POST",

            data: {
                _token: "{{ csrf_token() }}",
                status: status
            },

            beforeSend: function () {

                button
                    .prop('disabled', true)
                    .text('Updating...');
            },

            success: function (response) {

                if (!response.success) {

                    showToast(
                        'error',
                        response.message ||
                        'Unable to update order status.'
                    );

                    return;
                }

                showToast(
                    'success',
                    response.message
                );

                updateStatusBadge(
                    response.status
                );
            },

            error: function (xhr) {

                let message =
                    'Unable to update order status.';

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
                    .text('Update Status');
            }

        });

    });


    function updateStatusBadge(status) {

        const badge =
            $('#orderStatusBadge');

        badge
            .removeClass(
                'bg-warning bg-info bg-primary bg-secondary bg-success bg-danger text-dark'
            );

        switch (status) {

            case 'pending':
                badge.addClass(
                    'bg-warning text-dark'
                );
                break;

            case 'confirmed':
                badge.addClass(
                    'bg-info text-dark'
                );
                break;

            case 'processing':
                badge.addClass(
                    'bg-primary'
                );
                break;

            case 'shipped':
                badge.addClass(
                    'bg-secondary'
                );
                break;

            case 'delivered':
                badge.addClass(
                    'bg-success'
                );
                break;

            case 'cancelled':
                badge.addClass(
                    'bg-danger'
                );
                break;

            default:
                badge.addClass(
                    'bg-secondary'
                );
        }

        badge.text(
            status.charAt(0).toUpperCase() +
            status.slice(1)
        );
    }

});
$('.shiprocket-action').on('click', function () {
    const button = $(this);
    const action = button.data('action');
    const routes = {
        create: "{{ route('admin.orders.shiprocket.create', $order) }}",
        awb: "{{ route('admin.orders.shiprocket.awb', $order) }}",
        label: "{{ route('admin.orders.shiprocket.label', $order) }}",
        pickup: "{{ route('admin.orders.shiprocket.pickup', $order) }}",
        tracking: "{{ route('admin.orders.shiprocket.tracking', $order) }}"
    };

    let data = { _token: "{{ csrf_token() }}" };
    if (action === 'awb') {
        const courierId = window.prompt('Optional Shiprocket courier ID:');
        if (courierId) data.courier_id = courierId;
    }

    button.prop('disabled', true).text('Processing...');
    $.ajax({
        url: routes[action],
        type: 'POST',
        data: data,
        success: function (response) {
            Swal.fire({
                icon: 'success',
                title: 'Shiprocket Updated',
                text: response.message,
                customClass: { popup: 'admin-swal-popup' },
                confirmButtonColor: '#d4a43c'
            }).then(() => window.location.reload());
        },
        error: function (xhr) {
            Swal.fire({
                icon: 'error',
                title: 'Shiprocket Action Failed',
                text: xhr.responseJSON?.message || 'Unable to complete Shiprocket action.',
                customClass: { popup: 'admin-swal-popup' },
                confirmButtonColor: '#d4a43c'
            });
        },
        complete: function () {
            button.prop('disabled', false).text('Retry');
        }
    });
});

</script>

@endpush
