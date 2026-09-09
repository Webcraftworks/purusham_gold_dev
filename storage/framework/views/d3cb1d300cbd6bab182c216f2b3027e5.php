<?php $__env->startSection('title', 'Reviews | Admin Panel'); ?>

<?php $__env->startSection('content'); ?>

<div class="container-fluid">

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h2 class="mb-1">Reviews</h2>
            <p class="text-muted mb-0">Review, approve and add customer feedback.</p>
        </div>

        <div class="d-flex align-items-center gap-3">
            <div class="admin-page-count" id="reviewTotal">
                Loading reviews...
            </div>

            <?php if(auth('admin')->user()?->hasPermission('reviews.add')): ?>
            <button type="button" class="btn btn-gold" id="showReviewForm">
                <i class="bi bi-plus-lg"></i>
                Add Review
            </button>
            <?php endif; ?>
        </div>
    </div>

    <div class="admin-card mb-4" id="reviewFormCard" style="display:none;">
        <div class="admin-section-title">
            <h5>Add Admin Review</h5>
        </div>

        <form id="reviewForm">
            <?php echo csrf_field(); ?>

            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <label for="reviewProduct" class="form-label">Product</label>
                    <select id="reviewProduct" name="product_id" class="form-select" required>
                        <option value="">Select product</option>
                        <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($product->id); ?>"><?php echo e($product->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <div class="col-12 col-md-3">
                    <label for="reviewName" class="form-label">Customer Name</label>
                    <input type="text" id="reviewName" name="name" class="form-control" required>
                </div>

                <div class="col-12 col-md-3">
                    <label for="reviewEmail" class="form-label">Email</label>
                    <input type="email" id="reviewEmail" name="email" class="form-control">
                </div>

                <div class="col-12 col-md-3">
                    <label for="reviewRating" class="form-label">Rating</label>
                    <select id="reviewRating" name="rating" class="form-select" required>
                        <option value="">Select rating</option>
                        <?php for($rating = 5; $rating >= 1; $rating--): ?>
                            <option value="<?php echo e($rating); ?>"><?php echo e($rating); ?> / 5</option>
                        <?php endfor; ?>
                    </select>
                </div>

                <div class="col-12 col-md-9">
                    <label for="reviewText" class="form-label">Review</label>
                    <textarea id="reviewText" name="review" class="form-control" rows="3" required></textarea>
                </div>

                <div class="col-12 col-md-6">
                    <label for="reviewMedia" class="form-label">Photo or Video</label>
                    <label class="admin-upload-zone" for="reviewMedia">
                        <i class="bi bi-cloud-arrow-up"></i>
                        <span class="admin-upload-title">Choose review media</span>
                        <span class="admin-upload-file" id="reviewMediaName">Image up to 1 MB or video up to 15 MB</span>
                    </label>
                    <input type="file" id="reviewMedia" name="media" class="visually-hidden" accept="image/jpeg,image/png,image/webp,video/mp4,video/quicktime,video/webm,video/x-msvideo">
                </div>

                <div class="col-12 d-flex justify-content-end gap-2">
                    <button type="button" class="btn btn-outline-light" id="cancelReviewForm">Cancel</button>
                    <button type="submit" class="btn btn-gold" id="saveReviewBtn">Save Review</button>
                </div>
            </div>
        </form>
    </div>

    <div class="admin-card mb-4">
        <form id="reviewSearchForm">
            <div class="row g-3 align-items-end">
                <div class="col-12 col-md-9">
                    <label for="reviewSearch" class="form-label">Search Reviews</label>
                    <input
                        type="search"
                        id="reviewSearch"
                        class="form-control"
                        placeholder="Search customer, email, product or review..."
                    >
                </div>

                <div class="col-12 col-md-3">
                    <label for="reviewStatus" class="form-label">Status</label>
                    <select id="reviewStatus" class="form-select">
                        <option value="">All Reviews</option>
                        <option value="pending">Pending</option>
                        <option value="approved">Approved</option>
                    </select>
                </div>
            </div>
        </form>
    </div>

    <div class="admin-card">
        <div id="reviewTableWrapper">
            <div class="text-center py-5">Loading reviews...</div>
        </div>

        <div id="reviewPagination" class="mt-4"></div>
    </div>

</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<style>
.admin-upload-zone {
    display: flex;
    min-height: 105px;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 3px;
    padding: 14px;
    cursor: pointer;
    border: 1px dashed rgba(212, 175, 55, .55);
    border-radius: 8px;
    color: #999;
    background: rgba(212, 175, 55, .06);
    text-align: center;
}

