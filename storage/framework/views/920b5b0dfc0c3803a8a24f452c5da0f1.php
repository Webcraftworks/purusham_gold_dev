<?php $__env->startSection('title', $blog->meta_title ?: $blog->title . ' | Purusham Gold'); ?>
<?php $__env->startSection('meta_description', $blog->meta_description ?: $blog->excerpt); ?>
<?php $__env->startSection('meta_keywords', $blog->meta_keywords); ?>
<?php $__env->startSection('og_title', $blog->og_title ?: $blog->meta_title ?: $blog->title); ?>
<?php $__env->startSection('og_description', $blog->og_description ?: $blog->meta_description ?: $blog->excerpt); ?>
<?php $__env->startSection('og_image', $blog->og_image ? asset('storage/' . ltrim($blog->og_image, '/')) : ''); ?>
<?php $__env->startSection('canonical_url', $blog->canonical_url ?: url()->current()); ?>
<?php $__env->startSection('robots', $blog->robots ?: 'index,follow'); ?>

<?php $__env->startSection('content'); ?>
 
<section class="page-hero">
    <div class="container">
        <div class="pg-faq-hero-inner">

            <span class="pg-faq-kicker">
                PURUSHAM GOLD
            </span>

            <h1 style="font-size: 2rem;"><?php echo e($blog->title); ?></h1>

            <p>
                <span><?php echo e($blog->category?->name ?? 'Wellness'); ?></span>
                <time datetime="<?php echo e($blog->published_at?->toDateString()); ?>">
                    <?php echo e($blog->published_at?->format('d M Y')); ?>

                </time>
            </p>

        </div>
    </div>
</section>
<section class="pg-blog-article">
    <div class="container">
        <div class="pg-blog-article-wrap">
            <div class="pg-blog-article-meta mb-3">
                <span><?php echo e($blog->category?->name ?? 'Wellness'); ?></span>
                <time datetime="<?php echo e($blog->published_at?->toDateString()); ?>">
                    <?php echo e($blog->published_at?->format('d M Y')); ?>

                </time>
            </div>

            <?php if($blog->featured_image): ?>
                <img
                    src="<?php echo e(asset('storage/' . ltrim($blog->featured_image, '/'))); ?>"
                    alt="<?php echo e($blog->title); ?>"
                    class="pg-blog-article-image"
                >
            <?php endif; ?>

            <?php if($blog->excerpt): ?>
                <p class="pg-blog-article-excerpt"><?php echo e($blog->excerpt); ?></p>
            <?php endif; ?>

            <div class="pg-blog-article-content">
                <?php echo $blog->content; ?>

            </div>

            <a href="<?php echo e(route('blogs.index')); ?>" class="btn btn-gold mt-4">
                <i class="bi bi-arrow-left"></i> Back to Blogs
            </a>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.frontend.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\php-8.2.12\xampp\htdocs\purusham_gold_dev\resources\views\frontend\blogs\show.blade.php ENDPATH**/ ?>