<?php $__env->startSection(
    'title',
    isset($coupon)
        ? 'Edit Coupon | Admin Panel'
        : 'Add Coupon | Admin Panel'
); ?>

<?php $__env->startSection('content'); ?>

<div class="container-fluid">

    
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">

        <div>

            <h2 class="mb-1">

                <?php echo e(isset($coupon)
                    ? 'Edit Coupon'
                    : 'Add Coupon'); ?>


            </h2>

            <p class="text-muted mb-0">

                <?php echo e(isset($coupon)
                    ? 'Update coupon settings.'
                    : 'Create a new discount coupon.'); ?>


            </p>

        </div>


        <a
            href="<?php echo e(route('admin.coupons.index')); ?>"
            class="btn btn-outline-light"
        >
            ← Back to Coupons
        </a>

    </div>


    <form
        id="couponForm"
        novalidate
    >

        <?php echo csrf_field(); ?>


        <?php if(isset($coupon)): ?>

            <input
                type="hidden"
                name="coupon_id"
                value="<?php echo e($coupon->id); ?>"
            >

        <?php endif; ?>


        
        <div class="admin-card mb-4">

            <div class="admin-section-title">
                <h5>Coupon Information</h5>
            </div>


            <div class="row g-4">

                
                <div class="col-12 col-md-6">

                    <label class="form-label">
                        Coupon Code
                        <span class="text-danger">*</span>
                    </label>

                    <input
                        type="text"
                        name="code"
                        id="couponCode"
                        class="form-control"
                        value="<?php echo e(old('code', $coupon->code ?? '')); ?>"
                        placeholder="Example: GOLD10"
                        maxlength="100"
                        autocomplete="off"
                    >

                    <small class="text-muted">
                        Letters, numbers, hyphen and underscore only.
                    </small>

                </div>


                
                <div class="col-12 col-md-3">

                    <label class="form-label">
                        Discount Type
                        <span class="text-danger">*</span>
                    </label>

                    <select
                        name="discount_type"
                        id="discountType"
                        class="form-select"
                    >

                        <option
                            value="percentage"
                            <?php if(
                                old(
                                    'discount_type',
                                    $coupon->discount_type ?? 'percentage'
                                ) === 'percentage'
                            ): echo 'selected'; endif; ?>
                        >
                            Percentage
                        </option>

                        <option
                            value="fixed"
                            <?php if(
                                old(
                                    'discount_type',
                                    $coupon->discount_type ?? ''
                                ) === 'fixed'
                            ): echo 'selected'; endif; ?>
                        >
                            Fixed Amount
                        </option>

                    </select>

                </div>


                
                <div class="col-12 col-md-3">

                    <label class="form-label">
                        Discount Value
                        <span class="text-danger">*</span>
                    </label>

                    <div class="input-group">

                        <input
                            type="number"
                            name="discount_value"
                            id="discountValue"
                            class="form-control"
                            value="<?php echo e(old('discount_value', $coupon->discount_value ?? '')); ?>"
                            min="0.01"
                            step="0.01"
                            placeholder="10"
                        >

                        <span
                            class="input-group-text"
                            id="discountSuffix"
                        >
                            %
                        </span>

                    </div>

                </div>


                
                <div class="col-12 col-md-4">

                    <label class="form-label">
                        Minimum Order Amount
                    </label>

                    <div class="input-group">

                        <span class="input-group-text">
                            ₹
                        </span>

                        <input
                            type="number"
                            name="minimum_order_amount"
                            class="form-control"
                            value="<?php echo e(old('minimum_order_amount', $coupon->minimum_order_amount ?? 0)); ?>"
                            min="0"
                            step="0.01"
                            placeholder="0"
                        >

                    </div>

                </div>


                
                <div
                    class="col-12 col-md-4"
                    id="maximumDiscountWrapper"
                >

                    <label class="form-label">
                        Maximum Discount
                    </label>

                    <div class="input-group">

                        <span class="input-group-text">
                            ₹
                        </span>

                        <input
                            type="number"
                            name="maximum_discount"
                            class="form-control"
                            value="<?php echo e(old('maximum_discount', $coupon->maximum_discount ?? '')); ?>"
                            min="0"
                            step="0.01"
                            placeholder="Optional"
                        >

                    </div>

                    <small class="text-muted">
                        Useful for percentage coupons.
                    </small>

                </div>


                
                <div class="col-12 col-md-4">

                    <label class="form-label">
                        Usage Limit
                    </label>

                    <input
                        type="number"
                        name="usage_limit"
                        class="form-control"
                        value="<?php echo e(old('usage_limit', $coupon->usage_limit ?? '')); ?>"
                        min="1"
                        step="1"
                        placeholder="Unlimited"
                    >

                    <small class="text-muted">
                        Leave empty for unlimited usage.
                    </small>

                </div>


                
                <div class="col-12 col-md-4">

                    <label class="form-label">
                        Per User Limit
                        <span class="text-danger">*</span>
                    </label>

                    <input
                        type="number"
                        name="per_user_limit"
                        class="form-control"
                        value="<?php echo e(old('per_user_limit', $coupon->per_user_limit ?? 1)); ?>"
                        min="1"
                        step="1"
                    >

                </div>


                
                <div class="col-12 col-md-4">

                    <label class="form-label d-block">
                        First Order Only
                    </label>

                    <div class="form-check form-switch mt-2">

                        <input
                            type="checkbox"
                            class="form-check-input"
                            name="first_order_only"
                            value="1"
                            id="firstOrderOnly"

                            <?php if(
                                old(
                                    'first_order_only',
                                    $coupon->first_order_only ?? false
                                )
                            ): echo 'checked'; endif; ?>
                        >

                        <label
                            class="form-check-label"
                            for="firstOrderOnly"
                        >
                            Allow only for first order
                        </label>

                    </div>

                </div>

            </div>

        </div>


        
        <div class="admin-card mb-4">

            <div class="admin-section-title">
                <h5>Coupon Validity</h5>
            </div>


            <div class="row g-4">

                <div class="col-12 col-md-4">

                    <label class="form-label">
                        Start Date
                    </label>

                    <input
                        type="datetime-local"
                        name="start_date"
                        class="form-control"

                        value="<?php echo e(old(
                                'start_date',
                                isset($coupon) && $coupon->start_date
                                    ? $coupon->start_date->format('Y-m-d\TH:i')
                                    : ''
                            )); ?>"
                    >

                </div>


                <div class="col-12 col-md-4">

                    <label class="form-label">
                        Expiry Date
                    </label>

                    <input
                        type="datetime-local"
                        name="expiry_date"
                        class="form-control"

                        value="<?php echo e(old(
                                'expiry_date',
                                isset($coupon) && $coupon->expiry_date
                                    ? $coupon->expiry_date->format('Y-m-d\TH:i')
                                    : ''
                            )); ?>"
                    >

                </div>


                <div class="col-12 col-md-4">

                    <label class="form-label d-block">
                        Coupon Status
                    </label>

                    <div class="form-check form-switch mt-2">

                        <input
                            type="checkbox"
                            class="form-check-input"
                            name="is_active"
                            value="1"
                            id="couponActive"

                            <?php if(
                                old(
                                    'is_active',
                                    $coupon->is_active ?? true
                                )
                            ): echo 'checked'; endif; ?>
                        >

                        <label
                            class="form-check-label"
                            for="couponActive"
                        >
                            Coupon Active
                        </label>

                    </div>

                </div>

            </div>

        </div>


        
        <?php if(isset($coupon)): ?>

            <div class="admin-card mb-4">

                <div class="admin-section-title">
                    <h5>Usage Information</h5>
                </div>

                <div class="row g-4">

                    <div class="col-12 col-md-4">

                        <div class="text-muted small">
                            Used Count
                        </div>

                        <div class="fs-4 fw-semibold">
                            <?php echo e($coupon->used_count); ?>

                        </div>

                    </div>

                    <div class="col-12 col-md-4">

                        <div class="text-muted small">
                            Usage Limit
                        </div>

                        <div class="fs-4 fw-semibold">

                            <?php echo e($coupon->usage_limit ?? 'Unlimited'); ?>


                        </div>

                    </div>

                    <div class="col-12 col-md-4">

                        <div class="text-muted small">
                            Per User Limit
                        </div>

                        <div class="fs-4 fw-semibold">

                            <?php echo e($coupon->per_user_limit); ?>


                        </div>

                    </div>

                </div>

            </div>

        <?php endif; ?>


        
        <div class="d-flex justify-content-end gap-2">

            <a
                href="<?php echo e(route('admin.coupons.index')); ?>"
                class="btn btn-outline-light"
            >
                Cancel
            </a>

            <button
                type="submit"
                id="saveCouponBtn"
                class="btn btn-gold"
            >

                <?php echo e(isset($coupon)
                    ? 'Update Coupon'
                    : 'Create Coupon'); ?>


            </button>

        </div>

    </form>

