<table class="table table-dark table-hover align-middle mb-0">

    <thead>
        <tr>

            <th>
                #
            </th>

            <th>
                Coupon Code
            </th>

            <th>
                Discount
            </th>

            <th>
                Minimum Order
            </th>

            <th>
                Usage
            </th>

            <th>
                Validity
            </th>

            <th>
                Status
            </th>

            <th class="text-end">
                Action
            </th>

        </tr>
    </thead>


    <tbody>

        <?php $__empty_1 = true; $__currentLoopData = $coupons; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $coupon): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

            <?php

                $isExpired =
                    $coupon->expiry_date &&
                    $coupon->expiry_date->isPast();

            ?>

            <tr>

                <td>
                    <?php echo e($coupons->firstItem() + $loop->index); ?>

                </td>


                <td>

                    <div class="fw-semibold text-gold">
                        <?php echo e($coupon->code); ?>

                    </div>

                    <?php if($coupon->first_order_only): ?>

                        <small class="text-muted">
                            First order only
                        </small>

                    <?php endif; ?>

                </td>


                <td>

                    <?php if($coupon->discount_type === 'percentage'): ?>

                        <span class="fw-semibold">
                            <?php echo e(number_format($coupon->discount_value, 2)); ?>%
                        </span>

                        <?php if($coupon->maximum_discount): ?>

                            <small class="d-block text-muted">
                                Max ₹<?php echo e(number_format($coupon->maximum_discount, 2)); ?>

                            </small>

                        <?php endif; ?>

                    <?php else: ?>

                        <span class="fw-semibold">
                            ₹<?php echo e(number_format($coupon->discount_value, 2)); ?>

                        </span>

                    <?php endif; ?>

                </td>


                <td>
                    ₹<?php echo e(number_format($coupon->minimum_order_amount ?? 0, 2)); ?>

                </td>


                <td>

                    <?php echo e($coupon->used_count); ?>


                    <?php if($coupon->usage_limit): ?>

                        / <?php echo e($coupon->usage_limit); ?>


                    <?php else: ?>

                        / Unlimited

                    <?php endif; ?>

                </td>


                <td>

                    <?php if($coupon->start_date): ?>

                        <small class="d-block">
                            From:
                            <?php echo e($coupon->start_date->format('d M Y H:i')); ?>

                        </small>

                    <?php endif; ?>


                    <?php if($coupon->expiry_date): ?>

                        <small
                            class="
                                d-block
                                <?php echo e($isExpired ? 'text-danger' : 'text-muted'); ?>

                            "
                        >
                            Until:
                            <?php echo e($coupon->expiry_date->format('d M Y H:i')); ?>

                        </small>

                    <?php else: ?>

                        <small class="text-muted">
                            No expiry
                        </small>

                    <?php endif; ?>

                </td>


                <td>

                    <?php
                        $now = now();

                        if (! $coupon->is_active) {
                            $status = 'Inactive';
                            $statusClass = 'bg-secondary';
                        } elseif ($coupon->start_date && $now->lt($coupon->start_date)) {
                            $status = 'Scheduled';
                            $statusClass = 'bg-warning text-dark';
                        } elseif ($coupon->expiry_date && $now->gt($coupon->expiry_date)) {
                            $status = 'Expired';
                            $statusClass = 'bg-danger';
                        } else {
                            $status = 'Active';
                            $statusClass = 'bg-success';
                        }
                    ?>

                    <span class="badge <?php echo e($statusClass); ?>">
                        <?php echo e($status); ?>

                    </span>

                </td>


                <td class="text-end">

                    <div class="d-flex justify-content-end gap-2">

                        <?php if(auth('admin')->user()?->hasPermission('coupons.edit')): ?>
                        <a
                            href="<?php echo e(route('admin.coupons.edit', $coupon)); ?>"
                            class="btn btn-sm btn-outline-light"
                        >
                            Edit
                        </a>
                        <?php endif; ?>


                        <?php if(!$isExpired && auth('admin')->user()?->hasPermission('coupons.toggle_status')): ?>

                            <button
                                type="button"
                                class="btn btn-sm toggle-coupon-status
                                    <?php echo e($coupon->is_active
                                        ? 'btn-outline-danger'
                                        : 'btn-outline-success'); ?>"
                                data-url="<?php echo e(route('admin.coupons.toggle-status', $coupon)); ?>"
                            >

                                <?php echo e($coupon->is_active
                                    ? 'Disable'
                                    : 'Enable'); ?>


                            </button>

                        <?php endif; ?>

                    </div>

                </td>

            </tr>

        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

            <tr>

                <td
                    colspan="8"
                    class="text-center py-5 text-muted"
                >
                    No coupons found.
                </td>

            </tr>

        <?php endif; ?>

    </tbody>

</table>
<?php /**PATH C:\php-8.2.12\xampp\htdocs\purusham_gold_dev\resources\views\admin\coupons\partials\table.blade.php ENDPATH**/ ?>