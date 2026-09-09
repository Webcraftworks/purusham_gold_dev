<?php
    $announcementValue = \App\Models\Setting::where('key', 'announcement_bar')->value('value');
    $announcements = collect(preg_split('/\r\n|\r|\n/', (string) $announcementValue))
        ->map(fn ($message) => trim($message))
        ->filter()
        ->values();

    if ($announcements->isEmpty()) {
        $announcements = collect([
            'Exclusive offers available on selected products',
            'Free shipping on eligible orders',
            'Secure checkout and reliable delivery',
        ]);
    }
?>

<div class="pg-announcement-bar" role="status">
    <div class="pg-announcement-track">
        <div class="pg-announcement-group">
            <?php for($copy = 0; $copy < 2; $copy++): ?>
                <?php $__currentLoopData = $announcements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $announcement): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <span>
                        <i class="bi bi-stars"></i>
                        <?php echo e($announcement); ?>

                    </span>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endfor; ?>
        </div>

        <div class="pg-announcement-group" aria-hidden="true">
            <?php for($copy = 0; $copy < 2; $copy++): ?>
                <?php $__currentLoopData = $announcements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $announcement): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <span>
                        <i class="bi bi-stars"></i>
                        <?php echo e($announcement); ?>

                    </span>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endfor; ?>
        </div>
    </div>
</div><?php /**PATH C:\php-8.2.12\xampp\htdocs\purusham_gold_dev\resources\views\frontend\partials\announcement-bar.blade.php ENDPATH**/ ?>