<?php $__env->startSection('title', 'Checkout | Purusham Gold'); ?>

<?php $__env->startSection('content'); ?>

<div class="checkout-page py-5">

    <div class="container">

        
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
            <?php echo csrf_field(); ?>

            <div class="row g-4">
                <div class="col-lg-7">
                    
                    <div class="checkout-card mb-4">
                        <div class="checkout-card-header"><h2>Customer Details</h2></div>
                        <div class="checkout-card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Full Name <span class="text-danger">*</span></label>
                                    <input type="text" name="name" id="checkoutName" class="form-control" value="<?php echo e($user?->name === 'Guest Checkout' ? '' : ($user?->name ?? '')); ?>" maxlength="150" required>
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
                                        value="<?php echo e($user?->email && !str_ends_with($user->email, '@checkout.local') ? $user->email : ''); ?>"
                                        maxlength="255"
                                        required
                                    >

                                </div>


                                <div class="col-md-6">

                                    <label class="form-label">
                                        Mobile
                                        <span class="text-danger">*</span>
                                    </label>

                                    <div class="input-group">
                                        <select
                                            name="country_code"
                                            id="checkoutCountryCode"
                                            class="form-select"
                                            style="max-width: 120px;"
                                            required
                                        >
                                            <?php $__currentLoopData = $countries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $country): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="+<?php echo e($country->phonecode); ?>" data-country-name="<?php echo e($country->name); ?>" <?php echo e($country->name === 'INDIA' ? 'selected' : ''); ?>>
                                                    <?php echo e($country->iso); ?> +<?php echo e($country->phonecode); ?>

                                                </option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>

                                        <input
                                            type="tel"
                                            name="mobile"
                                            id="checkoutMobile"
                                            class="form-control"
                                            value="<?php echo e(preg_replace('/\D+/', '', $user?->mobile ?? '')); ?>"
                                            inputmode="numeric"
                                            maxlength="15"
                                            pattern="[0-9]*"
                                            required
                                        >
                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>
                    <?php if($addresses->isNotEmpty()): ?>
                        <div class="checkout-card mb-4">
                            <div class="checkout-card-header">
                                <h2>Use saved address</h2>
                            </div>
                            <div class="checkout-card-body">
                                <div class="saved-address-list">
                                    <?php $__currentLoopData = $addresses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $address): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <button type="button" class="saved-address-item <?php echo e($address->is_default ? 'selected' : ''); ?>"
                                            data-name="<?php echo e($address->name); ?>"
                                            data-mobile="<?php echo e($address->mobile); ?>"
                                            data-address="<?php echo e($address->address); ?>"
                                            data-city="<?php echo e($address->city); ?>"
                                            data-state="<?php echo e($address->state); ?>"
                                            data-pincode="<?php echo e($address->pincode); ?>"
                                            data-country="<?php echo e($address->country ?? 'India'); ?>">
                                            <div class="saved-address-top">
                                                <strong><?php echo e($address->name); ?></strong>
                                                <?php if($address->is_default): ?>
                                                    <span class="saved-address-badge">Default</span>
                                                <?php endif; ?>
                                            </div>
                                            <div><?php echo e($address->mobile); ?></div>
                                            <div><?php echo e($address->address); ?></div>
                                            <div><?php echo e($address->city); ?>, <?php echo e($address->state); ?> - <?php echo e($address->pincode); ?></div>
                                            <div><?php echo e($address->country ?? 'India'); ?></div>
                                        </button>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="checkout-card mb-4">
                            <div class="checkout-card-header"><h2>Use saved address</h2></div>
                            <div class="checkout-card-body">
                                <p class="mb-3 text-secondary">No saved address found yet.</p>
                                <a href="<?php echo e(route('account.addresses')); ?>" class="btn btn-gold btn-sm">Add Address</a>
                            </div>
                        </div>
                    <?php endif; ?>


                    
                    
                    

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
                                        Country
                                        <span class="text-danger">*</span>
                                    </label>
                                    <select name="country" id="checkoutCountry" class="form-select" required>
                                        <?php $__currentLoopData = $countries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $country): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($country->name); ?>" data-phonecode="+<?php echo e($country->phonecode); ?>" <?php echo e($country->name === 'INDIA' ? 'selected' : ''); ?>>
                                                <?php echo e($country->name); ?>

                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                    <div class="invalid-feedback d-block" data-error-for="country"></div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">
                                        State
                                        <span class="text-danger">*</span>
                                    </label>
                                    <select name="state" id="checkoutState" class="form-select" required>
                                        <option value="">Select state</option>
                                        <?php $__currentLoopData = $states; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $state): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($state->state_name); ?>" data-state-id="<?php echo e($state->id); ?>"><?php echo e($state->state_name); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                    <div class="invalid-feedback d-block" data-error-for="state"></div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">
                                        City
                                        <span class="text-danger">*</span>
                                    </label>
                                    <select name="city" id="checkoutCity" class="form-select" required disabled>
                                        <option value="">Select state first</option>
                                    </select>
                                    <div class="invalid-feedback d-block" data-error-for="city"></div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">
                                        Pincode
                                        <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <input
                                            type="text"
                                            name="pincode"
                                            id="checkoutPincode"
                                            class="form-control"
                                            inputmode="numeric"
                                            maxlength="6"
                                            pattern="[1-9][0-9]{5}"
                                            placeholder="Enter 6-digit pincode"
                                            required
                                        >
                                        <button type="button" id="checkDeliveryBtn" class="btn btn-outline-light">
                                            Check Delivery
                                        </button>
                                    </div>
                                    <div class="invalid-feedback d-block" data-error-for="pincode"></div>
                                    <div id="deliveryCheckMessage" class="small mt-2" aria-live="polite"></div>
                                </div>

                            </div>

                        </div>

                    </div>


                    
                    
                    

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

                </div>


                
                
                

                <div class="col-lg-5">
                    
                    
                    

                    <div class="checkout-card mb-4">

                        <div class="checkout-card-header">
                            <h2>Payment Method</h2>
                        </div>

                        <div class="checkout-card-body">

                            
                            <label class="payment-option">

                                <input
                                    type="radio"
                                    name="payment_method"
                                    value="razorpay"
                                    checked
                                >

                                <span class="payment-content">

                                    <span class="payment-title">
                                        Pay Securely with Razorpay (5% OFF)
                                    </span>

                                    <small>
                                        UPI, Cards, Net Banking and supported payment methods
                                    </small>

                                </span>

                            </label>


                            
                            <label class="payment-option">

                                <input
                                    type="radio"
                                    name="payment_method"
                                    value="cod"
                                >

                                <span class="payment-content">

                                    <span class="payment-title">
                                        Cash on Delivery
                                    </span>

                                    <small>
                                        COD availability will depend on the selected product.
                                    </small>

                                </span>

                                <div
                                    id="codPaymentInfo"
                                    class="cod-payment-info"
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
                            </label>

                        </div>

                    </div>
                    <div class="checkout-summary sticky-lg-top">


                        
                        
                        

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


                                
                                <div
                                    id="couponMessage"
                                    class="small mt-2"
                                ></div>

                            </div>

                        </div>


                        
                        
                        

                        <div class="checkout-summary-section mt-4">

                            <h2>Your Order</h2>

                            <div id="checkoutItems">

                                <div class="checkout-empty-state">
                                    <p class="mb-0">
                                        Loading your order...
                                    </p>
                                </div>

                            </div>

                        </div>


                        
                        
                        

                        <div class="checkout-summary-section">

                            
                            <div class="summary-row">

                                <span>
                                    Subtotal
                                </span>

                                <strong id="checkoutSubtotal">
                                    ₹0.00
                                </strong>

                            </div>


                            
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

                            <div
                                class="summary-row discount-row"
                                id="onlinePaymentDiscountRow"
                                style="display:none;"
                            >

                                <span>
                                    Online Payment Discount (5%)
                                </span>

                                <strong id="onlinePaymentDiscount">
                                    -₹0.00
                                </strong>

                            </div>


                            
                            <div class="summary-row">

                                <span>
                                    Shipping
                                </span>

                                <strong id="checkoutShipping">
                                    ₹0.00
                                </strong>

                            </div>


                            <div class="summary-divider"></div>


                            
                            <div class="summary-row total-row">

                                <span>
                                    Final Total
                                </span>

                                <strong id="checkoutTotal">
                                    ₹0.00
                                </strong>

                            </div>

                        </div>


                        
                        
                        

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

