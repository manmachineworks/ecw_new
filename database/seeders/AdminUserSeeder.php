<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@ecw.com'],
            [
                'name' => 'Admin',
                'phone' => '9999999991',
                'email_verified_at' => now(),
                'is_admin' => true,
                'role' => User::ROLE_ADMIN,
                'is_active' => true,
                'password' => Hash::make('Password@123'),
            ]
        );
    }
}
