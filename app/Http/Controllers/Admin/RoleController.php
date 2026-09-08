<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\Permission;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class RoleController extends Controller
{
    private const MODULE_ACTIONS = [
        'admins' => ['view', 'add', 'edit', 'delete'],
        'analytics' => ['view'],
        'blogs' => ['view', 'add', 'edit', 'delete'],
        'campaign-enquiries' => ['view'],
        'coupons' => ['view', 'add', 'edit', 'toggle_status'],
        'customers' => ['view'],
        'dashboard' => ['view'],
        'enquiries' => ['view', 'edit'],
        'orders' => ['view', 'edit', 'invoice', 'shiprocket'],
        'products' => ['view', 'add', 'edit', 'delete'],
        'qr-code' => ['view'],
        'reviews' => ['view', 'add', 'edit'],
        'roles' => ['view', 'add', 'edit', 'delete'],
        'seo' => ['view', 'edit'],
        'settings' => ['view', 'edit'],
        'subscribers' => ['view'],
    ];

    public function index()
    {
        $this->ensureSuperAdmin();

        return view('admin.roles.index', [
            'roles' => Role::query()->withCount('admins')->with('permissions')->latest('id')->get(),
            'permissions' => Permission::query()->orderBy('module')->orderBy('id')->get()->groupBy('module'),
            'moduleActions' => self::MODULE_ACTIONS,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $this->ensureSuperAdmin();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'slug' => ['nullable', 'string', 'max:100', 'regex:/^[a-z0-9]+(?:[-_][a-z0-9]+)*$/', 'unique:roles,slug'],
            'status' => ['required', 'boolean'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['integer', 'exists:permissions,id'],
        ]);

        $role = Role::create([
            'name' => $validated['name'],
            'slug' => $validated['slug'] ?: Str::slug($validated['name']),
            'status' => $validated['status'],
        ]);

        $role->permissions()->sync(
            collect($validated['permissions'] ?? [])
                ->intersect($this->allowedPermissionIds())
                ->values()
                ->all()
        );

        return response()->json(['success' => true, 'message' => 'Role created successfully.']);
    }

    public function update(Request $request, Role $role): JsonResponse
    {
        $this->ensureSuperAdmin();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'slug' => ['required', 'string', 'max:100', 'regex:/^[a-z0-9]+(?:[-_][a-z0-9]+)*$/', Rule::unique('roles', 'slug')->ignore($role->id)],
            'status' => ['required', 'boolean'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['integer', 'exists:permissions,id'],
        ]);

        if (!$validated['status'] && $role->admins()->exists()) {
            return response()->json(['success' => false, 'message' => 'This role is assigned to admins and cannot be deactivated.'], 422);
        }

        if ($role->slug === 'super_admin' && $validated['slug'] !== 'super_admin') {
            return response()->json(['success' => false, 'message' => 'Super Admin role slug cannot be changed.'], 422);
        }

        $role->update($validated);
        $role->permissions()->sync(
            collect($validated['permissions'] ?? [])
                ->intersect($this->allowedPermissionIds())
                ->values()
                ->all()
        );

        return response()->json(['success' => true, 'message' => 'Role updated successfully.']);
    }

    public function destroy(Role $role): JsonResponse
    {
        $this->ensureSuperAdmin();

        if ($role->admins()->exists()) {
            return response()->json(['success' => false, 'message' => 'This role is assigned to admins and cannot be deleted.'], 422);
        }

        if ($role->slug === 'super_admin') {
            return response()->json(['success' => false, 'message' => 'Super Admin role cannot be deleted.'], 422);
        }

        $role->delete();

        return response()->json(['success' => true, 'message' => 'Role deleted successfully.']);
    }

    private function ensureSuperAdmin(): void
    {
        abort_unless(Auth::guard('admin')->user()?->role === 'super_admin', 403);
    }

    private function allowedPermissionIds(): array
    {
        return Permission::query()
            ->where(function ($query) {
                foreach (self::MODULE_ACTIONS as $module => $actions) {
                    $query->orWhere(function ($moduleQuery) use ($module, $actions) {
                        $moduleQuery
                            ->where('module', $module)
                            ->whereIn('action', $actions);
                    });
                }
            })
            ->pluck('id')
            ->all();
    }
}
