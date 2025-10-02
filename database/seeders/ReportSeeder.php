<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Report;
use App\Models\Location;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;

class ReportSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get admin user for approval
        $admin = User::where('role', 'admin')->first();
        
        // Get regular users from UserSeeder
        $reporter = User::where('username', 'user')->first();
        
      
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

        $location4 = Location::firstOrCreate(
            ['location_name' => 'Pasar Induk Singkawang'],
            [
                'address' => 'Jl. Diponegoro, Singkawang Tengah, Kota Singkawang',
                'district' => 'Singkawang Tengah',
                'regency' => 'Kota Singkawang',
                'province' => 'Kalimantan Barat',
                'latitude' => 0.9073,
                'longitude' => 108.9847,
                'location_type' => 'tempat_kejadian',
            ]
        );

        $location5 = Location::firstOrCreate(
            ['location_name' => 'Pelabuhan Ketapang'],
            [
                'address' => 'Jl. Pelabuhan, Delta Pawan, Kabupaten Ketapang',
                'district' => 'Delta Pawan',
                'regency' => 'Kabupaten Ketapang',
                'province' => 'Kalimantan Barat',
                'latitude' => -1.8312,
                'longitude' => 109.9638,
                'location_type' => 'tempat_kejadian',
            ]
        );

        $location6 = Location::firstOrCreate(
            ['location_name' => 'Kawasan Industri Sanggau'],
            [
                'address' => 'Jl. Industri, Sanggau Kapuas, Kabupaten Sanggau',
                'district' => 'Sanggau Kapuas',
                'regency' => 'Kabupaten Sanggau',
                'province' => 'Kalimantan Barat',
                'latitude' => 0.1000,
                'longitude' => 110.6000,
                'location_type' => 'tempat_kejadian',
            ]
        );

        $location7 = Location::firstOrCreate(
            ['location_name' => 'Mall Ayani Megamall'],
            [
                'address' => 'Jl. Ahmad Yani, Pontianak Selatan, Kota Pontianak',
                'district' => 'Pontianak Selatan',
                'regency' => 'Kota Pontianak',
                'province' => 'Kalimantan Barat',
                'latitude' => -0.0300,
                'longitude' => 109.3500,
                'location_type' => 'tempat_kejadian',
            ]
        );

        $location8 = Location::firstOrCreate(
            ['location_name' => 'Kawasan Wisata Tugu Khatulistiwa'],
            [
                'address' => 'Jl. Khatulistiwa, Pontianak Utara, Kota Pontianak',
                'district' => 'Pontianak Utara',
                'regency' => 'Kota Pontianak',
                'province' => 'Kalimantan Barat',
                'latitude' => -0.0000,
                'longitude' => 109.3333,
                'location_type' => 'tempat_kejadian',
            ]
        );

        $location9 = Location::firstOrCreate(
            ['location_name' => 'Pasar Inpres Pontianak'],
            [
                'address' => 'Jl. Inpres, Pontianak Kota, Kota Pontianak',
                'district' => 'Pontianak Kota',
                'regency' => 'Kota Pontianak',
                'province' => 'Kalimantan Barat',
                'latitude' => -0.0150,
                'longitude' => 109.3400,
                'location_type' => 'tempat_kejadian',
            ]
        );

        // Create reports
        $reports = [
            [
                'reporter_id' => $reporter->user_id,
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
                'reporter_id' => $reporter ->user_id,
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
                'reporter_id' => $reporter ->user_id,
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
            [
                'reporter_id' => $reporter->user_id,
                'report_type' => 'laporan_masyarakat',
                'title' => 'Dugaan Peredaran Narkoba di Pasar Induk Singkawang',
                'report_content' => 'Sebagai pedagang di Pasar Induk Singkawang, saya sering melihat aktivitas mencurigakan di area belakang pasar. Ada beberapa orang yang selalu datang pada jam-jam tertentu dan melakukan transaksi dengan sangat hati-hati. Mereka sering bertukar sesuatu dalam bentuk paket kecil dan uang. Saya sudah melihat ini berulang kali dalam dua minggu terakhir. Mereka terlihat sangat waspada dan cepat menghilang ketika ada orang yang mendekat.',
                'attachment' => null,
                'submitted_at' => Carbon::now()->subHours(6),
                'status' => 'approved',
                'approved_by' => $admin ? $admin->user_id : null,
                'approved_at' => Carbon::now()->subHours(2),
                'admin_notes' => 'Laporan telah diverifikasi dan sedang ditindaklanjuti oleh tim investigasi BNN Singkawang.',
                'requested_info' => null,
                'info_requested_at' => null,
                'report_number' => 'LAP-KALBAR-' . Carbon::now()->subHours(6)->format('Y-m-d') . '-0004',
                'incident_datetime' => Carbon::now()->subDays(1)->setTime(10, 30),
                'location_id' => $location4->location_id,
                'is_confidential' => true,
                'is_anonymous' => false,
            ],
            [
                'reporter_id' => $reporter->user_id,
                'report_type' => 'laporan_masyarakat',
                'title' => 'Kecurigaan Penyalahgunaan Narkoba di Pelabuhan Ketapang',
                'report_content' => 'Saya bekerja sebagai petugas keamanan di Pelabuhan Ketapang dan sering melihat sekelompok anak muda yang berkumpul di area dermaga pada malam hari. Mereka terlihat mengonsumsi sesuatu yang membuat mereka berperilaku aneh. Ada bau asap yang tidak biasa dan mereka sering terlihat sangat agresif. Saya khawatir ini terkait dengan penyalahgunaan narkoba yang bisa membahayakan keamanan pelabuhan.',
                'attachment' => null,
                'submitted_at' => Carbon::now()->subHours(12),
                'status' => 'pending',
                'approved_by' => null,
                'approved_at' => null,
                'admin_notes' => null,
                'requested_info' => 'Mohon informasi lebih detail tentang waktu kejadian yang lebih spesifik dan ciri-ciri fisik pelaku.',
                'info_requested_at' => Carbon::now()->subHours(8),
                'report_number' => 'LAP-KALBAR-' . Carbon::now()->subHours(12)->format('Y-m-d') . '-0005',
                'incident_datetime' => Carbon::now()->subDays(1)->setTime(22, 45),
                'location_id' => $location5->location_id,
                'is_confidential' => false,
                'is_anonymous' => true,
            ],
            [
                'reporter_id' => $reporter->user_id,
                'report_type' => 'laporan_masyarakat',
                'title' => 'Aktivitas Mencurigakan di Kawasan Industri Sanggau',
                'report_content' => 'Sebagai warga yang tinggal dekat kawasan industri, saya melihat ada beberapa kendaraan yang sering parkir di area kosong dekat pabrik pada malam hari. Mereka selalu datang pada jam yang sama dan melakukan aktivitas yang mencurigakan. Saya melihat ada pertukaran paket dan uang yang dilakukan dengan sangat hati-hati. Mereka terlihat sangat waspada terhadap lingkungan sekitar dan cepat pergi ketika ada kendaraan lain yang lewat.',
                'attachment' => null,
                'submitted_at' => Carbon::now()->subHours(18),
                'status' => 'approved',
                'approved_by' => $admin ? $admin->user_id : null,
                'approved_at' => Carbon::now()->subHours(10),
                'admin_notes' => 'Laporan telah diverifikasi dan sedang ditindaklanjuti oleh tim investigasi BNN Sanggau.',
                'requested_info' => null,
                'info_requested_at' => null,
                'report_number' => 'LAP-KALBAR-' . Carbon::now()->subHours(18)->format('Y-m-d') . '-0006',
                'incident_datetime' => Carbon::now()->subDays(2)->setTime(21, 00),
                'location_id' => $location6->location_id,
                'is_confidential' => true,
                'is_anonymous' => false,
            ],
            [
                'reporter_id' => $reporter->user_id,
                'report_type' => 'laporan_masyarakat',
                'title' => 'Kecurigaan Peredaran Narkoba di Mall Ayani Megamall',
                'report_content' => 'Sebagai pengunjung yang sering ke Mall Ayani Megamall, saya melihat ada beberapa orang yang sering berkumpul di area food court pada malam hari. Mereka terlihat melakukan transaksi yang mencurigakan dan sering bertukar paket kecil. Mereka selalu duduk di meja yang sama dan terlihat sangat waspada terhadap orang lain. Saya khawatir ini terkait dengan peredaran narkoba di tempat umum yang ramai dikunjungi keluarga.',
                'attachment' => null,
                'submitted_at' => Carbon::now()->subHours(24),
                'status' => 'pending',
                'approved_by' => null,
                'approved_at' => null,
                'admin_notes' => null,
                'requested_info' => 'Mohon informasi lebih detail tentang ciri-ciri fisik pelaku dan waktu kejadian yang lebih spesifik.',
                'info_requested_at' => Carbon::now()->subHours(20),
                'report_number' => 'LAP-KALBAR-' . Carbon::now()->subHours(24)->format('Y-m-d') . '-0007',
                'incident_datetime' => Carbon::now()->subDays(1)->setTime(19, 30),
                'location_id' => $location7->location_id,
                'is_confidential' => false,
                'is_anonymous' => true,
            ],
            [
                'reporter_id' => $reporter->user_id,
                'report_type' => 'laporan_masyarakat',
                'title' => 'Aktivitas Mencurigakan di Kawasan Tugu Khatulistiwa',
                'report_content' => 'Saya dan teman-teman sedang berkunjung ke Tugu Khatulistiwa pada sore hari dan melihat sekelompok remaja yang terlihat mengonsumsi sesuatu yang mencurigakan. Mereka duduk di area taman dekat tugu dan terlihat sangat mabuk atau under influence. Ada bau aneh yang tercium dari area tersebut dan mereka sering tertawa tidak wajar. Saya khawatir ini terkait dengan penyalahgunaan narkoba di tempat wisata yang seharusnya aman untuk keluarga.',
                'attachment' => null,
                'submitted_at' => Carbon::now()->subHours(30),
                'status' => 'approved',
                'approved_by' => $admin ? $admin->user_id : null,
                'approved_at' => Carbon::now()->subHours(15),
                'admin_notes' => 'Laporan telah diverifikasi dan sedang ditindaklanjuti oleh tim investigasi BNN Pontianak.',
                'requested_info' => null,
                'info_requested_at' => null,
                'report_number' => 'LAP-KALBAR-' . Carbon::now()->subHours(30)->format('Y-m-d') . '-0008',
                'incident_datetime' => Carbon::now()->subDays(2)->setTime(16, 45),
                'location_id' => $location8->location_id,
                'is_confidential' => true,
                'is_anonymous' => false,
            ],
            [
                'reporter_id' => $reporter->user_id,
                'report_type' => 'laporan_masyarakat',
                'title' => 'Dugaan Penjualan Obat Terlarang di Pasar Inpres',
                'report_content' => 'Sebagai pedagang di Pasar Inpres Pontianak, saya sering melihat ada beberapa orang yang menawarkan obat-obatan terlarang kepada pengunjung pasar. Mereka biasanya mendekati orang yang terlihat lelah atau stress dan menawarkan "obat" yang bisa membuat mereka merasa lebih baik. Saya sudah melihat ini beberapa kali dalam seminggu terakhir. Mereka sangat licik dan cepat menghilang ketika ada petugas keamanan yang mendekat.',
                'attachment' => null,
                'submitted_at' => Carbon::now()->subHours(36),
                'status' => 'need_info',
                'approved_by' => null,
                'approved_at' => null,
                'admin_notes' => null,
                'requested_info' => 'Bisakah Anda memberikan deskripsi yang lebih detail tentang pelaku? Berapa jumlah mereka dan apa yang persisnya mereka tawarkan?',
                'info_requested_at' => Carbon::now()->subHours(30),
                'report_number' => 'LAP-KALBAR-' . Carbon::now()->subHours(36)->format('Y-m-d') . '-0009',
                'incident_datetime' => Carbon::now()->subDays(2)->setTime(11, 15),
                'location_id' => $location9->location_id,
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
        $this->command->info('Created 9 reports with locations in Kalimantan Barat');
    }
}
