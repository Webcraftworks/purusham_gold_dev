<?php $__env->startSection('title', '404 | Admin Panel'); ?>

<?php $__env->startSection('content'); ?>
<div class="admin-error-page">
    <div class="admin-error-panel">
        <img
            src="<?php echo e(asset('assets/frontend/images/favicon.png')); ?>"
            alt="Purusham Gold"
            class="admin-error-logo"
        >

        <div class="admin-error-code">404</div>
        <span class="admin-error-kicker">ADMIN PANEL</span>
        <h1>Page not found</h1>
        <p>This admin page does not exist or you do not have permission to access it.</p>

        
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<style>
.admin-error-page {
    min-height: calc(100vh - 100px);
    display: grid;
    place-items: center;
    padding: 48px 20px;
    background:
        radial-gradient(circle at 50% 35%, rgba(212, 164, 60, .12), transparent 34%),
        #080808;
}

.admin-error-panel {
    width: min(100%, 620px);
    padding: 54px 30px;
    text-align: center;
    border: 1px solid rgba(212, 164, 60, .28);
    background: #101010;
    box-shadow: 0 24px 80px rgba(0, 0, 0, .42);
}

.admin-error-logo {
    width: 72px;
    height: 72px;
    object-fit: contain;
    margin-bottom: 22px;
    filter: drop-shadow(0 0 14px rgba(212, 164, 60, .2));
}

.admin-error-code {
    color: #f0cf70;
    font-size: clamp(92px, 18vw, 170px);
    line-height: .8;
    font-weight: 900;
}

.admin-error-kicker {
    display: block;
    margin-top: 26px;
    color: #d4a43c;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: .2em;
}

.admin-error-panel h1 {
    margin: 12px 0;
    color: #fff;
    font-size: 30px;
}

.admin-error-panel p {
    max-width: 430px;
    margin: 0 auto 28px;
    color: #a99562;
    line-height: 1.7;
}
</style>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.admin.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\php-8.2.12\xampp\htdocs\purusham_gold_dev\resources\views\errors\admin-404.blade.php ENDPATH**/ ?>