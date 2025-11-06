<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'username' => 'admin',
                'password' => '$2y$10$.Zkz5ADZAYiA.WqkA3GRcuzUDfLzjK1eUCDXxb8VFHDJJQknOpzZG',
                'name' => 'Administrator',
                'avatar' => '/storage/images/users/default_administrator.png',
                'role' => 1,
                'phone' => null,
                'email' => null,
                'address' => null,
                'birth' => null,
                'created_at' => '2025-09-01 00:00:00',
                'updated_at' => '2025-09-01 00:00:00',
                'is_del' => 0
            ],
            [
                'username' => 'user',
                'password' => '$2y$10$.Zkz5ADZAYiA.WqkA3GRcuzUDfLzjK1eUCDXxb8VFHDJJQknOpzZG',
                'name' => 'User',
                'avatar' => '/storage/images/users/default_user.png',
                'role' => 3,
                'phone' => null,
                'email' => null,
                'address' => null,
                'birth' => null,
                'created_at' => '2025-09-01 00:00:00',
                'updated_at' => '2025-09-01 00:00:00',
                'is_del' => 0
            ],
        ]);
    }
}
