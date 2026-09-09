<?php if($customers->count()): ?>

<table class="table admin-table align-middle mb-0">

    <thead>
        <tr>
            <th>#</th>
            <th>Customer</th>
            <th>Mobile</th>
            <th>Orders</th>
            <th>Status</th>
            <th>Joined</th>
        </tr>
    </thead>

    <tbody>

    <?php $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $customer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

        <tr>
            <td>
                <?php echo e($customers->firstItem() + $loop->index); ?>

            </td>

            <td>
                <strong><?php echo e($customer->name); ?></strong>
                <small class="d-block text-muted">
                    <?php echo e($customer->email); ?>

                </small>
            </td>

            <td>
                <?php echo e($customer->mobile ?: 'Not provided'); ?>

            </td>

            <td>
                <?php echo e($customer->orders_count); ?>

            </td>

            <td>
                <span class="badge <?php echo e($customer->status ? 'bg-success' : 'bg-secondary'); ?>">
                    <?php echo e($customer->status ? 'Active' : 'Inactive'); ?>

                </span>
            </td>

            <td>
                <?php echo e($customer->created_at?->format('d M Y')); ?>

            </td>
        </tr>

    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    </tbody>

</table>

<?php else: ?>

<div class="text-center py-5">
    <h5>No customers found</h5>
    <p class="text-muted mb-0">
        Registered customers will appear here.
    </p>
</div>

<?php endif; ?>
<?php /**PATH C:\php-8.2.12\xampp\htdocs\purusham_gold_dev\resources\views\admin\customers\partials\table.blade.php ENDPATH**/ ?>