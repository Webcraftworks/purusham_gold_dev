<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        Admin::updateOrCreate(
            [
                'email' => 'admin@purushamgold.com',
            ],
            [
                'name' => 'Super Admin',
                'password' => 'admin@9045',
                'role' => 'super_admin',
                'status' => true,
            ]
        );
        Admin::updateOrCreate(
            [
                'email' => 'Shohrab@purushamgold.com',
            ],
            [
                'name' => 'Shohrab',
                'password' => 'shorab@9045',
                'role' => 'admin',
                'status' => true,
            ]
        );
        Admin::updateOrCreate(
            [
                'email' => 'mohseen@purushamgold.com',
            ],
            [
                'name' => 'Mohseen',
                'password' => 'Mohseen@9045',
                'role' => 'admin',
                'status' => true,
            ]
        );
        Admin::updateOrCreate(
            [
                'email' => 'javed@purushamgold.com',
            ],
            [
                'name' => 'Javed',
                'password' => 'Javed@9045',
                'role' => 'sales_manager',
                'status' => true,
            ]
        );
    }
}
