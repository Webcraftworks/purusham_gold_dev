@if($blogs->count())
<div class="table-responsive">
<table class="table admin-table align-middle mb-0">
    <thead>
        <tr>
            <th>Image</th>
            <th>Blog</th>
            <th>Category</th>
            <th>Status</th>
            <th>Published</th>
            <th class="text-end">Actions</th>
        </tr>
    </thead>
    <tbody>
    @foreach($blogs as $blog)
        <tr>
            <td style="width: 72px;">
                @if($blog->featured_image)
                    <img src="{{ asset('storage/' . ltrim($blog->featured_image, '/')) }}"
                         alt="{{ $blog->title }}"
                         class="img-fluid rounded"
                         style="width: 56px; height: 56px; object-fit: cover; border: 1px solid rgba(212,164,60,.4);">
                @else
                    <div class="d-flex align-items-center justify-content-center rounded border text-muted"
                         style="width:56px;height:56px;background:rgba(255,255,255,0.03);">
                        <i class="bi bi-image"></i>
                    </div>
                @endif
            </td>
            <td>
                <strong>{{ $blog->title }}</strong>
                <small class="d-block text-muted">{{ $blog->slug }}</small>
            </td>
            <td>{{ $blog->category?->name ?? 'Uncategorized' }}</td>
            <td>
                <div class="d-flex flex-column gap-2 align-items-start">
                    <span class="badge {{ $blog->status ? 'bg-success' : 'bg-secondary' }}">
                        {{ $blog->status ? 'Published' : 'Draft' }}
                    </span>
                    @if(auth('admin')->user()?->hasPermission('blogs.edit'))
                        <button type="button"
                                class="btn btn-xs toggle-blog-status {{ $blog->status ? 'btn-outline-danger' : 'btn-outline-success' }}"
                                data-url="{{ route('admin.blogs.toggle-status', $blog) }}"
                                title="{{ $blog->status ? 'Unpublish blog' : 'Publish blog' }}"
                                aria-label="{{ $blog->status ? 'Unpublish blog' : 'Publish blog' }}">
                            <i class="bi {{ $blog->status ? 'bi-eye-slash' : 'bi-eye' }}" aria-hidden="true"></i>
                        </button>
                    @endif
                </div>
            </td>
            <td>{{ $blog->published_at?->format('d M Y') ?? 'Not published' }}</td>
            <td class="text-end">
                @if(auth('admin')->user()?->hasPermission('blogs.edit'))
                <button type="button" class="btn btn-sm btn-outline-light edit-blog"
                    data-blog='@json($blog)'
                    title="Edit blog"
                    aria-label="Edit blog"><i class="bi bi-pencil" aria-hidden="true"></i></button>
                @endif
                @if(auth('admin')->user()?->hasPermission('blogs.delete'))
                <button type="button" class="btn btn-sm btn-outline-danger delete-blog"
                    data-url="{{ route('admin.blogs.destroy', $blog) }}"
                    title="Delete blog"
                    aria-label="Delete blog"><i class="bi bi-trash" aria-hidden="true"></i></button>
                @endif
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
</div>
@else
<div class="text-center py-5">
    <h5>No blogs found</h5>
    <p class="text-muted mb-0">Create your first blog article.</p>
</div>
@endif
