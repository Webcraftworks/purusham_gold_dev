<article class="pg-blog-card">
    <a href="<?php echo e(route('blogs.show', $blog->slug)); ?>" class="pg-blog-card-image">
        <?php if($blog->featured_image): ?>
            <img src="<?php echo e(asset('storage/' . ltrim($blog->featured_image, '/'))); ?>" alt="<?php echo e($blog->title); ?>" loading="lazy">
        <?php else: ?>
            <div class="pg-blog-card-placeholder">
                <i class="bi bi-journal-richtext"></i>
            </div>
        <?php endif; ?>
    </a>

    <div class="pg-blog-card-content">
        <div class="pg-blog-meta">
            <span><?php echo e($blog->category?->name ?? 'Wellness'); ?></span>
            <time datetime="<?php echo e($blog->published_at?->toDateString()); ?>">
                <?php echo e($blog->published_at?->format('d M Y')); ?>

            </time>
        </div>

        <h3>
            <a href="<?php echo e(route('blogs.show', $blog->slug)); ?>"><?php echo e($blog->title); ?></a>
        </h3>

        <p>
            <?php echo e(\Illuminate\Support\Str::limit($blog->excerpt ?: strip_tags($blog->content), 120)); ?>

        </p>

        <a href="<?php echo e(route('blogs.show', $blog->slug)); ?>" class="pg-blog-read-link">
            Read Article <i class="bi bi-arrow-up-right"></i>
        </a>
    </div>
</article>
<?php /**PATH C:\php-8.2.12\xampp\htdocs\purusham_gold_dev\resources\views/frontend/blogs/partials/card.blade.php ENDPATH**/ ?>