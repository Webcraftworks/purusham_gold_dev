<?php if($products->hasPages()): ?>
    <nav class="pg-products-pagination" aria-label="Products pagination">
        <ul class="pagination justify-content-center mb-0">

            
            <?php if($products->onFirstPage()): ?>
                <li class="page-item disabled">
                    <span class="page-link">
                        <i class="bi bi-chevron-left"></i>
                    </span>
                </li>
            <?php else: ?>
                <li class="page-item">
                    <a
                        class="page-link"
                        href="<?php echo e($products->previousPageUrl()); ?>"
                    >
                        <i class="bi bi-chevron-left"></i>
                    </a>
                </li>
            <?php endif; ?>

            
            <?php $__currentLoopData = $products->getUrlRange(1, $products->lastPage()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if($page == $products->currentPage()): ?>
                    <li class="page-item active">
                        <span class="page-link">
                            <?php echo e($page); ?>

                        </span>
                    </li>
                <?php else: ?>
                    <li class="page-item">
                        <a
                            class="page-link"
                            href="<?php echo e($url); ?>"
                        >
                            <?php echo e($page); ?>

                        </a>
                    </li>
                <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            
            <?php if($products->hasMorePages()): ?>
                <li class="page-item">
                    <a
                        class="page-link"
                        href="<?php echo e($products->nextPageUrl()); ?>"
                    >
                        <i class="bi bi-chevron-right"></i>
                    </a>
                </li>
            <?php else: ?>
                <li class="page-item disabled">
                    <span class="page-link">
                        <i class="bi bi-chevron-right"></i>
                    </span>
                </li>
            <?php endif; ?>

        </ul>
    </nav>
<?php endif; ?>
<?php /**PATH C:\php-8.2.12\xampp\htdocs\purusham_gold_dev\resources\views\frontend\products\partials\pagination.blade.php ENDPATH**/ ?>