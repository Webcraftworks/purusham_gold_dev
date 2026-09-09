<?php $__env->startSection('title', 'Blogs | Admin Panel'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h2 class="mb-1">Blogs</h2>
            <p class="text-muted mb-0">Create and manage wellness articles.</p>
        </div>
        <div class="d-flex align-items-center gap-3">
            <span class="admin-page-count" id="blogTotal">Loading blogs...</span>
            <?php if(auth('admin')->user()?->hasPermission('blogs.add')): ?>
            <button type="button" class="btn btn-gold" id="showBlogForm">
                <i class="bi bi-plus-lg"></i> Add Blog
            </button>
            <?php endif; ?>
        </div>
    </div>

    <div class="admin-card mb-4" id="blogFormCard" style="display:none;">
        <div class="admin-section-title"><h5 id="blogFormTitle">Add Blog</h5></div>
        <form id="blogForm" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="blog_id" id="blogId">
            <div class="row g-3">
                <div class="col-12 col-md-8">
                    <label class="form-label" for="blogTitle">Title</label>
                    <input type="text" name="title" id="blogTitle" class="form-control" required>
                </div>
                <div class="col-12 col-md-4">
                    <label class="form-label" for="blogSlug">Slug</label>
                    <input type="text" name="slug" id="blogSlug" class="form-control" required>
                </div>
                <div class="col-12 col-md-4">
                    <label class="form-label" for="blogCategory">Category</label>
                    <select name="blog_category_id" id="blogCategory" class="form-select">
                        <option value="">Select Category</option>
                        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($category->id); ?>"><?php echo e($category->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="col-12 col-md-4">
                    <label class="form-label" for="blogStatus">Status</label>
                    <select name="status" id="blogStatus" class="form-select" required>
                        <option value="1">Published</option>
                        <option value="0">Draft</option>
                    </select>
                </div>
                <div class="col-12 col-md-4">
                    <label class="form-label" for="blogImage">Featured Image</label>
                    <input type="file" name="featured_image" id="blogImage" class="form-control" accept="image/*">
                </div>
                <div class="col-12">
                    <label class="form-label" for="blogExcerpt">Excerpt</label>
                    <textarea name="excerpt" id="blogExcerpt" class="form-control" rows="2"></textarea>
                </div>
                <div class="col-12">
                    <label class="form-label" for="blogContent">Content</label>
                    <textarea name="content" id="blogContent" class="form-control" rows="8" required></textarea>
                </div>
                <div class="col-12 d-flex justify-content-end gap-2">
                    <button type="button" class="btn btn-outline-light" id="cancelBlogForm">Cancel</button>
                    <button type="submit" class="btn btn-gold" id="saveBlogBtn">Save Blog</button>
                </div>
            </div>
        </form>
    </div>

    <div class="admin-card mb-4">
        <div class="row g-3 align-items-end">
            <div class="col-12 col-md-9">
                <label class="form-label" for="blogSearch">Search Blogs</label>
                <input type="search" id="blogSearch" class="form-control" placeholder="Search by title, slug or category...">
            </div>
            <div class="col-12 col-md-3">
                <label class="form-label" for="blogStatusFilter">Status</label>
                <select id="blogStatusFilter" class="form-select">
                    <option value="">All Blogs</option>
                    <option value="published">Published</option>
                    <option value="draft">Drafts</option>
                </select>
            </div>
        </div>
    </div>

    <div class="admin-card">
        <div id="blogTableWrapper"><div class="text-center py-5">Loading blogs...</div></div>
        <div id="blogPagination" class="mt-4"></div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
$(document).ready(function () {
    let searchTimer;
    loadBlogs();

    $('#showBlogForm').on('click', function () {
        $('#blogFormCard').slideDown(150);
        $('#blogTitle').trigger('focus');
    });

    $('#cancelBlogForm').on('click', resetBlogForm);

    $('#blogTitle').on('input', function () {
        if (!$('#blogId').val()) {
            $('#blogSlug').val($(this).val().toLowerCase().trim().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)/g, ''));
        }
    });

    $('#blogSearch').on('input', function () {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(function () { loadBlogs(1); }, 350);
    });

    $('#blogStatusFilter').on('change', function () { loadBlogs(1); });

    $(document).on('click', '#blogPagination a', function (e) {
        e.preventDefault();
        const url = new URL($(this).attr('href'));
        loadBlogs(url.searchParams.get('page') || 1);
    });

    $(document).on('click', '.edit-blog', function () {
        const blog = $(this).data('blog');
        $('#blogId').val(blog.id);
        $('#blogTitle').val(blog.title);
        $('#blogSlug').val(blog.slug);
        $('#blogCategory').val(blog.blog_category_id || '');
        $('#blogStatus').val(blog.status ? '1' : '0');
        $('#blogExcerpt').val(blog.excerpt || '');
        $('#blogContent').val(blog.content);
        $('#blogFormTitle').text('Edit Blog');
        $('#saveBlogBtn').text('Update Blog');
        $('#blogFormCard').slideDown(150);
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    $('#blogForm').on('submit', function (e) {
        e.preventDefault();
        const id = $('#blogId').val();
        const button = $('#saveBlogBtn');
        const data = new FormData(this);
        const url = id
            ? "<?php echo e(url('/admin/blogs')); ?>/" + id
            : "<?php echo e(route('admin.blogs.store')); ?>";

        if (id) data.append('_method', 'PUT');
        button.prop('disabled', true).text(id ? 'Updating...' : 'Saving...');

        $.ajax({
            url: url,
            type: 'POST',
            data: data,
            processData: false,
            contentType: false,
            success: function (response) {
                if (response.success) {
                    showToast('success', response.message);
                    resetBlogForm();
                    loadBlogs(1);
                }
            },
            error: function (xhr) {
                showToast('error', xhr.responseJSON?.message || 'Unable to save blog.');
            },
            complete: function () {
                button.prop('disabled', false).text($('#blogId').val() ? 'Update Blog' : 'Save Blog');
            }
        });
    });

    $(document).on('click', '.delete-blog', function () {
        const button = $(this);
        if (!confirm('Are you sure you want to delete this blog?')) return;
        button.prop('disabled', true);
        $.ajax({
            url: button.data('url'),
            type: 'DELETE',
            data: { _token: $('meta[name="csrf-token"]').attr('content') },
            success: function (response) {
                showToast(response.success ? 'success' : 'error', response.message);
                if (response.success) loadBlogs();
            },
            error: function (xhr) {
                showToast('error', xhr.responseJSON?.message || 'Unable to delete blog.');
                button.prop('disabled', false);
            }
        });
    });
});

function resetBlogForm() {
    $('#blogForm')[0].reset();
    $('#blogId').val('');
    $('#blogFormTitle').text('Add Blog');
    $('#saveBlogBtn').text('Save Blog');
    $('#blogFormCard').slideUp(150);
}

function loadBlogs(page = 1) {
    $('#blogTableWrapper').html('<div class="text-center py-5">Loading blogs...</div>');
    $.ajax({
        url: "<?php echo e(route('admin.blogs.data')); ?>",
        type: 'GET',
        data: {
            search: $('#blogSearch').val(),
            status: $('#blogStatusFilter').val(),
            page: page
        },
        success: function (response) {
            if (!response.success) return;
            $('#blogTableWrapper').html(response.html);
            $('#blogPagination').html(response.pagination);
            $('#blogTotal').text(response.total + ' total blogs');
        },
        error: function (xhr) {
            console.error(xhr.responseText);
            showToast('error', 'Unable to load blogs.');
        }
    });
}
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.admin.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\php-8.2.12\xampp\htdocs\purusham_gold_dev\resources\views\admin\blogs\index.blade.php ENDPATH**/ ?>