<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    private const MODULES = [
        'dashboard' => 'Dashboard',
        'products' => 'Products',
        'orders' => 'Orders',
        'customers' => 'Customers',
        'reviews' => 'Reviews',
        'blogs' => 'Blogs',
        'coupons' => 'Coupons',
        'enquiries' => 'Enquiries',
        'campaign-enquiries' => 'Campaign Enquiries',
        'subscribers' => 'Subscribers',
        'analytics' => 'Analytics',
        'qr-code' => 'QR Code',
        'seo' => 'SEO',
        'settings' => 'Settings',
        'admins' => 'Admins',
        'roles' => 'Role Master',
    ];

    private const ACTIONS = [
        'view' => 'View',
        'add' => 'Add',
        'edit' => 'Edit / Update',
        'delete' => 'Delete',
        'invoice' => 'Invoice Download',
        'toggle_status' => 'Enable / Disable',
        'shiprocket' => 'Shiprocket Actions',
    ];

    public function run(): void
    {
        $permissions = [];

        foreach (self::MODULES as $module => $moduleName) {
            foreach (self::ACTIONS as $action => $actionName) {
                $permissions[$module . '.' . $action] = Permission::updateOrCreate(
                    ['slug' => $module . '.' . $action],
                    [
                        'module' => $module,
                        'action' => $action,
                        'name' => $moduleName . ' - ' . $actionName,
                    ]
                );
            }
        }

        $this->syncRolePermissions($permissions);
    }

    private function syncRolePermissions(array $permissions): void
    {
        $superAdmin = Role::where('slug', 'super_admin')->first();
        $superAdmin?->permissions()->sync(collect($permissions)->pluck('id')->all());

        $salesManager = Role::where('slug', 'sales_manager')->first();
        $salesManager?->permissions()->sync($this->permissionIds($permissions, [
            'dashboard.view',
            'products.view', 'products.add', 'products.edit',
            'orders.view', 'orders.edit',
            'orders.invoice',
            'orders.shiprocket',
            'customers.view',
        ]));

        $admin = Role::where('slug', 'admin')->first();
        $admin?->permissions()->sync($this->permissionIds($permissions, [
            'dashboard.view',
            'products.view', 'products.add', 'products.edit', 'products.delete',
            'orders.view', 'orders.edit',
            'orders.invoice',
            'orders.shiprocket',
            'customers.view',
            'reviews.view', 'reviews.add', 'reviews.edit',
            'blogs.view', 'blogs.add', 'blogs.edit', 'blogs.delete',
            'coupons.view', 'coupons.add', 'coupons.edit', 'coupons.toggle_status',
        ]));
    }

    private function permissionIds(array $permissions, array $slugs): array
    {
        return collect($slugs)
            ->map(fn (string $slug) => $permissions[$slug]->id)
            ->all();
    }
}
