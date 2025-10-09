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

        fgetcsv($handle);
        fgetcsv($handle);
        fgetcsv($handle);
        
        $currentCase = null;
        $processedCases = [];
        
        while (($row = fgetcsv($handle)) !== false) {

            if (empty($row[0]) && empty($row[1])) {
                continue;
            }

            if (!empty($row[1])) {
                $currentCase = $this->processCaseRow($row, $result, $processedCases);
            } elseif ($currentCase && !empty($row[3])) {

                $this->processAdditionalDataRow($row, $currentCase, $result);
            }
        }
        
        fclose($handle);
        
        return $result;
    }

    private function processCaseRow(array $row, array &$result, array &$processedCases): ?CaseModel
    {
        $caseNumber = trim($row[1]);

        if (isset($processedCases[$caseNumber])) {
            $result['cases_skipped']++;
            return $processedCases[$caseNumber];
        }

        $existingCase = CaseModel::where('case_number', $caseNumber)->first();
        if ($existingCase) {
            $processedCases[$caseNumber] = $existingCase;
            $result['cases_skipped']++;
            return $existingCase;
        }

        $caseData = $this->parseCaseData($row);
        
        if (!$caseData) {
            return null;
        }

        $case = CaseModel::create($caseData);
        $processedCases[$caseNumber] = $case;
        $result['cases_imported']++;

        $this->processCaseLocation($row, $case, $result);

        $this->processCaseSuspects($row, $case, $result);

        $this->processCaseEvidence($row, $case, $result);
        
        return $case;
    }

    private function processAdditionalDataRow(array $row, CaseModel $case, array &$result): void
    {

        $this->processCaseLocation($row, $case, $result);

        $this->processCaseSuspects($row, $case, $result);

        $this->processCaseEvidence($row, $case, $result);
    }

    private function parseCaseData(array $row): ?array
    {
        $caseNumber = trim($row[1]);
        $dateStr = trim($row[2]);
        
        if (empty($caseNumber) || empty($dateStr)) {
            return null;
        }

        $incidentDate = $this->parseDate($dateStr);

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

        $locationName = !empty($tkp) ? $tkp : $village;
        $address = $this->buildAddress($tkp, $detail, $village);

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

    private function processCaseSuspects(array $row, CaseModel $case, array &$result): void
    {
        $suspectName = trim($row[8] ?? '');
        
        if (empty($suspectName)) {
            return;
        }

        $suspectName = $this->cleanString($suspectName);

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

    private function processCaseEvidence(array $row, CaseModel $case, array &$result): void
    {
        $evidenceData = $this->parseEvidenceData($row);
        
        if (!$evidenceData) {
            return;
        }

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

    private function parseEvidenceData(array $row): ?array
    {
        $evidence = [];

        if (!empty($row[10]) && is_numeric($row[10])) {
            $drugType = $this->getOrCreateDrugType('Shabu');
            $evidence[] = [
                'drug_type_id' => $drugType->drug_type_id,
                'quantity' => (float) $row[10],
                'description' => 'Shabu (' . (float) $row[10] . ' gram)',
            ];
        }

        if (!empty($row[11]) && is_numeric($row[11])) {
            $drugType = $this->getOrCreateDrugType('Ekstasi');
            $evidence[] = [
                'drug_type_id' => $drugType->drug_type_id,
                'quantity' => (float) $row[11],
                'description' => 'Ekstasi (' . (float) $row[11] . ' butir)',
            ];
        }

        if (!empty($row[12]) && is_numeric($row[12])) {
            $drugType = $this->getOrCreateDrugType('Ganja');
            $evidence[] = [
                'drug_type_id' => $drugType->drug_type_id,
                'quantity' => (float) $row[12],
                'description' => 'Ganja (' . (float) $row[12] . ' gram)',
            ];
        }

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

    private function parseDate(string $dateStr): ?Carbon
    {
        try {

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

    private function cleanString(string $string): string
    {

        $string = str_replace(['�', '`', "'", '"'], '', $string);

        $string = mb_convert_encoding($string, 'UTF-8', 'UTF-8');

        $string = preg_replace('/[\x00-\x1F\x7F-\x9F]/', '', $string);
        
        return trim($string);
    }
}
