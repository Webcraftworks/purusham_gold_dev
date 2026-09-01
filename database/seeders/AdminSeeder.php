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
                'password' => 'ChangeMe@12345',
                'status' => true,
            ]
        );
    }
}