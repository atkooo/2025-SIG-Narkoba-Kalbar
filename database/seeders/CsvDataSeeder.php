<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Location;
use App\Models\CaseModel;
use App\Models\CaseLocation;
use App\Models\Suspect;
use App\Models\CaseSuspect;
use App\Models\Evidence;
use App\Models\DrugType;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class CsvDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $csvFile = public_path('data/Data-2020-2025-cleaned.csv');
        
        if (!file_exists($csvFile)) {
            $this->command->error('CSV file not found: ' . $csvFile);
            return;
        }

        $this->command->info('Starting to import complete data from CSV...');
        
        try {
            DB::beginTransaction();
            
            $result = $this->importCompleteDataFromCsv($csvFile);
            
            DB::commit();
            
            $this->command->info("Import completed successfully:");
            $this->command->info("- Cases: {$result['cases_imported']} imported, {$result['cases_skipped']} skipped");
            $this->command->info("- Locations: {$result['locations_imported']} imported, {$result['locations_skipped']} skipped");
            $this->command->info("- Case Locations: {$result['case_locations_created']} created");
            $this->command->info("- Suspects: {$result['suspects_imported']} imported, {$result['suspects_skipped']} skipped");
            $this->command->info("- Evidence: {$result['evidence_created']} created");
            
        } catch (\Exception $e) {
            DB::rollBack();
            $this->command->error('Import failed: ' . $e->getMessage());
        }
    }
    
    /**
     * Import complete data from CSV file
     */
    private function importCompleteDataFromCsv(string $csvFile): array
    {
        $result = [
            'cases_imported' => 0,
            'cases_skipped' => 0,
            'locations_imported' => 0,
            'locations_skipped' => 0,
            'case_locations_created' => 0,
            'suspects_imported' => 0,
            'suspects_skipped' => 0,
            'evidence_created' => 0,
        ];
        
        $handle = fopen($csvFile, 'r');
        
        if (!$handle) {
            throw new \Exception('Cannot open CSV file');
        }
        
        // Skip header rows
        fgetcsv($handle); // Skip first header
        fgetcsv($handle); // Skip second header  
        fgetcsv($handle); // Skip year header
        
        $currentCase = null;
        $processedCases = [];
        
        while (($row = fgetcsv($handle)) !== false) {
            // Skip empty rows
            if (empty($row[0]) && empty($row[1])) {
                continue;
            }
            
            // Check if this is a new case (has case number)
            if (!empty($row[1])) {
                $currentCase = $this->processCaseRow($row, $result, $processedCases);
            } elseif ($currentCase && !empty($row[3])) {
                // This is additional data for the current case (suspects, locations, evidence)
                $this->processAdditionalDataRow($row, $currentCase, $result);
            }
        }
        
        fclose($handle);
        
        return $result;
    }
    
    /**
     * Process a case row (main case data)
     */
    private function processCaseRow(array $row, array &$result, array &$processedCases): ?CaseModel
    {
        $caseNumber = trim($row[1]);
        
        // Check if case already exists
        if (isset($processedCases[$caseNumber])) {
            $result['cases_skipped']++;
            return $processedCases[$caseNumber];
        }
        
        // Check if case exists in database
        $existingCase = CaseModel::where('case_number', $caseNumber)->first();
        if ($existingCase) {
            $processedCases[$caseNumber] = $existingCase;
            $result['cases_skipped']++;
            return $existingCase;
        }
        
        // Parse case data
        $caseData = $this->parseCaseData($row);
        
        if (!$caseData) {
            return null;
        }
        
        // Create case
        $case = CaseModel::create($caseData);
        $processedCases[$caseNumber] = $case;
        $result['cases_imported']++;
        
        // Process location for this case
        $this->processCaseLocation($row, $case, $result);
        
        // Process suspects for this case
        $this->processCaseSuspects($row, $case, $result);
        
        // Process evidence for this case
        $this->processCaseEvidence($row, $case, $result);
        
        return $case;
    }
    
    /**
     * Process additional data row (suspects, locations, evidence)
     */
    private function processAdditionalDataRow(array $row, CaseModel $case, array &$result): void
    {
        // Process additional location
        $this->processCaseLocation($row, $case, $result);
        
        // Process additional suspects
        $this->processCaseSuspects($row, $case, $result);
        
        // Process additional evidence
        $this->processCaseEvidence($row, $case, $result);
    }
    
    /**
     * Parse case data from CSV row
     */
    private function parseCaseData(array $row): ?array
    {
        $caseNumber = trim($row[1]);
        $dateStr = trim($row[2]);
        
        if (empty($caseNumber) || empty($dateStr)) {
            return null;
        }
        
        // Parse date
        $incidentDate = $this->parseDate($dateStr);
        
        // Get first available user ID
        $firstUser = User::first();
        $handledBy = $firstUser ? $firstUser->user_id : null;
        
        return [
            'case_number' => $caseNumber,
            'incident_date' => $incidentDate,
            'status' => 'investigasi',
            'source' => 'internal',
            'description' => 'Kasus narkotika berdasarkan data CSV',
            'unit' => 'Bid Berantas',
            'handled_by' => $handledBy,
        ];
    }
    
    /**
     * Process case location
     */
    private function processCaseLocation(array $row, CaseModel $case, array &$result): void
    {
        if (empty($row[3]) || empty($row[4]) || empty($row[5])) {
            return;
        }
        
        $regency = trim($row[3]);
        $district = trim($row[4]);
        $village = trim($row[5]);
        $tkp = trim($row[6] ?? '');
        $detail = trim($row[7] ?? '');
        $latitude = $this->parseCoordinate($row[14] ?? '');
        $longitude = $this->parseCoordinate($row[15] ?? '');
        
        // Create location name and address
        $locationName = !empty($tkp) ? $tkp : $village;
        $address = $this->buildAddress($tkp, $detail, $village);
        
        // Check if location exists
        $location = Location::where('location_name', $locationName)
            ->where('address', $address)
            ->where('district', $district)
            ->where('regency', $regency)
            ->first();
            
        if (!$location) {
            $location = Location::create([
                'location_name' => $locationName,
                'address' => $address,
                'district' => $district,
                'regency' => $regency,
                'province' => 'Kalimantan Barat',
                'latitude' => $latitude,
                'longitude' => $longitude,
            ]);
            $result['locations_imported']++;
        } else {
            $result['locations_skipped']++;
        }
        
        // Check if case_location relationship exists
        $existingCaseLocation = CaseLocation::where('case_id', $case->case_id)
            ->where('location_id', $location->location_id)
            ->first();
            
        if (!$existingCaseLocation) {
            CaseLocation::create([
                'case_id' => $case->case_id,
                'location_id' => $location->location_id,
                'location_role' => 'tempat_kejadian',
                'description' => 'Lokasi berdasarkan data CSV',
            ]);
            $result['case_locations_created']++;
        }
    }
    
    /**
     * Process case suspects
     */
    private function processCaseSuspects(array $row, CaseModel $case, array &$result): void
    {
        $suspectName = trim($row[8] ?? '');
        
        if (empty($suspectName)) {
            return;
        }
        
        // Clean suspect name from encoding issues
        $suspectName = $this->cleanString($suspectName);
        
        // Check if suspect exists
        $suspect = Suspect::where('full_name', $suspectName)->first();
        
        if (!$suspect) {
            $suspect = Suspect::create([
                'full_name' => $suspectName,
                'nationality' => trim($row[9] ?? 'INDONESIA'),
            ]);
            $result['suspects_imported']++;
        } else {
            $result['suspects_skipped']++;
        }
        
        // Check if case_suspect relationship exists
        $existingCaseSuspect = CaseSuspect::where('case_id', $case->case_id)
            ->where('suspect_id', $suspect->suspect_id)
            ->first();
            
        if (!$existingCaseSuspect) {
            CaseSuspect::create([
                'case_id' => $case->case_id,
                'suspect_id' => $suspect->suspect_id,
                'role_in_case' => 'pelaku_utama',
                'notes' => 'Data dari CSV',
            ]);
        }
    }
    
    /**
     * Process case evidence
     */
    private function processCaseEvidence(array $row, CaseModel $case, array &$result): void
    {
        $evidenceData = $this->parseEvidenceData($row);
        
        if (!$evidenceData) {
            return;
        }
        
        // Get first available user ID for evidence collection
        $firstUser = User::first();
        $collectedBy = $firstUser ? $firstUser->user_id : null;
        
        foreach ($evidenceData as $evidence) {
            Evidence::create([
                'case_id' => $case->case_id,
                'drug_type_id' => $evidence['drug_type_id'],
                'quantity' => $evidence['quantity'],
                'description' => $evidence['description'],
                'collected_at' => $case->incident_date,
                'collected_by' => $collectedBy,
                'status' => 'tersimpan',
            ]);
            $result['evidence_created']++;
        }
    }
    
    /**
     * Parse evidence data from CSV row
     */
    private function parseEvidenceData(array $row): ?array
    {
        $evidence = [];
        
        // Shabu (gram) - column 10
        if (!empty($row[10]) && is_numeric($row[10])) {
            $drugType = $this->getOrCreateDrugType('Shabu');
            $evidence[] = [
                'drug_type_id' => $drugType->drug_type_id,
                'quantity' => (float) $row[10],
                'description' => 'Shabu (' . (float) $row[10] . ' gram)',
            ];
        }
        
        // Ekstasi (Butir) - column 11
        if (!empty($row[11]) && is_numeric($row[11])) {
            $drugType = $this->getOrCreateDrugType('Ekstasi');
            $evidence[] = [
                'drug_type_id' => $drugType->drug_type_id,
                'quantity' => (float) $row[11],
                'description' => 'Ekstasi (' . (float) $row[11] . ' butir)',
            ];
        }
        
        // Ganja - column 12
        if (!empty($row[12]) && is_numeric($row[12])) {
            $drugType = $this->getOrCreateDrugType('Ganja');
            $evidence[] = [
                'drug_type_id' => $drugType->drug_type_id,
                'quantity' => (float) $row[12],
                'description' => 'Ganja (' . (float) $row[12] . ' gram)',
            ];
        }
        
        // H5 (butir) - column 13
        if (!empty($row[13]) && is_numeric($row[13])) {
            $drugType = $this->getOrCreateDrugType('H5');
            $evidence[] = [
                'drug_type_id' => $drugType->drug_type_id,
                'quantity' => (float) $row[13],
                'description' => 'H5 (' . (float) $row[13] . ' butir)',
            ];
        }
        
        return empty($evidence) ? null : $evidence;
    }
    
    /**
     * Get or create drug type
     */
    private function getOrCreateDrugType(string $name): DrugType
    {
        $drugType = DrugType::where('drug_name', $name)->first();
        
        if (!$drugType) {
            $drugType = DrugType::create([
                'drug_name' => $name,
                'description' => 'Jenis narkotika: ' . $name,
                'active' => true,
            ]);
        }
        
        return $drugType;
    }
    
    /**
     * Parse date from Indonesian format
     */
    private function parseDate(string $dateStr): ?Carbon
    {
        try {
            // Handle Indonesian month names
            $months = [
                'Januari' => 'January',
                'Februari' => 'February',
                'Maret' => 'March',
                'April' => 'April',
                'Mei' => 'May',
                'Juni' => 'June',
                'Juli' => 'July',
                'Agustus' => 'August',
                'September' => 'September',
                'Oktober' => 'October',
                'November' => 'November',
                'Desember' => 'December',
            ];
            
            foreach ($months as $id => $en) {
                $dateStr = str_replace($id, $en, $dateStr);
            }
            
            return Carbon::parse($dateStr);
        } catch (\Exception $e) {
            return null;
        }
    }
    
    /**
     * Parse coordinate value from CSV
     */
    private function parseCoordinate(?string $value): ?float
    {
        if (empty($value)) {
            return null;
        }
        
        $value = trim($value);
        $value = str_replace(['"', "'"], '', $value);
        
        $coordinate = (float) $value;
        
        if ($coordinate == 0) {
            return null;
        }
        
        return $coordinate;
    }
    
    /**
     * Build address from TKP, detail, and village
     */
    private function buildAddress(string $tkp, string $detail, string $village): string
    {
        $addressParts = [];
        
        if (!empty($tkp)) {
            $addressParts[] = $tkp;
        }
        
        if (!empty($detail)) {
            $addressParts[] = $detail;
        }
        
        if (!empty($village)) {
            $addressParts[] = $village;
        }
        
        return implode(', ', $addressParts);
    }
    
    /**
     * Clean string from encoding issues
     */
    private function cleanString(string $string): string
    {
        // Remove or replace problematic characters
        $string = str_replace(['�', '`', "'", '"'], '', $string);
        
        // Convert to UTF-8 and clean
        $string = mb_convert_encoding($string, 'UTF-8', 'UTF-8');
        
        // Remove any remaining non-printable characters
        $string = preg_replace('/[\x00-\x1F\x7F-\x9F]/', '', $string);
        
        return trim($string);
    }
}
