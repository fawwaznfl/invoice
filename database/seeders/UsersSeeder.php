<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsersSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([
            'name' => 'Superadmin',
            'username' => 'superadmin',
            'email' => 'superadmin@example.com',
            'telepon' => '08556351828',
            'password' => Hash::make('superadmin123'),
            'alamat' => 'lodaya 2',
            'dashboard_type' => 'superadmin',
            'created_at' => now(),
            'updated_at' => now()
        ]);
    }
}