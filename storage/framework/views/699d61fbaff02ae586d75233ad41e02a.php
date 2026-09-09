<?php $__env->startSection('title', 'Order Confirmed | Purusham Gold'); ?>

<?php $__env->startSection('content'); ?>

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

            <?php if(!empty($orderNumber)): ?>
                <div class="order-number-box">
                    <span>Order Number</span>
                    <strong><?php echo e($orderNumber); ?></strong>
                </div>
            <?php endif; ?>

            <p class="thank-you-message">
                We have received your order and will start processing it shortly.
                You will receive order updates on your registered email and mobile number.
            </p>

            <div class="thank-you-actions">

                <a href="<?php echo e(route('account.orders')); ?>"
                   class="btn btn-gold">
                    View My Orders
                </a>

                <a href="<?php echo e(route('products.index')); ?>"
                   class="btn btn-outline-gold">
                    Continue Shopping
                </a>

            </div>

        </div>

    </div>

</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.frontend.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\php-8.2.12\xampp\htdocs\purusham_gold_dev\resources\views\frontend\checkout\thank-you.blade.php ENDPATH**/ ?>