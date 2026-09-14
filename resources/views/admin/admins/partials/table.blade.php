@if($admins->count())
<div class="table-responsive">
    <table class="table admin-table align-middle mb-0">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Role</th>
                <th>Status</th>
                <th class="text-end">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($admins as $admin)
                <tr>
                    <td>{{ $admin->name }}</td>
                    <td>{{ $admin->email }}</td>
                    <td>{{ $admin->phone ?: '-' }}</td>
                    <td>{{ str_replace('_', ' ', ucwords($admin->role, '_')) }}</td>
                    <td><span class="badge {{ $admin->status ? 'bg-success' : 'bg-secondary' }}">{{ $admin->status ? 'Active' : 'Inactive' }}</span></td>
                    <td class="text-end">
                        <button type="button" class="btn btn-sm btn-outline-light edit-admin" data-admin='@json($admin)' title="Edit admin" aria-label="Edit admin"><i class="bi bi-pencil" aria-hidden="true"></i></button>
                        <button type="button" class="btn btn-sm btn-outline-danger delete-admin" data-id="{{ $admin->id }}" title="Delete admin" aria-label="Delete admin"><i class="bi bi-trash" aria-hidden="true"></i></button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@else
<div class="text-center py-5 text-muted">No admins found.</div>
@endif