<?php $__env->stopSection(); ?>


<?php $__env->startPush('styles'); ?>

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


.saved-address-list {
    display: grid;
    gap: 12px;
}

.saved-address-item {
    width: 100%;
    background: var(--pg-black-3);
    border: 1px solid rgba(212, 164, 60, .25);
    border-radius: 10px;
    color: var(--pg-white);
    text-align: left;
    padding: 16px;
    cursor: pointer;
    appearance: none;
    -webkit-appearance: none;
    transition: border-color .2s ease, transform .2s ease, box-shadow .2s ease;
}

.saved-address-item:hover,
.saved-address-item:focus-visible,
.saved-address-item.selected {
    border-color: rgba(212, 164, 60, .8);
    box-shadow: 0 0 0 1px rgba(212, 164, 60, .34);
    transform: translateY(-1px);
    outline: none;
}

.saved-address-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 8px;
}

.saved-address-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 4px 8px;
    border-radius: 999px;
    background: rgba(212, 164, 60, .15);
    border: 1px solid rgba(212, 164, 60, .35);
    color: var(--pg-light-gold);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: .04em;
    text-transform: uppercase;
}


/* =========================================================
   PAYMENT OPTIONS
========================================================= */

.payment-option {
    display: flex;
    flex-wrap: wrap;
    align-items: flex-start;
    gap: 14px;
    width: 100%;
    padding: 16px 18px;
    border: 1px solid rgba(212, 164, 60, .28);
    border-radius: 12px;
    background: rgba(17, 17, 17, 0.9);
    cursor: pointer;
    transition: border-color .2s ease, box-shadow .2s ease, transform .2s ease;
    margin-bottom: 12px;
}

