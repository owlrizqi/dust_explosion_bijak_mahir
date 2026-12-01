<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;


class Users extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'name' => 'Ali Bazli',
                'company_name' => '',
                'role' => 'super admin',
                'email' => 'super@example.com',
                'email_verified_at' => now(),
                'status' => 'active',
                'processed_by'=> 'Ali Bazli',
                'password' => Hash::make('password'),
                'remember_token' => Str::random(10),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Farah Najwa',
                'company_name' => '',
                'role' => 'admin',
                'email' => 'admin@example.com',
                'email_verified_at' => now(),
                'status' => 'active',
                'processed_by'=> 'Ali Bazli',
                'password' => Hash::make('password'),
                'remember_token' => Str::random(10),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Chow Kit',
                'company_name' => 'TechSolutions',
                'role' => 'user',
                'email' => 'user1@example.com',
                'email_verified_at' => now(),
                'status' => 'approved',
                'processed_by'=> 'Farah Najwa',
                'password' => Hash::make('password'),
                'remember_token' => Str::random(10),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            
        ]);
    }
}
