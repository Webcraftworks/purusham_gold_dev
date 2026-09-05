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
                'email' => 'muzammil@purushamgold.com',
            ],
            [
                'name' => 'Super Admin',
                'password' => 'Muzammil@123',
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
                'status' => true,
            ]
        );
        Admin::updateOrCreate(
            [
                'email' => 'javed@purushamgold.com',
            ],
            [
                'name' => 'Javed',
                'password' => 'Javed@8899',
                'status' => true,
            ]
        );
    }
}