<?php $__env->startSection('title', 'Forgot Password | Purusham Gold'); ?>

<?php $__env->startSection('content'); ?>

<div class="auth-section">
    <div class="container">
        <div class="auth-layout auth-layout-recovery">
            <div class="auth-brand-panel">
                <a href="<?php echo e(route('home')); ?>" class="auth-brand-logo">
                    PURUSHAM <span>GOLD</span>
                </a>
                <div class="auth-brand-copy">
                    <span class="auth-kicker">A SIMPLE RESET</span>
                    <h1>Back to your daily ritual.</h1>
                    <p>We will help you securely get back into your Purusham Gold account.</p>
                </div>
                <div class="auth-brand-seal" aria-hidden="true">
                    <i class="bi bi-shield-lock"></i>
                </div>
            </div>

            <div class="auth-card">
                <div class="auth-heading">
                    <span class="auth-mobile-kicker">ACCOUNT RECOVERY</span>
                    <h2>Forgot password?</h2>
                    <p>Enter your email and we will send you a reset link.</p>
                </div>


            <form id="forgotPasswordForm">

                <?php echo csrf_field(); ?>

                <div class="mb-4">

                    <label for="forgotEmail">Email address</label>

                    <div class="auth-input-wrap">
                        <i class="bi bi-envelope"></i>
                        <input id="forgotEmail" type="email" name="email" class="form-control" placeholder="you@example.com" required autocomplete="email">
                    </div>

                </div>


                <button type="submit" class="btn btn-gold w-100 auth-submit-button">
                    <span>Send reset link</span>
                    <i class="bi bi-arrow-right"></i>
                </button>

            </form>


            <div class="text-center mt-4">

                <a href="<?php echo e(route('login')); ?>"><i class="bi bi-arrow-left"></i> Back to sign in</a>

            </div>

        </div>

    </div>

</div>

<?php $__env->stopSection(); ?>


<?php $__env->startPush('scripts'); ?>

<script>

$('#forgotPasswordForm').on('submit', function (e) {

    e.preventDefault();

    const form = $(this);

    const button = form.find('button');

    button.prop('disabled', true).html(
        '<span class="spinner-border spinner-border-sm me-2"></span> Sending...'
    );

    $.ajax({

        url: "<?php echo e(route('password.email')); ?>",

        type: "POST",

        data: form.serialize(),

        success: function (response) {

            showToast(
                'success',
                response.message
            );

            form[0].reset();

        },

        error: function (xhr) {

            showToast(
                'error',
                xhr.responseJSON?.message ||
                'Unable to send reset link.'
            );

        },

        complete: function () {

            button.prop('disabled', false).html(
                '<span>Send reset link</span><i class="bi bi-arrow-right"></i>'
            );

        }

    });

});

</script>

<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.frontend.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\php-8.2.12\xampp\htdocs\purusham_gold_dev\resources\views\frontend\pages\forgot-password.blade.php ENDPATH**/ ?>