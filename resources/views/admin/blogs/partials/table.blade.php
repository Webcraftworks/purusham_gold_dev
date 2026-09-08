@if($blogs->count())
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
    @foreach($blogs as $blog)
        <tr>
            <td>
                <strong>{{ $blog->title }}</strong>
                <small class="d-block text-muted">{{ $blog->slug }}</small>
            </td>
            <td>{{ $blog->category?->name ?? 'Uncategorized' }}</td>
            <td>
                <span class="badge {{ $blog->status ? 'bg-success' : 'bg-secondary' }}">
                    {{ $blog->status ? 'Published' : 'Draft' }}
                </span>
            </td>
            <td>{{ $blog->published_at?->format('d M Y') ?? 'Not published' }}</td>
            <td class="text-end">
                @if(auth('admin')->user()?->hasPermission('blogs.edit'))
                <button type="button" class="btn btn-sm btn-outline-light edit-blog"
                        data-blog='@json($blog)'>Edit</button>
                @endif
                @if(auth('admin')->user()?->hasPermission('blogs.delete'))
                <button type="button" class="btn btn-sm btn-outline-danger delete-blog"
                        data-url="{{ route('admin.blogs.destroy', $blog) }}">Delete</button>
                @endif
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
@else
<div class="text-center py-5">
    <h5>No blogs found</h5>
    <p class="text-muted mb-0">Create your first blog article.</p>
</div>
@endif
