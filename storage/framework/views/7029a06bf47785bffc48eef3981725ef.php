<?php $__env->startSection('title', 'Products | Admin Panel'); ?>

<?php $__env->startSection('content'); ?>

<div class="container-fluid">

    
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">

        <div>
            <h2 class="mb-1">
                Products
            </h2>

            <p class="text-muted mb-0">
                Manage Purusham Gold products.
            </p>
        </div>

        <?php if(auth('admin')->user()?->hasPermission('products.add')): ?>
        <a
            href="<?php echo e(route('admin.products.create')); ?>"
            class="btn btn-gold"
        >
            + Add Product
        </a>
        <?php endif; ?>

    </div>


    
    <div class="admin-card mb-4">

        <div class="row g-3 align-items-center">

            <div class="col-12 col-md-8">

                <input
                    type="search"
                    id="productSearch"
                    class="form-control"
                    placeholder="Search product name or slug..."
                    autocomplete="off"
                >

            </div>

            <div class="col-12 col-md-4 text-md-end">

                <button
                    type="button"
                    id="clearProductSearch"
                    class="btn btn-outline-secondary"
                >
                    Clear
                </button>

            </div>

        </div>

    </div>


    
    <div class="admin-card">

        <div
            id="productTableWrapper"
            class="table-responsive"
        >

            <div class="text-center py-5">
                Loading products...
            </div>

        </div>

        <div
            id="productPagination"
            class="mt-4"
        ></div>

    </div>

</div>

<?php $__env->stopSection(); ?>


<?php $__env->startPush('scripts'); ?>

<script>

$(document).ready(function () {

    loadProducts();

    let searchTimer;

    $('#productSearch').on('input', function () {

        clearTimeout(searchTimer);

        searchTimer = setTimeout(function () {
            loadProducts(1);
        }, 350);

    });


    $('#clearProductSearch').on('click', function () {

        $('#productSearch').val('');

        loadProducts(1);

    });


    $(document).on('click', '#productPagination a', function (e) {

        e.preventDefault();

        const url = new URL($(this).attr('href'));

        const page = url.searchParams.get('page') || 1;

        loadProducts(page);

    });

});


function loadProducts(page = 1)
{
    const search = $('#productSearch').val();

    $('#productTableWrapper').html(`
        <div class="text-center py-5">
            Loading products...
        </div>
    `);

    $.ajax({

        url: "<?php echo e(route('admin.products.data')); ?>",

        type: "GET",

        data: {
            search: search,
            page: page
        },

        success: function (response) {

            if (!response.success) {

                showToast(
                    'error',
                    'Unable to load products.'
                );

                return;
            }

            $('#productTableWrapper')
                .html(response.html);

            $('#productPagination')
                .html(response.pagination);

        },

        error: function (xhr) {

            console.error(xhr.responseText);

            showToast(
                'error',
                'Unable to load products.'
            );

        }

    });
}


function deleteProduct(productId)
{
    if (!confirm('Are you sure you want to delete this product?')) {
        return;
    }

    $.ajax({

        url: "<?php echo e(url('/admin/products')); ?>/" + productId,

        type: "DELETE",

        data: {
            _token: "<?php echo e(csrf_token()); ?>"
        },

        success: function (response) {

            if (response.success) {

                showToast(
                    'success',
                    response.message
                );

                loadProducts();

            } else {

                showToast(
                    'error',
                    response.message ||
                    'Unable to delete product.'
                );

            }

        },

        error: function (xhr) {

            showToast(
                'error',
                xhr.responseJSON?.message ||
                'Unable to delete product.'
            );

        }

    });
}

</script>

<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.admin.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\php-8.2.12\xampp\htdocs\purusham_gold_dev\resources\views\admin\products\index.blade.php ENDPATH**/ ?>