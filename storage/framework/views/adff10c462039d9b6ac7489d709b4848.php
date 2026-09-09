<?php if($orders->count()): ?>

    <div class="row g-4">

        <?php $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

            <div class="col-12">

                <div class="account-card">

                    <div class="row align-items-center g-3">

                        
                        <div class="col-12 col-md-3">

                            <small>
                                ORDER
                            </small>

                            <h5 class="mb-0">
                                #<?php echo e($order->order_number); ?>

                            </h5>

                        </div>


                        
                        <div class="col-6 col-md-2">

                            <small>
                                DATE
                            </small>

                            <div>
                                <?php echo e($order->created_at->format('d M Y')); ?>

                            </div>

                        </div>


                        
                        <div class="col-6 col-md-2">

                            <small>
                                TOTAL
                            </small>

                            <div class="order-list-total">

                                <strong>
                                    ₹<?php echo e(number_format(
                                        $order->total_amount ?? 0,
                                        2
                                    )); ?>

                                </strong>

                            </div>


                            
                            <?php if($order->payment_method === 'cod'): ?>

                                <div class="order-list-cod">

                                    <div>
                                        <span>
                                            Advance
                                        </span>

                                        <strong class="text-success">
                                            ₹<?php echo e(number_format(
                                                $order->advance_amount ?? 0,
                                                2
                                            )); ?>

                                        </strong>
                                    </div>

                                    <div>
                                        <span>
                                            COD
                                        </span>

                                        <strong>
                                            ₹<?php echo e(number_format(
                                                $order->cod_amount ?? 0,
                                                2
                                            )); ?>

                                        </strong>
                                    </div>

                                </div>

                            <?php endif; ?>

                        </div>


                        
                        <div class="col-6 col-md-2">

                            <small>
                                PAYMENT
                            </small>

                            <div>

                                <?php if(
                                    $order->payment_method === 'cod' &&
                                    ($order->advance_amount ?? 0) > 0
                                ): ?>

                                    Advance Paid

                                <?php else: ?>

                                    <?php echo e(ucfirst(
                                        $order->payment_status ?? '-'
                                    )); ?>


                                <?php endif; ?>

                            </div>

                            <small class="text-secondary">

                                <?php echo e(strtoupper(
                                    $order->payment_method ?? '-'
                                )); ?>


                            </small>

                        </div>


                        
                        <div class="col-6 col-md-2">

                            <small>
                                STATUS
                            </small>

                            <div>

                                <span class="order-status">

                                    <?php echo e(ucwords(
                                        str_replace(
                                            '_',
                                            ' ',
                                            $order->status
                                        )
                                    )); ?>


                                </span>

                            </div>

                        </div>


                        
                        <div class="col-12 col-md-1 text-md-end">

                            <a
                                href="<?php echo e(route(
                                    'account.orders.detail',
                                    $order->order_number
                                )); ?>"
                                class="btn btn-sm btn-gold"
                            >
                                View
                            </a>

                        </div>

                    </div>

                </div>

            </div>

        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    </div>


<?php else: ?>

    <div class="account-card text-center">

        <h4>
            No Orders Yet
        </h4>

        <p class="text-secondary">
            Your orders will appear here after you place
            your first order.
        </p>

        <a
            href="<?php echo e(route('products.index')); ?>"
            class="btn btn-gold"
        >
            Continue Shopping
        </a>

    </div>

<?php endif; ?>


<?php $__env->startPush('styles'); ?>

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

<?php $__env->stopPush(); ?><?php /**PATH C:\php-8.2.12\xampp\htdocs\purusham_gold_dev\resources\views\frontend\account\partials\order-list.blade.php ENDPATH**/ ?>