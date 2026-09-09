<?php $__env->startSection('title', 'Shopping Cart | Purusham Gold'); ?>

<?php $__env->startSection('content'); ?>

<div class="container cart-page py-5">

    <div class="mb-4">
        <h1 class="text-gold">
            Shopping Cart
        </h1>

        <p class="text-muted">
            Review your selected products before checkout.
        </p>
    </div>


    <?php if($cart && $cart->items->count()): ?>

        <div class="row g-4">

            
            <div class="col-lg-8">

                <?php $__currentLoopData = $cart->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                    <div
                        class="cart-item"
                        id="cart-item-<?php echo e($item->id); ?>"
                    >

                        <div class="row align-items-center g-3">

                            <div class="col-3 col-md-2">

                                <?php if($item->product?->featured_image): ?>

                                    <img
                                        src="<?php echo e(asset('storage/' . $item->product->featured_image)); ?>"
                                        alt="<?php echo e($item->product->name); ?>"
                                        class="cart-product-image"
                                    >

                                <?php endif; ?>

                            </div>


                            <div class="col-9 col-md-4">

                                <h5 class="mb-1">
                                    <?php echo e($item->product->name); ?>

                                </h5>

                                <small class="text-muted">
                                    <?php echo e($item->variant->weight ?? ''); ?>

                                </small>

                                <div class="mt-2">
                                    SKU:
                                    <?php echo e($item->product->sku ?? '-'); ?>

                                </div>

                            </div>


                            <div class="col-6 col-md-2">

                                <strong>
                                    ₹<?php echo e(number_format($item->price, 2)); ?>

                                </strong>

                            </div>


                            <div class="col-4 col-md-2">

                                <input
                                    type="number"
                                    class="form-control cart-quantity"
                                    value="<?php echo e($item->quantity); ?>"
                                    min="1"
                                    max="<?php echo e($item->variant->stock); ?>"
                                    data-item-id="<?php echo e($item->id); ?>"
                                >

                            </div>


                            <div class="col-2 col-md-2 text-end">

                                <button
                                    type="button"
                                    class="btn btn-sm btn-outline-danger remove-cart-item"
                                    data-item-id="<?php echo e($item->id); ?>"
                                >
                                    <i class="bi bi-trash"></i>
                                </button>

                            </div>

                        </div>

                    </div>

                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>


                <button
                    type="button"
                    id="clearCartBtn"
                    class="btn btn-outline-danger mt-3"
                >
                    Clear Cart
                </button>

            </div>


            
            <div class="col-lg-4">

                <div class="cart-summary">

                    <h4 class="mb-4">
                        Cart Summary
                    </h4>

                    <?php
                        $subtotal = $cart->items->sum(
                            fn ($item) => $item->price * $item->quantity
                        );
                    ?>

                    <div class="d-flex justify-content-between mb-3">

                        <span>
                            Subtotal
                        </span>

                        <strong>
                            ₹<?php echo e(number_format($subtotal, 2)); ?>

                        </strong>

                    </div>


                    <div class="d-flex justify-content-between mb-3">

                        <span>
                            Shipping
                        </span>

                        <strong>
                            Calculated at checkout
                        </strong>

                    </div>


                    <hr>


                    <div class="d-flex justify-content-between mb-4">

                        <strong>
                            Total
                        </strong>

                        <strong class="text-gold fs-5">
                            ₹<?php echo e(number_format($subtotal, 2)); ?>

                        </strong>

                    </div>


                    <a
                        href="<?php echo e(route('checkout.index')); ?>"
                        class="btn btn-gold w-100"
                    >
                        Proceed to Checkout
                    </a>

                </div>

            </div>

        </div>

    <?php else: ?>

        <div class="text-center py-5">

            <div class="fs-1 mb-3">
                🛒
            </div>

            <h3>
                Your cart is empty
            </h3>

            <p class="text-muted">
                Add some beautiful products to continue.
            </p>

            <a
                href="<?php echo e(route('products.index')); ?>"
                class="btn btn-gold"
            >
                Continue Shopping
            </a>

        </div>

    <?php endif; ?>

</div>

<?php $__env->stopSection(); ?>
<?php $__env->startPush('scripts'); ?>
<script src="<?php echo e(asset('assets/frontend/js/cart.js')); ?>"></script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.frontend.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\php-8.2.12\xampp\htdocs\purusham_gold_dev\resources\views\frontend\cart\index.blade.php ENDPATH**/ ?>