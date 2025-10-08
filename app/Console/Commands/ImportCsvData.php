<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class ImportCsvData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'import:csv-data {file=public/data/Data-2020-2025-cleaned.csv}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import CSV data from public/data folder to database';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $filePath = $this->argument('file');
        
        if (!file_exists($filePath)) {
            $this->error("File not found: {$filePath}");
            return 1;
        }

        $this->info("Starting CSV import from: {$filePath}");
        
        try {
            DB::beginTransaction();
            
            $this->importCsvData($filePath);
            
            DB::commit();
            $this->info('CSV import completed successfully!');
            
        } catch (\Exception $e) {
            DB::rollBack();
            $this->error('Import failed: ' . $e->getMessage());
            Log::error('CSV Import Error: ' . $e->getMessage());
            return 1;
        }

        return 0;
    }

    private function importCsvData($filePath)
    {
        $handle = fopen($filePath, 'r');
        if (!$handle) {
            throw new \Exception("Cannot open file: {$filePath}");
        }

        $headers = fgetcsv($handle);
        $this->info('Headers: ' . implode(', ', $headers));

        $currentCase = null;
        $currentCaseNumber = null;
        $currentDate = null;
        $currentLocation = null;
        $currentSuspects = [];
        $currentEvidence = [];
        $rowCount = 0;

        while (($row = fgetcsv($handle)) !== false) {
            $rowCount++;
            $data = array_combine($headers, $row);
            
            // Skip empty rows or year headers
            if (empty($data['No']) && empty($data['Nomor Kasus Narkotika'])) {
                continue;
            }

            // Check if this is a year header row
            if (is_numeric($data['No']) && empty($data['Nomor Kasus Narkotika'])) {
                $this->info("Processing year: {$data['No']}");
                continue;
            }

            // Process case data
            if (!empty($data['Nomor Kasus Narkotika'])) {
                // Save previous case if exists
                if ($currentCase) {
                    $this->saveCaseData($currentCase, $currentSuspects, $currentEvidence);
                }

                // Start new case
                $currentCase = $this->prepareCaseData($data);
                $currentCaseNumber = $data['Nomor Kasus Narkotika'];
                $currentDate = $data['Tanggal'];
                $currentLocation = $this->prepareLocationData($data);
                $currentSuspects = [];
                $currentEvidence = [];
                
                $this->info("Processing case: {$currentCaseNumber}");
            }

            // Process suspect data
            if (!empty($data['Nama Tersangka']) && $currentCase) {
                $suspect = $this->prepareSuspectData($data);
                if ($suspect) {
                    $currentSuspects[] = $suspect;
                }
            }

            // Process evidence data
            if ($currentCase) {
                $evidence = $this->prepareEvidenceData($data);
                if ($evidence) {
                    $currentEvidence = array_merge($currentEvidence, $evidence);
                }
            }
        }

        // Save the last case
        if ($currentCase) {
            $this->saveCaseData($currentCase, $currentSuspects, $currentEvidence);
        }

        fclose($handle);
        $this->info("Processed {$rowCount} rows");
    }

    private function prepareCaseData($data)
    {
        return [
            'case_number' => str_replace(' ', '', $data['Nomor Kasus Narkotika']),
            'incident_date' => $this->parseDate($data['Tanggal']),
            'description' => $this->buildCaseDescription($data),
            'status' => 'dilaporkan',
            'source' => 'laporan',
            'unit' => 'Bid Berantas',
            'location' => $this->prepareLocationData($data)
        ];
    }

    private function prepareLocationData($data)
    {
        return [
            'location_name' => $this->cleanText($data['TKP'] ?? 'Lokasi Tidak Diketahui'),
            'address' => $this->cleanText($data['Detail'] ?? ''),
            'district' => $this->cleanText($data['Kecamatan'] ?? ''),
            'regency' => $this->cleanText($data['Kab/Kota'] ?? ''),
            'province' => 'Kalimantan Barat',
            'latitude' => !empty($data['Lat']) ? (float)$data['Lat'] : null,
            'longitude' => !empty($data['Lng']) ? (float)$data['Lng'] : null
        ];
    }

    private function prepareSuspectData($data)
    {
        if (empty($data['Nama Tersangka'])) {
            return null;
        }

        $fullName = $this->cleanText($data['Nama Tersangka']);
        
        // Extract alias from name (format: "NAME Als ALIAS")
        $alias = null;
        if (strpos($fullName, ' Als ') !== false) {
            $parts = explode(' Als ', $fullName);
            $fullName = trim($parts[0]);
            $alias = trim($parts[1]);
        }

        return [
            'full_name' => $fullName,
            'alias' => $alias,
            'nationality' => $this->cleanText($data['Kewarganegaraan'] ?? 'Indonesia')
        ];
    }

    private function prepareEvidenceData($data)
    {
        $evidence = [];
        
        // Map drug types from CSV columns to database drug types
        // Based on the CSV structure, the drug columns are at specific positions
        $drugColumns = [
            10 => 'Sabu-sabu',  // Shabu (gram)
            11 => 'Ekstasi',    // Ekstasi (Butir)  
            12 => 'Ganja',      // Ganja
            13 => 'Heroin'      // H5 (butir)
        ];

        foreach ($drugColumns as $columnIndex => $drugName) {
            $columnName = array_keys($data)[$columnIndex] ?? '';
            if (!empty($data[$columnName]) && is_numeric($data[$columnName])) {
                $quantity = (float)$data[$columnName];
                if ($quantity > 0) {
                    $evidence[] = [
                        'drug_name' => $drugName,
                        'quantity' => $quantity,
                        'description' => "Imported from CSV - {$columnName}"
                    ];
                }
            }
        }

        return $evidence;
    }

    private function saveCaseData($caseData, $suspectsData, $evidenceData)
    {
        // Save or get location
        $locationId = $this->saveLocation($caseData['location'] ?? null);
        
        // Save case
        $caseId = DB::table('cases')->insertGetId([
            'case_number' => $caseData['case_number'],
            'incident_date' => $caseData['incident_date'],
            'location_id' => $locationId,
            'description' => $caseData['description'],
            'status' => $caseData['status'],
            'source' => $caseData['source'],
            'unit' => $caseData['unit'],
            'created_at' => now(),
            'updated_at' => now()
        ]);

        // Save suspects
        foreach ($suspectsData as $suspectData) {
            $suspectId = $this->saveSuspect($suspectData);
            
            // Link suspect to case
            DB::table('case_suspects')->insert([
                'case_id' => $caseId,
                'suspect_id' => $suspectId,
                'role_in_case' => 'pelaku_utama',
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }

        // Save evidence
        foreach ($evidenceData as $evidenceItem) {
            $drugTypeId = $this->getDrugTypeId($evidenceItem['drug_name']);
            
            DB::table('evidence')->insert([
                'case_id' => $caseId,
                'drug_type_id' => $drugTypeId,
                'quantity' => $evidenceItem['quantity'],
                'description' => $evidenceItem['description'],
                'status' => 'tersimpan',
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }
    }

    private function saveLocation($locationData)
    {
        if (!$locationData) {
            return null;
        }

        // Check if location already exists
        $existingLocation = DB::table('locations')
            ->where('location_name', $locationData['location_name'])
            ->where('address', $locationData['address'])
            ->first();

        if ($existingLocation) {
            return $existingLocation->location_id;
        }

        return DB::table('locations')->insertGetId([
            'location_name' => $locationData['location_name'],
            'address' => $locationData['address'],
            'district' => $locationData['district'],
            'regency' => $locationData['regency'],
            'province' => $locationData['province'],
            'latitude' => $locationData['latitude'],
            'longitude' => $locationData['longitude'],
            'created_at' => now(),
            'updated_at' => now()
        ]);
    }

    private function saveSuspect($suspectData)
    {
        // Check if suspect already exists
        $existingSuspect = DB::table('suspects')
            ->where('full_name', $suspectData['full_name'])
            ->where('alias', $suspectData['alias'])
            ->first();

        if ($existingSuspect) {
            return $existingSuspect->suspect_id;
        }

        return DB::table('suspects')->insertGetId([
            'full_name' => $suspectData['full_name'],
            'alias' => $suspectData['alias'],
            'nationality' => $suspectData['nationality'],
            'created_at' => now(),
            'updated_at' => now()
        ]);
    }

    private function getDrugTypeId($drugName)
    {
        $drugType = DB::table('drug_types')
            ->where('drug_name', $drugName)
            ->first();

        if (!$drugType) {
            // Create new drug type if not exists
            return DB::table('drug_types')->insertGetId([
                'drug_name' => $drugName,
                'category' => 'Unknown',
                'unit' => 'gram',
                'description' => 'Imported from CSV',
                'active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }

        return $drugType->drug_type_id;
    }

    private function parseDate($dateString)
    {
        if (empty($dateString)) {
            return null;
        }

        try {
            // Handle Indonesian date format
            $dateString = str_replace(['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 
                                     'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'],
                                    ['January', 'February', 'March', 'April', 'May', 'June',
                                     'July', 'August', 'September', 'October', 'November', 'December'],
                                    $dateString);
            
            return Carbon::parse($dateString)->format('Y-m-d');
        } catch (\Exception $e) {
            $this->warn("Could not parse date: {$dateString}");
            return null;
        }
    }

    private function buildCaseDescription($data)
    {
        $description = [];
        
        if (!empty($data['TKP'])) {
            $description[] = "TKP: " . $this->cleanText($data['TKP']);
        }
        
        if (!empty($data['Detail'])) {
            $description[] = "Detail: " . $this->cleanText($data['Detail']);
        }
        
        return implode(' | ', $description);
    }

    private function cleanText($text)
    {
        if (empty($text)) {
            return $text;
        }
        
        // Remove non-printable characters
        $text = preg_replace('/[\x00-\x1F\x7F-\x9F]/', '', $text);
        
        // Fix common encoding issues by replacing problematic characters
        $text = str_replace(['�', '�', '�', '�', '�', '�'], ['', '', '', '', '', ''], $text);
        
        // Trim whitespace
        $text = trim($text);
        
        return $text;
    }
}
