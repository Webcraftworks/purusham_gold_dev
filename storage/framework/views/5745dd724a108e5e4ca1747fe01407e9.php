<?php $__env->startSection('title', 'Create Account | Purusham Gold'); ?>

<?php $__env->startSection('content'); ?>

<div class="auth-section">
    <div class="container">
        <div class="auth-layout auth-layout-register">
            <div class="auth-brand-panel">
                <a href="<?php echo e(route('home')); ?>" class="auth-brand-logo">
                    PURUSHAM <span>GOLD</span>
                </a>
                <div class="auth-brand-copy">
                    <span class="auth-kicker">A BETTER DAILY RITUAL</span>
                    <h1>Make wellness part of your story.</h1>
                    <p>Create an account to keep your orders and preferences close at hand.</p>
                </div>
                <div class="auth-brand-seal" aria-hidden="true">
                    <i class="bi bi-heart-pulse"></i>
                </div>
            </div>

            <div class="auth-card">
                <div class="auth-heading">
                    <span class="auth-mobile-kicker">PURUSHAM GOLD</span>
                    <h2>Create account</h2>
                    <p>Join the Purusham Gold community.</p>
                </div>


            <form id="registerForm">

                <?php echo csrf_field(); ?>


                <div class="mb-3">

                    <label for="registerName">Full name</label>

                    <div class="auth-input-wrap">
                        <i class="bi bi-person"></i>
                        <input id="registerName" type="text" name="name" class="form-control" placeholder="Your full name" required autocomplete="name">
                    </div>

                </div>


                <div class="mb-3">

                    <label for="registerEmail">Email address</label>

                    <div class="auth-input-wrap">
                        <i class="bi bi-envelope"></i>
                        <input id="registerEmail" type="email" name="email" class="form-control" placeholder="you@example.com" required autocomplete="email">
                    </div>

                </div>


                <div class="mb-3">

                    <label for="registerMobile">Mobile number</label>

                    <div class="auth-input-wrap">
                        <i class="bi bi-phone"></i>
                        <input id="registerMobile" type="text" name="mobile" class="form-control" placeholder="Your mobile number" required autocomplete="tel">
                    </div>

                </div>


                <div class="mb-3">

                    <label for="registerPassword">Password</label>

                    <div class="auth-input-wrap auth-password-wrap">
                        <i class="bi bi-lock"></i>
                        <input id="registerPassword" type="password" name="password" class="form-control" placeholder="At least 8 characters" required autocomplete="new-password">
                        <button type="button" class="auth-password-toggle" data-target="#registerPassword" aria-label="Show password" title="Show password"><i class="bi bi-eye"></i></button>
                    </div>

                </div>


                <div class="mb-4">

                    <label for="registerPasswordConfirmation">Confirm password</label>

                    <div class="auth-input-wrap auth-password-wrap">
                        <i class="bi bi-lock"></i>
                        <input id="registerPasswordConfirmation" type="password" name="password_confirmation" class="form-control" placeholder="Repeat your password" required autocomplete="new-password">
                        <button type="button" class="auth-password-toggle" data-target="#registerPasswordConfirmation" aria-label="Show password" title="Show password"><i class="bi bi-eye"></i></button>
                    </div>

                </div>


                <button type="submit" class="btn btn-gold w-100 auth-submit-button">
                    <span>Create account</span>
                    <i class="bi bi-arrow-right"></i>
                </button>

            </form>


            <div class="text-center mt-4">

                Already have an account? <a href="<?php echo e(route('login')); ?>">Sign in</a>

            </div>

        </div>

    </div>

</div>

<?php $__env->stopSection(); ?>


<?php $__env->startPush('scripts'); ?>

<script>

$('#registerForm').on('submit', function (e) {

    e.preventDefault();

    const form = $(this);

    const button =
        form.find('button[type="submit"]');

    button.prop('disabled', true);

    $.ajax({

        url: "<?php echo e(route('register.store')); ?>",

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
                'Unable to create account.';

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

<?php echo $__env->make('layouts.frontend.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\php-8.2.12\xampp\htdocs\purusham_gold_dev\resources\views/frontend/pages/register.blade.php ENDPATH**/ ?>