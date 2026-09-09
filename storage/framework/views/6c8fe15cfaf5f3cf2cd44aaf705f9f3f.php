<?php $__env->startSection('title', 'Settings | Admin Panel'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="mb-4">
        <h2 class="mb-1">Settings</h2>
        <p class="text-muted mb-0">Manage the announcement bar shown on the website.</p>
    </div>

    <div class="admin-card">
        <form id="announcementForm">
            <?php echo csrf_field(); ?>
            <label for="announcement" class="form-label">Announcement Messages</label>
            <textarea
                id="announcement"
                name="announcement"
                class="form-control"
                rows="6"
                placeholder="Free shipping on orders above Rs. 999&#10;Use coupon GOLD10 for 10% off"
            ><?php echo e($announcement); ?></textarea>
            <small class="d-block text-muted mt-2">Write one message per line. The bar will scroll from left to right.</small>

            <div class="text-end mt-3">
                <button type="submit" class="btn btn-gold" id="saveAnnouncementBtn">
                    <i class="bi bi-check2"></i> Save Announcements
                </button>
            </div>
        </form>
    </div>

    <div class="admin-card mt-4">
        <h5 class="mb-3">Order Notifications</h5>
        <p class="text-muted">Customer receives the order email and WhatsApp notification. Active admins receive the same notification privately.</p>
        <form id="notificationForm">
            <?php echo csrf_field(); ?>
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="wati_endpoint" class="form-label">WATI API Endpoint</label>
                    <input id="wati_endpoint" name="wati_endpoint" class="form-control" value="<?php echo e($notificationSettings['wati_endpoint'] ?? ''); ?>" placeholder="https://live-mt-server.wati.io/.../api/v1">
                </div>
                <div class="col-md-6">
                    <label for="wati_template" class="form-label">WATI Template Name</label>
                    <input id="wati_template" name="wati_template" class="form-control" value="<?php echo e($notificationSettings['wati_template'] ?? 'order_confirmation'); ?>">
                </div>
                <div class="col-12">
                    <label for="wati_token" class="form-label">WATI Bearer Token</label>
                    <input id="wati_token" name="wati_token" type="password" class="form-control" value="<?php echo e($notificationSettings['wati_token'] ?? ''); ?>" autocomplete="new-password">
                </div>
            </div>
            <hr class="my-4">
            <h6>Admin Recipients</h6>
            <?php $__currentLoopData = $admins; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $admin): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="row g-3 align-items-center mb-2">
                    <div class="col-md-5"><strong><?php echo e($admin->name); ?></strong><br><small><?php echo e($admin->email); ?></small></div>
                    <div class="col-md-7"><input name="admins[<?php echo e($loop->index); ?>][id]" type="hidden" value="<?php echo e($admin->id); ?>"><input name="admins[<?php echo e($loop->index); ?>][phone]" class="form-control" value="<?php echo e($admin->phone); ?>" placeholder="WhatsApp number with country code"></div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <div class="text-end mt-3"><button type="submit" class="btn btn-gold" id="saveNotificationBtn">Save Notification Settings</button></div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
$('#announcementForm').on('submit', function (e) {
    e.preventDefault();

    const button = $('#saveAnnouncementBtn');
    button.prop('disabled', true).text('Saving...');

    $.ajax({
        url: "<?php echo e(route('admin.settings.announcement.update')); ?>",
        type: 'POST',
        data: $(this).serialize(),
        success: function (response) {
            showToast(response.success ? 'success' : 'error', response.message);
        },
        error: function (xhr) {
            showToast('error', xhr.responseJSON?.message || 'Unable to save announcements.');
        },
        complete: function () {
            button.prop('disabled', false).html('<i class="bi bi-check2"></i> Save Announcements');
        }
    });
});

$('#notificationForm').on('submit', function (e) {
    e.preventDefault();
    const button = $('#saveNotificationBtn');
    button.prop('disabled', true).text('Saving...');
    $.ajax({
        url: "<?php echo e(route('admin.settings.notifications.update')); ?>",
        type: 'POST',
        data: $(this).serialize(),
        success: response => showToast(response.success ? 'success' : 'error', response.message),
        error: xhr => showToast('error', xhr.responseJSON?.message || 'Unable to save notification settings.'),
        complete: () => button.prop('disabled', false).text('Save Notification Settings')
    });
});
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.admin.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\php-8.2.12\xampp\htdocs\purusham_gold_dev\resources\views\admin\settings\index.blade.php ENDPATH**/ ?>