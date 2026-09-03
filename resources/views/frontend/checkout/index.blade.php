@extends('layouts.frontend.app')

@section('title', 'Checkout | Purusham Gold')

@section('content')

<div class="checkout-page py-5">

    <div class="container">

        {{-- Page Header --}}
        <div class="checkout-heading mb-4">
            <div class="checkout-eyebrow">
                SECURE CHECKOUT
            </div>

            <h1 class="checkout-title">
                Checkout
            </h1>

            <p class="checkout-subtitle mb-0">
                Complete your details and place your order securely.
            </p>
        </div>


        <form id="checkoutForm">
            @csrf

            <div class="row g-4">

                {{-- ========================================================= --}}
                {{-- LEFT SIDE --}}
                {{-- ========================================================= --}}

                <div class="col-lg-7">

                    {{-- Customer Information --}}
                    <div class="checkout-card mb-4">

                        <div class="checkout-card-header">
                            <h2>Customer Details</h2>
                        </div>

                        <div class="checkout-card-body">

                            <div class="row g-3">

                                <div class="col-md-6">

                                    <label class="form-label">
                                        Full Name
                                        <span class="text-danger">*</span>
                                    </label>

                                    <input
                                        type="text"
                                        name="name"
                                        id="checkoutName"
                                        class="form-control"
                                        value="{{ Auth::guard('web')->user()->name ?? '' }}"
                                        maxlength="150"
                                        required
                                    >

                                </div>


                                <div class="col-md-6">

                                    <label class="form-label">
                                        Email
                                        <span class="text-danger">*</span>
                                    </label>

                                    <input
                                        type="email"
                                        name="email"
                                        id="checkoutEmail"
                                        class="form-control"
                                        value="{{ Auth::guard('web')->user()->email ?? '' }}"
                                        maxlength="255"
                                        required
                                    >

                                </div>


                                <div class="col-md-6">

                                    <label class="form-label">
                                        Mobile
                                        <span class="text-danger">*</span>
                                    </label>

                                    <input
                                        type="text"
                                        name="mobile"
                                        id="checkoutMobile"
                                        class="form-control"
                                        value="{{ Auth::guard('web')->user()->mobile ?? '' }}"
                                        maxlength="20"
                                        required
                                    >

                                </div>

                            </div>

                        </div>

                    </div>


                    {{-- ===================================================== --}}
                    {{-- SHIPPING ADDRESS --}}
                    {{-- ===================================================== --}}

                    <div class="checkout-card mb-4">

                        <div class="checkout-card-header">
                            <h2>Shipping Address</h2>
                        </div>

                        <div class="checkout-card-body">

                            <div class="mb-3">

                                <label class="form-label">
                                    Address
                                    <span class="text-danger">*</span>
                                </label>

                                <textarea
                                    name="address"
                                    id="checkoutAddress"
                                    class="form-control"
                                    rows="3"
                                    maxlength="500"
                                    required
                                ></textarea>

                            </div>


                            <div class="row g-3">

                                <div class="col-md-6">

                                    <label class="form-label">
                                        City
                                        <span class="text-danger">*</span>
                                    </label>

                                    <input
                                        type="text"
                                        name="city"
                                        id="checkoutCity"
                                        class="form-control"
                                        maxlength="100"
                                        required
                                    >

                                </div>


                                <div class="col-md-6">

                                    <label class="form-label">
                                        State
                                        <span class="text-danger">*</span>
                                    </label>

                                    <input
                                        type="text"
                                        name="state"
                                        id="checkoutState"
                                        class="form-control"
                                        maxlength="100"
                                        required
                                    >

                                </div>


                                <div class="col-md-6">

                                    <label class="form-label">
                                        Pincode
                                        <span class="text-danger">*</span>
                                    </label>

                                    <input
                                        type="text"
                                        name="pincode"
                                        id="checkoutPincode"
                                        class="form-control"
                                        maxlength="20"
                                        required
                                    >

                                </div>


                                <div class="col-md-6">

                                    <label class="form-label">
                                        Country
                                        <span class="text-danger">*</span>
                                    </label>

                                    <input
                                        type="text"
                                        name="country"
                                        id="checkoutCountry"
                                        class="form-control"
                                        value="India"
                                        maxlength="100"
                                        required
                                    >

                                </div>

                            </div>

                        </div>

                    </div>


                    {{-- ===================================================== --}}
                    {{-- ORDER NOTES --}}
                    {{-- ===================================================== --}}

                    <div class="checkout-card mb-4">

                        <div class="checkout-card-header">
                            <h2>Order Notes</h2>
                        </div>

                        <div class="checkout-card-body">

                            <textarea
                                name="order_notes"
                                id="orderNotes"
                                class="form-control"
                                rows="4"
                                maxlength="2000"
                                placeholder="Any special instructions for your order?"
                            ></textarea>

                        </div>

                    </div>


                    {{-- ===================================================== --}}
                    {{-- PAYMENT --}}
                    {{-- ===================================================== --}}

                    <div class="checkout-card mb-4">

                        <div class="checkout-card-header">
                            <h2>Payment Method</h2>
                        </div>

                        <div class="checkout-card-body">

                            {{-- Razorpay --}}
                            <label class="payment-option">

                                <input
                                    type="radio"
                                    name="payment_method"
                                    value="razorpay"
                                    checked
                                >

                                <span class="payment-content">

                                    <span class="payment-title">
                                        Pay Securely with Razorpay
                                    </span>

                                    <small>
                                        UPI, Cards, Net Banking and supported payment methods
                                    </small>

                                </span>

                            </label>


                            {{-- COD --}}
                            <label class="payment-option">

                                <input
                                    type="radio"
                                    name="payment_method"
                                    value="cod"
                                >
                                <div
                                    id="codPaymentInfo"
                                    class="cod-payment-info mt-3"
                                    style="display:none;"
                                >
                                    <div class="cod-payment-row">
                                        <span>Advance Payment</span>
                                        <strong id="codAdvanceAmount">₹0.00</strong>
                                    </div>

                                    <div class="cod-payment-row">
                                        <span>Pay on Delivery</span>
                                        <strong id="codRemainingAmount">₹0.00</strong>
                                    </div>

                                    <div
                                        id="codPaymentMessage"
                                        class="cod-payment-message"
                                    ></div>
                                </div>
                                <span class="payment-content">

                                    <span class="payment-title">
                                        Cash on Delivery
                                    </span>

                                    <small>
                                        COD availability will depend on the selected product.
                                    </small>

                                </span>

                            </label>

                        </div>

                    </div>

                </div>


                {{-- ========================================================= --}}
                {{-- RIGHT SIDE --}}
                {{-- ========================================================= --}}

                <div class="col-lg-5">

                    <div class="checkout-summary sticky-lg-top">


                        {{-- ================================================= --}}
                        {{-- COUPON --}}
                        {{-- ================================================= --}}

                        <div class="checkout-summary-section">

                            <h2>Coupon Code</h2>

                            <div class="coupon-box">

                                <div class="input-group">

                                    <input
                                        type="text"
                                        id="couponCode"
                                        class="form-control"
                                        maxlength="100"
                                        placeholder="Enter coupon code"
                                        autocomplete="off"
                                    >

                                    <button
                                        type="button"
                                        class="btn btn-gold"
                                        id="applyCouponBtn"
                                    >
                                        APPLY
                                    </button>

                                </div>


                                {{-- ========================================= --}}
                                {{-- APPLIED COUPON --}}
                                {{-- ========================================= --}}

                                <div
                                    id="couponAppliedBox"
                                    class="coupon-applied-box mt-3"
                                    style="display:none;"
                                >

                                    <div class="coupon-applied-content">

                                        <div class="coupon-applied-info">

                                            <div class="coupon-applied-title">
                                                ✓ Coupon Applied
                                            </div>

                                            <div
                                                class="coupon-applied-code"
                                                id="appliedCouponCode"
                                            ></div>

                                            <div class="coupon-applied-saving">
                                                You saved
                                                <strong id="appliedCouponSaving">
                                                    ₹0.00
                                                </strong>
                                            </div>

                                        </div>


                                        <button
                                            type="button"
                                            id="removeCouponBtn"
                                            class="btn btn-sm btn-outline-danger"
                                        >
                                            REMOVE
                                        </button>

                                    </div>

                                </div>


                                {{-- Coupon Message --}}
                                <div
                                    id="couponMessage"
                                    class="small mt-2"
                                ></div>

                            </div>

                        </div>


                        {{-- ================================================= --}}
                        {{-- ORDER ITEMS --}}
                        {{-- ================================================= --}}

                        <div class="checkout-summary-section">

                            <h2>Your Order</h2>

                            <div id="checkoutItems">

                                <div class="checkout-empty-state">
                                    <p class="mb-0">
                                        Loading your order...
                                    </p>
                                </div>

                            </div>

                        </div>


                        {{-- ================================================= --}}
                        {{-- TOTALS --}}
                        {{-- ================================================= --}}

                        <div class="checkout-summary-section">

                            {{-- Subtotal --}}
                            <div class="summary-row">

                                <span>
                                    Subtotal
                                </span>

                                <strong id="checkoutSubtotal">
                                    ₹0.00
                                </strong>

                            </div>


                            {{-- Coupon Discount --}}
                            <div
                                class="summary-row discount-row"
                                id="discountRow"
                                style="display:none;"
                            >

                                <span>
                                    Coupon Discount
                                </span>

                                <strong id="checkoutDiscount">
                                    -₹0.00
                                </strong>

                            </div>


                            {{-- Shipping --}}
                            <div class="summary-row">

                                <span>
                                    Shipping
                                </span>

                                <strong id="checkoutShipping">
                                    ₹0.00
                                </strong>

                            </div>


                            <div class="summary-divider"></div>


                            {{-- Final Total --}}
                            <div class="summary-row total-row">

                                <span>
                                    Final Total
                                </span>

                                <strong id="checkoutTotal">
                                    ₹0.00
                                </strong>

                            </div>

                        </div>


                        {{-- ================================================= --}}
                        {{-- PLACE ORDER --}}
                        {{-- ================================================= --}}

                        <div class="checkout-summary-section">

                            <button
                                type="submit"
                                class="btn btn-gold btn-lg w-100"
                                id="placeOrderBtn"
                            >

                                <span id="placeOrderText">
                                    Place Order
                                </span>

                                <span
                                    id="placeOrderLoader"
                                    class="spinner-border spinner-border-sm ms-2"
                                    style="display:none;"
                                ></span>

                            </button>


                            <p class="secure-checkout-text mt-3 mb-0">
                                🔒 Your order information is securely processed.
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </form>

    </div>

