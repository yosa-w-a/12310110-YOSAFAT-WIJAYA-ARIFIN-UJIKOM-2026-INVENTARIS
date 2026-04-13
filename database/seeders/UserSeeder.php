<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // ADMIN
        User::updateOrCreate(
            ['email' => 'admin@inventaris.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]
        );

        // STAFF
        User::updateOrCreate(
            ['email' => 'staff@inventaris.com'],
            [
                'name' => 'Staff Inventaris',
                'password' => Hash::make('password123'),
                'role' => 'staff',
            ]
        );
    }
}