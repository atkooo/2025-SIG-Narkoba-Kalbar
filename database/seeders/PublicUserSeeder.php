<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class PublicUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create sample public users who can report cases
        $publicUsers = [
            [
                'username' => 'masyarakat1',
                'email' => 'masyarakat1@example.com',
                'password' => Hash::make('masyarakat123'),
                'full_name' => 'Ahmad Wijaya',
                'phone_number' => '081234567891',
                'role' => 'masyarakat',
                'is_active' => true,
            ],
            [
                'username' => 'masyarakat2',
                'email' => 'masyarakat2@example.com',
                'password' => Hash::make('masyarakat123'),
                'full_name' => 'Siti Nurhaliza',
                'phone_number' => '081234567892',
                'role' => 'masyarakat',
                'is_active' => true,
            ],
            [
                'username' => 'masyarakat3',
                'email' => 'masyarakat3@example.com',
                'password' => Hash::make('masyarakat123'),
                'full_name' => 'Budi Santoso',
                'phone_number' => '081234567893',
                'role' => 'masyarakat',
                'is_active' => true,
            ],
            [
                'username' => 'masyarakat4',
                'email' => 'masyarakat4@example.com',
                'password' => Hash::make('masyarakat123'),
                'full_name' => 'Dewi Kartika',
                'phone_number' => '081234567894',
                'role' => 'masyarakat',
                'is_active' => true,
            ],
            [
                'username' => 'masyarakat5',
                'email' => 'masyarakat5@example.com',
                'password' => Hash::make('masyarakat123'),
                'full_name' => 'Rizki Pratama',
                'phone_number' => '081234567895',
                'role' => 'masyarakat',
                'is_active' => true,
            ],
        ];

        foreach ($publicUsers as $userData) {
            User::firstOrCreate(
                ['username' => $userData['username']],
                $userData
            );
        }
    }
}
