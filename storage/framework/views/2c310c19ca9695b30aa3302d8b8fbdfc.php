<?php $__env->startSection('title', 'SEO Settings | Admin Panel'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="mb-4">
        <h2 class="mb-1">SEO Settings</h2>
        <p class="text-muted mb-0">Manage the default SEO metadata used across the website.</p>
    </div>

    <div class="admin-card">
        <form id="seoForm">
            <?php echo csrf_field(); ?>

            <div class="row g-4">
                <div class="col-12">
                    <label for="siteTitle" class="form-label">Site Title</label>
                    <input type="text" id="siteTitle" name="site_title" class="form-control" maxlength="255" value="<?php echo e(old('site_title', $seo->get('site_title', 'Purusham Gold'))); ?>" required>
                </div>

                <div class="col-12">
                    <label for="siteMetaDescription" class="form-label">Meta Description</label>
                    <textarea id="siteMetaDescription" name="site_meta_description" class="form-control" rows="3" maxlength="500"><?php echo e(old('site_meta_description', $seo->get('site_meta_description'))); ?></textarea>
                </div>

                <div class="col-12">
                    <label for="siteMetaKeywords" class="form-label">Meta Keywords</label>
                    <input type="text" id="siteMetaKeywords" name="site_meta_keywords" class="form-control" maxlength="1000" value="<?php echo e(old('site_meta_keywords', $seo->get('site_meta_keywords'))); ?>" placeholder="ayurvedic wellness, men's vitality, purusham gold">
                </div>

                <div class="col-12 col-md-6">
                    <label for="siteOgTitle" class="form-label">OG Title</label>
                    <input type="text" id="siteOgTitle" name="site_og_title" class="form-control" maxlength="255" value="<?php echo e(old('site_og_title', $seo->get('site_og_title'))); ?>">
                </div>

                <div class="col-12 col-md-6">
                    <label for="siteOgImage" class="form-label">OG Image URL</label>
                    <input type="url" id="siteOgImage" name="site_og_image" class="form-control" maxlength="500" value="<?php echo e(old('site_og_image', $seo->get('site_og_image'))); ?>" placeholder="https://example.com/images/og-image.jpg">
                </div>

                <div class="col-12">
                    <label for="siteOgDescription" class="form-label">OG Description</label>
                    <textarea id="siteOgDescription" name="site_og_description" class="form-control" rows="3" maxlength="500"><?php echo e(old('site_og_description', $seo->get('site_og_description'))); ?></textarea>
                </div>

                <div class="col-12 col-md-6">
                    <label for="siteCanonicalUrl" class="form-label">Canonical URL</label>
                    <input type="url" id="siteCanonicalUrl" name="site_canonical_url" class="form-control" maxlength="500" value="<?php echo e(old('site_canonical_url', $seo->get('site_canonical_url'))); ?>" placeholder="https://example.com">
                </div>

                <div class="col-12 col-md-6">
                    <label for="siteRobots" class="form-label">Robots</label>
                    <select id="siteRobots" name="site_robots" class="form-select" required>
                        <?php $__currentLoopData = ['index,follow', 'noindex,follow', 'index,nofollow', 'noindex,nofollow']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $robots): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($robots); ?>" <?php if(old('site_robots', $seo->get('site_robots', 'index,follow')) === $robots): echo 'selected'; endif; ?>><?php echo e($robots); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
            </div>

            <div class="text-end mt-4">
                <button type="submit" class="btn btn-gold" id="saveSeoBtn">
                    <i class="bi bi-check2"></i> Save SEO Settings
                </button>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
$('#seoForm').on('submit', function (event) {
    event.preventDefault();

    const button = $('#saveSeoBtn');
    button.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span> Saving...');

    $.ajax({
        url: "<?php echo e(route('admin.seo.update')); ?>",
        type: 'POST',
        data: $(this).serialize(),
        success: function (response) {
            showToast(response.success ? 'success' : 'error', response.message);
        },
        error: function (xhr) {
            showToast('error', xhr.responseJSON?.message || 'Unable to save SEO settings.');
        },
        complete: function () {
            button.prop('disabled', false).html('<i class="bi bi-check2"></i> Save SEO Settings');
        }
    });
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.admin.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\php-8.2.12\xampp\htdocs\purusham_gold_dev\resources\views\admin\seo\index.blade.php ENDPATH**/ ?>