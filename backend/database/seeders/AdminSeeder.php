<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->updateOrInsert(
            ['email' => env('ADMIN_EMAIL', 'admin@tradebuddy.ai')],
            [
                'name' => 'Admin',
                'email' => env('ADMIN_EMAIL', 'admin@tradebuddy.ai'),
                'password' => Hash::make(env('ADMIN_PASSWORD', 'Admin@123456')),
                'role' => 'admin',
                'status' => 'active',
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }
}
