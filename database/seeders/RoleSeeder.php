<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('roles')->insert([
            [
                'key' => 'admin',
                'name' => 'Admin',
                'created_at' => '2025-09-01 00:00:00',
                'updated_at' => '2025-09-01 00:00:00',
                'is_del' => 0
            ],
            [
                'key' => 'staff',
                'name' => 'Staff',
                'created_at' => '2025-09-01 00:00:00',
                'updated_at' => '2025-09-01 00:00:00',
                'is_del' => 0
            ],
            [
                'key' => 'customer',
                'name' => 'Customer',
                'created_at' => '2025-09-01 00:00:00',
                'updated_at' => '2025-09-01 00:00:00',
                'is_del' => 0
            ],
        ]);
    }
}
