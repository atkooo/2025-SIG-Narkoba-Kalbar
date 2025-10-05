<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ReportFollowup;
use App\Models\Report;
use App\Models\User;
use Carbon\Carbon;

class ReportFollowupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get reports that need info
        $reportsNeedingInfo = Report::where('status', 'need_info')->get();
        
        if ($reportsNeedingInfo->isEmpty()) {
            $this->command->warn('No reports with "need_info" status found. Please run ReportDataSeeder first.');
            return;
        }

        $users = User::where('is_active', true)->get();
        
        if ($users->isEmpty()) {
            $this->command->warn('No users found. Please run UserSeeder first.');
            return;
        }

        $this->command->info('Creating report followups...');

        $followupTemplates = [
            'Berdasarkan permintaan informasi tambahan, berikut adalah detail yang diminta:',
            'Sebagai tindak lanjut dari laporan sebelumnya, saya melengkapi informasi sebagai berikut:',
            'Informasi tambahan yang diminta telah saya kumpulkan dan sampaikan sebagai berikut:',
            'Berikut adalah informasi pelengkap yang dapat saya berikan terkait laporan sebelumnya:',
            'Sebagai follow-up dari laporan yang telah disampaikan, berikut informasi tambahannya:'
        ];

        $additionalInfoTemplates = [
            'Waktu kejadian yang lebih spesifik adalah pada tanggal {date} pukul {time}. Saksi mata yang dapat dihubungi adalah {witness} dengan nomor telepon {phone}.',
            'Lokasi kejadian berada di {location} dengan koordinat GPS {coordinates}. Kondisi saat kejadian adalah {condition}.',
            'Foto bukti pendukung telah saya lampirkan yang menunjukkan {evidence}. Bukti tersebut diambil pada {date} dan dapat memperkuat laporan.',
            'Identitas pelaku yang lebih detail adalah {description}. Ciri-ciri fisik yang menonjol adalah {features}.',
            'Modus operandi yang digunakan adalah {method}. Pola aktivitas mencurigakan terjadi pada {pattern}.',
            'Kendaraan yang terlibat adalah {vehicle} dengan nomor polisi {plate}. Kendaraan tersebut sering terlihat di {area}.',
            'Informasi kontak yang dapat dihubungi adalah {contact} dengan nomor {phone}. Dapat dihubungi pada jam {hours}.',
            'Dampak yang terjadi adalah {impact}. Korban yang terlibat adalah {victims}. Kondisi korban saat ini {condition}.'
        ];

        $followupCount = 0;
        $totalFollowups = min($reportsNeedingInfo->count() * 2, 20); // Max 2 followups per report, max 20 total

        foreach ($reportsNeedingInfo as $report) {
            // Random number of followups per report (1-2)
            $followupsPerReport = rand(1, 2);
            
            for ($i = 0; $i < $followupsPerReport && $followupCount < $totalFollowups; $i++) {
                $template = $followupTemplates[array_rand($followupTemplates)];
                $additionalInfo = $additionalInfoTemplates[array_rand($additionalInfoTemplates)];
                
                // Replace placeholders with realistic data
                $additionalInfo = $this->replacePlaceholders($additionalInfo);
                
                // Submitted date (after the report was submitted)
                $submittedDate = $report->submitted_at->copy()->addDays(rand(1, 7))->addHours(rand(0, 23));
                
                // Random submitter (usually the same reporter, but sometimes different)
                $submitter = rand(0, 2) == 0 ? $users->random() : $report->reporter;
                
                $followupData = [
                    'report_id' => $report->report_id,
                    'additional_info' => $template . ' ' . $additionalInfo,
                    'submitted_at' => $submittedDate,
                    'submitted_by' => $submitter->user_id,
                ];

                // Sometimes add attachment info
                if (rand(0, 1) == 1) {
                    $attachments = [
                        'foto_bukti_1.jpg',
                        'dokumen_pendukung.pdf',
                        'video_kejadian.mp4',
                        'screenshot_chat.png',
                        'denah_lokasi.jpg'
                    ];
                    $followupData['attachment'] = $attachments[array_rand($attachments)];
                }

                ReportFollowup::create($followupData);
                $followupCount++;
                
                if ($followupCount % 5 == 0) {
                    $this->command->info("Created {$followupCount} followups...");
                }
            }
        }

        $this->command->info("Successfully created {$followupCount} report followups!");
    }

    /**
     * Replace placeholders in additional info template
     */
    private function replacePlaceholders(string $template): string
    {
        $replacements = [
            '{date}' => Carbon::now()->subDays(rand(1, 30))->format('d F Y'),
            '{time}' => sprintf('%02d:%02d', rand(0, 23), rand(0, 59)),
            '{witness}' => $this->getRandomName(),
            '{phone}' => '08' . rand(100000000, 999999999),
            '{location}' => $this->getRandomLocation(),
            '{coordinates}' => sprintf('%.6f, %.6f', -0.7893 + (rand(-100, 100) / 1000), 113.9213 + (rand(-100, 100) / 1000)),
            '{condition}' => $this->getRandomCondition(),
            '{evidence}' => $this->getRandomEvidence(),
            '{description}' => $this->getRandomDescription(),
            '{features}' => $this->getRandomFeatures(),
            '{method}' => $this->getRandomMethod(),
            '{pattern}' => $this->getRandomPattern(),
            '{vehicle}' => $this->getRandomVehicle(),
            '{plate}' => $this->getRandomPlate(),
            '{area}' => $this->getRandomArea(),
            '{contact}' => $this->getRandomName(),
            '{hours}' => sprintf('%02d:00 - %02d:00', rand(8, 18), rand(19, 22)),
            '{impact}' => $this->getRandomImpact(),
            '{victims}' => $this->getRandomVictims(),
        ];

        return str_replace(array_keys($replacements), array_values($replacements), $template);
    }

    private function getRandomName(): string
    {
        $names = [
            'Budi Santoso', 'Siti Rahayu', 'Ahmad Wijaya', 'Dewi Kartika', 'Rudi Hartono',
            'Maya Sari', 'Agus Setiawan', 'Rina Wulandari', 'Eko Prasetyo', 'Lina Susanti'
        ];
        return $names[array_rand($names)];
    }

    private function getRandomLocation(): string
    {
        $locations = [
            'Jl. Sudirman No. 123', 'Kompleks Perumahan Taman Indah', 'Pasar Tradisional',
            'Terminal Bus', 'Kawasan Industri', 'Sekitar Sekolah', 'Tempat Parkir Umum',
            'Warung Kopi', 'Lapangan Olahraga', 'Tempat Ibadah'
        ];
        return $locations[array_rand($locations)];
    }

    private function getRandomCondition(): string
    {
        $conditions = [
            'cuaca cerah', 'hujan ringan', 'malam hari', 'siang hari', 'ramai pengunjung',
            'sepi', 'terang benderang', 'gelap', 'berkabut', 'panas terik'
        ];
        return $conditions[array_rand($conditions)];
    }

    private function getRandomEvidence(): string
    {
        $evidence = [
            'aktivitas mencurigakan', 'kendaraan yang sering datang', 'bau aneh',
            'suara-suara tidak wajar', 'orang-orang yang mencurigakan', 'paket-paket kecil',
            'uang tunai dalam jumlah besar', 'alat-alat mencurigakan', 'dokumen rahasia'
        ];
        return $evidence[array_rand($evidence)];
    }

    private function getRandomDescription(): string
    {
        $descriptions = [
            'pria berusia sekitar 30 tahun', 'wanita berusia sekitar 25 tahun',
            'pria bertubuh tinggi', 'wanita berambut panjang', 'pria berkacamata',
            'wanita berkulit sawo matang', 'pria berbadan gemuk', 'wanita berbadan kurus'
        ];
        return $descriptions[array_rand($descriptions)];
    }

    private function getRandomFeatures(): string
    {
        $features = [
            'tato di lengan kiri', 'bekas luka di wajah', 'rambut dicat merah',
            'kumis tebal', 'jenggot panjang', 'mata sipit', 'hidung mancung',
            'telinga besar', 'gigi ompong', 'lesung pipi'
        ];
        return $features[array_rand($features)];
    }

    private function getRandomMethod(): string
    {
        $methods = [
            'penjualan langsung', 'sistem titip', 'melalui kurir', 'penjualan online',
            'sistem pre-order', 'penjualan di tempat tersembunyi', 'melalui jaringan',
            'sistem dropship', 'penjualan door to door'
        ];
        return $methods[array_rand($methods)];
    }

    private function getRandomPattern(): string
    {
        $patterns = [
            'setiap hari Senin dan Kamis', 'pada malam hari', 'akhir pekan',
            'setiap hari kerja', 'pada jam istirahat', 'setelah jam kerja',
            'pada hari libur', 'setiap pagi', 'setiap sore'
        ];
        return $patterns[array_rand($patterns)];
    }

    private function getRandomVehicle(): string
    {
        $vehicles = [
            'motor Honda Beat', 'mobil Toyota Avanza', 'motor Yamaha Mio',
            'mobil Daihatsu Xenia', 'motor Suzuki Satria', 'mobil Honda Jazz',
            'motor Kawasaki Ninja', 'mobil Mitsubishi Pajero'
        ];
        return $vehicles[array_rand($vehicles)];
    }

    private function getRandomPlate(): string
    {
        $letters = ['KB', 'DA', 'KB', 'KB', 'KB']; // Mostly Kalbar plates
        $letter = $letters[array_rand($letters)];
        $numbers = rand(1000, 9999);
        $letters2 = chr(rand(65, 90)) . chr(rand(65, 90)) . chr(rand(65, 90));
        return $letter . ' ' . $numbers . ' ' . $letters2;
    }

    private function getRandomArea(): string
    {
        $areas = [
            'sekitar sekolah', 'depan pasar', 'dekat terminal', 'kawasan industri',
            'kompleks perumahan', 'sekitar tempat ibadah', 'depan mall',
            'dekat rumah sakit', 'kawasan wisata', 'sekitar kampus'
        ];
        return $areas[array_rand($areas)];
    }

    private function getRandomImpact(): string
    {
        $impacts = [
            'gangguan ketertiban', 'kerusuhan kecil', 'kekhawatiran masyarakat',
            'penurunan keamanan', 'gangguan aktivitas warga', 'ketakutan anak-anak',
            'penurunan nilai properti', 'gangguan aktivitas bisnis'
        ];
        return $impacts[array_rand($impacts)];
    }

    private function getRandomVictims(): string
    {
        $victims = [
            'tidak ada korban langsung', 'beberapa warga yang terganggu',
            'anak-anak yang ketakutan', 'pengusaha yang dirugikan',
            'warga yang merasa tidak aman', 'pekerja yang terganggu',
            'pelajar yang terpengaruh', 'tidak ada korban fisik'
        ];
        return $victims[array_rand($victims)];
    }
}
