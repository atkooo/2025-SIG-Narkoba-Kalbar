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
        // Create a reporter user with password "user123"
        User::firstOrCreate(
            ['username' => 'user'],
            [
                'email' => 'user@example.com',
                'password' => Hash::make('user123'),
                'full_name' => 'Okta Maulana',
                'phone_number' => '081234567891',
                'role' => 'reporter',
                'is_active' => true,
            ]
        );
        User::firstOrCreate(
            ['username' => 'admin'],
            [
                'email' => 'admin@bnn.go.id',
                'password' => Hash::make('admin123'),
                'full_name' => 'Administrator',
                'phone_number' => '081234567890',
                'role' => 'admin',
                'is_active' => true,
            ]
        );
        
        // Create an investigator user
        User::firstOrCreate(
            ['username' => 'investigator'],
            [
                'email' => 'investigator@bnn.go.id',
                'password' => Hash::make('investigator123'),
                'full_name' => 'Petugas Investigasi',
                'phone_number' => '081234567892',
                'role' => 'investigator',
                'is_active' => true,
            ]
        );
    }
}
