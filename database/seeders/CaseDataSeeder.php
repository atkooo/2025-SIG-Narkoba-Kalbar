<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CaseModel;
use App\Models\Location;
use App\Models\Suspect;
use App\Models\Evidence;
use App\Models\CaseSuspect;
use App\Models\CaseLocation;
use App\Models\DrugType;
use App\Models\User;
use Carbon\Carbon;

class CaseDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create sample users first
        $users = $this->createUsers();
        
        // Create sample locations
        $locations = $this->createLocations();
        
        // Create sample suspects
        $suspects = $this->createSuspects();
        
        // Get drug types (already seeded in migration)
        $drugTypes = DrugType::all();
        
        // Create sample cases with all relationships
        $this->createCases($users, $locations, $suspects, $drugTypes);
    }
    
    private function createUsers()
    {
        $users = collect();
        
        // Create admin user
        $admin = User::firstOrCreate(
            ['username' => 'admin'],
            [
                'full_name' => 'Admin BNN',
                'email' => 'admin@bnn.go.id',
                'password' => bcrypt('password'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );
        $users->push($admin);
        
        // Create investigator users
        $investigator1 = User::firstOrCreate(
            ['username' => 'budi.santoso'],
            [
                'full_name' => 'Budi Santoso',
                'email' => 'budi.santoso@bnn.go.id',
                'password' => bcrypt('password'),
                'role' => 'investigator',
                'email_verified_at' => now(),
            ]
        );
        $users->push($investigator1);
        
        $investigator2 = User::firstOrCreate(
            ['username' => 'siti.rahayu'],
            [
                'full_name' => 'Siti Rahayu',
                'email' => 'siti.rahayu@bnn.go.id',
                'password' => bcrypt('password'),
                'role' => 'investigator',
                'email_verified_at' => now(),
            ]
        );
        $users->push($investigator2);
        
        return $users;
    }
    
    private function createLocations()
    {
        $locations = collect();
        
        $locationData = [
            [
                'location_name' => 'Pasar Flamboyan',
                'address' => 'Jl. Flamboyan No. 123',
                'district' => 'Pontianak Selatan',
                'regency' => 'Kota Pontianak',
                'province' => 'Kalimantan Barat',
                'latitude' => -0.0263,
                'longitude' => 109.3425,
            ],
            [
                'location_name' => 'Terminal Kapuas',
                'address' => 'Jl. Kapuas Indah No. 45',
                'district' => 'Pontianak Utara',
                'regency' => 'Kota Pontianak',
                'province' => 'Kalimantan Barat',
                'latitude' => -0.0200,
                'longitude' => 109.3200,
            ],
            [
                'location_name' => 'Rumah Susun Sungai Jawi',
                'address' => 'Jl. Sungai Jawi Dalam',
                'district' => 'Pontianak Barat',
                'regency' => 'Kota Pontianak',
                'province' => 'Kalimantan Barat',
                'latitude' => -0.0300,
                'longitude' => 109.3000,
            ],
            [
                'location_name' => 'Warung Kopi Pak Ali',
                'address' => 'Jl. Gajah Mada No. 78',
                'district' => 'Pontianak Timur',
                'regency' => 'Kota Pontianak',
                'province' => 'Kalimantan Barat',
                'latitude' => -0.0400,
                'longitude' => 109.3500,
            ],
            [
                'location_name' => 'Gudang Bekas',
                'address' => 'Jl. Industri No. 12',
                'district' => 'Mempawah Hilir',
                'regency' => 'Mempawah',
                'province' => 'Kalimantan Barat',
                'latitude' => 0.2000,
                'longitude' => 109.0000,
            ],
            [
                'location_name' => 'Rumah Kos Pak Joko',
                'address' => 'Jl. Veteran No. 56',
                'district' => 'Singkawang Selatan',
                'regency' => 'Singkawang',
                'province' => 'Kalimantan Barat',
                'latitude' => 0.9000,
                'longitude' => 108.9000,
            ],
            [
                'location_name' => 'Toko Kelontong Sumber Rejeki',
                'address' => 'Jl. Diponegoro No. 89',
                'district' => 'Ketapang',
                'regency' => 'Ketapang',
                'province' => 'Kalimantan Barat',
                'latitude' => -1.8000,
                'longitude' => 109.9000,
            ],
            [
                'location_name' => 'Rumah Panggung Tepi Sungai',
                'address' => 'Jl. Sungai Kapuas Kecil',
                'district' => 'Sambas',
                'regency' => 'Sambas',
                'province' => 'Kalimantan Barat',
                'latitude' => 1.2000,
                'longitude' => 109.2000,
            ],
        ];
        
        foreach ($locationData as $data) {
            $location = Location::firstOrCreate(
                ['location_name' => $data['location_name'], 'address' => $data['address']],
                $data
            );
            $locations->push($location);
        }
        
        return $locations;
    }
    
    private function createSuspects()
    {
        $suspects = collect();
        
        $suspectData = [
            [
                'full_name' => 'Ahmad Wijaya',
                'original_name' => 'Ahmad Wijaya',
                'nik' => '6101234567890123',
                'alias' => 'Ahmad',
                'father_name' => 'Budi Wijaya',
                'nationality' => 'Indonesia',
                'date_of_birth' => '1985-03-15',
                'birth_place' => 'Pontianak',
                'age' => 39,
                'address' => 'Jl. Merdeka No. 123, Pontianak',
                'occupation' => 'Pedagang',
                'phone_number' => '081234567890',
                'gender' => 'laki-laki',
            ],
            [
                'full_name' => 'Sari Dewi',
                'original_name' => 'Sari Dewi',
                'nik' => '6101234567890124',
                'alias' => 'Sari',
                'father_name' => 'Joko Dewi',
                'nationality' => 'Indonesia',
                'date_of_birth' => '1990-07-22',
                'birth_place' => 'Singkawang',
                'age' => 34,
                'address' => 'Jl. Sudirman No. 45, Singkawang',
                'occupation' => 'Karyawan Swasta',
                'phone_number' => '081234567891',
                'gender' => 'perempuan',
            ],
            [
                'full_name' => 'Bambang Sutrisno',
                'original_name' => 'Bambang Sutrisno',
                'nik' => '6101234567890125',
                'alias' => 'Bambang',
                'father_name' => 'Sutrisno',
                'nationality' => 'Indonesia',
                'date_of_birth' => '1978-12-10',
                'birth_place' => 'Ketapang',
                'age' => 46,
                'address' => 'Jl. Gatot Subroto No. 67, Ketapang',
                'occupation' => 'Sopir',
                'phone_number' => '081234567892',
                'gender' => 'laki-laki',
            ],
            [
                'full_name' => 'Rina Sari',
                'original_name' => 'Rina Sari',
                'nik' => '6101234567890126',
                'alias' => 'Rina',
                'father_name' => 'Ahmad Sari',
                'nationality' => 'Indonesia',
                'date_of_birth' => '1992-05-18',
                'birth_place' => 'Mempawah',
                'age' => 32,
                'address' => 'Jl. Ahmad Yani No. 89, Mempawah',
                'occupation' => 'Penjaga Toko',
                'phone_number' => '081234567893',
                'gender' => 'perempuan',
            ],
            [
                'full_name' => 'Dedi Kurniawan',
                'original_name' => 'Dedi Kurniawan',
                'nik' => '6101234567890127',
                'alias' => 'Dedi',
                'father_name' => 'Kurniawan',
                'nationality' => 'Indonesia',
                'date_of_birth' => '1988-09-25',
                'birth_place' => 'Sambas',
                'age' => 36,
                'address' => 'Jl. Pahlawan No. 12, Sambas',
                'occupation' => 'Buruh',
                'phone_number' => '081234567894',
                'gender' => 'laki-laki',
            ],
            [
                'full_name' => 'Maya Sari',
                'original_name' => 'Maya Sari',
                'nik' => '6101234567890128',
                'alias' => 'Maya',
                'father_name' => 'Sari',
                'nationality' => 'Indonesia',
                'date_of_birth' => '1995-01-30',
                'birth_place' => 'Pontianak',
                'age' => 29,
                'address' => 'Jl. Imam Bonjol No. 34, Pontianak',
                'occupation' => 'Mahasiswa',
                'phone_number' => '081234567895',
                'gender' => 'perempuan',
            ],
        ];
        
        foreach ($suspectData as $data) {
            $suspect = Suspect::firstOrCreate(
                ['nik' => $data['nik']],
                $data
            );
            $suspects->push($suspect);
        }
        
        return $suspects;
    }
    
    private function createCases($users, $locations, $suspects, $drugTypes)
    {
        $cases = collect();
        
        // Case 1: Penangkapan di Pasar Flamboyan
        $case1 = CaseModel::firstOrCreate(
            ['case_number' => '001/I/2025/Bid Berantas'],
            [
                'incident_date' => '2025-01-15',
                'location_id' => $locations[0]->location_id,
                'status' => 'investigasi',
                'source' => 'laporan',
                'unit' => 'Bid Berantas',
                'reported_by' => $users[0]->user_id,
                'handled_by' => $users[1]->user_id,
                'description' => 'Penangkapan tersangka penjual narkoba di Pasar Flamboyan. Tersangka tertangkap tangan menjual sabu-sabu kepada pembeli.',
            ]
        );
        
        // Add suspects to case 1
        CaseSuspect::create([
            'case_id' => $case1->case_id,
            'suspect_id' => $suspects[0]->suspect_id,
            'role_in_case' => 'pelaku_utama',
            'arrest_date' => '2025-01-15 14:30:00',
            'location_id' => $locations[0]->location_id,
            'notes' => 'Tertangkap tangan menjual sabu-sabu',
        ]);
        
        // Add evidence to case 1
        Evidence::create([
            'case_id' => $case1->case_id,
            'drug_type_id' => $drugTypes[1]->drug_type_id, // Sabu-sabu
            'quantity' => 25.50,
            'description' => 'Sabu-sabu kristal putih dalam plastik klip',
            'location_id' => $locations[0]->location_id,
            'collected_at' => '2025-01-15 15:00:00',
            'collected_by' => $users[1]->user_id,
            'status' => 'active',
            'storage_location' => 'Gudang BNN Pontianak',
            'notes' => 'Bukti utama dari penangkapan',
        ]);
        
        // Add case locations
        CaseLocation::create([
            'case_id' => $case1->case_id,
            'location_id' => $locations[0]->location_id,
            'location_role' => 'tempat_kejadian',
            'description' => 'Lokasi penangkapan tersangka',
        ]);
        
        $cases->push($case1);
        
        // Case 2: Penangkapan di Terminal Kapuas
        $case2 = CaseModel::create([
            'incident_date' => '2025-01-20',
            'location_id' => $locations[1]->location_id,
            'status' => 'investigasi',
            'source' => 'internal',
            'unit' => 'Bid Berantas',
            'reported_by' => $users[1]->user_id,
            'handled_by' => $users[2]->user_id,
            'description' => 'Operasi penggerebekan di Terminal Kapuas. Ditemukan beberapa tersangka yang sedang melakukan transaksi narkoba.',
        ]);
        
        // Add suspects to case 2
        CaseSuspect::create([
            'case_id' => $case2->case_id,
            'suspect_id' => $suspects[1]->suspect_id,
            'role_in_case' => 'pelaku_utama',
            'arrest_date' => '2025-01-20 10:15:00',
            'location_id' => $locations[1]->location_id,
            'notes' => 'Tertangkap saat melakukan transaksi',
        ]);
        
        CaseSuspect::create([
            'case_id' => $case2->case_id,
            'suspect_id' => $suspects[2]->suspect_id,
            'role_in_case' => 'pelaku_pendukung',
            'arrest_date' => '2025-01-20 10:20:00',
            'location_id' => $locations[1]->location_id,
            'notes' => 'Berperan sebagai kurir',
        ]);
        
        // Add evidence to case 2
        Evidence::create([
            'case_id' => $case2->case_id,
            'drug_type_id' => $drugTypes[0]->drug_type_id, // Ganja
            'quantity' => 150.00,
            'description' => 'Ganja kering dalam kantong plastik',
            'location_id' => $locations[1]->location_id,
            'collected_at' => '2025-01-20 11:00:00',
            'collected_by' => $users[2]->user_id,
            'status' => 'active',
            'storage_location' => 'Gudang BNN Pontianak',
            'notes' => 'Bukti dari penggerebekan terminal',
        ]);
        
        Evidence::create([
            'case_id' => $case2->case_id,
            'drug_type_id' => $drugTypes[2]->drug_type_id, // Ekstasi
            'quantity' => 50.00,
            'description' => 'Tablet ekstasi warna pink',
            'location_id' => $locations[1]->location_id,
            'collected_at' => '2025-01-20 11:05:00',
            'collected_by' => $users[2]->user_id,
            'status' => 'active',
            'storage_location' => 'Gudang BNN Pontianak',
            'notes' => 'Tablet ekstasi ditemukan di tas tersangka',
        ]);
        
        // Add case locations
        CaseLocation::create([
            'case_id' => $case2->case_id,
            'location_id' => $locations[1]->location_id,
            'location_role' => 'tempat_kejadian',
            'description' => 'Lokasi penggerebekan terminal',
        ]);
        
        $cases->push($case2);
        
        // Case 3: Penangkapan di Rumah Susun
        $case3 = CaseModel::create([
            'incident_date' => '2025-01-25',
            'location_id' => $locations[2]->location_id,
            'status' => 'dilaporkan',
            'source' => 'laporan',
            'unit' => 'Bid Berantas',
            'reported_by' => $users[0]->user_id,
            'handled_by' => $users[1]->user_id,
            'description' => 'Laporan masyarakat tentang aktivitas mencurigakan di rumah susun. Tersangka diduga menyimpan narkoba di dalam unit.',
        ]);
        
        // Add suspects to case 3
        CaseSuspect::create([
            'case_id' => $case3->case_id,
            'suspect_id' => $suspects[3]->suspect_id,
            'role_in_case' => 'pelaku_utama',
            'arrest_date' => null, // Belum ditangkap
            'location_id' => $locations[2]->location_id,
            'notes' => 'Masih dalam investigasi',
        ]);
        
        // Add evidence to case 3
        Evidence::create([
            'case_id' => $case3->case_id,
            'drug_type_id' => $drugTypes[1]->drug_type_id, // Sabu-sabu
            'quantity' => 10.00,
            'description' => 'Sabu-sabu dalam kemasan kecil',
            'location_id' => $locations[2]->location_id,
            'collected_at' => '2025-01-25 16:30:00',
            'collected_by' => $users[1]->user_id,
            'status' => 'active',
            'storage_location' => 'Gudang BNN Pontianak',
            'notes' => 'Ditemukan saat penggeledahan',
        ]);
        
        // Add case locations
        CaseLocation::create([
            'case_id' => $case3->case_id,
            'location_id' => $locations[2]->location_id,
            'location_role' => 'tempat_kejadian',
            'description' => 'Unit rumah susun tempat tersangka tinggal',
        ]);
        
        $cases->push($case3);
        
        // Case 4: Penangkapan di Warung Kopi
        $case4 = CaseModel::create([
            'incident_date' => '2025-01-28',
            'location_id' => $locations[3]->location_id,
            'status' => 'investigasi',
            'source' => 'internal',
            'unit' => 'Bid Berantas',
            'reported_by' => $users[2]->user_id,
            'handled_by' => $users[1]->user_id,
            'description' => 'Operasi penyamaran di warung kopi. Tersangka tertangkap saat melakukan transaksi dengan pembeli.',
        ]);
        
        // Add suspects to case 4
        CaseSuspect::create([
            'case_id' => $case4->case_id,
            'suspect_id' => $suspects[4]->suspect_id,
            'role_in_case' => 'pelaku_utama',
            'arrest_date' => '2025-01-28 19:45:00',
            'location_id' => $locations[3]->location_id,
            'notes' => 'Tertangkap saat transaksi',
        ]);
        
        CaseSuspect::create([
            'case_id' => $case4->case_id,
            'suspect_id' => $suspects[5]->suspect_id,
            'role_in_case' => 'saksi',
            'arrest_date' => null,
            'location_id' => $locations[3]->location_id,
            'notes' => 'Saksi yang melihat transaksi',
        ]);
        
        // Add evidence to case 4
        Evidence::create([
            'case_id' => $case4->case_id,
            'drug_type_id' => $drugTypes[0]->drug_type_id, // Ganja
            'quantity' => 75.00,
            'description' => 'Ganja dalam kemasan plastik hitam',
            'location_id' => $locations[3]->location_id,
            'collected_at' => '2025-01-28 20:00:00',
            'collected_by' => $users[1]->user_id,
            'status' => 'active',
            'storage_location' => 'Gudang BNN Pontianak',
            'notes' => 'Bukti dari operasi penyamaran',
        ]);
        
        // Add case locations
        CaseLocation::create([
            'case_id' => $case4->case_id,
            'location_id' => $locations[3]->location_id,
            'location_role' => 'tempat_kejadian',
            'description' => 'Warung kopi tempat transaksi',
        ]);
        
        $cases->push($case4);
        
        // Case 5: Penangkapan di Gudang Bekas
        $case5 = CaseModel::create([
            'incident_date' => '2025-02-01',
            'location_id' => $locations[4]->location_id,
            'status' => 'ditutup',
            'source' => 'laporan',
            'unit' => 'Bid Berantas',
            'reported_by' => $users[0]->user_id,
            'handled_by' => $users[2]->user_id,
            'description' => 'Kasus penyelundupan narkoba melalui gudang bekas. Tersangka menggunakan gudang sebagai tempat penyimpanan sementara.',
        ]);
        
        // Add suspects to case 5
        CaseSuspect::create([
            'case_id' => $case5->case_id,
            'suspect_id' => $suspects[0]->suspect_id,
            'role_in_case' => 'pelaku_utama',
            'arrest_date' => '2025-02-01 08:00:00',
            'location_id' => $locations[4]->location_id,
            'notes' => 'Tertangkap saat mengambil barang dari gudang',
        ]);
        
        // Add evidence to case 5
        Evidence::create([
            'case_id' => $case5->case_id,
            'drug_type_id' => $drugTypes[3]->drug_type_id, // Heroin
            'quantity' => 5.00,
            'description' => 'Heroin dalam kemasan kecil',
            'location_id' => $locations[4]->location_id,
            'collected_at' => '2025-02-01 08:30:00',
            'collected_by' => $users[2]->user_id,
            'status' => 'active',
            'storage_location' => 'Gudang BNN Pontianak',
            'notes' => 'Bukti dari penyelundupan',
        ]);
        
        Evidence::create([
            'case_id' => $case5->case_id,
            'drug_type_id' => $drugTypes[4]->drug_type_id, // Kokain
            'quantity' => 3.50,
            'description' => 'Kokain dalam kemasan plastik',
            'location_id' => $locations[4]->location_id,
            'collected_at' => '2025-02-01 08:35:00',
            'collected_by' => $users[2]->user_id,
            'status' => 'active',
            'storage_location' => 'Gudang BNN Pontianak',
            'notes' => 'Kokain ditemukan di tempat tersembunyi',
        ]);
        
        // Add case locations
        CaseLocation::create([
            'case_id' => $case5->case_id,
            'location_id' => $locations[4]->location_id,
            'location_role' => 'tempat_penyimpanan',
            'description' => 'Gudang bekas tempat penyimpanan narkoba',
        ]);
        
        $cases->push($case5);
        
        return $cases;
    }
}