</div>

@endsection


@push('styles')

<style>

.checkout-heading {
    margin-bottom: 30px;
}

.checkout-eyebrow {
    color: var(--pg-gold);
    font-size: 12px;
    font-weight: 800;
    letter-spacing: .18em;
    margin-bottom: 6px;
}

.checkout-title {
    color: var(--pg-white);
    font-size: 34px;
    font-weight: 900;
    margin-bottom: 4px;
}

.checkout-subtitle {
    color: var(--pg-muted);
}


/* =========================================================
   COUPON
========================================================= */

.coupon-applied-box {
    background: var(--pg-black-3);
    border: 1px solid rgba(212, 164, 60, .35);
    border-radius: 8px;
    padding: 14px 16px;
}

.coupon-applied-content {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
}

.coupon-applied-title {
    color: var(--pg-light-gold);
    font-size: 14px;
    font-weight: 800;
}

.coupon-applied-code {
    color: var(--pg-white);
    font-size: 15px;
    font-weight: 800;
    margin-top: 3px;
}

.coupon-applied-saving {
    color: var(--pg-muted);
    font-size: 13px;
    margin-top: 3px;
}

.coupon-applied-saving strong {
    color: var(--pg-light-gold);
}

#checkoutDiscount {
    color: var(--pg-light-gold);
    font-weight: 800;
}