.payment-option:last-child {
    margin-bottom: 0;
}

.payment-option:hover,
.payment-option:focus-within {
    border-color: rgba(212, 164, 60, .8);
    box-shadow: 0 0 0 1px rgba(212, 164, 60, 0.2);
    transform: translateY(-1px);
}

.payment-option input[type="radio"] {
    width: 18px;
    height: 18px;
    margin-top: 4px;
    accent-color: var(--pg-gold);
    flex-shrink: 0;
}

.payment-content {
    display: flex;
    flex: 1 1 0;
    flex-direction: column;
    gap: 6px;
    min-width: 0;
}

.payment-title {
    color: var(--pg-white);
    font-size: 15px;
    font-weight: 700;
    line-height: 1.35;
}

.payment-content small {
    color: var(--pg-muted);
    line-height: 1.6;
}

.cod-payment-info {
    width: 100%;
    margin-left: 32px;
    margin-top: 12px;
    padding: 14px 16px;
    border: 1px solid rgba(212, 164, 60, .25);
    border-radius: 10px;
    background: rgba(212, 164, 60, 0.08);
}

.cod-payment-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    color: var(--pg-white);
    font-size: 14px;
    line-height: 1.8;
}

.cod-payment-row strong {
    color: var(--pg-light-gold);
    font-weight: 800;
}

.cod-payment-message {
    margin-top: 10px;
    color: var(--pg-muted);
    font-size: 13px;
    line-height: 1.6;
}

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

    .payment-option {
        padding: 14px 12px;
    }

    .cod-payment-info {
        margin-left: 0;
    }
}

</style>

<?php $__env->stopPush(); ?>


<?php $__env->startPush('scripts'); ?>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
let appliedCoupon = null;
let deliveryCheckPincode = null;
let deliveryCheckPassed = false;
let deliveryCheckRequest = null;

function fillCheckoutAddress(addressData) {
    if (!addressData) {
        return;
    }

    $('#checkoutAddress').val(addressData.address || '');
    $('#checkoutCountry').val(addressData.country || 'India');
    $('#checkoutCountryCode').val($('#checkoutCountry option:selected').data('phonecode') || '+91');
    $('#checkoutState').val(addressData.state || '').trigger('change');
    $('#checkoutCity').val(addressData.city || '');
    $('#checkoutPincode').val(addressData.pincode || '');
    $('#checkoutName').val(addressData.name || $('#checkoutName').val());
    $('#checkoutMobile').val(addressData.mobile || $('#checkoutMobile').val());
}

const checkoutCities = <?php echo json_encode($cities, 15, 512) ?>;

