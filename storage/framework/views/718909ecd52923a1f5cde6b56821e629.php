<?php $__env->startSection('title', 'Coupons | Admin Panel'); ?>

<?php $__env->startSection('content'); ?>

<div class="container-fluid">

    
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">

        <div>
            <h2 class="mb-1">
                Coupons
            </h2>

            <p class="text-muted mb-0">
                Create and manage discount coupons.
            </p>
        </div>

        <?php if(auth('admin')->user()?->hasPermission('coupons.add')): ?>
        <a
            href="<?php echo e(route('admin.coupons.create')); ?>"
            class="btn btn-gold"
        >
            + Add Coupon
        </a>
        <?php endif; ?>

    </div>


    
    <div class="admin-card mb-4">

        <div class="row g-3 align-items-end">

            <div class="col-12 col-md-6">

                <label class="form-label">
                    Search Coupon
                </label>

                <input
                    type="text"
                    id="couponSearch"
                    class="form-control"
                    placeholder="Search by coupon code..."
                    autocomplete="off"
                >

            </div>


            <div class="col-12 col-md-4">

                <label class="form-label">
                    Status
                </label>

                <select
                    id="couponStatus"
                    class="form-select"
                >
                    <option value="">All Status</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                    <option value="expired">Expired</option>
                </select>

            </div>


            <div class="col-12 col-md-2">

                <button
                    type="button"
                    id="resetCouponFilters"
                    class="btn btn-outline-light w-100"
                >
                    Reset
                </button>

            </div>

        </div>

    </div>


    
    <div class="admin-card">

        <div
            id="couponTableWrapper"
            class="table-responsive"
        >
            <div class="text-center py-5">
                <div
                    class="spinner-border"
                    role="status"
                ></div>

                <div class="mt-2 text-muted">
                    Loading coupons...
                </div>
            </div>
        </div>


        <div
            id="couponPagination"
            class="mt-4"
        ></div>

    </div>

</div>

<?php $__env->stopSection(); ?>


<?php $__env->startPush('scripts'); ?>

<script>

$(function () {

    let searchTimer = null;


    function loadCoupons(url = "<?php echo e(route('admin.coupons.data')); ?>") {

        const search = $('#couponSearch').val().trim();
        const status = $('#couponStatus').val();

        $('#couponTableWrapper').html(`
            <div class="text-center py-5">
                <div
                    class="spinner-border"
                    role="status"
                ></div>

                <div class="mt-2 text-muted">
                    Loading coupons...
                </div>
            </div>
        `);

        $.ajax({
            url: url,
            type: 'GET',

            data: {
                search: search,
                status: status
            },

            success: function (response) {

                if (!response.success) {

                    showToast(
                        'error',
                        response.message || 'Unable to load coupons.'
                    );

                    return;
                }

                $('#couponTableWrapper')
                    .html(response.html);

                $('#couponPagination')
                    .html(response.pagination);
            },

            error: function (xhr) {

                let message =
                    'Unable to load coupons.';

                if (xhr.responseJSON?.message) {
                    message =
                        xhr.responseJSON.message;
                }

                showToast(
                    'error',
                    message
                );
            }
        });
    }


    /*
    |--------------------------------------------------------------------------
    | Initial Load
    |--------------------------------------------------------------------------
    */

    loadCoupons();


    /*
    |--------------------------------------------------------------------------
    | Search
    |--------------------------------------------------------------------------
    */

    $('#couponSearch').on(
        'keyup',
        function () {

            clearTimeout(searchTimer);

            searchTimer = setTimeout(
                function () {
                    loadCoupons();
                },
                350
            );
        }
    );


    /*
    |--------------------------------------------------------------------------
    | Status Filter
    |--------------------------------------------------------------------------
    */

    $('#couponStatus').on(
        'change',
        function () {
            loadCoupons();
        }
    );


    /*
    |--------------------------------------------------------------------------
    | Reset
    |--------------------------------------------------------------------------
    */

    $('#resetCouponFilters').on(
        'click',
        function () {

            $('#couponSearch').val('');
            $('#couponStatus').val('');

            loadCoupons();
        }
    );


    /*
    |--------------------------------------------------------------------------
    | AJAX Pagination
    |--------------------------------------------------------------------------
    */

    $(document).on(
        'click',
        '#couponPagination a',
        function (e) {

            e.preventDefault();

            const url = $(this).attr('href');

            if (url) {
                loadCoupons(url);
            }
        }
    );


    /*
    |--------------------------------------------------------------------------
    | Toggle Status
    |--------------------------------------------------------------------------
    */

    $(document).on(
        'click',
        '.toggle-coupon-status',
        function () {

            const button = $(this);

            const url =
                button.data('url');

            if (!url) {
                return;
            }

            button.prop(
                'disabled',
                true
            );

            $.ajax({

                url: url,

                type: 'POST',

                data: {
                    _token:
                        $('meta[name="csrf-token"]').attr(
                            'content'
                        )
                },

                success: function (response) {

                    if (!response.success) {

                        showToast(
                            'error',
                            response.message ||
                            'Unable to change coupon status.'
                        );

                        return;
                    }

                    showToast(
                        'success',
                        response.message
                    );

                    loadCoupons();
                },

                error: function (xhr) {

                    let message =
                        'Unable to change coupon status.';

                    if (
                        xhr.responseJSON?.message
                    ) {
                        message =
                            xhr.responseJSON.message;
                    }

                    showToast(
                        'error',
                        message
                    );
                },

                complete: function () {

                    button.prop(
                        'disabled',
                        false
                    );
                }
            });
        }
    );

});

</script>

<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.admin.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\php-8.2.12\xampp\htdocs\purusham_gold_dev\resources\views\admin\coupons\index.blade.php ENDPATH**/ ?>