.admin-upload-zone:hover {
    border-color: #d4af37;
    background: rgba(212, 175, 55, .12);
}

.admin-upload-zone > i {
    color: #d4af37;
    font-size: 25px;
}

.admin-upload-title {
    color: #f0cf70;
    font-weight: 700;
}

.admin-upload-file {
    font-size: 12px;
}
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script>

$(document).ready(function () {

    let searchTimer;

    $('#reviewMedia').on('change', function () {
        const file = this.files[0];
        const label = $('#reviewMediaName');

        if (!file) {
            label.text('Image up to 1 MB or video up to 15 MB');
            return;
        }

        label.text(file.name);
        $('.admin-upload-zone > i')
            .removeClass('bi-cloud-arrow-up')
            .addClass(file.type.startsWith('video/') ? 'bi-film' : 'bi-image');
    });

    loadReviews();

    $('#showReviewForm').on('click', function () {
        $('#reviewFormCard').slideDown(150);
        $('#reviewProduct').trigger('focus');
    });

    $('#cancelReviewForm').on('click', function () {
        $('#reviewForm')[0].reset();
        $('#reviewFormCard').slideUp(150);
    });

    $('#reviewForm').on('submit', function (e) {
        e.preventDefault();

        const form = $(this);
        const button = $('#saveReviewBtn');

        const media = $('#reviewMedia')[0]?.files[0];
        if (media) {
            const maxSize = media.type.startsWith('video/')
                ? 15 * 1024 * 1024
                : 1 * 1024 * 1024;

            if (media.size > maxSize) {
                showToast('error', media.type.startsWith('video/')
                    ? 'Video must be 15 MB or smaller.'
                    : 'Image must be 1 MB or smaller.');
                return;
            }
        }

        button.prop('disabled', true).text('Saving...');

        $.ajax({
            url: "<?php echo e(route('admin.reviews.store')); ?>",
            type: 'POST',
            data: new FormData(form[0]),
            processData: false,
            contentType: false,
            success: function (response) {
                if (response.success) {
                    showToast('success', response.message);
                    form[0].reset();
                    $('#reviewFormCard').slideUp(150);
                    loadReviews(1);
                    return;
                }

                showToast('error', response.message || 'Unable to add review.');
            },
            error: function (xhr) {
                showToast(
                    'error',
                    xhr.responseJSON?.message || 'Unable to add review.'
                );
            },
            complete: function () {
                button.prop('disabled', false).text('Save Review');
            }
        });
    });

    $('#reviewSearch').on('input', function () {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(function () {
            loadReviews(1);
        }, 350);
    });

    $('#reviewStatus').on('change', function () {
        loadReviews(1);
    });

    $(document).on('click', '#reviewPagination a', function (e) {
        e.preventDefault();

        const url = new URL($(this).attr('href'));
        loadReviews(url.searchParams.get('page') || 1);
    });

    $(document).on('click', '.toggle-review-approval', function () {
        const button = $(this);

        button.prop('disabled', true);

        $.ajax({
            url: button.data('url'),
            type: 'POST',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function (response) {
                if (response.success) {
                    showToast('success', response.message);
                    loadReviews();
                    return;
                }

                showToast('error', response.message || 'Unable to update review.');
            },
            error: function (xhr) {
                showToast(
                    'error',
                    xhr.responseJSON?.message || 'Unable to update review.'
                );
            },
            complete: function () {
                button.prop('disabled', false);
            }
        });
    });

});


function loadReviews(page = 1)
{
    $('#reviewTableWrapper').html(`
        <div class="text-center py-5">Loading reviews...</div>
    `);

    $.ajax({
        url: "<?php echo e(route('admin.reviews.data')); ?>",
        type: 'GET',
        data: {
            search: $('#reviewSearch').val(),
            status: $('#reviewStatus').val(),
            page: page
        },
        success: function (response) {
            if (!response.success) {
                showToast('error', 'Unable to load reviews.');
                return;
            }

            $('#reviewTableWrapper').html(response.html);
            $('#reviewPagination').html(response.pagination);
            $('#reviewTotal').text(response.total + ' total reviews');
        },
        error: function (xhr) {
            console.error(xhr.responseText);
            showToast('error', 'Unable to load reviews.');
        }
    });
}

</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.admin.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\php-8.2.12\xampp\htdocs\purusham_gold_dev\resources\views\admin\reviews\index.blade.php ENDPATH**/ ?>