function populateCheckoutCities(selectedCity = '') {
    const stateId = $('#checkoutState option:selected').data('state-id');
    const city = $('#checkoutCity');
    city.empty();

    if (!stateId) {
        city.append('<option value="">Select state first</option>').prop('disabled', true);
        return;
    }

    city.append('<option value="">Select city</option>');
    checkoutCities
        .filter(item => String(item.state_id) === String(stateId))
        .forEach(item => city.append(new Option(item.city_name, item.city_name)));
    city.val(selectedCity).prop('disabled', false);
}

function showCheckoutValidationErrors(errors) {
    $('[data-error-for]').empty();
    $('#checkoutForm .is-invalid').removeClass('is-invalid');

    Object.entries(errors || {}).forEach(([field, messages]) => {
        const input = $(`#checkoutForm [name="${field}"]`);
        input.addClass('is-invalid');
        let error = $(`[data-error-for="${field}"]`);
        if (!error.length) {
            error = $('<div class="invalid-feedback d-block" data-error-for="' + field + '"></div>');
            input.last().after(error);
        }
        error.text(messages[0]);
    });
}

function validateCheckoutForm() {
    showCheckoutValidationErrors({});
    if (!document.getElementById('checkoutForm').checkValidity()) {
        document.getElementById('checkoutForm').reportValidity();
        return false;
    }
    return true;
}

