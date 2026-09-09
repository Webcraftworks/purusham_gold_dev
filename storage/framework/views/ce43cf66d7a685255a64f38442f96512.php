<?php $__env->startSection('title', 'Order #' . $order->order_number . ' | Purusham Gold'); ?>

<?php $__env->startSection('content'); ?>

<div class="container py-5">

    
    <div class="mb-4">

        <small class="gold-text">
            ORDER DETAILS
        </small>

        <h1>
            #<?php echo e($order->order_number); ?>

        </h1>

        <p class="text-secondary mb-0">
            Placed on
            <?php echo e($order->created_at->format('d M Y, h:i A')); ?>

        </p>

    </div>


    
    <div class="account-card mb-4">

        <div class="row g-4">

            
            <div class="col-md-4">

                <small>
                    ORDER STATUS
                </small>

                <h5 class="mt-2">

                    <?php echo e(ucwords(
                        str_replace(
                            '_',
                            ' ',
                            $order->status
                        )
                    )); ?>


                </h5>

            </div>


            
            <div class="col-md-4">

                <small>
                    PAYMENT STATUS
                </small>

                <h5 class="mt-2">
                  <?php if($order->payment_method === 'cod' && ($order->advance_amount ?? 0) > 0): ?>
                    Advance Paid
                <?php else: ?>
                    <?php echo e(ucfirst($order->payment_status ?? '-')); ?>

                <?php endif; ?>
                </h5>

            </div>


            
            <div class="col-md-4">

                <small>
                    PAYMENT METHOD
                </small>

                <h5 class="mt-2">
                    <?php echo e(strtoupper($order->payment_method ?? '-')); ?>

                </h5>

            </div>

        </div>

    </div>


    
    <div class="account-card mb-4">

        <h4 class="mb-4">
            Items
        </h4>

        <?php $__empty_1 = true; $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

            <div class="d-flex gap-3
                        align-items-center
                        border-bottom
                        border-secondary
                        py-3">

                
                <div style="width:70px; min-width:70px;">

                    <?php if($item->product?->featured_image): ?>

                        <img
                            src="<?php echo e(asset(
                                'storage/' .
                                $item->product->featured_image
                            )); ?>"
                            alt="<?php echo e($item->product_name); ?>"
                            class="img-fluid rounded"
                        >

                    <?php else: ?>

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

                    <?php endif; ?>

                </div>


                
                <div class="flex-grow-1">

                    <h6 class="mb-1">
                        <?php echo e($item->product_name); ?>

                    </h6>

                    <small class="text-secondary">

                        Weight:
                        <?php echo e($item->weight ?? '-'); ?>


                        · Qty:
                        <?php echo e($item->quantity); ?>


                    </small>

                    <?php if($item->sku): ?>

                        <br>

                        <small class="text-secondary">
                            SKU:
                            <?php echo e($item->sku); ?>

                        </small>

                    <?php endif; ?>

                </div>


                
                <div class="text-end">

                    <strong>
                        ₹<?php echo e(number_format(
                            $item->total_price ?? 0,
                            2
                        )); ?>

                    </strong>

                </div>

            </div>

        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

            <p class="text-secondary mb-0">
                No items found for this order.
            </p>

        <?php endif; ?>

    </div>


    
    <div class="row g-4">

        
        <div class="col-md-7">

            <div class="account-card h-100">

                <h4 class="mb-4">
                    Delivery Address
                </h4>


                <h6>
                    <?php echo e($order->customer_name ?? '-'); ?>

                </h6>


                <p class="text-secondary mb-0">

                    <?php echo e($order->customer_mobile ?? '-'); ?>


                    <br>

                    <?php echo e($order->shipping_address ?? '-'); ?>



                    <?php if($order->shipping_landmark): ?>

                        <br>

                        Landmark:
                        <?php echo e($order->shipping_landmark); ?>


                    <?php endif; ?>


                    <br>

                    <?php echo e($order->shipping_city ?? '-'); ?>,
                    <?php echo e($order->shipping_state ?? '-'); ?>


                    -

                    <?php echo e($order->shipping_pincode ?? '-'); ?>


                    <br>

                    <?php echo e($order->shipping_country ?? 'India'); ?>


                </p>


                <?php if($order->customer_email): ?>

                    <div class="mt-3">

                        <small class="text-secondary">
                            Email
                        </small>

                        <div>
                            <?php echo e($order->customer_email); ?>

                        </div>

                    </div>

                <?php endif; ?>

            </div>

        </div>


        
        <div class="col-md-5">

            <div class="account-card h-100">

                <h4 class="mb-4">
                    Order Summary
                </h4>


                
                <div class="summary-row">

                    <span>
                        Subtotal
                    </span>

                    <strong>
                        ₹<?php echo e(number_format(
                            $order->subtotal ?? 0,
                            2
                        )); ?>

                    </strong>

                </div>


                
                <?php if(($order->discount_amount ?? 0) > 0): ?>

                    <div class="summary-row">

                        <span>

                            Discount

                            <?php if($order->coupon_code): ?>

                                <small class="text-secondary">
                                    (<?php echo e($order->coupon_code); ?>)
                                </small>

                            <?php endif; ?>

                        </span>

                        <strong class="text-success">

                            - ₹<?php echo e(number_format(
                                $order->discount_amount,
                                2
                            )); ?>


                        </strong>

                    </div>

                <?php endif; ?>


                
                <div class="summary-row">

                    <span>
                        Shipping
                    </span>

                    <strong>
                        ₹<?php echo e(number_format(
                            $order->shipping_amount ?? 0,
                            2
                        )); ?>

                    </strong>

                </div>


                <hr>


                
                <div class="summary-row total-row">

                    <strong>
                        Order Total
                    </strong>

                    <strong class="gold-text">

                        ₹<?php echo e(number_format(
                            $order->total_amount ?? 0,
                            2
                        )); ?>


                    </strong>

                </div>


                
                <?php if($order->payment_method === 'cod'): ?>

                    <div class="cod-payment-breakup">

                        <div class="cod-payment-row">

                            <span>
                                Advance Paid
                            </span>

                            <strong class="text-success">

                                ₹<?php echo e(number_format(
                                    $order->advance_amount ?? 0,
                                    2
                                )); ?>


                            </strong>

                        </div>


                        <div class="cod-payment-row">

                            <span>
                                Remaining COD
                            </span>

                            <strong>

                                ₹<?php echo e(number_format(
                                    $order->cod_amount ?? 0,
                                    2
                                )); ?>


                            </strong>

                        </div>

                    </div>


                    <div class="cod-collect-note">

                        <small>
                            Remaining amount to be collected
                            on delivery
                        </small>

                        <strong>
                            ₹<?php echo e(number_format(
                                $order->cod_amount ?? 0,
                                2
                            )); ?>

                        </strong>

                    </div>

                <?php else: ?>

                    
                    <div class="paid-note">

                        <span>
                            Paid Amount
                        </span>

                        <strong class="text-success">

                            ₹<?php echo e(number_format(
                                $order->total_amount ?? 0,
                                2
                            )); ?>


                        </strong>

                    </div>

                <?php endif; ?>

            </div>

        </div>

    </div>

</div>

<?php $__env->stopSection(); ?>


<?php $__env->startPush('styles'); ?>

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

<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.frontend.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\php-8.2.12\xampp\htdocs\purusham_gold_dev\resources\views\frontend\account\order-detail.blade.php ENDPATH**/ ?>