.discount-row {
    color: var(--pg-text);
}


/* =========================================================
   MOBILE
========================================================= */

@media (max-width: 575px) {

    .checkout-title {
        font-size: 28px;
    }

    .coupon-applied-content {
        align-items: flex-start;
        flex-direction: column;
    }

    .coupon-applied-content #removeCouponBtn {
        width: 100%;
    }

}

</style>

@endpush


@push('scripts')
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
let appliedCoupon = null;

function resetPlaceOrderButton() {
    $('#placeOrderBtn').prop('disabled', false);
    $('#placeOrderText').text('Place Order');
    $('#placeOrderLoader').hide();
}

function openRazorpayCheckout() {
    const couponCode = appliedCoupon || '';
    const paymentMethod =
        $('input[name="payment_method"]:checked').val();
    $.ajax({
        url: "{{ route('checkout.create-razorpay-order') }}",
        type: "POST",
        data: {
            _token: "{{ csrf_token() }}",
            coupon_code: couponCode,
            payment_method: paymentMethod
        },
        success: function (response) {

            if (!response.success) {
                resetPlaceOrderButton();

                showToast(
                    response.message || 'Unable to start payment.',
                    'error'
                );
                return;
            }

            const options = {
                key: response.key,

                amount: Math.round(response.amount * 100),

                currency: response.currency,

                name: "Purusham Gold",

                description: "Order Payment",

                order_id: response.razorpay_order_id,

                prefill: {
                    name: $('#checkoutName').val(),
                    email: $('#checkoutEmail').val(),
                    contact: $('#checkoutMobile').val()
                },

                theme: {
                    color: "#d4af37"
                },

                handler: function (paymentResponse) {
                    verifyRazorpayPayment(paymentResponse);
                },

                modal: {
                    ondismiss: function () {
                        resetPlaceOrderButton();

                        showToast(
                            'Payment was cancelled.',
                            'error'
                        );
                    }
                }
            };

            const razorpay = new Razorpay(options);

            razorpay.on('payment.failed', function (response) {
                resetPlaceOrderButton();

                showToast(
                    response.error?.description ||
                    'Payment failed.',
                    'error'
                );
            });

            razorpay.open();
        },

        error: function (xhr) {
            resetPlaceOrderButton();

            console.log('CREATE RAZORPAY ERROR:', xhr.status);
            console.log('RESPONSE:', xhr.responseJSON);
            console.log('RAW:', xhr.responseText);

            showCheckoutError(
                xhr.responseJSON?.message ||
                'Unable to create Razorpay order.'
            );
        }

    });
}

