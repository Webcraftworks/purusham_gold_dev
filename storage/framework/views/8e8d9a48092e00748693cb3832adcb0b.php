<?php $__env->startSection('title', 'Login | Purusham Gold'); ?>

<?php $__env->startSection('content'); ?>

<div class="auth-section">
    <div class="container">
        <div class="auth-layout">
            <div class="auth-brand-panel">
                <a href="<?php echo e(route('home')); ?>" class="auth-brand-logo">
                    PURUSHAM <span>GOLD</span>
                </a>
                <div class="auth-brand-copy">
                    <span class="auth-kicker">YOUR WELLNESS, YOUR WAY</span>
                    <h1>Return to your daily ritual.</h1>
                    <p>Access your orders, saved details and a smoother Purusham Gold experience.</p>
                </div>
                <div class="auth-brand-seal" aria-hidden="true">
                    <i class="bi bi-stars"></i>
                </div>
            </div>

            <div class="auth-card">
                <div class="auth-heading">
                    <span class="auth-mobile-kicker">WELCOME BACK</span>
                    <h2>Sign in</h2>
                    <p>Continue where you left off.</p>
                </div>


            <form id="loginForm">

                <?php echo csrf_field(); ?>

                <div class="mb-3">

                    <label for="loginEmail">Email address</label>

                    <div class="auth-input-wrap">
                        <i class="bi bi-envelope"></i>
                        <input id="loginEmail" type="email" name="email" class="form-control" placeholder="you@example.com" required autocomplete="email">
                    </div>

                </div>


                <div class="mb-3">

                    <label for="loginPassword">Password</label>

                    <div class="auth-input-wrap auth-password-wrap">
                        <i class="bi bi-lock"></i>
                        <input id="loginPassword" type="password" name="password" class="form-control" placeholder="Enter your password" required autocomplete="current-password">
                        <button type="button" class="auth-password-toggle" data-target="#loginPassword" aria-label="Show password" title="Show password"><i class="bi bi-eye"></i></button>
                    </div>

                </div>


                <div class="d-flex justify-content-between
                            align-items-center mb-4">

                    <label class="remember-label">

                        <input type="checkbox"
                               name="remember"
                               value="1">

                        Remember me

                    </label>


                    <a href="<?php echo e(route('password.request')); ?>">Forgot password?</a>

                </div>


                <button type="submit" class="btn btn-gold w-100 auth-submit-button">
                    <span>Sign in</span>
                    <i class="bi bi-arrow-right"></i>
                </button>

            </form>
                <div class="auth-divider"><span>or continue with</span>
                </div>


                <a
                    href="<?php echo e(route('google.redirect')); ?>"
                    class="btn btn-outline-light w-100 auth-google-button"
                >
                    <i class="bi bi-google"></i> Continue with Google
                </a>

            <div class="text-center mt-4">

                New to Purusham Gold? <a href="<?php echo e(route('register')); ?>">Create an account</a>

            </div>

        </div>

    </div>

</div>

<?php $__env->stopSection(); ?>


<?php $__env->startPush('scripts'); ?>

<script>

$('#loginForm').on('submit', function (e) {

    e.preventDefault();

    const form = $(this);

    const button = form.find('button[type="submit"]');

    button.prop('disabled', true);

    $.ajax({

        url: "<?php echo e(route('login.store')); ?>",

        type: "POST",

        data: form.serialize(),

        success: function (response) {

            if (response.success) {

                showToast(
                    'success',
                    response.message
                );

                window.location.href =
                    response.redirect;

            }

        },

        error: function (xhr) {

            const message =
                xhr.responseJSON?.message ||
                'Unable to login.';

            showToast(
                'error',
                message
            );

        },

        complete: function () {

            button.prop('disabled', false);

        }

    });

});

$('.auth-password-toggle').on('click', function () {
    const input = $($(this).data('target'));
    const icon = $(this).find('i');
    const isVisible = input.attr('type') === 'text';

    input.attr('type', isVisible ? 'password' : 'text');
    icon.toggleClass('bi-eye bi-eye-slash');
    $(this).attr('aria-label', isVisible ? 'Show password' : 'Hide password');
    $(this).attr('title', isVisible ? 'Show password' : 'Hide password');
});

</script>

<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.frontend.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\php-8.2.12\xampp\htdocs\purusham_gold_dev\resources\views\frontend\pages\login.blade.php ENDPATH**/ ?>