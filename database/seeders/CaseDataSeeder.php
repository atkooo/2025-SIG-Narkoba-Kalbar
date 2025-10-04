<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CaseModel;
use App\Models\Suspect;
use App\Models\Evidence;
use App\Models\Location;
use App\Models\CaseSuspect;
use App\Models\CaseLocation;
use App\Models\DrugType;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class CaseDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Clear existing data
        $this->command->info('Clearing existing case data...');
        DB::table('case_suspects')->delete();
        DB::table('case_locations')->delete();
        DB::table('evidence')->delete();
        DB::table('cases')->delete();
        DB::table('suspects')->delete();
        DB::table('locations')->delete();

        // Read CSV data
        $csvFile = public_path('data/Data 2020-2025.csv');
        if (!file_exists($csvFile)) {
            $this->command->error('CSV file not found: ' . $csvFile);
            return;
        }

        $csvData = $this->parseCsvFile($csvFile);
        $this->command->info('Parsed ' . count($csvData) . ' rows from CSV');

        // Process data by year and case
        $this->processCsvData($csvData);
        
        $this->command->info('Case data seeding completed successfully!');
    }

    private function parseCsvFile($filePath)
    {
        $data = [];
        $handle = fopen($filePath, 'r');
        
        if ($handle !== false) {
            $headers = fgetcsv($handle); // Skip header row
            
            while (($row = fgetcsv($handle)) !== false) {
                if (count($row) >= 12) { // Ensure we have enough columns
                    $data[] = [
                        'no' => trim($row[0]),
                        'case_number' => trim($row[1]),
                        'date' => trim($row[2]),
                        'tkp' => trim($row[3]),
                        'suspect_name' => trim($row[4]),
                        'nationality' => trim($row[5]),
                        'shabu_gram' => trim($row[6]),
                        'ekstasi_butir' => trim($row[7]),
                        'ganja' => trim($row[8]),
                        'h5_butir' => trim($row[9]),
                        'lat' => trim($row[10]),
                        'lng' => trim($row[11]),
                    ];
                }
            }
            fclose($handle);
        }
        
        return $data;
    }

    private function processCsvData($csvData)
    {
        $currentCase = null;
        $currentYear = null;
        $caseCounter = 0;

        foreach ($csvData as $row) {
            // Skip empty rows
            if (empty($row['no']) && empty($row['case_number']) && empty($row['suspect_name'])) {
                continue;
            }

            // Check if this is a year marker
            if (is_numeric($row['no']) && empty($row['case_number']) && empty($row['suspect_name'])) {
                $currentYear = $row['no'];
                $caseCounter = 0;
                $this->command->info("Processing year: {$currentYear}");
                continue;
            }

            // Check if this is a new case
            if (!empty($row['case_number']) && !empty($row['date'])) {
                // Save previous case if exists
                if ($currentCase) {
                    $this->saveCase($currentCase);
                }

                // Start new case
                $caseCounter++;
                $currentCase = [
                    'year' => $currentYear,
                    'case_number' => $this->cleanCaseNumber($row['case_number']),
                    'date' => $row['date'],
                    'tkp' => $row['tkp'],
                    'lat' => $row['lat'],
                    'lng' => $row['lng'],
                    'suspects' => [],
                    'evidence' => []
                ];

                // Add first suspect if exists
                if (!empty($row['suspect_name'])) {
                    $currentCase['suspects'][] = [
                        'name' => $row['suspect_name'],
                        'nationality' => $row['nationality'],
                        'tkp' => $row['tkp'],
                        'lat' => $row['lat'],
                        'lng' => $row['lng']
                    ];
                }

                // Add evidence if exists
                $this->addEvidenceToCase($currentCase, $row);
            }
            // If this is a suspect row (no case number but has suspect name)
            elseif (!empty($row['suspect_name']) && $currentCase) {
                $currentCase['suspects'][] = [
                    'name' => $row['suspect_name'],
                    'nationality' => $row['nationality'],
                    'tkp' => $row['tkp'],
                    'lat' => $row['lat'],
                    'lng' => $row['lng']
                ];
            }
        }

        // Save the last case
        if ($currentCase) {
            $this->saveCase($currentCase);
        }
    }

    private function addEvidenceToCase(&$case, $row)
    {
        $evidence = [];

        if (!empty($row['shabu_gram']) && $row['shabu_gram'] !== '-') {
            $evidence[] = [
                'drug_type' => 'Sabu-sabu',
                'quantity' => $this->parseQuantity($row['shabu_gram']),
                'unit' => 'gram'
            ];
        }

        if (!empty($row['ekstasi_butir']) && $row['ekstasi_butir'] !== '-') {
            $evidence[] = [
                'drug_type' => 'Ekstasi',
                'quantity' => $this->parseQuantity($row['ekstasi_butir']),
                'unit' => 'butir'
            ];
        }

        if (!empty($row['ganja']) && $row['ganja'] !== '-') {
            $evidence[] = [
                'drug_type' => 'Ganja',
                'quantity' => $this->parseQuantity($row['ganja']),
                'unit' => 'gram'
            ];
        }

        if (!empty($row['h5_butir']) && $row['h5_butir'] !== '-') {
            $evidence[] = [
                'drug_type' => 'Heroin',
                'quantity' => $this->parseQuantity($row['h5_butir']),
                'unit' => 'butir'
            ];
        }

        $case['evidence'] = array_merge($case['evidence'], $evidence);
    }

    private function parseQuantity($quantity)
    {
        // Remove commas and convert to float
        $cleanQuantity = str_replace(',', '', $quantity);
        return floatval($cleanQuantity);
    }

    private function saveCase($caseData)
    {
        try {
            DB::beginTransaction();

            // Parse incident date
            $incidentDate = $this->parseDate($caseData['date'], $caseData['year']);

            // Create or get location
            $location = $this->createLocation($caseData['tkp'], $caseData['lat'], $caseData['lng']);

            // Create case
            $case = CaseModel::create([
                'case_number' => $caseData['case_number'],
                'incident_date' => $incidentDate,
                'location_id' => $location->location_id,
                'status' => 'investigasi',
                'source' => 'internal',
                'description' => 'Data imported from CSV file',
                'unit' => 'BNNP-KB'
            ]);

            $this->command->info("Created case: {$case->case_number}");

            // Create suspects and link to case
            foreach ($caseData['suspects'] as $suspectData) {
                $suspect = $this->createSuspect($suspectData);
                
                // Create case-suspect relationship
                CaseSuspect::create([
                    'case_id' => $case->case_id,
                    'suspect_id' => $suspect->suspect_id,
                    'role_in_case' => 'pelaku_utama',
                    'arrest_date' => $incidentDate,
                    'location_id' => $location->location_id,
                    'notes' => 'Data dari CSV import'
                ]);
            }

            // Create evidence
            foreach ($caseData['evidence'] as $evidenceData) {
                $drugType = DrugType::where('drug_name', $evidenceData['drug_type'])->first();
                
                if ($drugType) {
                    Evidence::create([
                        'case_id' => $case->case_id,
                        'drug_type_id' => $drugType->drug_type_id,
                        'quantity' => $evidenceData['quantity'],
                        'description' => "Barang bukti {$evidenceData['drug_type']} sebanyak {$evidenceData['quantity']} {$evidenceData['unit']}",
                        'location_id' => $location->location_id,
                        'collected_at' => $incidentDate,
                        'status' => 'tersimpan',
                        'notes' => 'Data dari CSV import'
                    ]);
                }
            }

            // Create case-location relationship
            CaseLocation::create([
                'case_id' => $case->case_id,
                'location_id' => $location->location_id,
                'location_role' => 'tempat_kejadian',
                'description' => 'Tempat Kejadian Perkara (TKP)'
            ]);

            DB::commit();

        } catch (\Exception $e) {
            DB::rollBack();
            $this->command->error("Error saving case {$caseData['case_number']}: " . $e->getMessage());
        }
    }

    private function parseDate($dateString, $year)
    {
        // Parse Indonesian date format
        $monthMap = [
            'Januari' => 1, 'Februari' => 2, 'Maret' => 3, 'April' => 4,
            'Mei' => 5, 'Juni' => 6, 'Juli' => 7, 'Agustus' => 8,
            'September' => 9, 'Oktober' => 10, 'November' => 11, 'Desember' => 12
        ];

        // Extract day and month from date string
        $parts = explode(' ', $dateString);
        $day = intval($parts[0]);
        $monthName = $parts[1];
        $month = $monthMap[$monthName] ?? 1;

        return Carbon::create($year, $month, $day);
    }

    private function createLocation($tkp, $lat, $lng)
    {
        // Clean up TKP string
        $cleanTkp = trim($tkp);
        if (empty($cleanTkp)) {
            $cleanTkp = 'Lokasi tidak diketahui';
        }

        // Parse coordinates
        $latitude = !empty($lat) ? floatval($lat) : null;
        $longitude = !empty($lng) ? floatval($lng) : null;

        // Try to extract district and regency from TKP
        $district = $this->extractDistrict($cleanTkp);
        $regency = $this->extractRegency($cleanTkp);

        return Location::firstOrCreate(
            [
                'location_name' => $cleanTkp,
                'address' => $cleanTkp
            ],
            [
                'district' => $district,
                'regency' => $regency,
                'province' => 'Kalimantan Barat',
                'latitude' => $latitude,
                'longitude' => $longitude,
                'location_type' => 'tempat_kejadian'
            ]
        );
    }

    private function createSuspect($suspectData)
    {
        $fullName = trim($suspectData['name']);
        
        // Parse alias and father name from full name
        $alias = null;
        $fatherName = null;
        
        // Check for alias pattern (Als, Alias, etc.)
        if (preg_match('/\b(Als|Alias|Anak|Bin|Binti)\s+(.+?)(?:\s+(?:Bin|Binti)\s+(.+))?$/i', $fullName, $matches)) {
            $alias = trim($matches[2]);
            if (isset($matches[3])) {
                $fatherName = trim($matches[3]);
            }
        }

        return Suspect::firstOrCreate(
            [
                'full_name' => $fullName,
                'nationality' => $suspectData['nationality'] ?? 'INDONESIA'
            ],
            [
                'alias' => $alias,
                'father_name' => $fatherName,
                'nationality' => $suspectData['nationality'] ?? 'INDONESIA',
                'gender' => $this->determineGender($fullName),
                'age' => null,
                'address' => null,
                'occupation' => null,
                'phone_number' => null
            ]
        );
    }

    private function extractDistrict($tkp)
    {
        // Common district patterns in Kalimantan Barat
        $districts = [
            'Pontianak Tenggara', 'Pontianak Utara', 'Pontianak Selatan', 'Pontianak Timur', 'Pontianak Kota', 'Pontianak Barat',
            'Sei Ambawang', 'Sei Raya', 'Sungai Raya', 'Kubu Raya',
            'Singkawang Utara', 'Singkawang Selatan', 'Singkawang Timur', 'Singkawang Tengah', 'Singkawang Barat',
            'Jagoi Babang', 'Bengkayang', 'Sambas', 'Galing',
            'Tayan Hulu', 'Sanggau', 'Sekayam', 'Sintang',
            'Mempawah', 'Kapuas'
        ];

        foreach ($districts as $district) {
            if (stripos($tkp, $district) !== false) {
                return $district;
            }
        }

        return 'Tidak Diketahui';
    }

    private function extractRegency($tkp)
    {
        // Common regency patterns in Kalimantan Barat
        $regencies = [
            'Kota Pontianak', 'Kabupaten Kubu Raya', 'Kota Singkawang', 'Kabupaten Bengkayang',
            'Kabupaten Sambas', 'Kabupaten Sanggau', 'Kabupaten Sintang', 'Kabupaten Mempawah',
            'Kabupaten Kapuas Hulu', 'Kabupaten Ketapang', 'Kabupaten Landak'
        ];

        foreach ($regencies as $regency) {
            if (stripos($tkp, $regency) !== false) {
                return $regency;
            }
        }

        return 'Kalimantan Barat';
    }

    private function determineGender($fullName)
    {
        // Check for common Indonesian gender indicators
        if (preg_match('/\b(Binti|Bte)\b/i', $fullName)) {
            return 'perempuan';
        } elseif (preg_match('/\b(Bin|B)\b/i', $fullName)) {
            return 'laki-laki';
        }

        // Default to unknown
        return null;
    }

    /**
     * Clean case number by removing all spaces
     * 
     * @param string $caseNumber
     * @return string
     */
    private function cleanCaseNumber($caseNumber)
    {
        return str_replace(' ', '', trim($caseNumber));
    }
}
