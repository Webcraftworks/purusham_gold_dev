<?php if($blogs->count()): ?>
<table class="table admin-table align-middle mb-0">
    <thead>
        <tr>
            <th>Blog</th>
            <th>Category</th>
            <th>Status</th>
            <th>Published</th>
            <th class="text-end">Actions</th>
        </tr>
    </thead>
    <tbody>
    <?php $__currentLoopData = $blogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $blog): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <tr>
            <td>
                <strong><?php echo e($blog->title); ?></strong>
                <small class="d-block text-muted"><?php echo e($blog->slug); ?></small>
            </td>
            <td><?php echo e($blog->category?->name ?? 'Uncategorized'); ?></td>
            <td>
                <span class="badge <?php echo e($blog->status ? 'bg-success' : 'bg-secondary'); ?>">
                    <?php echo e($blog->status ? 'Published' : 'Draft'); ?>

                </span>
            </td>
            <td><?php echo e($blog->published_at?->format('d M Y') ?? 'Not published'); ?></td>
            <td class="text-end">
                <?php if(auth('admin')->user()?->hasPermission('blogs.edit')): ?>
                <button type="button" class="btn btn-sm btn-outline-light edit-blog"
                        data-blog='<?php echo json_encode($blog, 15, 512) ?>'>Edit</button>
                <?php endif; ?>
                <?php if(auth('admin')->user()?->hasPermission('blogs.delete')): ?>
                <button type="button" class="btn btn-sm btn-outline-danger delete-blog"
                        data-url="<?php echo e(route('admin.blogs.destroy', $blog)); ?>">Delete</button>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tbody>
</table>
<?php else: ?>
<div class="text-center py-5">
    <h5>No blogs found</h5>
    <p class="text-muted mb-0">Create your first blog article.</p>
</div>
<?php endif; ?>
<?php /**PATH C:\php-8.2.12\xampp\htdocs\purusham_gold_dev\resources\views\admin\blogs\partials\table.blade.php ENDPATH**/ ?>