<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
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
    }
}