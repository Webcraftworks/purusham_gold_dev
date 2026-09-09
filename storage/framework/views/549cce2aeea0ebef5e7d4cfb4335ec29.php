<?php $__env->startSection('title', 'My Account | Purusham Gold'); ?>

<?php $__env->startSection('content'); ?>

<div class="container py-5">

    <div class="mb-4">

        <small class="gold-text">
            MY ACCOUNT
        </small>

        <h1>
            Welcome, <?php echo e(auth()->user()->name); ?>

        </h1>

    </div>


    <div class="row g-4">

        <div class="col-md-4">

            <div class="account-card">

                <small>
                    PROFILE
                </small>

                <h4>
                    <?php echo e(auth()->user()->name); ?>

                </h4>

                <p>
                    <?php echo e(auth()->user()->email); ?>

                </p>

                <a href="<?php echo e(route('account.profile')); ?>">
                    Manage Profile →
                </a>

            </div>

        </div>


        <div class="col-md-4">

            <div class="account-card">

                <small>
                    ORDERS
                </small>

                <h4>
                    My Orders
                </h4>

                <a href="<?php echo e(route('account.orders')); ?>">
                    View Orders →
                </a>

            </div>

        </div>


        <div class="col-md-4">

            <div class="account-card">

                <small>
                    ACCOUNT
                </small>

                <h4>
                    Secure Account
                </h4>

                <form method="POST"
                      action="<?php echo e(route('logout')); ?>">

                    <?php echo csrf_field(); ?>

                    <button type="submit"
                            class="btn btn-gold">
                        Logout
                    </button>

                </form>

            </div>

        </div>

        <div class="col-md-4">

            <div class="account-card">

                <small>
                    DELIVERY
                </small>

                <h4>
                    My Addresses
                </h4>

                <a href="<?php echo e(route('account.addresses')); ?>">
                    Manage Addresses →
                </a>

            </div>

        </div>

    </div>

</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.frontend.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\php-8.2.12\xampp\htdocs\purusham_gold_dev\resources\views\frontend\account\dashboard.blade.php ENDPATH**/ ?>