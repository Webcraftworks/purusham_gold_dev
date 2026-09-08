@extends('layouts.admin.app')

@section('title', 'Admins | Admin Panel')

@section('content')
<div class="container-fluid">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h2 class="mb-1">Admins</h2>
            <p class="text-muted mb-0">Manage administrator accounts and access roles.</p>
        </div>
        <button type="button" class="btn btn-gold" id="showAdminForm">
            <i class="bi bi-plus-lg"></i> Add Admin
        </button>
    </div>

    <div class="admin-card mb-4" id="adminFormCard" style="display:none;">
        <div class="admin-section-title">
            <h5 id="adminFormTitle">Add Admin</h5>
        </div>

        <form id="adminForm">
            @csrf
            <input type="hidden" name="admin_id" id="adminId">

            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <label class="form-label" for="adminName">Name</label>
                    <input type="text" name="name" id="adminName" class="form-control" maxlength="150" required>
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label" for="adminEmail">Email</label>
                    <input type="email" name="email" id="adminEmail" class="form-control" maxlength="255" required>
                </div>
                <div class="col-12 col-md-4">
                    <label class="form-label" for="adminPhone">Phone</label>
                    <input type="text" name="phone" id="adminPhone" class="form-control" maxlength="20">
                </div>
                <div class="col-12 col-md-4">
                    <label class="form-label" for="adminRole">Role</label>
                    <select name="role" id="adminRole" class="form-select" required>
                        @foreach($roles as $role)
                            <option value="{{ $role->slug }}" @selected($role->slug === 'admin')>{{ $role->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-4">
                    <label class="form-label" for="adminStatus">Status</label>
                    <select name="status" id="adminStatus" class="form-select" required>
                        <option value="1" selected>Active</option>
                        <option value="0">Inactive</option>
                    </select>
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label" for="adminPassword">Password</label>
                    <input type="password" name="password" id="adminPassword" class="form-control" minlength="8">
                    <small class="text-muted" id="adminPasswordHint">Minimum 8 characters.</small>
                </div>
                <div class="col-12 d-flex justify-content-end gap-2">
                    <button type="button" class="btn btn-outline-light" id="cancelAdminForm">Cancel</button>
                    <button type="submit" class="btn btn-gold" id="saveAdminBtn">Save Admin</button>
                </div>
            </div>
        </form>
    </div>

    <div class="admin-card">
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
                    @forelse($admins as $admin)
                        <tr>
                            <td>{{ $admin->name }}</td>
                            <td>{{ $admin->email }}</td>
                            <td>{{ $admin->phone ?: '-' }}</td>
                            <td>{{ str_replace('_', ' ', ucwords($admin->role, '_')) }}</td>
                            <td>
                                <span class="badge {{ $admin->status ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $admin->status ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="text-end">
                                <button type="button" class="btn btn-sm btn-outline-light edit-admin" data-admin='@json($admin)'>
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-danger delete-admin" data-id="{{ $admin->id }}">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center py-4">No admins found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(function () {
    const form = $('#adminForm');
    const card = $('#adminFormCard');
    const baseUrl = "{{ url('/admin/admins') }}";

    function resetForm() {
        form[0].reset();
        $('#adminId').val('');
        $('#adminRole').val('admin');
        $('#adminStatus').val('1');
        $('#adminFormTitle').text('Add Admin');
        $('#saveAdminBtn').text('Save Admin');
        $('#adminPassword').prop('required', true);
        $('#adminPasswordHint').text('Minimum 8 characters.');
    }

    $('#showAdminForm').on('click', function () {
        resetForm();
        card.slideDown(150);
    });

    $('#cancelAdminForm').on('click', function () {
        card.slideUp(150, resetForm);
    });

    $('.edit-admin').on('click', function () {
        const admin = $(this).data('admin');
        $('#adminId').val(admin.id);
        $('#adminName').val(admin.name);
        $('#adminEmail').val(admin.email);
        $('#adminPhone').val(admin.phone || '');
        $('#adminRole').val(admin.role);
        $('#adminStatus').val(admin.status ? '1' : '0');
        $('#adminPassword').val('').prop('required', false);
        $('#adminPasswordHint').text('Leave blank to keep the current password.');
        $('#adminFormTitle').text('Edit Admin');
        $('#saveAdminBtn').text('Update Admin');
        card.slideDown(150);
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    form.on('submit', function (event) {
        event.preventDefault();
        const adminId = $('#adminId').val();
        const button = $('#saveAdminBtn');
        const data = new FormData(this);
        const url = adminId ? baseUrl + '/' + adminId : baseUrl;

        if (adminId) {
            data.append('_method', 'PUT');
        }

        button.prop('disabled', true).text('Saving...');

        $.ajax({
            url: url,
            type: 'POST',
            data: data,
            processData: false,
            contentType: false,
            success: function (response) {
                showToast('success', response.message);
                window.location.reload();
            },
            error: function (xhr) {
                showToast('error', xhr.responseJSON?.message || Object.values(xhr.responseJSON?.errors || {}).flat().join('<br>') || 'Unable to save admin.');
            },
            complete: function () {
                button.prop('disabled', false).text(adminId ? 'Update Admin' : 'Save Admin');
            }
        });
    });

    $('.delete-admin').on('click', function () {
        const button = $(this);
        const adminId = button.data('id');

        if (!confirm('Are you sure you want to delete this admin?')) {
            return;
        }

        $.ajax({
            url: baseUrl + '/' + adminId,
            type: 'POST',
            data: { _token: "{{ csrf_token() }}", _method: 'DELETE' },
            success: function (response) {
                showToast('success', response.message);
                window.location.reload();
            },
            error: function (xhr) {
                showToast('error', xhr.responseJSON?.message || 'Unable to delete admin.');
            }
        });
    });
});
</script>
@endpush
