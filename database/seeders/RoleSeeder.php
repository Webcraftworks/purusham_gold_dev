<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['name' => 'Super Admin', 'slug' => 'super_admin'],
            ['name' => 'Sales Manager', 'slug' => 'sales_manager'],
            ['name' => 'Admin', 'slug' => 'admin'],
        ] as $role) {
            Role::updateOrCreate(
                ['slug' => $role['slug']],
                ['name' => $role['name'], 'status' => true]
            );
        }
    }
}
