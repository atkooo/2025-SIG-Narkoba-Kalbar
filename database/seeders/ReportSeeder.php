<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Report;
use App\Models\Location;
use App\Models\User;
use Carbon\Carbon;

class ReportSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get or create users for reporting
        $reporter1 = User::firstOrCreate(
            ['username' => 'reporter1'],
            [
                'email' => 'reporter1@example.com',
                'password' => bcrypt('password123'),
                'full_name' => 'Ahmad Wijaya',
                'phone_number' => '081234567890',
                'role' => 'masyarakat',
                'is_active' => true,
            ]
        );

        $reporter2 = User::firstOrCreate(
            ['username' => 'reporter2'],
            [
                'email' => 'reporter2@example.com',
                'password' => bcrypt('password123'),
                'full_name' => 'Siti Nurhaliza',
                'phone_number' => '081234567891',
                'role' => 'masyarakat',
                'is_active' => true,
            ]
        );

        $reporter3 = User::firstOrCreate(
            ['username' => 'reporter3'],
            [
                'email' => 'reporter3@example.com',
                'password' => bcrypt('password123'),
                'full_name' => 'Budi Santoso',
                'phone_number' => '081234567892',
                'role' => 'masyarakat',
                'is_active' => true,
            ]
        );

        // Get admin user for approval
        $admin = User::where('role', 'admin')->first();

        // Create locations
        $location1 = Location::firstOrCreate(
            ['location_name' => 'Pasar Flamboyan'],
            [
                'address' => 'Jl. Flamboyan, Pontianak Selatan, Kota Pontianak',
                'district' => 'Pontianak Selatan',
                'regency' => 'Kota Pontianak',
                'province' => 'Kalimantan Barat',
                'latitude' => -0.0263,
                'longitude' => 109.3425,
                'location_type' => 'tempat_kejadian',
            ]
        );

        $location2 = Location::firstOrCreate(
            ['location_name' => 'Terminal Bus Kapuas'],
            [
                'address' => 'Jl. Kapuas, Pontianak Utara, Kota Pontianak',
                'district' => 'Pontianak Utara',
                'regency' => 'Kota Pontianak',
                'province' => 'Kalimantan Barat',
                'latitude' => -0.0222,
                'longitude' => 109.3333,
                'location_type' => 'tempat_kejadian',
            ]
        );

        $location3 = Location::firstOrCreate(
            ['location_name' => 'Kawasan Wisata Taman Alun Kapuas'],
            [
                'address' => 'Jl. Rahadi Usman, Pontianak Kota, Kota Pontianak',
                'district' => 'Pontianak Kota',
                'regency' => 'Kota Pontianak',
                'province' => 'Kalimantan Barat',
                'latitude' => -0.0208,
                'longitude' => 109.3422,
                'location_type' => 'tempat_kejadian',
            ]
        );

        // Create reports
        $reports = [
            [
                'reporter_id' => $reporter1->user_id,
                'report_type' => 'laporan_masyarakat',
                'title' => 'Laporan Dugaan Peredaran Narkoba di Pasar Flamboyan',
                'report_content' => 'Saya melihat aktivitas mencurigakan di sekitar Pasar Flamboyan pada hari Minggu kemarin. Ada beberapa orang yang terlihat melakukan transaksi tidak wajar di area parkir belakang pasar. Mereka sering bertemu di jam-jam tertentu dan terlihat sangat waspada terhadap orang lain. Saya khawatir ini terkait dengan peredaran narkoba karena perilaku mereka sangat mencurigakan.',
                'attachment' => null,
                'submitted_at' => Carbon::now()->subDays(5),
                'status' => 'approved',
                'approved_by' => $admin ? $admin->user_id : null,
                'approved_at' => Carbon::now()->subDays(3),
                'admin_notes' => 'Laporan telah diverifikasi dan ditindaklanjuti oleh tim investigasi.',
                'requested_info' => null,
                'info_requested_at' => null,
                'report_number' => 'LAP-KALBAR-' . Carbon::now()->subDays(5)->format('Y-m-d') . '-0001',
                'incident_datetime' => Carbon::now()->subDays(7)->setTime(14, 30),
                'location_id' => $location1->location_id,
                'is_confidential' => false,
                'is_anonymous' => false,
            ],
            [
                'reporter_id' => $reporter2->user_id,
                'report_type' => 'laporan_masyarakat',
                'title' => 'Kecurigaan Penjualan Obat Terlarang di Terminal Bus',
                'report_content' => 'Sebagai warga yang sering menggunakan Terminal Bus Kapuas, saya melihat ada beberapa orang yang menawarkan obat-obatan terlarang kepada penumpang. Mereka biasanya mendekati penumpang yang terlihat lelah atau stress. Saya sudah melihat ini beberapa kali dalam seminggu terakhir. Mereka sangat licik dan cepat menghilang ketika ada petugas keamanan yang mendekat.',
                'attachment' => null,
                'submitted_at' => Carbon::now()->subDays(3),
                'status' => 'pending',
                'approved_by' => null,
                'approved_at' => null,
                'admin_notes' => null,
                'requested_info' => 'Mohon informasi lebih detail tentang ciri-ciri fisik pelaku dan waktu kejadian yang lebih spesifik.',
                'info_requested_at' => Carbon::now()->subDays(1),
                'report_number' => 'LAP-KALBAR-' . Carbon::now()->subDays(3)->format('Y-m-d') . '-0002',
                'incident_datetime' => Carbon::now()->subDays(4)->setTime(16, 45),
                'location_id' => $location2->location_id,
                'is_confidential' => true,
                'is_anonymous' => false,
            ],
            [
                'reporter_id' => $reporter3->user_id,
                'report_type' => 'laporan_masyarakat',
                'title' => 'Aktivitas Mencurigakan di Taman Alun Kapuas',
                'report_content' => 'Saya dan keluarga sedang berjalan-jalan di Taman Alun Kapuas pada malam hari dan melihat sekelompok remaja yang terlihat mengonsumsi sesuatu yang mencurigakan. Mereka duduk di bangku taman dan terlihat sangat mabuk atau under influence. Ada bau aneh yang tercium dari area tersebut. Saya khawatir ini terkait dengan penyalahgunaan narkoba di tempat umum yang seharusnya aman untuk keluarga.',
                'attachment' => null,
                'submitted_at' => Carbon::now()->subDays(1),
                'status' => 'need_info',
                'approved_by' => null,
                'approved_at' => null,
                'admin_notes' => null,
                'requested_info' => 'Bisakah Anda memberikan deskripsi yang lebih detail tentang remaja tersebut? Berapa jumlah mereka dan apa yang persisnya mereka lakukan?',
                'info_requested_at' => Carbon::now()->subHours(12),
                'report_number' => 'LAP-KALBAR-' . Carbon::now()->subDays(1)->format('Y-m-d') . '-0003',
                'incident_datetime' => Carbon::now()->subDays(2)->setTime(20, 15),
                'location_id' => $location3->location_id,
                'is_confidential' => false,
                'is_anonymous' => true,
            ],
        ];

        foreach ($reports as $reportData) {
            Report::firstOrCreate(
                ['report_number' => $reportData['report_number']],
                $reportData
            );
        }

        $this->command->info('ReportSeeder completed successfully!');
        $this->command->info('Created 3 reports with locations in Kalimantan Barat');
    }
}
