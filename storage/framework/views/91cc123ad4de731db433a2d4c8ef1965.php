<?php $__env->startSection('title', 'Role Master | Admin Panel'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h2 class="mb-1">Role Master</h2>
            <p class="text-muted mb-0">Create roles used in admin accounts.</p>
        </div>
        <button type="button" class="btn btn-gold" id="showRoleForm"><i class="bi bi-plus-lg"></i> Add Role</button>
    </div>

    <div class="admin-card mb-4" id="roleFormCard" style="display:none;">
        <div class="admin-section-title"><h5 id="roleFormTitle">Add Role</h5></div>
        <form id="roleForm">
            <?php echo csrf_field(); ?>
            <input type="hidden" id="roleId">
            <div class="row g-3">
                <div class="col-12 col-md-5">
                    <label class="form-label" for="roleName">Role Name</label>
                    <input type="text" id="roleName" name="name" class="form-control" maxlength="100" required>
                </div>
                <div class="col-12 col-md-5">
                    <label class="form-label" for="roleSlug">Slug</label>
                    <input type="text" id="roleSlug" name="slug" class="form-control" maxlength="100" placeholder="sales-manager">
                </div>
                <div class="col-12 col-md-2">
                    <label class="form-label" for="roleStatus">Status</label>
                    <select id="roleStatus" name="status" class="form-select" required>
                        <option value="1" selected>Active</option>
                        <option value="0">Inactive</option>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label">Permissions</label>
                    <div class="table-responsive">
                        <table class="table admin-table align-middle mb-0">
                            <thead><tr><th>Module / Sidebar</th><th class="text-center">View</th><th class="text-center">Add</th><th class="text-center">Edit / Update</th><th class="text-center">Delete</th><th class="text-center">Invoice</th><th class="text-center">Enable / Disable</th><th class="text-center">Shiprocket</th></tr></thead>
                            <tbody>
                                <?php $__currentLoopData = $permissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $module => $modulePermissions): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td><?php echo e($modulePermissions->first()->module === 'campaign-enquiries' ? 'Campaign Enquiries' : ucwords(str_replace('-', ' ', $module))); ?></td>
                                        <?php $__currentLoopData = ['view', 'add', 'edit', 'delete', 'invoice', 'toggle_status', 'shiprocket']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $action): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <?php $permission = $modulePermissions->firstWhere('action', $action); ?>
                                            <td class="text-center">
                                                <?php if(in_array($action, $moduleActions[$module] ?? [], true) && $permission): ?>
                                                    <input type="checkbox" class="role-permission" name="permissions[]" value="<?php echo e($permission->id); ?>" data-permission-id="<?php echo e($permission->id); ?>">
                                                <?php else: ?>
                                                    <span class="permission-na">-</span>
                                                <?php endif; ?>
                                            </td>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="col-12 d-flex justify-content-end gap-2">
                    <button type="button" class="btn btn-outline-light" id="cancelRoleForm">Cancel</button>
                    <button type="submit" class="btn btn-gold" id="saveRoleBtn">Save Role</button>
                </div>
            </div>
        </form>
    </div>

    <div class="admin-card">
        <div class="table-responsive">
            <table class="table admin-table align-middle mb-0">
                <thead><tr><th>Role Name</th><th>Slug</th><th>Admins</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($role->name); ?></td>
                            <td><?php echo e($role->slug); ?></td>
                            <td><?php echo e($role->admins_count); ?></td>
                            <td><span class="badge <?php echo e($role->status ? 'bg-success' : 'bg-secondary'); ?>"><?php echo e($role->status ? 'Active' : 'Inactive'); ?></span></td>
                            <td class="text-end">
                                <button type="button" class="btn btn-sm btn-outline-light edit-role" data-role='<?php echo json_encode($role, 15, 512) ?>'><i class="bi bi-pencil"></i></button>
                                <button type="button" class="btn btn-sm btn-outline-danger delete-role" data-id="<?php echo e($role->id); ?>"><i class="bi bi-trash"></i></button>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="5" class="text-center py-4">No roles found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<style>
.role-permission {
    width: 24px;
    height: 24px;
    margin: 0;
    accent-color: #d4a43c;
    cursor: pointer;
    transform: scale(1.15);
}

.permission-na {
    color: #625534;
    font-size: 18px;
    font-weight: 700;
}

#roleForm .admin-table th,
#roleForm .admin-table td {
    min-width: 82px;
    padding: 14px 12px;
    vertical-align: middle;
}

#roleForm .admin-table th:first-child,
#roleForm .admin-table td:first-child {
    min-width: 190px;
    color: #e8c46a;
    font-weight: 600;
}

#roleForm .admin-table tbody tr:hover {
    background: rgba(212, 164, 60, 0.08);
}
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
$(function () {
    const form = $('#roleForm');
    const card = $('#roleFormCard');
    const baseUrl = "<?php echo e(url('/admin/roles')); ?>";

    function resetForm() {
        form[0].reset();
        $('#roleId').val('');
        $('#roleStatus').val('1');
        $('.role-permission').prop('checked', false);
        $('#roleFormTitle').text('Add Role');
        $('#saveRoleBtn').text('Save Role');
    }

    $('#showRoleForm').on('click', function () { resetForm(); card.slideDown(150); });
    $('#cancelRoleForm').on('click', function () { card.slideUp(150, resetForm); });

    $('.edit-role').on('click', function () {
        const role = $(this).data('role');
        $('#roleId').val(role.id);
        $('#roleName').val(role.name);
        $('#roleSlug').val(role.slug);
        $('#roleStatus').val(role.status ? '1' : '0');
        $('.role-permission').prop('checked', false);
        (role.permissions || []).forEach(function (permission) {
            $('.role-permission[data-permission-id="' + permission.id + '"]').prop('checked', true);
        });
        $('#roleFormTitle').text('Edit Role');
        $('#saveRoleBtn').text('Update Role');
        card.slideDown(150);
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    form.on('submit', function (event) {
        event.preventDefault();
        const roleId = $('#roleId').val();
        const button = $('#saveRoleBtn');
        const data = new FormData(this);
        if (roleId) data.append('_method', 'PUT');
        button.prop('disabled', true).text('Saving...');

        $.ajax({
            url: roleId ? baseUrl + '/' + roleId : baseUrl,
            type: 'POST', data: data, processData: false, contentType: false,
            success: function (response) { showToast('success', response.message); window.location.reload(); },
            error: function (xhr) { showToast('error', xhr.responseJSON?.message || Object.values(xhr.responseJSON?.errors || {}).flat().join('<br>') || 'Unable to save role.'); },
            complete: function () { button.prop('disabled', false).text(roleId ? 'Update Role' : 'Save Role'); }
        });
    });

    $('.delete-role').on('click', function () {
        const roleId = $(this).data('id');
        if (!confirm('Are you sure you want to delete this role?')) return;
        $.ajax({
            url: baseUrl + '/' + roleId, type: 'POST',
            data: { _token: "<?php echo e(csrf_token()); ?>", _method: 'DELETE' },
            success: function (response) { showToast('success', response.message); window.location.reload(); },
            error: function (xhr) { showToast('error', xhr.responseJSON?.message || 'Unable to delete role.'); }
        });
    });
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.admin.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\php-8.2.12\xampp\htdocs\purusham_gold_dev\resources\views\admin\roles\index.blade.php ENDPATH**/ ?>