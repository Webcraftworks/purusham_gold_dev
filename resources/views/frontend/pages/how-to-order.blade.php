@extends('layouts.frontend.app')

@section('title', 'How To Order | Purusham Gold')

@section('content')

<!-- Page Hero -->
<section class="page-hero">
    <div class="container text-center">

        <span class="gold-label">
            SIMPLE & SECURE
        </span>

        <h1 class="mt-2">
            How To <span>Order</span>
        </h1>

        <p>
            Purusham Gold se apna favourite Ayurvedic wellness product
            order karna bilkul simple hai.
        </p>

    </div>
</section>


<!-- Order Steps -->
<section class="py-5">

    <div class="container">

        <div class="text-center mb-5">

            <span class="gold-label">
                ORDER PROCESS
            </span>

            <h2 class="section-title mt-2">
                Order in Just a Few Simple Steps
            </h2>

        </div>


        <div class="order-flow">

            <!-- Step 1 -->
            <div class="order-step">

                <div class="step-number">
                    01
                </div>

                <div class="step-content">

                    <h3>
                        Browse Products
                    </h3>

                    <p>
                        Explore our men's wellness collection and choose
                        the Ayurvedic-inspired product that suits your needs.
                    </p>

                </div>

            </div>


            <!-- Arrow -->
            <div class="step-arrow">
                ↓
            </div>


            <!-- Step 2 -->
            <div class="order-step">

                <div class="step-number">
                    02
                </div>

                <div class="step-content">

                    <h3>
                        Select Variant
                    </h3>

                    <p>
                        Select the available product variant and quantity,
                        then click <strong>Add to Cart</strong>.
                    </p>

                </div>

            </div>


            <!-- Arrow -->
            <div class="step-arrow">
                 ↓
            </div>


            <!-- Step 3 -->
            <div class="order-step">

                <div class="step-number">
                    03
                </div>

                <div class="step-content">

                    <h3>
                        Review Your Cart
                    </h3>

                    <p>
                        Check your selected products, quantities, prices
                        and available offers before continuing.
                    </p>

                </div>

            </div>


            <!-- Arrow -->
            <div class="step-arrow">
                ↓
            </div>


            <!-- Step 4 -->
            <div class="order-step">

                <div class="step-number">
                    04
                </div>

                <div class="step-content">

                    <h3>
                        Checkout
                    </h3>

                    <p>
                        Enter your name, mobile number and complete
                        shipping address to proceed with your order.
                    </p>

                </div>

            </div>


            <!-- Arrow -->
            <div class="step-arrow">
                 ↓
            </div>


            <!-- Step 5 -->
            <div class="order-step">

                <div class="step-number">
                    05
                </div>

                <div class="step-content">

                    <h3>
                        Choose Payment
                    </h3>

                    <p>
                        Pay securely through Razorpay or select COD
                        when Cash on Delivery is available for your order.
                    </p>

                </div>

            </div>


            <!-- Arrow -->
            <div class="step-arrow">
                 ↓
            </div>


            <!-- Step 6 -->
            <div class="order-step">

                <div class="step-number">
                    06
                </div>

                <div class="step-content">

                    <h3>
                        Order Confirmed
                    </h3>

                    <p>
                        Once your order is successfully placed, you will
                        receive your order number and confirmation.
                    </p>

                </div>

            </div>


            <!-- Arrow -->
            <div class="step-arrow">
                ↓
            </div>


            <!-- Step 7 -->
            <div class="order-step">

                <div class="step-number">
                    07
                </div>

                <div class="step-content">

                    <h3>
                        Get Your Order
                    </h3>

                    <p>
                        Your order will be processed and shipped to the
                        address provided during checkout.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- Payment Information -->
<section class="py-5 about-values">

    <div class="container">

        <div class="row g-4">

            <div class="col-lg-6">

                <div class="info-card">

                    <h3>
                        Online Payment
                    </h3>

                    <p>
                        Choose Razorpay during checkout and complete your
                        payment securely using the available payment options.
                    </p>

                </div>

            </div>


            <div class="col-lg-6">

                <div class="info-card">

                    <h3>
                        Cash on Delivery
                    </h3>

                    <p>
                        COD is available only on eligible products/orders.
                        Where applicable, an advance payment may be required
                        and the remaining amount is payable on delivery.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- CTA -->
<section class="py-5">

    <div class="container text-center">

        <span class="gold-label">
            READY TO ORDER?
        </span>

        <h2 class="section-title mt-2">
            Explore Our Wellness Collection
        </h2>

        <p class="mx-auto" style="max-width: 650px;">
            Discover our range of Ayurvedic-inspired men's wellness
            products and choose what fits your routine.
        </p>

        <a
            href="{{ route('products.index') }}"
            class="btn btn-gold mt-3"
        >
            Shop Now
        </a>

    </div>

</section>

@endsection
