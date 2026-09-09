<?php $__env->startSection('title', 'My Profile | Purusham Gold'); ?>

<?php $__env->startSection('content'); ?>

<div class="container py-5">

    <div class="mb-4">

        <small class="gold-text">
            ACCOUNT
        </small>

        <h1>
            My Profile
        </h1>

    </div>


    <div class="account-card">

        <form id="profileForm">

            <?php echo csrf_field(); ?>

            <div class="row g-4">

                <div class="col-md-6">

                    <label class="form-label">
                        Full Name
                    </label>

                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        value="<?php echo e(auth()->user()->name); ?>"
                        required
                    >

                </div>


                <div class="col-md-6">

                    <label class="form-label">
                        Email
                    </label>

                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        value="<?php echo e(auth()->user()->email); ?>"
                        required
                    >

                </div>


                <div class="col-md-6">

                    <label class="form-label">
                        Mobile Number
                    </label>

                    <input
                        type="text"
                        name="mobile"
                        class="form-control"
                        value="<?php echo e(auth()->user()->mobile); ?>"
                        required
                    >

                </div>


                <div class="col-12">

                    <button
                        type="submit"
                        class="btn btn-gold"
                    >
                        Save Changes
                    </button>

                </div>

            </div>

        </form>

    </div>

</div>

<?php $__env->stopSection(); ?>


<?php $__env->startPush('scripts'); ?>

<script>

$('#profileForm').on('submit', function (e) {

    e.preventDefault();

    const form = $(this);

    const button = form.find('button[type="submit"]');

    button.prop('disabled', true);

    $.ajax({

        url: "<?php echo e(route('account.profile.update')); ?>",

        type: "POST",

        data: form.serialize(),

        success: function (response) {

            if (response.success) {

                showToast(
                    'success',
                    response.message
                );

            }

        },

        error: function (xhr) {

            showToast(
                'error',
                xhr.responseJSON?.message ||
                'Unable to update profile.'
            );

        },

        complete: function () {

            button.prop('disabled', false);

        }

    });

});

</script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.frontend.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\php-8.2.12\xampp\htdocs\purusham_gold_dev\resources\views\frontend\account\profile.blade.php ENDPATH**/ ?>