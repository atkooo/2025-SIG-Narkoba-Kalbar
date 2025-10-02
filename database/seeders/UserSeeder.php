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
                'full_name' => 'Okta Maulana',
                'phone_number' => '081234567891',
                'role' => 'masyarakat',
                'is_active' => true,
            ]
        );
    }
}
