<?php if($enquiries->count()): ?>
<table class="table admin-table align-middle mb-0">
    <thead>
        <tr>
            <th>Customer</th>
            <th>Subject</th>
            <th>Message</th>
            <th>Status</th>
            <th>Received</th>
            <th class="text-end">Action</th>
        </tr>
    </thead>
    <tbody>
    <?php $__currentLoopData = $enquiries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $enquiry): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <tr class="<?php echo e($enquiry->status === 'new' ? 'enquiry-unread' : ''); ?>">
            <td>
                <strong><?php echo e($enquiry->name); ?></strong>
                <small class="d-block text-muted"><?php echo e($enquiry->email); ?></small>
                <small class="d-block text-muted"><?php echo e($enquiry->mobile); ?></small>
            </td>
            <td><?php echo e($enquiry->subject ?: 'General enquiry'); ?></td>
            <td class="enquiry-message"><?php echo e(\Illuminate\Support\Str::limit($enquiry->message, 120)); ?></td>
            <td>
                <span class="badge <?php echo e($enquiry->status === 'new' ? 'bg-warning' : 'bg-success'); ?>">
                    <?php echo e(ucfirst($enquiry->status)); ?>

                </span>
            </td>
            <td><?php echo e($enquiry->created_at?->format('d M Y, h:i A')); ?></td>
            <td class="text-end">
                <?php if($enquiry->status === 'new'): ?>
                    <button
                        type="button"
                        class="btn btn-sm btn-gold mark-enquiry-read"
                        data-url="<?php echo e(route('admin.enquiries.read', $enquiry)); ?>"
                    >
                        Mark Read
                    </button>
                <?php else: ?>
                    <span class="text-muted small">Read</span>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tbody>
</table>
<?php else: ?>
<div class="text-center py-5">
    <h5>No enquiries found</h5>
    <p class="text-muted mb-0">Customer messages will appear here.</p>
</div>
<?php endif; ?>
<?php /**PATH C:\php-8.2.12\xampp\htdocs\purusham_gold_dev\resources\views\admin\enquiries\partials\table.blade.php ENDPATH**/ ?>