<div class="mobile-bottom-nav d-lg-none">

    
    <a href="<?php echo e(route('home')); ?>">

        <span class="nav-icon"><i class="bi bi-house-door-fill"></i></span>

        <small>Home</small>

    </a>


    
    <a href="<?php echo e(route('products.index')); ?>">

        <span class="nav-icon"><i class="bi bi-bag-fill"></i></span>

        <small>Shop</small>

    </a>


    
    <a href="<?php echo e(route('cart.index')); ?>"
       class="mobile-cart-link position-relative">

        <span class="nav-icon"><i class="bi bi-cart3"></i></span>

        <small>Cart</small>

        <span
            class="mobile-cart-count cart-count"
            style="<?php echo e(($cartCount ?? 0) > 0 ? '' : 'display:none;'); ?>"
        >
            <?php echo e($cartCount ?? 0); ?>

        </span>

    </a>


    
    <?php if(auth()->guard('web')->check()): ?>

        <a href="<?php echo e(route('account.dashboard')); ?>">

            <span class="nav-icon"><i class="bi bi-person-fill"></i></span>

            <small>Account</small>

        </a>

    <?php else: ?>

        <a href="<?php echo e(route('login')); ?>">

            <span class="nav-icon"><i class="bi bi-person-fill"></i></span>

            <small>Login</small>

        </a>

    <?php endif; ?>

</div>
<?php /**PATH C:\php-8.2.12\xampp\htdocs\purusham_gold_dev\resources\views\frontend\partials\mobile-nav.blade.php ENDPATH**/ ?>