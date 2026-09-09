<?php $__env->startSection('title', 'Orders | Admin Panel'); ?>

<?php $__env->startSection('content'); ?>

<div class="container-fluid">

    
    <div class="d-flex flex-column flex-md-row
                justify-content-between
                align-items-md-center
                gap-3 mb-4">

        <div>
            <h2 class="mb-1">
                Orders
            </h2>

            <p class="text-muted mb-0">
                Manage customer orders and payments.
            </p>
        </div>

    </div>


    
    <div class="admin-card mb-4">

        <div class="row g-3">

            <div class="col-12 col-md-5">

                <label class="form-label">
                    Search
                </label>

                <input
                    type="text"
                    id="orderSearch"
                    class="form-control"
                    placeholder="Order number, customer name, email or mobile..."
                >

            </div>


            <div class="col-12 col-md-3">

                <label class="form-label">
                    Order Status
                </label>

                <select
                    id="orderStatus"
                    class="form-select"
                >
                    <option value="">
                        All Status
                    </option>

                    <option value="pending">
                        Pending
                    </option>

                    <option value="confirmed">
                        Confirmed
                    </option>

                    <option value="processing">
                        Processing
                    </option>

                    <option value="shipped">
                        Shipped
                    </option>

                    <option value="delivered">
                        Delivered
                    </option>

                    <option value="cancelled">
                        Cancelled
                    </option>
                </select>

            </div>


            <div class="col-12 col-md-3">

                <label class="form-label">
                    Payment Status
                </label>

                <select
                    id="paymentStatus"
                    class="form-select"
                >

                    <option value="">
                        All Payments
                    </option>

                    <option value="pending">
                        Pending
                    </option>

                    <option value="paid">
                        Paid
                    </option>

                    <option value="failed">
                        Failed
                    </option>

                    <option value="refunded">
                        Refunded
                    </option>

                </select>

            </div>


            <div class="col-12 col-md-1 d-flex align-items-end">

                <button
                    type="button"
                    id="clearOrderFilters"
                    class="btn btn-outline-light w-100"
                >
                    Clear
                </button>

            </div>

        </div>

    </div>


    
    <div class="admin-card">

        <div id="ordersFinancialSummary" class="admin-order-financial-summary mb-4" style="display:none;">
            <div>
                <span>Total Revenue</span>
                <strong id="ordersRevenueTotal">Rs. 0.00</strong>
            </div>
            <div>
                <span>Advance Received</span>
                <strong id="ordersAdvanceTotal">Rs. 0.00</strong>
            </div>
            <div>
                <span>Pending Amount</span>
                <strong id="ordersPendingTotal">Rs. 0.00</strong>
            </div>
        </div>

        <div id="ordersTableWrapper">

            <div class="text-center py-5">

                <div class="spinner-border"></div>

                <div class="mt-2 text-muted">
                    Loading orders...
                </div>

            </div>

        </div>


        <div
            id="ordersPagination"
            class="mt-4"
        ></div>

    </div>

</div>

<?php $__env->stopSection(); ?>


<?php $__env->startPush('scripts'); ?>

<script>

$(document).ready(function () {

    let searchTimer = null;


    // -----------------------------------------
    // Load Orders
    // -----------------------------------------

    function loadOrders(page = 1) {

        const search =
            $('#orderSearch').val().trim();

        const status =
            $('#orderStatus').val();

        const paymentStatus =
            $('#paymentStatus').val();


        $('#ordersTableWrapper').html(`
            <div class="text-center py-5">
                <div class="spinner-border"></div>
                <div class="mt-2 text-muted">
                    Loading orders...
                </div>
            </div>
        `);


        $.ajax({

            url: "<?php echo e(route('admin.orders.data')); ?>",

            type: "GET",

            data: {
                page: page,
                search: search,
                status: status,
                payment_status: paymentStatus
            },

            success: function (response) {

                if (!response.success) {

                    showToast(
                        'error',
                        'Unable to load orders.'
                    );

                    return;
                }

                $('#ordersTableWrapper')
                    .html(response.html);

                $('#ordersPagination')
                    .html(response.pagination);

                renderOrderFinancials(response.financials);
            },

            error: function (xhr) {

                showToast(
                    'error',
                    xhr.responseJSON?.message ||
                    'Unable to load orders.'
                );

                $('#ordersTableWrapper').html(`
                    <div class="text-center text-danger py-5">
                        Failed to load orders.
                    </div>
                `);
            }

        });
    }

    function renderOrderFinancials(financials) {
        if (!financials) return;

        $('#ordersRevenueTotal').text('Rs. ' + Number(financials.revenue).toFixed(2));
        $('#ordersAdvanceTotal').text('Rs. ' + Number(financials.advance_received).toFixed(2));
        $('#ordersPendingTotal').text('Rs. ' + Number(financials.pending_amount).toFixed(2));
        $('#ordersFinancialSummary').show();
    }


    // -----------------------------------------
    // Initial Load
    // -----------------------------------------

    loadOrders();


    // -----------------------------------------
    // Search
    // -----------------------------------------

    $('#orderSearch').on('input', function () {

        clearTimeout(searchTimer);

        searchTimer = setTimeout(function () {
            loadOrders(1);
        }, 350);

    });


    // -----------------------------------------
    // Filters
    // -----------------------------------------

    $('#orderStatus, #paymentStatus')
        .on('change', function () {

            loadOrders(1);

        });


    // -----------------------------------------
    // Clear Filters
    // -----------------------------------------

    $('#clearOrderFilters').on('click', function () {

        $('#orderSearch').val('');
        $('#orderStatus').val('');
        $('#paymentStatus').val('');

        loadOrders(1);
    });


    // -----------------------------------------
    // AJAX Pagination
    // -----------------------------------------

    $(document).on(
        'click',
        '#ordersPagination .pagination a',
        function (e) {

            e.preventDefault();

            const url = new URL(
                $(this).attr('href')
            );

            const page =
                url.searchParams.get('page') || 1;

            loadOrders(page);
        }
    );

});

</script>

<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.admin.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\php-8.2.12\xampp\htdocs\purusham_gold_dev\resources\views/admin/orders/index.blade.php ENDPATH**/ ?>