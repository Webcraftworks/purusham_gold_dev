

<?php $__env->startSection('title', 'Customers | Admin Panel'); ?>

<?php $__env->startSection('content'); ?>

<div class="container-fluid">

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">

        <div>
            <h2 class="mb-1">
                Customers
            </h2>

            <p class="text-muted mb-0">
                View and manage registered website customers.
            </p>
        </div>

        <div class="admin-page-count" id="customerTotal">
            Loading customers...
        </div>

    </div>


    <div class="admin-card mb-4">

        <form id="customerSearchForm">

            <div class="row g-3 align-items-end">

                <div class="col-12 col-md-10">

                    <label for="customerSearch" class="form-label">
                        Search Customers
                    </label>

                    <input
                        type="search"
                        id="customerSearch"
                        name="search"
                        class="form-control"
                        placeholder="Search by name, email or mobile..."
                    >

                </div>

                <div class="col-12 col-md-2 d-flex justify-content-md-end">

                    <a
                        href="<?php echo e(route('admin.customers.index')); ?>"
                        id="clearCustomerSearch"
                        class="btn btn-outline-light"
                    >
                        Clear
                    </a>

                </div>

            </div>

        </form>

    </div>


    <div class="admin-card">

        <div id="customerTableWrapper">
            <div class="text-center py-5">
                Loading customers...
            </div>
        </div>

        <div id="customerPagination" class="mt-4"></div>

    </div>

</div>

<?php $__env->stopSection(); ?>


<?php $__env->startPush('scripts'); ?>

<script>

$(document).ready(function () {

    let searchTimer;

    loadCustomers();

    $('#customerSearch').on('input', function () {

        clearTimeout(searchTimer);

        searchTimer = setTimeout(function () {
            loadCustomers(1);
        }, 350);

    });

    $('#customerSearchForm').on('submit', function (e) {
        e.preventDefault();
        loadCustomers(1);
    });

    $('#clearCustomerSearch').on('click', function () {
        $('#customerSearch').val('');
        loadCustomers(1);
    });

    $(document).on('click', '#customerPagination a', function (e) {

        e.preventDefault();

        const url = new URL($(this).attr('href'));
        const page = url.searchParams.get('page') || 1;

        loadCustomers(page);
    });

});


function loadCustomers(page = 1)
{
    $('#customerTableWrapper').html(`
        <div class="text-center py-5">
            Loading customers...
        </div>
    `);

    $.ajax({

        url: "<?php echo e(route('admin.customers.data')); ?>",
        type: "GET",
        data: {
            search: $('#customerSearch').val(),
            page: page
        },

        success: function (response) {

            if (!response.success) {
                showToast('error', 'Unable to load customers.');
                return;
            }

            $('#customerTableWrapper').html(response.html);
            $('#customerPagination').html(response.pagination);
            $('#customerTotal').text(response.total + ' total customers');
        },

        error: function (xhr) {
            console.error(xhr.responseText);
            showToast('error', 'Unable to load customers.');
        }

    });
}

</script>

<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.admin.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\php-8.2.12\xampp\htdocs\purusham_gold_dev\resources\views\admin\customers\index.blade.php ENDPATH**/ ?>