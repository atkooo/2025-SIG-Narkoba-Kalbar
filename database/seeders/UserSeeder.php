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
        $this->createAdminUsers();
        
        $this->createInvestigatorUsers();
        
        $this->createReporterUsers();
        
        $this->createMasyarakatUsers();
    }

    private function createAdminUsers()
    {
        $adminUsers = [
            [
                'username' => 'admin',
                'email' => 'admin@bnnp-kalbar.go.id',
                'password' => 'admin123',
                'full_name' => 'Administrator BNNP Kalbar',
                'phone_number' => '081234567890',
                'role' => 'admin',
            ],
            [
                'username' => 'kepala_bnnp',
                'email' => 'kepala@bnnp-kalbar.go.id',
                'password' => 'kepala123',
                'full_name' => 'Kepala BNNP Kalimantan Barat',
                'phone_number' => '081234567891',
                'role' => 'admin',
            ],
            [
                'username' => 'sekretaris',
                'email' => 'sekretaris@bnnp-kalbar.go.id',
                'password' => 'sekretaris123',
                'full_name' => 'Sekretaris BNNP Kalimantan Barat',
                'phone_number' => '081234567892',
                'role' => 'admin',
            ]
        ];

        foreach ($adminUsers as $user) {
            User::firstOrCreate(
                ['username' => $user['username']],
                [
                    'email' => $user['email'],
                    'password' => Hash::make($user['password']),
                    'full_name' => $user['full_name'],
                    'phone_number' => $user['phone_number'],
                    'role' => $user['role'],
                    'is_active' => true,
                    'email_verified_at' => now(),
                ]
            );
        }
    }

    private function createInvestigatorUsers()
    {
        $investigatorUsers = [
            [
                'username' => 'investigator',
                'email' => 'investigator@bnnp-kalbar.go.id',
                'password' => 'investigator123',
                'full_name' => 'Petugas Investigasi BNNP Kalbar',
                'phone_number' => '081234567893',
                'role' => 'investigator',
            ],
            [
                'username' => 'bid_berantas',
                'email' => 'berantas@bnnp-kalbar.go.id',
                'password' => 'berantas123',
                'full_name' => 'Kepala Bidang Pemberantasan',
                'phone_number' => '081234567894',
                'role' => 'investigator',
            ],
            [
                'username' => 'kasubid_ops',
                'email' => 'ops@bnnp-kalbar.go.id',
                'password' => 'ops123',
                'full_name' => 'Kasubid Operasi',
                'phone_number' => '081234567895',
                'role' => 'investigator',
            ],
            [
                'username' => 'kasubid_intel',
                'email' => 'intel@bnnp-kalbar.go.id',
                'password' => 'intel123',
                'full_name' => 'Kasubid Intelijen',
                'phone_number' => '081234567896',
                'role' => 'investigator',
            ],
            [
                'username' => 'petugas_lapangan',
                'email' => 'lapangan@bnnp-kalbar.go.id',
                'password' => 'lapangan123',
                'full_name' => 'Petugas Lapangan',
                'phone_number' => '081234567897',
                'role' => 'investigator',
            ]
        ];

        foreach ($investigatorUsers as $user) {
            User::firstOrCreate(
                ['username' => $user['username']],
                [
                    'email' => $user['email'],
                    'password' => Hash::make($user['password']),
                    'full_name' => $user['full_name'],
                    'phone_number' => $user['phone_number'],
                    'role' => $user['role'],
                    'is_active' => true,
                    'email_verified_at' => now(),
                ]
            );
        }
    }

    private function createReporterUsers()
    {
        $reporterUsers = [
            [
                'username' => 'user',
                'email' => 'user@bnnp-kalbar.go.id',
                'password' => 'user123',
                'full_name' => 'Okta Maulana',
                'phone_number' => '081234567898',
                'role' => 'reporter',
            ],
            [
                'username' => 'operator',
                'email' => 'operator@bnnp-kalbar.go.id',
                'password' => 'operator123',
                'full_name' => 'Operator Sistem',
                'phone_number' => '081234567899',
                'role' => 'reporter',
            ],
            [
                'username' => 'staff_admin',
                'email' => 'staff@bnnp-kalbar.go.id',
                'password' => 'staff123',
                'full_name' => 'Staff Administrasi',
                'phone_number' => '081234567900',
                'role' => 'reporter',
            ],
            [
                'username' => 'petugas_input',
                'email' => 'input@bnnp-kalbar.go.id',
                'password' => 'input123',
                'full_name' => 'Petugas Input Data',
                'phone_number' => '081234567901',
                'role' => 'reporter',
            ],
            [
                'username' => 'koordinator',
                'email' => 'koordinator@bnnp-kalbar.go.id',
                'password' => 'koordinator123',
                'full_name' => 'Koordinator Wilayah',
                'phone_number' => '081234567902',
                'role' => 'reporter',
            ]
        ];

        foreach ($reporterUsers as $user) {
            User::firstOrCreate(
                ['username' => $user['username']],
                [
                    'email' => $user['email'],
                    'password' => Hash::make($user['password']),
                    'full_name' => $user['full_name'],
                    'phone_number' => $user['phone_number'],
                    'role' => $user['role'],
                    'is_active' => true,
                    'email_verified_at' => now(),
                ]
            );
        }
    }

    private function createMasyarakatUsers()
    {
        $masyarakatUsers = [
            [
                'username' => 'masyarakat',
                'email' => 'masyarakat@bnnp-kalbar.go.id',
                'password' => 'masyarakat123',
                'full_name' => 'Masyarakat Umum',
                'phone_number' => '081234567903',
                'role' => 'masyarakat',
            ],
            [
                'username' => 'warga_pontianak',
                'email' => 'warga.pontianak@bnnp-kalbar.go.id',
                'password' => 'warga123',
                'full_name' => 'Warga Pontianak',
                'phone_number' => '081234567904',
                'role' => 'masyarakat',
            ],
            [
                'username' => 'warga_singkawang',
                'email' => 'warga.singkawang@bnnp-kalbar.go.id',
                'password' => 'warga123',
                'full_name' => 'Warga Singkawang',
                'phone_number' => '081234567905',
                'role' => 'masyarakat',
            ],
            [
                'username' => 'warga_ketapang',
                'email' => 'warga.ketapang@bnnp-kalbar.go.id',
                'password' => 'warga123',
                'full_name' => 'Warga Ketapang',
                'phone_number' => '081234567906',
                'role' => 'masyarakat',
            ],
            [
                'username' => 'warga_sambas',
                'email' => 'warga.sambas@bnnp-kalbar.go.id',
                'password' => 'warga123',
                'full_name' => 'Warga Sambas',
                'phone_number' => '081234567907',
                'role' => 'masyarakat',
            ]
        ];

        foreach ($masyarakatUsers as $user) {
            User::firstOrCreate(
                ['username' => $user['username']],
                [
                    'email' => $user['email'],
                    'password' => Hash::make($user['password']),
                    'full_name' => $user['full_name'],
                    'phone_number' => $user['phone_number'],
                    'role' => $user['role'],
                    'is_active' => true,
                    'email_verified_at' => now(),
                ]
            );
        }
    }
}
