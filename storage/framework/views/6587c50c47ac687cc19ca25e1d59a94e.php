<?php if($orders->count()): ?>

<div class="table-responsive">

    <table class="table admin-table align-middle mb-0">

        <thead>

            <tr>
                <th>Order</th>
                <th>Customer</th>
                <th>Amount</th>
                <th>Payment</th>
                <th>Status</th>
                <th>Date</th>
                <th class="text-end">Action</th>
            </tr>

        </thead>

        <tbody>

        <?php $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

            <tr>

                <td>

                    <strong>
                        #<?php echo e($order->order_number); ?>

                    </strong>

                </td>


                <td>

                    <div>
                        <?php echo e($order->user->name ?? 'Guest'); ?>

                    </div>

                    <?php if($order->user?->email): ?>

                        <small class="text-muted">
                            <?php echo e($order->user->email); ?>

                        </small>

                    <?php endif; ?>

                </td>


                <td>

                    <strong>
                        ₹<?php echo e(number_format($order->total_amount, 2)); ?>

                    </strong>

                </td>


                <td>

                    <span class="badge bg-secondary">
                        <?php echo e(ucfirst($order->payment_method)); ?>

                    </span>

                    <br>

                    <small class="
                        <?php echo e($order->payment_status === 'paid'
                            ? 'text-success'
                            : 'text-warning'); ?>

                    ">
                        <?php echo e(ucfirst($order->payment_status)); ?>

                    </small>

                </td>


                <td>

                    <?php

                        $statusClass = match($order->status) {

                            'pending' =>
                                'bg-warning text-dark',

                            'confirmed' =>
                                'bg-info text-dark',

                            'processing' =>
                                'bg-primary',

                            'shipped' =>
                                'bg-secondary',

                            'delivered' =>
                                'bg-success',

                            'cancelled' =>
                                'bg-danger',

                            default =>
                                'bg-secondary',

                        };

                        $statusStyle = match($order->status) {
                            'pending' => 'background: rgba(216,172,88,.18) !important; border: 1px solid #d8ac58 !important; color: #f0c978 !important;',
                            'confirmed' => 'background: rgba(114,169,198,.18) !important; border: 1px solid #72a9c6 !important; color: #a8d8ec !important;',
                            'processing' => 'background: rgba(154,131,196,.18) !important; border: 1px solid #9a83c4 !important; color: #d0c1ed !important;',
                            'shipped' => 'background: rgba(212,164,60,.18) !important; border: 1px solid #d4a43c !important; color: #e8c46a !important;',
                            'delivered' => 'background: rgba(108,191,132,.18) !important; border: 1px solid #6cbf84 !important; color: #a8e1b7 !important;',
                            'cancelled' => 'background: rgba(187,107,107,.18) !important; border: 1px solid #bb6b6b !important; color: #e5aaaa !important;',
                            default => 'background: rgba(128,128,128,.18) !important; border: 1px solid #888 !important; color: #ddd !important;',
                        };

                    ?>

                    <span class="badge order-status-badge order-status-<?php echo e($order->status); ?> <?php echo e($statusClass); ?>" style="<?php echo e($statusStyle); ?>">
                        <?php echo e(ucfirst($order->status)); ?>

                    </span>

                </td>


                <td>

                    <?php echo e($order->created_at->format('d M Y')); ?>


                    <br>

                    <small class="text-muted">
                        <?php echo e($order->created_at->format('h:i A')); ?>

                    </small>

                </td>


                <td class="text-end">

                   <a
                        href="<?php echo e(route('admin.orders.show', $order)); ?>"
                        class="btn btn-sm btn-outline-light"
                    >
                        View
                    </a>
                    <?php if(auth('admin')->user()?->hasPermission('orders.view')): ?>
                    <?php if(auth('admin')->user()?->hasPermission('orders.invoice')): ?>
                    <a
                        href="<?php echo e(route('admin.orders.invoice', $order)); ?>"
                        class="btn btn-sm btn-gold"
                        title="Download invoice"
                    >
                        <i class="bi bi-download"></i>
                    </a>
                    <?php endif; ?>
                    <?php endif; ?>

                </td>

            </tr>

        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        </tbody>

    </table>

</div>

<?php else: ?>

<div class="text-center py-5">

    <div class="fs-1 mb-3">
        📦
    </div>

    <h5>
        No Orders Found
    </h5>

    <p class="text-muted mb-0">
        No orders match your current filters.
    </p>

</div>

<?php endif; ?>
<?php /**PATH C:\php-8.2.12\xampp\htdocs\purusham_gold_dev\resources\views/admin/orders/partials/table.blade.php ENDPATH**/ ?>