<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create an admin user
        User::create([
            'name' => 'Admin User',
            'username' => 'admin',
            'email' => 'admin@iphonestore.com',
            'password' => Hash::make('admin123'),
            'email_verified_at' => now(),
        ]);
        
        // Also create a regular user
        User::create([
            'name' => 'Test User',
            'username' => 'testuser',
            'email' => 'test@iphonestore.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);
    }
}