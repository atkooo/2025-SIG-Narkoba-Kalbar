<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Report;
use App\Models\CaseModel;
use App\Models\User;
use App\Models\Location;
use Carbon\Carbon;

class ReportDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get existing data
        $cases = CaseModel::with(['location', 'reporter'])->get();
        $users = User::where('is_active', true)->get();
        $locations = Location::all();
        
        if ($cases->isEmpty()) {
            $this->command->warn('No cases found. Please run CaseDataSeeder first.');
            return;
        }

        if ($users->isEmpty()) {
            $this->command->warn('No users found. Please run UserSeeder first.');
            return;
        }

        if ($locations->isEmpty()) {
            $this->command->warn('No locations found. Please run LocationSeeder first.');
            return;
        }

        $this->command->info('Creating reports...');

        // Report templates
        $reportTemplates = [
            [
                'type' => 'laporan_internal',
                'titles' => [
                    'Laporan Investigasi Awal',
                    'Laporan Pengembangan Kasus',
                    'Laporan Penutupan Kasus',
                    'Laporan Statistik Bulanan',
                    'Laporan Evaluasi Operasi'
                ],
                'contents' => [
                    'Laporan investigasi awal menunjukkan adanya indikasi kuat terkait peredaran narkotika di wilayah tersebut. Tim investigasi telah melakukan pengumpulan data dan analisis awal.',
                    'Pengembangan kasus menunjukkan perluasan jaringan yang terlibat. Diperlukan koordinasi lebih lanjut dengan instansi terkait.',
                    'Kasus telah ditutup setelah proses hukum selesai. Semua barang bukti telah diproses sesuai prosedur.',
                    'Statistik bulanan menunjukkan peningkatan kasus narkotika sebesar 15% dibanding bulan sebelumnya.',
                    'Evaluasi operasi menunjukkan efektivitas penanganan kasus yang baik dengan tingkat keberhasilan 85%.'
                ]
            ],
            [
                'type' => 'laporan_masyarakat',
                'titles' => [
                    'Laporan Masyarakat tentang Dugaan Peredaran Narkotika',
                    'Pengaduan Masyarakat terkait Aktivitas Mencurigakan',
                    'Laporan Warga tentang Tempat Dugaan Produksi Narkotika',
                    'Pengaduan tentang Penjualan Narkotika di Sekitar Sekolah',
                    'Laporan Masyarakat tentang Konsumsi Narkotika di Tempat Umum'
                ],
                'contents' => [
                    'Saya sebagai warga masyarakat ingin melaporkan adanya dugaan peredaran narkotika di lingkungan tempat tinggal saya. Aktivitas mencurigakan terjadi pada malam hari.',
                    'Saya melihat aktivitas mencurigakan di sekitar kompleks perumahan. Ada kendaraan yang sering datang dan pergi pada jam-jam tidak wajar.',
                    'Saya menemukan tempat yang diduga digunakan untuk produksi narkotika. Tempat tersebut terlihat tidak terawat dan sering ada bau aneh.',
                    'Sebagai orang tua, saya sangat khawatir dengan adanya dugaan penjualan narkotika di sekitar sekolah anak saya. Ini sangat berbahaya bagi generasi muda.',
                    'Saya melihat ada sekelompok orang yang diduga mengonsumsi narkotika di tempat umum. Ini mengganggu ketertiban dan keamanan masyarakat.'
                ]
            ]
        ];

        $statuses = ['pending', 'approved', 'rejected', 'need_info'];
        $statusWeights = [30, 50, 10, 10]; // 30% pending, 50% approved, 10% rejected, 10% need_info

        $reportCount = 0;
        $totalReports = 80; // Total reports to create

        // Create reports for each case
        foreach ($cases as $case) {
            // Determine number of reports per case (1-4 reports)
            $reportsPerCase = rand(1, 4);
            
            for ($i = 0; $i < $reportsPerCase && $reportCount < $totalReports; $i++) {
                $template = $reportTemplates[array_rand($reportTemplates)];
                $title = $template['titles'][array_rand($template['titles'])];
                $content = $template['contents'][array_rand($template['contents'])];
                
                // Generate report number
                $reportNumber = $this->generateReportNumber();
                
                // Random status with weights
                $status = $this->getWeightedRandomStatus($statuses, $statusWeights);
                
                // Random reporter (can be case reporter or other users)
                $reporter = $case->reporter ?? $users->random();
                
                // Random location (can be case location or other locations)
                $location = $case->location ?? $locations->random();
                
                // Random incident datetime (within last 6 months)
                $incidentDate = Carbon::now()->subMonths(rand(1, 6))->subDays(rand(0, 30))->subHours(rand(0, 23))->subMinutes(rand(0, 59));
                
                // Submitted date (usually after incident date)
                $submittedDate = $incidentDate->copy()->addDays(rand(0, 7))->addHours(rand(0, 23));
                
                $reportData = [
                    'case_id' => $case->case_id,
                    'reporter_id' => $reporter->user_id,
                    'report_type' => $template['type'],
                    'title' => $title,
                    'report_content' => $content,
                    'submitted_at' => $submittedDate,
                    'status' => $status,
                    'report_number' => $reportNumber,
                    'incident_datetime' => $incidentDate,
                    'location_id' => $location->location_id,
                    'is_confidential' => rand(0, 1) == 1,
                    'is_anonymous' => $template['type'] === 'laporan_masyarakat' && rand(0, 3) == 0, // 25% chance for anonymous
                ];

                // Add approval data if status is approved
                if ($status === 'approved') {
                    $approver = $users->where('role', 'admin')->first() ?? $users->random();
                    $reportData['approved_by'] = $approver->user_id;
                    $reportData['approved_at'] = $submittedDate->copy()->addDays(rand(1, 5));
                    $reportData['admin_notes'] = $this->getAdminNotes();
                }

                // Add rejection reason if status is rejected
                if ($status === 'rejected') {
                    $reportData['admin_notes'] = $this->getRejectionReason();
                }

                // Add info request if status is need_info
                if ($status === 'need_info') {
                    $reportData['requested_info'] = $this->getRequestedInfo();
                    $reportData['info_requested_at'] = $submittedDate->copy()->addDays(rand(1, 3));
                }

                Report::create($reportData);
                $reportCount++;
                
                if ($reportCount % 10 == 0) {
                    $this->command->info("Created {$reportCount} reports...");
                }
            }
        }

        // Create some standalone public reports (not linked to cases)
        $standaloneReports = 20;
        for ($i = 0; $i < $standaloneReports; $i++) {
            $template = $reportTemplates[array_rand($reportTemplates)];
            $title = $template['titles'][array_rand($template['titles'])];
            $content = $template['contents'][array_rand($template['contents'])];
            
            $reportNumber = $this->generateReportNumber();
            $status = $this->getWeightedRandomStatus($statuses, $statusWeights);
            $reporter = $users->random();
            $location = $locations->random();
            
            $incidentDate = Carbon::now()->subMonths(rand(1, 6))->subDays(rand(0, 30))->subHours(rand(0, 23))->subMinutes(rand(0, 59));
            $submittedDate = $incidentDate->copy()->addDays(rand(0, 7))->addHours(rand(0, 23));
            
            $reportData = [
                'case_id' => null, // Standalone report
                'reporter_id' => $reporter->user_id,
                'report_type' => $template['type'],
                'title' => $title,
                'report_content' => $content,
                'submitted_at' => $submittedDate,
                'status' => $status,
                'report_number' => $reportNumber,
                'incident_datetime' => $incidentDate,
                'location_id' => $location->location_id,
                'is_confidential' => rand(0, 1) == 1,
                'is_anonymous' => $template['type'] === 'laporan_masyarakat' && rand(0, 3) == 0,
            ];

            // Add approval data if status is approved
            if ($status === 'approved') {
                $approver = $users->where('role', 'admin')->first() ?? $users->random();
                $reportData['approved_by'] = $approver->user_id;
                $reportData['approved_at'] = $submittedDate->copy()->addDays(rand(1, 5));
                $reportData['admin_notes'] = $this->getAdminNotes();
            }

            // Add rejection reason if status is rejected
            if ($status === 'rejected') {
                $reportData['admin_notes'] = $this->getRejectionReason();
            }

            // Add info request if status is need_info
            if ($status === 'need_info') {
                $reportData['requested_info'] = $this->getRequestedInfo();
                $reportData['info_requested_at'] = $submittedDate->copy()->addDays(rand(1, 3));
            }

            Report::create($reportData);
        }

        $this->command->info("Successfully created " . ($reportCount + $standaloneReports) . " reports!");
    }

    /**
     * Generate report number in format: LAP-KALBAR-YYYY-MM-DD-XXXX
     */
    private function generateReportNumber(): string
    {
        $date = Carbon::now()->subDays(rand(0, 180)); // Random date within last 6 months
        $sequence = str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
        
        return 'LAP-KALBAR-' . $date->format('Y-m-d') . '-' . $sequence;
    }

    /**
     * Get weighted random status
     */
    private function getWeightedRandomStatus(array $statuses, array $weights): string
    {
        $totalWeight = array_sum($weights);
        $random = rand(1, $totalWeight);
        
        $currentWeight = 0;
        foreach ($statuses as $index => $status) {
            $currentWeight += $weights[$index];
            if ($random <= $currentWeight) {
                return $status;
            }
        }
        
        return $statuses[0]; // Fallback
    }

    /**
     * Get random admin notes for approved reports
     */
    private function getAdminNotes(): string
    {
        $notes = [
            'Laporan telah diverifikasi dan disetujui. Data yang dilaporkan sesuai dengan fakta di lapangan.',
            'Laporan disetujui setelah melalui proses verifikasi yang menyeluruh. Informasi yang diberikan sangat membantu.',
            'Laporan telah ditinjau dan disetujui. Terima kasih atas kontribusi dalam menjaga keamanan masyarakat.',
            'Setelah dilakukan investigasi lebih lanjut, laporan ini disetujui dan akan ditindaklanjuti.',
            'Laporan disetujui berdasarkan bukti dan informasi yang valid. Akan dilakukan tindak lanjut sesuai prosedur.',
            'Verifikasi lapangan menunjukkan kebenaran laporan. Disetujui untuk ditindaklanjuti.',
            'Laporan telah melalui proses review yang ketat dan disetujui. Informasi sangat berharga.',
            'Setelah koordinasi dengan tim terkait, laporan ini disetujui dan akan diproses lebih lanjut.'
        ];
        
        return $notes[array_rand($notes)];
    }

    /**
     * Get random rejection reason
     */
    private function getRejectionReason(): string
    {
        $reasons = [
            'Laporan ditolak karena informasi yang diberikan tidak lengkap dan tidak dapat diverifikasi.',
            'Setelah investigasi, informasi dalam laporan tidak sesuai dengan fakta di lapangan.',
            'Laporan ditolak karena tidak memenuhi kriteria laporan yang dapat ditindaklanjuti.',
            'Informasi yang dilaporkan sudah pernah ditangani sebelumnya dan tidak ada perkembangan baru.',
            'Laporan ditolak karena tidak ada bukti yang mendukung informasi yang dilaporkan.',
            'Setelah verifikasi, aktivitas yang dilaporkan ternyata bukan merupakan tindak pidana narkotika.',
            'Laporan ditolak karena informasi yang diberikan tidak akurat dan menyesatkan.',
            'Tidak ada indikasi kuat untuk menindaklanjuti laporan ini berdasarkan investigasi awal.'
        ];
        
        return $reasons[array_rand($reasons)];
    }

    /**
     * Get random requested info for need_info status
     */
    private function getRequestedInfo(): string
    {
        $requests = [
            'Mohon dilengkapi informasi tentang waktu kejadian yang lebih spesifik dan saksi mata yang dapat dihubungi.',
            'Perlu informasi tambahan tentang lokasi kejadian yang lebih detail dan kondisi saat kejadian.',
            'Mohon dilengkapi dengan foto atau bukti pendukung lainnya yang dapat memperkuat laporan.',
            'Perlu informasi lebih lanjut tentang identitas pelaku dan ciri-ciri fisik yang lebih detail.',
            'Mohon dilengkapi informasi tentang modus operandi dan pola aktivitas yang mencurigakan.',
            'Perlu informasi tambahan tentang kendaraan yang terlibat dan nomor polisi jika ada.',
            'Mohon dilengkapi dengan informasi kontak yang dapat dihubungi untuk verifikasi lebih lanjut.',
            'Perlu informasi lebih detail tentang dampak dan korban yang terlibat dalam kejadian tersebut.'
        ];
        
        return $requests[array_rand($requests)];
    }
}
