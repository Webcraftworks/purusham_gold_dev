<?php $__env->startSection('title', 'My Orders | Purusham Gold'); ?>

<?php $__env->startSection('content'); ?>

<div class="container py-5">

    <div class="mb-4">

        <small class="gold-text">
            ACCOUNT
        </small>

        <h1>
            My Orders
        </h1>

    </div>

    <div id="ordersContainer">

        <div class="text-center py-5">
            Loading orders...
        </div>

    </div>

    <div id="ordersPagination"></div>

</div>

<?php $__env->stopSection(); ?>


<?php $__env->startPush('scripts'); ?>

<script>

function loadOrders(page = 1)
{
    $.ajax({

        url: "<?php echo e(route('account.orders.data')); ?>",

        type: "GET",

        data: {
            page: page
        },

        beforeSend: function () {

            $('#ordersContainer').html(
                '<div class="text-center py-5">Loading orders...</div>'
            );

        },

        success: function (response) {

            if (response.success) {

                $('#ordersContainer').html(
                    response.html
                );

                $('#ordersPagination').html(
                    response.pagination
                );

            }

        },

        error: function () {

            showToast(
                'error',
                'Unable to load orders.'
            );

        }

    });
}


$(document).on(
    'click',
    '#ordersPagination a',
    function (e) {

        e.preventDefault();

        const url = new URL(
            $(this).attr('href')
        );

        const page =
            url.searchParams.get('page');

        loadOrders(page || 1);

    }
);


$(document).ready(function () {

    loadOrders();

});

</script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.frontend.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\php-8.2.12\xampp\htdocs\purusham_gold_dev\resources\views\frontend\account\orders.blade.php ENDPATH**/ ?>