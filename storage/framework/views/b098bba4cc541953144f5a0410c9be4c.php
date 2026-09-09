<?php $__env->startSection('title', 'Reset Password | Purusham Gold'); ?>

<?php $__env->startSection('content'); ?>

<div class="auth-section">

    <div class="container">

        <div class="auth-card">

            <div class="text-center mb-4">

                <small class="gold-text">
                    ACCOUNT RECOVERY
                </small>

                <h1>
                    Reset Password
                </h1>

            </div>


            <form id="resetPasswordForm">

                <?php echo csrf_field(); ?>

                <input
                    type="hidden"
                    name="token"
                    value="<?php echo e($token); ?>"
                >


                <div class="mb-3">

                    <label>
                        Email
                    </label>

                    <input
                        type="email"
                        name="email"
                        value="<?php echo e($email); ?>"
                        class="form-control"
                        required
                    >

                </div>


                <div class="mb-3">

                    <label>
                        New Password
                    </label>

                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        required
                    >

                </div>


                <div class="mb-4">

                    <label>
                        Confirm Password
                    </label>

                    <input
                        type="password"
                        name="password_confirmation"
                        class="form-control"
                        required
                    >

                </div>


                <button
                    type="submit"
                    class="btn btn-gold w-100"
                >
                    Reset Password
                </button>

            </form>

        </div>

    </div>

</div>

<?php $__env->stopSection(); ?>


<?php $__env->startPush('scripts'); ?>

<script>

$('#resetPasswordForm').on('submit', function (e) {

    e.preventDefault();

    const form = $(this);

    const button = form.find('button');

    button.prop('disabled', true);

    $.ajax({

        url: "<?php echo e(route('password.update')); ?>",

        type: "POST",

        data: form.serialize(),

        success: function (response) {

            showToast(
                'success',
                response.message
            );

            setTimeout(function () {

                window.location.href =
                    response.redirect;

            }, 1000);

        },

        error: function (xhr) {

            showToast(
                'error',
                xhr.responseJSON?.message ||
                'Unable to reset password.'
            );

        },

        complete: function () {

            button.prop('disabled', false);

        }

    });

});

</script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.frontend.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\php-8.2.12\xampp\htdocs\purusham_gold_dev\resources\views\frontend\pages\reset-password.blade.php ENDPATH**/ ?>