function checkDeliveryAvailability() {
    const pincode = $('#checkoutPincode').val();
    const message = $('#deliveryCheckMessage');

    deliveryCheckPincode = null;
    deliveryCheckPassed = false;
    message.removeClass('text-success text-danger text-warning').empty();

    if (!/^[1-9][0-9]{5}$/.test(pincode)) {
        return $.Deferred().resolve(false).promise();
    }

    message.addClass('text-warning').text('Checking delivery availability...');

    if (deliveryCheckRequest) {
        deliveryCheckRequest.abort();
    }

    deliveryCheckRequest = $.ajax({
        url: "<?php echo e(route('checkout.check-delivery')); ?>",
        type: 'POST',
        data: {
            _token: "<?php echo e(csrf_token()); ?>",
            pincode: pincode,
            cod: $('input[name="payment_method"]:checked').val() === 'cod' ? 1 : 0
        }
    }).done(function (response) {
        deliveryCheckPincode = pincode;
        deliveryCheckPassed = response.success === true && response.serviceable === true;
        message.removeClass('text-warning text-danger text-success')
            .addClass(deliveryCheckPassed ? 'text-success' : 'text-danger')
            .text(deliveryCheckPassed
                ? 'Delivery available for this pincode.'
                : 'Delivery is not available for this pincode.');
    }).fail(function (xhr) {
        if (xhr.statusText === 'abort') return;
        message.removeClass('text-warning text-success').addClass('text-danger')
            .text(xhr.responseJSON?.message || 'Delivery check is unavailable.');
    });

    return deliveryCheckRequest;
}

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
        url: "<?php echo e(route('checkout.create-razorpay-order')); ?>",
        type: "POST",
        data: {
            _token: "<?php echo e(csrf_token()); ?>",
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
        url: "<?php echo e(route('checkout.verify-payment')); ?>",
        type: "POST",

        data: {
            _token: "<?php echo e(csrf_token()); ?>",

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
            country_code: $('#checkoutCountryCode').val(),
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

            showCheckoutValidationErrors(xhr.responseJSON?.errors || {});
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

    const defaultAddress = <?php echo $defaultAddress
        ? json_encode([
            'name' => $defaultAddress->name,
            'mobile' => preg_replace('/\D+/', '', $defaultAddress->mobile ?? ''),
            'address' => $defaultAddress->address,
            'city' => $defaultAddress->city,
            'state' => $defaultAddress->state,
            'pincode' => $defaultAddress->pincode,
            'country' => $defaultAddress->country ?? 'India',
        ])
        : 'null'; ?>;

    $('#checkoutMobile').on('input', function () {
        this.value = this.value.replace(/\D/g, '').slice(0, 15);
    });

    $('#checkoutMobile, #checkoutPincode').on('beforeinput', function (event) {
        if (event.originalEvent?.data && /\D/.test(event.originalEvent.data)) {
            event.preventDefault();
        }
    });

    $('#checkoutCountry').on('change', function () {
        $('#checkoutCountryCode').val($(this).find(':selected').data('phonecode') || '+91');
        $('#checkoutState').val('').trigger('change');
    });

    $('#checkoutState').on('change', function () {
        populateCheckoutCities();
    });

    $('#checkoutPincode').on('input', function () {
        this.value = this.value.replace(/\D/g, '').slice(0, 6);
        deliveryCheckPincode = null;
        deliveryCheckPassed = false;
        $('#deliveryCheckMessage').removeClass('text-success text-danger text-warning').empty();
    });

    $('#checkDeliveryBtn').on('click', function () {
        const pincode = $('#checkoutPincode').val();

        if (!/^[1-9][0-9]{5}$/.test(pincode)) {
            $('#checkoutPincode').addClass('is-invalid');
            $('[data-error-for="pincode"]').text('Enter a valid 6-digit pincode first.');
            return;
        }

        $('#checkoutPincode').removeClass('is-invalid');
        $('[data-error-for="pincode"]').empty();
        const button = $(this);
        button.prop('disabled', true).text('Checking...');

        const request = checkDeliveryAvailability();
        request.always(function () {
            button.prop('disabled', false).text('Check Delivery');
        });
    });

    if (defaultAddress) {
        fillCheckoutAddress(defaultAddress);
        window.setTimeout(checkDeliveryAvailability, 250);
    }

    $('.saved-address-item').on('click', function () {
        const addressData = {
            name: $(this).data('name'),
            mobile: $(this).data('mobile'),
            address: $(this).data('address'),
            city: $(this).data('city'),
            state: $(this).data('state'),
            pincode: $(this).data('pincode'),
            country: $(this).data('country') || 'India'
        };

        $('.saved-address-item').removeClass('selected');
        $(this).addClass('selected');
        fillCheckoutAddress(addressData);
    });

    $('input[name="payment_method"]').on('change', function () {

        const method = $(this).val();

        if (method === 'cod') {
            $('#codPaymentInfo').slideDown(150);
        } else {
            $('#codPaymentInfo').slideUp(150);
        }

        loadCheckout();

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

        if (window.checkoutSummaryRequest) {
            window.checkoutSummaryRequest.abort();
        }

        window.checkoutSummaryRequest = $.ajax({

            url: "<?php echo e(route('checkout.summary')); ?>",

            type: "GET",

            data: {
                coupon_code: appliedCoupon,
                payment_method: $('input[name="payment_method"]:checked').val() || 'razorpay'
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

                    '<a href="<?php echo e(route('products.index')); ?>" class="btn btn-gold">' +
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

                                <br>

                                Price: ${money(item.unit_price)} × ${item.quantity}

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

        const couponDiscount = Number(response.coupon_discount || 0);
        const onlinePaymentDiscount = Number(response.online_payment_discount || 0);


        if (couponDiscount > 0) {

            $('#discountRow').show();

            $('#checkoutDiscount').text(
                '-' + money(couponDiscount)
            );

        } else {

            $('#discountRow').hide();

            $('#checkoutDiscount').text(
                '-₹0.00'
            );

        }

        if (onlinePaymentDiscount > 0) {
            $('#onlinePaymentDiscountRow').show();
            $('#onlinePaymentDiscount').text('-' + money(onlinePaymentDiscount));
        } else {
            $('#onlinePaymentDiscountRow').hide();
            $('#onlinePaymentDiscount').text('-₹0.00');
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

        const currentDiscount = couponDiscount;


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

            url: "<?php echo e(route('checkout.apply-coupon')); ?>",

            type: "POST",

            data: {

                _token: "<?php echo e(csrf_token()); ?>",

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

                loadCheckout();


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

            url: "<?php echo e(route('checkout.remove-coupon')); ?>",

            type: "POST",

            data: {

                _token: "<?php echo e(csrf_token()); ?>"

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

                loadCheckout();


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

        if (!validateCheckoutForm()) {
            return;
        }

        const currentPincode = $('#checkoutPincode').val();
        if (deliveryCheckPincode !== currentPincode || !deliveryCheckPassed) {
            checkDeliveryAvailability();
            $('#deliveryCheckMessage').removeClass('text-warning text-success').addClass('text-danger')
                .text('Please wait for a successful delivery check before continuing.');
            return;
        }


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

            url: "<?php echo e(route('checkout.place-order')); ?>",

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

                    showCheckoutValidationErrors(errors);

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

<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.frontend.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\php-8.2.12\xampp\htdocs\purusham_gold_dev\resources\views\frontend\checkout\index.blade.php ENDPATH**/ ?>