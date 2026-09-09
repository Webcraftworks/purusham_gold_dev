@extends('layouts.admin.app')

@section('title', 'Blogs | Admin Panel')

@section('content')
<div class="container-fluid">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h2 class="mb-1">Blogs</h2>
            <p class="text-muted mb-0">Create and manage wellness articles.</p>
        </div>
        <div class="d-flex align-items-center gap-3">
            <span class="admin-page-count" id="blogTotal">Loading blogs...</span>
            @if(auth('admin')->user()?->hasPermission('blogs.add'))
            <button type="button" class="btn btn-gold" id="showBlogForm">
                <i class="bi bi-plus-lg"></i> Add Blog
            </button>
            @endif
        </div>
    </div>

    <div class="admin-card mb-4" id="blogFormCard" style="display:none;">
        <div class="admin-section-title"><h5 id="blogFormTitle">Add Blog</h5></div>
        <form id="blogForm" enctype="multipart/form-data">
            @csrf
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
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-3">
                    <label class="form-label" for="blogStatus">Status</label>
                    <select name="status" id="blogStatus" class="form-select" required>
                        <option value="1">Published</option>
                        <option value="0">Draft</option>
                    </select>
                </div>
                <div class="col-12 col-md-3">
                    <label class="form-label" for="blogPublishedAt">Publish Date</label>
                    <input type="date" name="published_at" id="blogPublishedAt" class="form-control">
                </div>
                <div class="col-12 col-md-4">
                    <label class="form-label" for="blogImage">Featured Image</label>
                    <input type="file" name="featured_image" id="blogImage" class="form-control" accept="image/*">
                    <div id="blogFeaturedImagePreviewWrap" class="mt-2 d-none">
                        <small class="d-block text-muted mb-1">Current featured image</small>
                        <img id="blogFeaturedImagePreview" src="" alt="Current featured image" class="img-fluid rounded border" style="max-height:120px; object-fit:cover;">
                    </div>
                </div>
                <div class="col-12">
                    <label class="form-label" for="blogExcerpt">Excerpt</label>
                    <textarea name="excerpt" id="blogExcerpt" class="form-control" rows="2"></textarea>
                </div>

                <div class="col-12">
                    <label class="form-label" for="blogMetaTitle">Meta Title</label>
                    <input type="text" name="meta_title" id="blogMetaTitle" class="form-control" maxlength="255">
                </div>
                <div class="col-12">
                    <label class="form-label" for="blogMetaDescription">Meta Description</label>
                    <textarea name="meta_description" id="blogMetaDescription" class="form-control" rows="2" maxlength="500"></textarea>
                </div>
                <div class="col-12">
                    <label class="form-label" for="blogMetaKeywords">Meta Keywords</label>
                    <input type="text" name="meta_keywords" id="blogMetaKeywords" class="form-control" maxlength="1000">
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label" for="blogOgTitle">Open Graph Title</label>
                    <input type="text" name="og_title" id="blogOgTitle" class="form-control" maxlength="255">
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label" for="blogRobots">Robots</label>
                    <select name="robots" id="blogRobots" class="form-select">
                        <option value="index,follow">index,follow</option>
                        <option value="index,nofollow">index,nofollow</option>
                        <option value="noindex,follow">noindex,follow</option>
                        <option value="noindex,nofollow">noindex,nofollow</option>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label" for="blogOgDescription">Open Graph Description</label>
                    <textarea name="og_description" id="blogOgDescription" class="form-control" rows="2" maxlength="500"></textarea>
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label" for="blogCanonicalUrl">Canonical URL</label>
                    <input type="url" name="canonical_url" id="blogCanonicalUrl" class="form-control" maxlength="500" placeholder="https://example.com/blog-slug">
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label" for="blogOgImage">Open Graph Image</label>
                    <input type="file" name="og_image" id="blogOgImage" class="form-control" accept="image/*">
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
@endsection

@push('scripts')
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
        $('#blogPublishedAt').val(blog.published_at ? blog.published_at.slice(0, 10) : '');
        $('#blogExcerpt').val(blog.excerpt || '');
        $('#blogMetaTitle').val(blog.meta_title || '');
        $('#blogMetaDescription').val(blog.meta_description || '');
        $('#blogMetaKeywords').val(blog.meta_keywords || '');
        $('#blogOgTitle').val(blog.og_title || '');
        $('#blogOgDescription').val(blog.og_description || '');
        $('#blogCanonicalUrl').val(blog.canonical_url || '');
        $('#blogRobots').val(blog.robots || 'index,follow');
        $('#blogContent').val(blog.content);

        if (blog.featured_image) {
            const imageUrl = '/storage/' + blog.featured_image.replace(/^\/+/, '');
            $('#blogFeaturedImagePreview').attr('src', imageUrl);
            $('#blogFeaturedImagePreviewWrap').removeClass('d-none');
        } else {
            $('#blogFeaturedImagePreview').attr('src', '');
            $('#blogFeaturedImagePreviewWrap').addClass('d-none');
        }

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
            ? "{{ url('/admin/blogs') }}/" + id
            : "{{ route('admin.blogs.store') }}";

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

    $(document).on('click', '.toggle-blog-status', function () {
        const button = $(this);
        const blogId = button.data('blog-id');
        const url = button.data('url');

        button.prop('disabled', true);

        $.ajax({
            url: url,
            type: 'POST',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function (response) {
                if (response.success) {
                    showToast('success', response.message);
                    loadBlogs($('#blogPageCurrent').val() || 1);
                }
            },
            error: function (xhr) {
                showToast('error', xhr.responseJSON?.message || 'Unable to update blog status.');
            },
            complete: function () {
                button.prop('disabled', false);
            }
        });
    });
});

function resetBlogForm() {
    $('#blogForm')[0].reset();
    $('#blogId').val('');
    $('#blogFeaturedImagePreview').attr('src', '');
    $('#blogFeaturedImagePreviewWrap').addClass('d-none');
    $('#blogRobots').val('index,follow');
    $('#blogPublishedAt').val('');
    $('#blogFormTitle').text('Add Blog');
    $('#saveBlogBtn').text('Save Blog');
    $('#blogFormCard').slideUp(150);
}

function loadBlogs(page = 1) {
    $('#blogTableWrapper').html('<div class="text-center py-5">Loading blogs...</div>');
    $.ajax({
        url: "{{ route('admin.blogs.data') }}",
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
@endpush
