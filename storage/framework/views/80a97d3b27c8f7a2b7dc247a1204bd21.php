<?php if($orders->hasPages()): ?>

<div class="admin-pagination d-flex justify-content-between align-items-center">

    <div class="text-muted small">

        Showing
        <?php echo e($orders->firstItem()); ?>

        -
        <?php echo e($orders->lastItem()); ?>


        of

        <?php echo e($orders->total()); ?>


        orders

    </div>

    <nav aria-label="Order pagination">
        <ul class="pagination justify-content-end mb-0">
            <?php
                $pageLinks = $orders->getUrlRange(1, $orders->lastPage());
            ?>

            <?php if($orders->onFirstPage()): ?>
                <li class="page-item disabled">
                    <span class="page-link">Previous</span>
                </li>
            <?php else: ?>
                <li class="page-item">
                    <a class="page-link" href="<?php echo e($orders->previousPageUrl()); ?>">Previous</a>
                </li>
            <?php endif; ?>

            <?php $__currentLoopData = $pageLinks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if($page == $orders->currentPage()): ?>
                    <li class="page-item active">
                        <span class="page-link"><?php echo e($page); ?></span>
                    </li>
                <?php else: ?>
                    <li class="page-item">
                        <a class="page-link" href="<?php echo e($url); ?>"><?php echo e($page); ?></a>
                    </li>
                <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            <?php if($orders->hasMorePages()): ?>
                <li class="page-item">
                    <a class="page-link" href="<?php echo e($orders->nextPageUrl()); ?>">Next</a>
                </li>
            <?php else: ?>
                <li class="page-item disabled">
                    <span class="page-link">Next</span>
                </li>
            <?php endif; ?>
        </ul>
    </nav>

</div>

<?php endif; ?>
<?php /**PATH C:\php-8.2.12\xampp\htdocs\purusham_gold_dev\resources\views/admin/orders/partials/pagination.blade.php ENDPATH**/ ?>