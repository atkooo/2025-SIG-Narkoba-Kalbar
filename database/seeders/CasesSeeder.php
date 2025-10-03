<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\CaseModel;
use App\Models\Location;
use App\Models\Suspect;
use App\Models\Evidence;
use App\Models\DrugType;
use App\Models\CaseLocation;
use App\Models\CaseSuspect;
use App\Models\User;
use Carbon\Carbon;

class CasesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::beginTransaction();
        
        try {
            $csvFile = public_path('data/Data 2020-2025.csv');
            
            if (!file_exists($csvFile)) {
                $this->command->error("CSV file not found: {$csvFile}");
                return;
            }

            $this->command->info('Starting CSV data import...');
            $this->importCasesFromCsv($csvFile);
            
            DB::commit();
            $this->command->info('Data import completed successfully!');
            
        } catch (\Exception $e) {
            DB::rollBack();
            $this->command->error("Error importing data: " . $e->getMessage());
            throw $e;
        }
    }

    private function importCasesFromCsv($csvFile)
    {
        $handle = fopen($csvFile, 'r');
        if (!$handle) {
            throw new \Exception("Could not open CSV file");
        }

        $currentYear = null;
        $currentCase = null;
        $caseCounter = 0;
        $yearCaseCounters = [];

        // Skip header rows
        fgetcsv($handle); // Skip first header row
        fgetcsv($handle); // Skip second header row

        while (($row = fgetcsv($handle)) !== false) {
            if (empty(array_filter($row))) continue; // Skip empty rows

            $no = trim($row[0]);
            $caseNumber = trim($row[1]);
            
            // Detect year rows
            if (is_numeric($no) && strlen($no) == 4) {
                $currentYear = (int)$no;
                $yearCaseCounters[$currentYear] = 0;
                $this->command->info("Processing year: {$currentYear}");
                continue;
            }

            // Process case data
            if (!empty($caseNumber)) {
                $incidentDate = $this->parseIncidentDate($row[2]);
                $locationName = trim($row[3]);
                $suspectName = trim($row[4]);
                $nationality = trim($row[5]);
                
                // Drug evidence
                $shabu = $this->cleanNumericValue($row[6]);
                $ekstasi = $this->cleanNumericValue($row[7]);
                $ganja = $this->cleanNumericValue($row[8]);
                $h5 = $this->cleanNumericValue($row[9]);
                
                // Coordinates
                $latitude = !empty($row[10]) ? (float)str_replace(',', '', $row[10]) : null;
                $longitude = !empty($row[11]) ? (float)str_replace(',', '', trim($row[11])) : null;

                if (!$incidentDate || !$locationName || !$suspectName) {
                    continue; // Skip invalid records
                }

                // Create or get admin user
                $adminUser = $this->getOrCreateAdminUser();

                // Create case
                $case = $this->createCase([
                    'incident_date' => $incidentDate,
                    'location_name' => $locationName,
                    'suspect_name' => $suspectName,
                    'nationality' => $nationality,
                    'case_number' => $caseNumber,
                    'shabu' => $shabu,
                    'ekstasi' => $ekstasi,
                    'ganja' => $ganja,
                    'h5' => $h5,
                    'latitude' => $latitude,
                    'longitude' => $longitude,
                    'year' => $currentYear,
                    'reporter_id' => $adminUser->user_id,
                ]);

                if ($case) {
                    $yearCaseCounters[$currentYear]++;
                    $caseCounter++;
                    
                    if ($caseCounter % 10 == 0) {
                        $this->command->info("Processed {$caseCounter}s...");
                    }
                }

                $currentCase = $case;
            }
            // Additional suspects/locations for the same case
            else if ($currentCase && !empty(trim($row[3])) && !empty(trim($row[4]))) {
                $locationName = trim($row[3]);
                $suspectName = trim($row[4]);
                $nationality = trim($row[5]);
                
                // Drug evidence for additional suspects
                $shabu = $this->cleanNumericValue($row[6]);
                $ekstasi = $this->cleanNumericValue($row[7]);
                $ganja = $this->cleanNumericValue($row[8]);
                $h5 = $this->cleanNumericValue($row[9]);
                
                $latitude = !empty($row[10]) ? (float)str_replace(',', '', $row[10]) : null;
                $longitude = !empty($row[11]) ? (float)str_replace(',', '', trim($row[11])) : null;

                if ($locationName && $suspectName) {
                    $this->addSuspectAndLocationToCase($currentCase, [
                        'location_name' => $locationName,
                        'suspect_name' => $suspectName,
                        'nationality' => $nationality,
                        'shabu' => $shabu,
                        'ekstasi' => $ekstasi,
                        'ganja' => $ganja,
                        'h5' => $h5,
                        'latitude' => $latitude,
                        'longitude' => $longitude,
                    ]);
                }
            }
        }

        fclose($handle);
        
        // Display summary
        $this->command->info("\n=== IMPORT SUMMARY ===");
        $this->command->info("Total cases imported: {$caseCounter}");
        
        foreach ($yearCaseCounters as $year => $count) {
            $this->command->info("Year {$year}: {$count} cases");
        }
    }

    private function parseIncidentDate($dateString)
    {
        if (empty($dateString)) return null;
        
        try {
            // Remove extra spaces and common Indonesian month abbreviations
            $dateString = trim($dateString);
            $dateString = str_replace(['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'],
                ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'],
                $dateString);
            
            return Carbon::createFromFormat('d F Y', $dateString)->format('Y-m-d');
        } catch (\Exception $e) {
            $this->command->warn("Could not parse date: {$dateString}");
            return null;
        }
    }

    private function cleanNumericValue($value)
    {
        if (empty($value) || $value === '-') return null;
        
        // Remove commas and convert to float
        $cleaned = str_replace(',', '', trim($value));
        return is_numeric($cleaned) ? (float)$cleaned : null;
    }

    private function createCase($data)
    {
        // Create or get location
        $location = $this->getOrCreateLocation([
            'location_name' => $data['location_name'],
            'latitude' => $data['latitude'],
            'longitude' => $data['longitude'],
            'address' => $data['location_name'], // Use location name as address for now
        ]);

        // Create case
        $case = CaseModel::create([
            'case_number' => $data['case_number'],
            'incident_date' => Carbon::parse($data['incident_date']),
            'location_id' => $location->location_id,
            'status' => 'investigasi',
            'source' => 'internal',
            'reported_by' => $data['reporter_id'],
            'handled_by' => $data['reporter_id'],
            'description' => "Kasus narkotika dari data CSV - {$data['location_name']}",
        ]);

        // Create main suspect
        $suspect = $this->getOrCreateSuspect([
            'suspect_name' => $data['suspect_name'],
            'nationality' => $data['nationality'],
        ]);

        CaseSuspect::create([
            'case_id' => $case->case_id,
            'suspect_id' => $suspect->suspect_id,
            'role_in_case' => 'pelaku_utama',
        ]);

        // Create evidence records
        $this->createEvidenceFromDrugData($case, [
            'shabu' => $data['shabu'],
            'ekstasi' => $data['ekstasi'],
            'ganja' => $data['ganja'],
            'h5' => $data['h5'],
        ]);

        return $case;
    }

    private function addSuspectAndLocationToCase($case, $data)
    {
        // Create or get location
        $location = $this->getOrCreateLocation([
            'location_name' => $data['location_name'],
            'latitude' => $data['latitude'],
            'longitude' => $data['longitude'],
            'address' => $data['location_name'],
        ]);

        // Add location to case if not already added
        $existingLocation = CaseLocation::where('case_id', $case->case_id)
            ->where('location_id', $location->location_id)
            ->first();

        if (!$existingLocation) {
            CaseLocation::create([
                'case_id' => $case->case_id,
                'location_id' => $location->location_id,
                'location_role' => 'tempat_penangkapan',
                'description' => 'Lokasi tambahan terkait kasus',
            ]);
        }

        // Create suspect
        $suspect = $this->getOrCreateSuspect([
            'suspect_name' => $data['suspect_name'],
            'nationality' => $data['nationality'],
        ]);

        // Add suspect to case
        $existingSuspect = CaseSuspect::where('case_id', $case->case_id)
            ->where('suspect_id', $suspect->suspect_id)
            ->first();

        if (!$existingSuspect) {
            CaseSuspect::create([
                'case_id' => $case->case_id,
                'suspect_id' => $suspect->suspect_id,
                'role_in_case' => 'pelaku_pendukung',
            ]);
        }

        // Add additional evidence
        $this->createEvidenceFromDrugData($case, [
            'shabu' => $data['shabu'],
            'ekstasi' => $data['ekstasi'],
            'ganja' => $data['ganja'],
            'h5' => $data['h5'],
        ], $suspect);
    }

    private function getOrCreateLocation($data)
    {
        return Location::firstOrCreate(
            [
                'location_name' => $data['location_name'],
                'address' => $data['address'],
            ],
            [
                'district' => $this->extractDistrictFromAddress($data['location_name']),
                'regency' => $this->extractRegencyFromAddress($data['location_name']),
                'province' => 'Kalimantan Barat',
                'latitude' => $data['latitude'],
                'longitude' => $data['longitude'],
                'location_type' => 'tempat_kejadian',
            ]
        );
    }

    private function getOrCreateSuspect($data)
    {
        // Generate a unique NIK for each suspect
        $nik = $this->generateNIK();
        
        return Suspect::firstOrCreate(
            [
                'full_name' => $data['suspect_name'],
            ],
            [
                'nik' => $nik,
                'nationality' => $data['nationality'] ?: 'INDONESIA',
                'date_of_birth' => '1990-01-01', // Default date
                'address' => 'Alamat tidak diketahui', // Required field
                'gender' => 'male', // Default to male, can be updated later
                'occupation' => null,
            ]
        );
    }

    private function generateNIK()
    {
        // Generate a unique 16-digit NIK
        do {
            $timestamp = microtime(true) * 1000000; // Use microtime for uniqueness
            $random = mt_rand(100000, 999999);
            $nik = str_pad((int)($timestamp % 10000000000000000), 16, '0', STR_PAD_LEFT);
            
            // Check if this NIK already exists
            $exists = Suspect::where('nik', $nik)->exists();
        } while ($exists);
        
        return $nik;
    }

    private function createEvidenceFromDrugData($case, $drugData, $suspect = null)
    {
        $drugTypeMapping = [
            'shabu' => 'Sabu-sabu',
            'ekstasi' => 'Ekstasi', 
            'ganja' => 'Ganja',
            'h5' => 'Heroin',
        ];

        foreach ($drugData as $drugKey => $quantity) {
            if ($quantity && $quantity > 0) {
                $drugTypeName = $drugTypeMapping[$drugKey];
                $drugType = DrugType::where('drug_name', $drugTypeName)->first();
                
                if ($drugType) {
                    Evidence::create([
                        'case_id' => $case->case_id,
                        'drug_type_id' => $drugType->drug_type_id,
                        'quantity' => $quantity,
                        'description' => "Ditemukan dalam kasus {$case->case_number}",
                        'status' => 'tersimpan',
                        'location_id' => $case->location_id,
                        'collected_at' => now(),
                        'notes' => 'Data diimpor dari CSV',
                    ]);
                }
            }
        }
    }

    private function extractDistrictFromAddress($address)
    {
        // Simple extraction logic - can be improved
        if (strpos($address, 'Pontianak') !== false) {
            return 'Pontianak';
        } elseif (strpos($address, 'Singkawang') !== false) {
            return 'Singkawang';
        } elseif (strpos($address, 'Bengkayang') !== false) {
            return 'Bengkayang';
        } elseif (strpos($address, 'Sanggau') !== false) {
            return 'Sanggau';
        } elseif (strpos($address, 'Kubu Raya') !== false) {
            return 'Kubu Raya';
        } elseif (strpos($address, 'Mempawah') !== false) {
            return 'Mempawah';
        } elseif (strpos($address, 'Sambas') !== false) {
            return 'Sambas';
        } elseif (strpos($address, 'Sintang') !== false) {
            return 'Sintang';
        }
        
        return 'Tidak Diketahui';
    }

    private function extractRegencyFromAddress($address)
    {
        // Extract regency/kabupaten from address
        if (strpos($address, 'Pontianak Kota') !== false || strpos($address, 'Kota Pontianak') !== false) {
            return 'Pontianak Kota';
        } elseif (strpos($address, 'Kota Singkawang') !== false || strpos($address, 'Singkawang Kota') !== false) {
            return 'Singkawang Kota';
        } elseif (strpos($address, 'Kabupaten') !== false) {
            preg_match('/Kabupaten\s+(\w+)/i', $address, $matches);
            return isset($matches[1]) ? $matches[1] : 'Tidak Diketahui';
        }
        
        return 'Tidak Diketahui';
    }

    private function getOrCreateAdminUser()
    {
        $adminUser = User::where('role', 'admin')->first();
        
        if (!$adminUser) {
            $adminUser = User::create([
                'full_name' => 'Admin BPPNPK',
                'username' => 'admin',
                'email' => 'admin@bpppnp-kbkabr.go.id',
                'is_active' => true,
                'email_verified_at' => now(),
                'password' => bcrypt('password'),
                'role' => 'admin',
            ]);
        }
        
        return $adminUser;
    }
}
