@extends('layouts.frontend.app')

@section('title', 'Order Confirmed | Purusham Gold')

@section('content')

<div class="thank-you-page">

    <div class="container py-5">

        <div class="thank-you-card">

            <div class="success-icon">
                ✓
            </div>

            <h1>Thank You!</h1>

            <p class="thank-you-subtitle">
                Your order has been placed successfully.
            </p>

            @if(!empty($orderNumber))
                <div class="order-number-box">
                    <span>Order Number</span>
                    <strong>{{ $orderNumber }}</strong>
                </div>
            @endif

            <p class="thank-you-message">
                We have received your order and will start processing it shortly.
                You will receive order updates on your registered email and mobile number.
            </p>

            <div class="thank-you-actions">

                <a href="{{ route('account.orders') }}"
                   class="btn btn-gold">
                    View My Orders
                </a>

                <a href="{{ route('products.index') }}"
                   class="btn btn-outline-gold">
                    Continue Shopping
                </a>

            </div>

        </div>

    </div>

</div>

@endsection
