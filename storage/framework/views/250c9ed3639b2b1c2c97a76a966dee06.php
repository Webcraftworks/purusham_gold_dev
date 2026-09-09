<?php $__env->startSection('title', 'Blogs | Purusham Gold'); ?>

<?php $__env->startSection('content'); ?>
 
    <section class="page-hero">
        <div class="container">
            <div class="pg-faq-hero-inner">

                <span class="pg-faq-kicker">
                   PURUSHAM GOLD JOURNAL
                </span>

                <h1>Wellness Insights</h1>

                <p>
                    Practical herbal wellness knowledge for your everyday vitality.
                </p>

            </div>
        </div>
    </section>
<section class="pg-blog-page">
    <div class="container">

        <div class="row g-4">
            <?php $__empty_1 = true; $__currentLoopData = $blogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $blog): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="col-12 col-md-6 col-lg-4">
                    <?php echo $__env->make('frontend.blogs.partials.card', compact('blog'), array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="col-12">
                    <div class="pg-blog-empty">No published articles yet.</div>
                </div>
            <?php endif; ?>
        </div>

        <?php if($blogs->hasPages()): ?>
            <div class="pg-blog-pagination">
                <?php echo e($blogs->links()); ?>

            </div>
        <?php endif; ?>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.frontend.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\php-8.2.12\xampp\htdocs\purusham_gold_dev\resources\views/frontend/blogs/index.blade.php ENDPATH**/ ?>