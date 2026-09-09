<?php if($reviews->count()): ?>

<table class="table admin-table align-middle mb-0">

    <thead>
        <tr>
            <th>Customer</th>
            <th>Product</th>
            <th>Rating</th>
            <th>Review</th>
            <th>Status</th>
            <th>Date</th>
            <th class="text-end">Action</th>
        </tr>
    </thead>

    <tbody>

    <?php $__currentLoopData = $reviews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $review): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

        <tr>
            <td>
                <strong><?php echo e($review->name); ?></strong>
                <?php if($review->email): ?>
                    <small class="d-block text-muted"><?php echo e($review->email); ?></small>
                <?php endif; ?>
            </td>

            <td><?php echo e($review->product?->name ?? 'Deleted product'); ?></td>

            <td>
                <span class="review-rating">
                    <?php echo e(str_repeat('*', $review->rating)); ?>

                </span>
                <small class="d-block text-muted"><?php echo e($review->rating); ?>/5</small>
            </td>

            <td class="review-content">
                <?php echo e(\Illuminate\Support\Str::limit($review->review, 100)); ?>

            </td>

            <td>
                <span class="badge <?php echo e($review->is_approved ? 'bg-success' : 'bg-warning'); ?>">
                    <?php echo e($review->is_approved ? 'Approved' : 'Pending'); ?>

                </span>
            </td>

            <td><?php echo e($review->created_at?->format('d M Y')); ?></td>

            <td class="text-end">
                <?php if(auth('admin')->user()?->hasPermission('reviews.edit')): ?>
                <button
                    type="button"
                    class="btn btn-sm <?php echo e($review->is_approved ? 'btn-outline-danger' : 'btn-gold'); ?> toggle-review-approval"
                    data-url="<?php echo e(route('admin.reviews.toggle-approval', $review)); ?>"
                >
                    <?php echo e($review->is_approved ? 'Unapprove' : 'Approve'); ?>

                </button>
                <?php endif; ?>
            </td>
        </tr>

    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    </tbody>

</table>

<?php else: ?>

<div class="text-center py-5">
    <h5>No reviews found</h5>
    <p class="text-muted mb-0">Customer reviews will appear here.</p>
</div>

<?php endif; ?>
<?php /**PATH C:\php-8.2.12\xampp\htdocs\purusham_gold_dev\resources\views/admin/reviews/partials/table.blade.php ENDPATH**/ ?>