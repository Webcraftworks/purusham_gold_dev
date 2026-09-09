<div class="pg-review-marquee-item">
    <div class="pg-review-card">
        <div class="pg-review-top">
            <div class="pg-review-avatar">
                <?php if($review->image): ?>
                    <?php if($review->media_type === 'video' || (!$review->media_type && \Illuminate\Support\Str::endsWith(strtolower($review->image), ['.mp4', '.mov', '.webm', '.avi']))): ?>
                        <video src="<?php echo e(asset('storage/' . $review->image)); ?>" muted playsinline preload="metadata" aria-label="Review video by <?php echo e($review->name); ?>"></video>
                    <?php else: ?>
                        <img src="<?php echo e(asset('storage/' . $review->image)); ?>" alt="<?php echo e($review->name); ?>">
                    <?php endif; ?>
                <?php else: ?>
                    <?php echo e(strtoupper(substr($review->name, 0, 1))); ?>

                <?php endif; ?>
            </div>

            <div>
                <h3><?php echo e($review->name); ?></h3>
                <span class="pg-review-product">
                    <?php echo e($review->product->name ?? 'Purusham Gold'); ?>

                </span>
            </div>
        </div>

        <div class="pg-review-stars">
            <?php for($i = 1; $i <= 5; $i++): ?>
                <i class="bi bi-star-fill" style="<?php echo e($i <= $review->rating ? '' : 'opacity:.25;'); ?>"></i>
            <?php endfor; ?>
        </div>

        <p class="pg-review-text">“<?php echo e(\Illuminate\Support\Str::limit($review->review, 100)); ?>”</p>

        <div class="pg-review-footer">
            <span><i class="bi bi-patch-check-fill"></i> Verified Review</span>
            <span><?php echo e($review->created_at->format('d M Y')); ?></span>
        </div>
    </div>
</div>
<?php /**PATH C:\php-8.2.12\xampp\htdocs\purusham_gold_dev\resources\views/frontend/partials/review-card.blade.php ENDPATH**/ ?>