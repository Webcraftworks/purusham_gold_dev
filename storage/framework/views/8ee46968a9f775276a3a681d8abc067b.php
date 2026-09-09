<?php $__env->startSection('title', 'Enquiries | Admin Panel'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h2 class="mb-1"><?php echo e(!empty($campaignOnly) ? 'Campaign Enquiries' : 'Enquiries'); ?></h2>
            <p class="text-muted mb-0"><?php echo e(!empty($campaignOnly) ? 'Leads captured from the campaign page.' : 'Manage messages received from the website.'); ?></p>
        </div>
        <span class="admin-page-count" id="enquiryTotal">Loading enquiries...</span>
    </div>

    <div class="admin-card mb-4">
        <div class="row g-3 align-items-end">
            <div class="col-12 col-md-9">
                <label for="enquirySearch" class="form-label">Search Enquiries</label>
                <input type="search" id="enquirySearch" class="form-control" placeholder="Search name, email, mobile or message...">
            </div>
            <div class="col-12 col-md-3">
                <label for="enquiryStatus" class="form-label">Status</label>
                <select id="enquiryStatus" class="form-select">
                    <option value="">All Enquiries</option>
                    <option value="new">New</option>
                    <option value="read">Read</option>
                </select>
            </div>
        </div>
    </div>

    <div class="admin-card">
        <div id="enquiryTableWrapper"><div class="text-center py-5">Loading enquiries...</div></div>
        <div id="enquiryPagination" class="mt-4"></div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
$(document).ready(function () {
    let searchTimer;
    loadEnquiries();

    $('#enquirySearch').on('input', function () {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(function () { loadEnquiries(1); }, 350);
    });

    $('#enquiryStatus').on('change', function () { loadEnquiries(1); });

    $(document).on('click', '#enquiryPagination a', function (e) {
        e.preventDefault();
        const url = new URL($(this).attr('href'));
        loadEnquiries(url.searchParams.get('page') || 1);
    });

    $(document).on('click', '.mark-enquiry-read', function () {
        const button = $(this);
        button.prop('disabled', true).text('Reading...');

        $.ajax({
            url: button.data('url'),
            type: 'POST',
            data: { _token: $('meta[name="csrf-token"]').attr('content') },
            success: function (response) {
                showToast(response.success ? 'success' : 'error', response.message);
                if (response.success) {
                    updateEnquiryNotification(response.unread);
                    loadEnquiries();
                }
            },
            error: function (xhr) {
                showToast('error', xhr.responseJSON?.message || 'Unable to mark enquiry as read.');
            },
            complete: function () { button.prop('disabled', false); }
        });
    });
});

function loadEnquiries(page = 1) {
    $('#enquiryTableWrapper').html('<div class="text-center py-5">Loading enquiries...</div>');

    $.ajax({
        url: "<?php echo e(!empty($campaignOnly) ? route('admin.campaign-enquiries.data') : route('admin.enquiries.data')); ?>",
        type: 'GET',
        data: {
            search: $('#enquirySearch').val(),
            status: $('#enquiryStatus').val(),
            page: page
        },
        success: function (response) {
            if (!response.success) return;
            $('#enquiryTableWrapper').html(response.html);
            $('#enquiryPagination').html(response.pagination);
            $('#enquiryTotal').text(response.total + ' total enquiries');
            updateEnquiryNotification(response.unread);
        },
        error: function (xhr) {
            console.error(xhr.responseText);
            showToast('error', 'Unable to load enquiries.');
        }
    });
}

function updateEnquiryNotification(count) {
    const badge = $('.notification-count');
    badge.text(count).toggle(count > 0);
}
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.admin.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\php-8.2.12\xampp\htdocs\purusham_gold_dev\resources\views\admin\enquiries\index.blade.php ENDPATH**/ ?>