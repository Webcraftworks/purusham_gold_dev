<?php if($subscribers->count()): ?>
<table class="table admin-table align-middle mb-0">
    <thead>
        <tr>
            <th>#</th>
            <th>Email</th>
            <th>Status</th>
            <th>Subscribed</th>
        </tr>
    </thead>
    <tbody>
    <?php $__currentLoopData = $subscribers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subscriber): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <tr>
            <td><?php echo e($subscribers->firstItem() + $loop->index); ?></td>
            <td><strong><?php echo e($subscriber->email); ?></strong></td>
            <td>
                <span class="badge <?php echo e($subscriber->is_active ? 'bg-success' : 'bg-secondary'); ?>">
                    <?php echo e($subscriber->is_active ? 'Active' : 'Inactive'); ?>

                </span>
            </td>
            <td><?php echo e($subscriber->created_at?->format('d M Y, h:i A')); ?></td>
        </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tbody>
</table>
<?php else: ?>
<div class="text-center py-5">
    <h5>No subscribers found</h5>
    <p class="text-muted mb-0">New newsletter subscribers will appear here.</p>
</div>
<?php endif; ?>
<?php /**PATH C:\php-8.2.12\xampp\htdocs\purusham_gold_dev\resources\views\admin\subscribers\partials\table.blade.php ENDPATH**/ ?>