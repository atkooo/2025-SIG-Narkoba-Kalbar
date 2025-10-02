<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create a regular user with password "user123"
        User::firstOrCreate(
            ['username' => 'user'],
            [
                'email' => 'user@example.com',
                'password' => Hash::make('user123'),
                'full_name' => 'Regular User',
                'phone_number' => '081234567891',
                'role' => 'masyarakat',
                'is_active' => true,
            ]
        );

        // Create additional test users if needed
        User::firstOrCreate(
            ['username' => 'testuser'],
            [
                'email' => 'testuser@example.com',
                'password' => Hash::make('user123'),
                'full_name' => 'Test User',
                'phone_number' => '081234567892',
                'role' => 'masyarakat',
                'is_active' => true,
            ]
        );

        // Create a community reporter user
        User::firstOrCreate(
            ['username' => 'reporter'],
            [
                'email' => 'reporter@example.com',
                'password' => Hash::make('user123'),
                'full_name' => 'Community Reporter',
                'phone_number' => '081234567893',
                'role' => 'masyarakat',
                'is_active' => true,
            ]
        );
    }
}