function verifyRazorpayPayment(paymentResponse) {

    $.ajax({
        url: "{{ route('checkout.verify-payment') }}",
        type: "POST",

        data: {
            _token: "{{ csrf_token() }}",

            razorpay_order_id:
                paymentResponse.razorpay_order_id,

            razorpay_payment_id:
                paymentResponse.razorpay_payment_id,

            payment_method:
            $('input[name="payment_method"]:checked').val(),

            razorpay_signature:
                paymentResponse.razorpay_signature,

            name: $('#checkoutName').val(),
            email: $('#checkoutEmail').val(),
            mobile: $('#checkoutMobile').val(),

            address: $('#checkoutAddress').val(),
            landmark: '',

            city: $('#checkoutCity').val(),
            state: $('#checkoutState').val(),
            pincode: $('#checkoutPincode').val(),
            country: $('#checkoutCountry').val(),

            order_notes: $('#orderNotes').val(),

            coupon_code: appliedCoupon || ''
        },

        beforeSend: function () {
            $('#placeOrderBtn')
                .prop('disabled', true);

            $('#placeOrderText')
                .text('Verifying Payment...');

            $('#placeOrderLoader')
                .show();
        },

        success: function (response) {

            if (response.success && response.redirect_url) {
                window.location.href =
                    response.redirect_url;
                return;
            }

            showToast(
                'error',
                response.message ||
                'Payment verification failed.'
            );
        },

        error: function (xhr) {

            console.log(
                'Razorpay verification error:',
                xhr.responseJSON
            );

            showToast(
                'error',
                xhr.responseJSON?.message ||
                'Payment verification failed.'
            );

            $('#placeOrderBtn')
                .prop('disabled', false);

            $('#placeOrderText')
                .text('Place Order');

            $('#placeOrderLoader')
                .hide();
        }
    });
}
$(document).ready(function () {

    $('input[name="payment_method"]').on('change', function () {

        const method = $(this).val();

        if (method === 'cod') {
            $('#codPaymentInfo').slideDown(150);
        } else {
            $('#codPaymentInfo').slideUp(150);
        }

    });
    /* =========================================================
       MONEY FORMAT
    ========================================================= */

    function money(amount) {

        return '₹' + Number(amount || 0).toLocaleString('en-IN', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });

    }


    /* =========================================================
       TOAST
    ========================================================= */

    function showCheckoutError(message) {

        if (typeof toastr !== 'undefined') {

            toastr.error(message);

        } else {

            alert(message);

        }

    }


    function showCheckoutSuccess(message) {

        if (typeof toastr !== 'undefined') {

            toastr.success(message);

        }

    }


    /* =========================================================
       LOAD CHECKOUT
    ========================================================= */

    function loadCheckout() {

        $.ajax({

            url: "{{ route('checkout.summary') }}",

            type: "GET",

            data: {
                coupon_code: appliedCoupon
            },

            beforeSend: function () {

                $('#checkoutItems').html(
                    '<div class="text-center py-4">Loading your order...</div>'
                );

            },

            success: function (response) {

                if (!response.success) {

                    showCheckoutError(
                        response.message || 'Unable to load checkout.'
                    );

                    return;

                }

                renderCheckout(response);
                renderCodPayment(response);

            },

            error: function (xhr) {

                let message =
                    xhr.responseJSON?.message ||
                    'Unable to load checkout.';

                showCheckoutError(message);

                $('#checkoutItems').html(
                    '<div class="alert alert-warning mb-0">' +
                        message +
                    '</div>'
                );

            }

        });

    }


    /* =========================================================
       RENDER CHECKOUT
    ========================================================= */

    function renderCheckout(response) {

        let html = '';


        /* =====================================================
           ITEMS
        ===================================================== */

        if (!response.items || response.items.length === 0) {

            html =
                '<div class="text-center py-4">' +

                    '<p class="mb-3">' +
                        'Your cart is empty.' +
                    '</p>' +

                    '<a href="{{ route('products.index') }}" class="btn btn-gold">' +
                        'Continue Shopping' +
                    '</a>' +

                '</div>';

        } else {

            response.items.forEach(function (item) {

                html += `

                    <div class="checkout-item d-flex justify-content-between align-items-center py-3 border-bottom">

                        <div>

                            <h6 class="mb-1">
                                ${escapeHtml(item.product_name)}
                            </h6>

                            <small class="text-muted">

                                ${escapeHtml(item.weight ?? '')}

                                ${item.sku
                                    ? ' | SKU: ' + escapeHtml(item.sku)
                                    : ''
                                }

                                | Qty: ${item.quantity}

                            </small>

                        </div>


                        <div class="fw-semibold">

                            ${money(item.total_price)}

                        </div>

                    </div>

                `;

            });

        }


        $('#checkoutItems').html(html);


        /* =====================================================
           SUBTOTAL
        ===================================================== */

        $('#checkoutSubtotal').text(
            money(response.subtotal)
        );


        /* =====================================================
           DISCOUNT
        ===================================================== */

        const discountAmount = Number(
            response.discount || 0
        );


        if (discountAmount > 0) {

            $('#discountRow').show();

            $('#checkoutDiscount').text(
                '-' + money(discountAmount)
            );

        } else {

            $('#discountRow').hide();

            $('#checkoutDiscount').text(
                '-₹0.00'
            );

        }


        /* =====================================================
           SHIPPING
        ===================================================== */

        $('#checkoutShipping').text(
            money(response.shipping_amount)
        );


        /* =====================================================
           TOTAL
        ===================================================== */

        $('#checkoutTotal').text(
            money(response.total_amount)
        );


        /* =====================================================
           COUPON STATE
        ===================================================== */

        const currentCoupon =
            response.coupon_code ||
            appliedCoupon ||
            '';

        const currentDiscount =
            Number(response.discount || 0);


        $('#couponCode').val(
            currentCoupon
        );


        if (
            currentCoupon &&
            currentDiscount > 0
        ) {

            appliedCoupon = currentCoupon;


            $('#couponCode')
                .val(currentCoupon)
                .prop('disabled', true);


            $('#appliedCouponCode').text(
                currentCoupon
            );


            $('#appliedCouponSaving').text(
                money(currentDiscount)
            );


            $('#couponAppliedBox').show();


            $('#applyCouponBtn')
                .prop('disabled', true)
                .text('APPLIED');


            $('#discountRow').show();


        } else {

            $('#couponAppliedBox').hide();


            $('#discountRow').hide();


            $('#applyCouponBtn')
                .prop('disabled', false)
                .text('APPLY');


            $('#couponCode')
                .prop('disabled', false);

        }

    }


    function renderCodPayment(response) {
    const codOption = $('input[name="payment_method"][value="cod"]');

    const codInfo = $('#codPaymentInfo');
    const advance = $('#codAdvanceAmount');
    const remaining = $('#codRemainingAmount');
    const message = $('#codPaymentMessage');

    if (!response.cod_available) {
        codOption.prop('disabled', true);

        if (codOption.is(':checked')) {
            $('input[name="payment_method"][value="razorpay"]')
                .prop('checked', true);
        }

        codInfo.hide();

        return;
    }

    codOption.prop('disabled', false);

    advance.text(
        money(response.cod_advance_amount)
    );

    remaining.text(
        money(response.cod_amount)
    );

    message.text(
        'Pay ' +
        money(response.cod_advance_amount) +
        ' now. Remaining ' +
        money(response.cod_amount) +
        ' will be collected on delivery.'
    );

    if (codOption.is(':checked')) {
        codInfo.show();
    } else {
        codInfo.hide();
    }
}


    /* =========================================================
       ESCAPE HTML
    ========================================================= */

    function escapeHtml(value) {

        return $('<div>')
            .text(value ?? '')
            .html();

    }


    /* =========================================================
       APPLY COUPON
    ========================================================= */

    $('#applyCouponBtn').on('click', function (e) {

        e.preventDefault();


        let code = $.trim(
            $('#couponCode').val()
        );


        if (!code) {

            showCheckoutError(
                'Please enter a coupon code.'
            );

            return;

        }


        let $button = $(this);


        $button
            .prop('disabled', true)
            .text('APPLYING...');


        $.ajax({

            url: "{{ route('checkout.apply-coupon') }}",

            type: "POST",

            data: {

                _token: "{{ csrf_token() }}",

                code: code

            },


            success: function (response) {

                if (!response.success) {

                    showCheckoutError(
                        response.message ||
                        'Unable to apply coupon.'
                    );

                    $button
                        .prop('disabled', false)
                        .text('APPLY');

                    return;

                }


                /* =============================================
                   STORE COUPON
                ============================================= */

                appliedCoupon =
                    response.coupon_code;


                /* =============================================
                   COUPON INPUT
                ============================================= */

                $('#couponCode')
                    .val(response.coupon_code)
                    .prop('disabled', true);


                /* =============================================
                   APPLIED COUPON BOX
                ============================================= */

                $('#appliedCouponCode').text(
                    response.coupon_code
                );


                $('#appliedCouponSaving').text(
                    money(response.discount_amount)
                );


                $('#couponAppliedBox')
                    .stop(true, true)
                    .slideDown(200);


                /* =============================================
                   APPLY BUTTON
                ============================================= */

                $button
                    .prop('disabled', true)
                    .text('APPLIED');


                /* =============================================
                   DISCOUNT ROW
                ============================================= */

                $('#checkoutDiscount').text(
                    '-' + money(response.discount_amount)
                );


                $('#discountRow').show();


                /* =============================================
                   SHIPPING
                ============================================= */

                $('#checkoutShipping').text(
                    money(response.shipping_amount)
                );


                /* =============================================
                   TOTAL
                ============================================= */

                $('#checkoutTotal').text(
                    money(response.total_amount)
                );


                /* =============================================
                   SUCCESS TOAST
                ============================================= */

                showCheckoutSuccess(
                    response.message ||
                    'Coupon applied successfully.'
                );

            },


            error: function (xhr) {

                showCheckoutError(
                    xhr.responseJSON?.message ||
                    'Unable to apply coupon.'
                );

            },


            complete: function () {

                /*
                 * If coupon was successfully applied,
                 * button stays APPLIED.
                 *
                 * Otherwise it becomes APPLY again.
                 */

                if (!appliedCoupon) {

                    $button
                        .prop('disabled', false)
                        .text('APPLY');

                }

            }

        });

    });


    /* =========================================================
       REMOVE COUPON
    ========================================================= */

    $('#removeCouponBtn').on('click', function (e) {

        e.preventDefault();


        let $button = $(this);


        $button
            .prop('disabled', true)
            .text('REMOVING...');


        $.ajax({

            url: "{{ route('checkout.remove-coupon') }}",

            type: "POST",

            data: {

                _token: "{{ csrf_token() }}"

            },


            success: function (response) {

                if (!response.success) {

                    showCheckoutError(
                        response.message ||
                        'Unable to remove coupon.'
                    );

                    return;

                }


                /* =============================================
                   CLEAR COUPON
                ============================================= */

                appliedCoupon = null;


                $('#couponCode')
                    .val('')
                    .prop('disabled', false);


                /* =============================================
                   HIDE APPLIED BOX
                ============================================= */

                $('#couponAppliedBox')
                    .stop(true, true)
                    .slideUp(200);


                /* =============================================
                   APPLY BUTTON
                ============================================= */

                $('#applyCouponBtn')
                    .prop('disabled', false)
                    .text('APPLY');


                /* =============================================
                   DISCOUNT
                ============================================= */

                $('#checkoutDiscount').text(
                    '-₹0.00'
                );


                $('#discountRow').hide();


                /* =============================================
                   SUBTOTAL
                ============================================= */

                $('#checkoutSubtotal').text(
                    money(response.subtotal)
                );


                /* =============================================
                   SHIPPING
                ============================================= */

                $('#checkoutShipping').text(
                    money(response.shipping_amount)
                );


                /* =============================================
                   TOTAL
                ============================================= */

                $('#checkoutTotal').text(
                    money(response.total_amount)
                );


                showCheckoutSuccess(
                    response.message ||
                    'Coupon removed successfully.'
                );

            },


            error: function (xhr) {

                showCheckoutError(
                    xhr.responseJSON?.message ||
                    'Unable to remove coupon.'
                );

            },


            complete: function () {

                $button
                    .prop('disabled', false)
                    .text('REMOVE');

            }

        });

    });


    /* =========================================================
       PLACE ORDER
    ========================================================= */

    $('#checkoutForm').on('submit', function (e) {

        e.preventDefault();


        let paymentMethod =
            $('input[name="payment_method"]:checked').val();


        /* =====================================================
           RAZORPAY
        ===================================================== */

        if (
            paymentMethod === 'razorpay' ||
            paymentMethod === 'cod'
        ) {
            $('#placeOrderBtn').prop('disabled', true);
            $('#placeOrderText').text('Processing...');
            $('#placeOrderLoader').show();

            openRazorpayCheckout();
            return;
        }


        let $form = $(this);

        let $button = $('#placeOrderBtn');


        $button.prop(
            'disabled',
            true
        );


        $('#placeOrderText').text(
            'Processing...'
        );


        $('#placeOrderLoader').show();


        let formData =
            $form.serializeArray();


        /* =====================================================
           COUPON
        ===================================================== */

        formData.push({

            name: 'coupon_code',

            value: appliedCoupon || ''

        });


        $.ajax({

            url: "{{ route('checkout.place-order') }}",

            type: "POST",

            data: formData,


            success: function (response) {

                if (!response.success) {

                    showCheckoutError(
                        response.message ||
                        'Unable to place order.'
                    );

                    return;

                }


                showCheckoutSuccess(
                    response.message ||
                    'Order placed successfully.'
                );


                if (response.redirect_url) {

                    window.location.href =
                        response.redirect_url;

                }

            },


            error: function (xhr) {

                /*
                 * Laravel validation errors
                 */

                if (
                    xhr.status === 422 &&
                    xhr.responseJSON?.errors
                ) {

                    let errors =
                        xhr.responseJSON.errors;

                    Object.keys(errors).forEach(function (field) {

                        if (
                            Array.isArray(errors[field]) &&
                            errors[field].length
                        ) {

                            showCheckoutError(
                                errors[field][0]
                            );

                        }

                    });

                } else {

                    showCheckoutError(
                        xhr.responseJSON?.message ||
                        'Unable to place order.'
                    );

                }

            },


            complete: function () {

                $button.prop(
                    'disabled',
                    false
                );


                $('#placeOrderText').text(
                    'Place Order'
                );


                $('#placeOrderLoader').hide();

            }

        });

    });


    /* =========================================================
       INITIAL CHECKOUT LOAD
    ========================================================= */

    loadCheckout();

});

</script>

@endpush