</div>

<?php $__env->stopSection(); ?>


<?php $__env->startPush('scripts'); ?>

<script>

$(function () {

    /*
    |--------------------------------------------------------------------------
    | Discount Type UI
    |--------------------------------------------------------------------------
    */

    function updateDiscountUI() {

        const type =
            $('#discountType').val();

        if (type === 'percentage') {

            $('#discountSuffix')
                .text('%');

            $('#discountValue')
                .attr('max', '100');

            $('#maximumDiscountWrapper')
                .removeClass('d-none');

        } else {

            $('#discountSuffix')
                .text('₹');

            $('#discountValue')
                .removeAttr('max');

            $('#maximumDiscountWrapper')
                .addClass('d-none');

        }
    }


    updateDiscountUI();


    $('#discountType').on(
        'change',
        function () {

            updateDiscountUI();

        }
    );


    /*
    |--------------------------------------------------------------------------
    | Coupon Code Uppercase
    |--------------------------------------------------------------------------
    */

    $('#couponCode').on(
        'input',
        function () {

            this.value =
                this.value
                    .toUpperCase()
                    .replace(
                        /[^A-Z0-9_-]/g,
                        ''
                    );
        }
    );


    /*
    |--------------------------------------------------------------------------
    | Submit
    |--------------------------------------------------------------------------
    */

    $('#couponForm').on(
        'submit',
        function (e) {

            e.preventDefault();

            const form =
                $(this);

            const button =
                $('#saveCouponBtn');

            const couponId =
                form.find(
                    'input[name="coupon_id"]'
                ).val();

            let url =
                "<?php echo e(route('admin.coupons.store')); ?>";

            let method =
                'POST';

            <?php if(isset($coupon)): ?>

                url =
                    "<?php echo e(route('admin.coupons.update', $coupon)); ?>";

            <?php endif; ?>


            const discountType =
                $('#discountType').val();

            const discountValue =
                parseFloat(
                    $('#discountValue').val()
                ) || 0;


            if (
                discountType === 'percentage' &&
                discountValue > 100
            ) {

                showToast(
                    'error',
                    'Percentage discount cannot be greater than 100%.'
                );

                return;
            }


            $.ajax({

                url: url,

                type: method,

                data: form.serialize(),

                beforeSend: function () {

                    button
                        .prop('disabled', true)
                        .html(`
                            <span
                                class="spinner-border spinner-border-sm me-1"
                            ></span>
                            Saving...
                        `);
                },

                success: function (response) {

                    if (!response.success) {

                        showToast(
                            'error',
                            response.message ||
                            'Unable to save coupon.'
                        );

                        return;
                    }

                    showToast(
                        'success',
                        response.message
                    );

                    if (response.redirect) {

                        setTimeout(
                            function () {

                                window.location.href =
                                    response.redirect;

                            },
                            500
                        );
                    }
                },

                error: function (xhr) {

                    let message =
                        'Unable to save coupon.';

                    if (
                        xhr.responseJSON?.errors
                    ) {

                        message =
                            Object
                                .values(
                                    xhr.responseJSON.errors
                                )
                                .flat()
                                .join('<br>');

                    } else if (
                        xhr.responseJSON?.message
                    ) {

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
                        .text(
                            couponId
                                ? 'Update Coupon'
                                : 'Create Coupon'
                        );
                }

            });

        }
    );

});

</script>

<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.admin.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\php-8.2.12\xampp\htdocs\purusham_gold_dev\resources\views/admin/coupons/form.blade.php ENDPATH**/ ?>