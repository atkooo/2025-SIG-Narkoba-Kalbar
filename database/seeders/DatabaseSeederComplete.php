<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\CaseModel;
use App\Models\Suspect;
use App\Models\Evidence;
use App\Models\Report;
use App\Models\DrugType;
use Illuminate\Support\Facades\Hash;

class DatabaseSeederComplete extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user if not exists
        User::firstOrCreate(
            ['username' => 'admin'],
            [
                'email' => 'admin@bnn-kalbar.com',
                'password' => Hash::make('password'),
                'full_name' => 'Admin BNN Kalbar',
                'phone_number' => '085212345678',
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        // Create sample users
        $sampleUsers = [
            [
                'username' => 'investigator1',
                'email' => 'investigator1@bnn-kalbar.com',
                'password' => Hash::make('password'),
                'full_name' => 'Insp. Ahmad Hidayat',
                'phone_number' => '085212345679',
                'role' => 'investigator',
                'is_active' => true,
            ],
            [
                'username' => 'investigator2',
                'email' => 'investigator2@bnn-kalbar.com',
                'password' => Hash::make('password'),
                'full_name' => 'Ipda Siti Nurhaliza',
                'phone_number' => '085212345680',
                'role' => 'investigator',
                'is_active' => true,
            ],
            [
                'username' => 'investigator3',
                'email' => 'investigator3@bnn-kalbar.com',
                'password' => Hash::make('password'),
                'full_name' => 'Aiptu Joko Widodo',
                'phone_number' => '085212345681',
                'role' => 'investigator',
                'is_active' => true,
            ],
        ];

        foreach ($sampleUsers as $user) {
            User::firstOrCreate(['username' => $user['username']], $user);
        }

        // Seed drug types
        $drugTypes = [
            [
                'drug_name' => 'Sabu-sabu (Metamfetamin)',
                'category' => 'stimulant',
                'unit' => 'gram',
                'description' => 'Stimulan sintetik yang sangat adiktif',
                'active' => true,
            ],
            [
                'drug_name' => 'Ganja (Cannabis)',
                'category' => 'depressant',
                'unit' => 'gram',
                'description' => 'Tanaman psikoaktif asal konopi',
                'active' => true,
            ],
            [
                'drug_name' => 'Ekstasi (MDMA)',
                'category' => 'stimulant',
                'unit' => 'butir',
                'description' => 'Tablet penambah rasa empati',
                'active' => true,
            ],
            [
                'drug_name' => 'Heroin',
                'category' => 'opiate',
                'unit' => 'gram',
                'description' => 'Derivat morfin sintetik',
                'active' => true,
            ],
            [
                'drug_name' => 'Kokain',
                'category' => 'stimulant',
                'unit' => 'gram',
                'description' => 'Stimulan alami dari daun koka',
                'active' => true,
            ],
        ];

        foreach ($drugTypes as $drugType) {
            DrugType::create($drugType);
        }

        // Create sample cases
        $casesData = [
            [
                'case_number' => 'KLS-2025-001',
                'incident_date' => '2025-01-15 10:30:00',
                'district' => 'Pontianak Utara',
                'regency' => 'Pontianak',
                'province' => 'Kalimantan Barat',
                'status' => 'investigasi',
                'description' => 'Penangkapan tersangka dengan penyitaan sabu-sabu di daerah Pontianak Utara',
                'reported_by' => 1,
                'handled_by' => 2,
            ],
            [
                'case_number' => 'KLS-2025-002',
                'incident_date' => '2025-01-16 14:20:00',
                'district' => 'Sambas',
                'regency' => 'Sambas',
                'province' => 'Kalimantan Barat',
                'status' => 'dilaporkan',
                'description' => 'Operasi penggerebekan tempat pemrosesan ganja di Sambas',
                'reported_by' => 3,
                'handled_by' => 2,
            ],
            [
                'case_number' => 'KLS-2025-003',
                'incident_date' => '2025-01-17 09:15:00',
                'district' => 'Singkawang',
                'regency' => 'Singkawang',
                'province' => 'Kalimantan Barat',
                'status' => 'pengembangan',
                'description' => 'Penangkapan jaringan penjualan ekstasi di Singkawang',
                'reported_by' => 4,
                'handled_by' => 3,
            ],
        ];

        foreach ($casesData as $caseData) {
            CaseModel::create($caseData);
        }

        // Create sample suspects
        $suspectsData = [
            [
                'full_name' => 'Budi Santoso',
                'alias' => 'Budi',
                'father_name' => 'Santoso Wijaya',
                'nationality' => 'Indonesia',
                'date_of_birth' => '1990-03-15',
                'address' => 'Jl. Merdeka No. 123, Pontianak',
                'phone_number' => '085212345678',
                'gender' => 'male',
            ],
            [
                'full_name' => 'Siti Aminah',
                'alias' => 'Siti',
                'father_name' => 'Amin Rachman',
                'nationality' => 'Indonesia',
                'date_of_birth' => '1997-07-22',
                'address' => 'Jl. Diponegoro No. 45, Sambas',
                'phone_number' => '085312345678',
                'gender' => 'female',
            ],
            [
                'full_name' => 'Ahmad Wijaya',
                'alias' => 'Ahmad',
                'father_name' => 'Wijaya Sudirman',
                'nationality' => 'Indonesia',
                'date_of_birth' => '1983-11-08',
                'address' => 'Jl. Gajah Mada No. 67, Singkawang',
                'phone_number' => '085412345678',
                'gender' => 'male',
            ],
        ];

        foreach ($suspectsData as $suspectData) {
            Suspect::create($suspectData);
        }

        // Link suspects to cases
        $suspectCases = [
            ['suspect_id' => 1, 'case_id' => 1, 'role_in_case' => 'pelaku'],
            ['suspect_id' => 2, 'case_id' => 2, 'role_in_case' => 'pelaku'],
            ['suspect_id' => 3, 'case_id' => 3, 'role_in_case' => 'pelaku'],
        ];

        foreach ($suspectCases as $sc) {
            \DB::table('case_suspects')->insert([
                'case_id' => $sc['case_id'],
                'suspect_id' => $sc['suspect_id'],
                'role_in_case' => $sc['role_in_case'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Create sample evidence
        $evidenceData = [
            [
                'case_id' => 1,
                'drug_type_id' => 1, // Sabu-sabu
                'quantity' => 15.5,
                'description' => 'Sabu-sabu dalam kemasan plastik transparan, terdapat kristal putih',
                'storage_location' => 'Gudang BNN Kalbar - Rak A-1',
                'collected_at' => '2025-01-15 11:00:00',
                'collected_by' => 2,
                'status' => 'active',
                'notes' => 'Bukti dalam kondisi baik, disimpan pada suhu ruangan',
            ],
            [
                'case_id' => 2,
                'drug_type_id' => 2, // Ganja
                'quantity' => 250.0,
                'description' => 'Daun ganja dalam kondisi kering, kemasan karung plastik',
                'storage_location' => 'Gudang BNN Kalbar - Rak B-3',
                'collected_at' => '2025-01-16 15:30:00',
                'collected_by' => 3,
                'status' => 'active',
                'notes' => 'Ditimbang ulang setelah penyimpanan',
            ],
            [
                'case_id' => 3,
                'drug_type_id' => 3, // Ekstasi
                'quantity' => 50,
                'description' => 'Tablet ekstasi warna kuning dan merah, diameter 0.8 cm',
                'storage_location' => 'Gudang BNN Kalbar - Rak C-2',
                'collected_at' => '2025-01-17 10:15:00',
                'collected_by' => 4,
                'status' => 'active',
                'notes' => 'Dikemas dalam kantong plastik tertutup',
            ],
        ];

        foreach ($evidenceData as $evidence) {
            Evidence::create($evidence);
        }

        // Create sample reports
        $reportsData = [
            [
                'case_id' => 1,
                'reporter_id' => 2,
                'report_type' => 'technical_report',
                'report_content' => 'Hasil investigasi kasus KLS-2025-001 menunjukkan tersangka Budi Santoso telah melakukan transaksi narkoba jenis sabu-sabu sebanyak 15.5 gram. Tersangka ditangkap di daerah Pontianak Utara pada tanggal 15 Januari 2025. Barang bukti telah disita dan disimpan dengan aman di gudang BNN Kalbar.',
                'submitted_at' => now(),
                'status' => 'approved',
                'approved_by' => 1,
                'approved_at' => now()->addHours(2),
                'admin_notes' => 'Laporan investigasi lengkap dan akurat',
            ],
            [
                'case_id' => 2,
                'reporter_id' => 3,
                'report_type' => 'field_coordination',
                'report_content' => 'Pengamatan pada kasus KLS-2025-002 menunjukkan pola operasi tersangka dalam mengelola tempat pemrosesan ganja. Tersangka menggunakan modus operandi yang terorganisir dengan jaringan distribusi yang luas di wilayah Sambas.',
                'submitted_at' => now(),
                'status' => 'pending',
            ],
        ];

        foreach ($reportsData as $reportData) {
            Report::create($reportData);
        }

        $this->command->info('Database seeded successfully with sample data!');
        $this->command->info('Login credentials:');
        $this->command->info('Username: admin');
        $this->command->info('Password: password');
        $this->command->info('Email: admin@bnn-kalbar.com');
    }
}
