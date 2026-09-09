<?php if($products->count()): ?>

<table class="table table-dark table-hover align-middle mb-0">

    <thead>
        <tr>

            <th width="70">
                #
            </th>

            <th>
                Product
            </th>

            <th>
                Slug
            </th>

            <th>
                Status
            </th>

            <th width="180">
                Created
            </th>

            <th width="180" class="text-end">
                Actions
            </th>

        </tr>
    </thead>


    <tbody>

        <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

        <tr>

            <td>
                <?php echo e($products->firstItem() + $loop->index); ?>

            </td>


            <td>

                <div class="d-flex align-items-center gap-3">

                    <?php if($product->featured_image): ?>

                        <img
                            src="<?php echo e(asset('storage/' . $product->featured_image)); ?>"
                            alt="<?php echo e($product->name); ?>"
                            width="55"
                            height="55"
                            class="rounded object-fit-contain"
                        >

                    <?php else: ?>

                        <div
                            class="bg-secondary rounded d-flex align-items-center justify-content-center"
                            style="width:55px;height:55px;"
                        >
                            —
                        </div>

                    <?php endif; ?>


                    <div>

                        <div class="fw-semibold">
                            <?php echo e($product->name); ?>

                        </div>

                        <?php if($product->short_description): ?>

                            <small class="text-muted">
                                <?php echo e(\Illuminate\Support\Str::limit($product->short_description, 50)); ?>

                            </small>

                        <?php endif; ?>

                    </div>

                </div>

            </td>


            <td>
                <small>
                    <?php echo e($product->slug); ?>

                </small>
            </td>


            <td>

                <?php
                    $status = $product->status;
                ?>

                <?php if($status === 'active'): ?>
                    <span class="badge bg-success">
                        Active
                    </span>
                <?php elseif($status === 'coming_soon'): ?>
                    <span class="badge bg-warning text-dark">
                        Coming Soon
                    </span>
                <?php else: ?>
                    <span class="badge bg-secondary">
                        Inactive
                    </span>
                <?php endif; ?>

            </td>


            <td>
                <?php echo e($product->created_at?->format('d M Y')); ?>

            </td>


            <td class="text-end">

                <?php if(auth('admin')->user()?->hasPermission('products.edit')): ?>
                <a
                    href="<?php echo e(route('admin.products.edit', $product)); ?>"
                    class="btn btn-sm btn-outline-light"
                >
                    Edit
                </a>
                <?php endif; ?>

                <?php if(auth('admin')->user()?->hasPermission('products.delete')): ?>
                <button
                    type="button"
                    class="btn btn-sm btn-outline-danger"
                    onclick="deleteProduct(<?php echo e($product->id); ?>)"
                >
                    Delete
                </button>
                <?php endif; ?>

            </td>

        </tr>

        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    </tbody>

</table>

<?php else: ?>

<div class="text-center py-5">

    <h5>
        No products found
    </h5>

    <p class="text-muted mb-3">
        Add your first Purusham Gold product.
    </p>

    <a
        href="<?php echo e(route('admin.products.create')); ?>"
        class="btn btn-gold"
    >
        Add Product
    </a>

</div>

<?php endif; ?>
<?php /**PATH C:\php-8.2.12\xampp\htdocs\purusham_gold_dev\resources\views\admin\products\partials\table.blade.php ENDPATH**/ ?>