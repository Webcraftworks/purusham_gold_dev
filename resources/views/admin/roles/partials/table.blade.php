@if($roles->count())
<div class="table-responsive">
    <table class="table admin-table align-middle mb-0">
        <thead><tr><th>Role Name</th><th>Slug</th><th>Admins</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
        <tbody>
            @foreach($roles as $role)
                <tr>
                    <td>{{ $role->name }}</td>
                    <td>{{ $role->slug }}</td>
                    <td>{{ $role->admins_count }}</td>
                    <td><span class="badge {{ $role->status ? 'bg-success' : 'bg-secondary' }}">{{ $role->status ? 'Active' : 'Inactive' }}</span></td>
                    <td class="text-end">
                        <button type="button" class="btn btn-sm btn-outline-light edit-role" data-role='@json($role)' title="Edit role" aria-label="Edit role"><i class="bi bi-pencil" aria-hidden="true"></i></button>
                        <button type="button" class="btn btn-sm btn-outline-danger delete-role" data-id="{{ $role->id }}" title="Delete role" aria-label="Delete role"><i class="bi bi-trash" aria-hidden="true"></i></button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@else
<div class="text-center py-5 text-muted">No roles found.</div>
@endif
