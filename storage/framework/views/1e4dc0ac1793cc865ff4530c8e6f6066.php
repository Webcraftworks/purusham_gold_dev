<?php if($coupons->hasPages()): ?>
    <nav aria-label="Coupon pagination">
        <ul class="pagination pagination-sm justify-content-end mb-0">

            
            <?php if($coupons->onFirstPage()): ?>
                <li class="page-item disabled">
                    <span class="page-link">Previous</span>
                </li>
            <?php else: ?>
                <li class="page-item">
                    <a href="<?php echo e($coupons->previousPageUrl()); ?>"
                       class="page-link ajax-pagination">
                        Previous
                    </a>
                </li>
            <?php endif; ?>

            
            <?php $__currentLoopData = $coupons->getUrlRange(1, $coupons->lastPage()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if($page == $coupons->currentPage()): ?>
                    <li class="page-item active">
                        <span class="page-link"><?php echo e($page); ?></span>
                    </li>
                <?php else: ?>
                    <li class="page-item">
                        <a href="<?php echo e($url); ?>"
                           class="page-link ajax-pagination">
                            <?php echo e($page); ?>

                        </a>
                    </li>
                <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            
            <?php if($coupons->hasMorePages()): ?>
                <li class="page-item">
                    <a href="<?php echo e($coupons->nextPageUrl()); ?>"
                       class="page-link ajax-pagination">
                        Next
                    </a>
                </li>
            <?php else: ?>
                <li class="page-item disabled">
                    <span class="page-link">Next</span>
                </li>
            <?php endif; ?>

        </ul>
    </nav>
<?php endif; ?>
<?php /**PATH C:\php-8.2.12\xampp\htdocs\purusham_gold_dev\resources\views/admin/coupons/partials/pagination.blade.php ENDPATH**/ ?>