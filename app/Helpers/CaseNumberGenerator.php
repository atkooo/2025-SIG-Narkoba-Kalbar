<?php

namespace App\Helpers;

use App\Models\CaseModel;

class CaseNumberGenerator
{
    /**
     * Generate new case number with format: LKN / XXXX-NAR / MM / YYYY / BNNP-Kalimantan Barat
     */
    public static function generate($incidentDate = null, $unit = null): string
    {
        $currentYear = date('Y');
        $currentMonth = date('n'); // 1-12
        
        // Use incident date if provided, otherwise use current date
        if ($incidentDate) {
            $date = is_string($incidentDate) ? \Carbon\Carbon::parse($incidentDate) : $incidentDate;
            $currentYear = $date->year;
            $currentMonth = $date->month;
        }
        
        // Get the highest case number for current year
        $highestNumber = self::getHighestCaseNumberForYear($currentYear);
        
        // Increment the number
        $nextNumber = $highestNumber + 1;
        
        // Format the number with leading zeros (4 digits)
        $formattedNumber = str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
        
        // Get month name in Roman numerals
        $monthRoman = self::getMonthRoman($currentMonth);
        
        // Generate the case number
        $caseNumber = "LKN / {$formattedNumber}-NAR / {$monthRoman} / {$currentYear} / BNNP-Kalimantan Barat";
        
        return $caseNumber;
    }
    
    /**
     * Get the highest case number for a specific year
     */
    private static function getHighestCaseNumberForYear(int $year): int
    {
        $cases = CaseModel::where('case_number', 'like', "%{$year}%")
            ->where('case_number', 'like', 'LKN%')
            ->get(['case_number']);
        
        $highestNumber = 0;
        
        foreach ($cases as $case) {
            // Extract number from format like "LKN / 0008-NAR / V / 2025 / BNNP-Kalimantan Barat"
            if (preg_match('/LKN\s*\/\s*(\d+)-/', $case->case_number, $matches)) {
                $number = (int) $matches[1];
                if ($number > $highestNumber) {
                    $highestNumber = $number;
                }
            }
        }
        
        return $highestNumber;
    }
    
    /**
     * Convert month number to Roman numerals
     */
    private static function getMonthRoman(int $month): string
    {
        $romanMonths = [
            1 => 'I',      // January
            2 => 'II',     // February
            3 => 'III',    // March
            4 => 'IV',     // April
            5 => 'V',      // May
            6 => 'VI',     // June
            7 => 'VII',    // July
            8 => 'VIII',   // August
            9 => 'IX',     // September
            10 => 'X',     // October
            11 => 'XI',    // November
            12 => 'XII'    // December
        ];
        
        return $romanMonths[$month] ?? 'I';
    }
    
    /**
     * Parse case number to extract components
     */
    public static function parse(string $caseNumber): ?array
    {
        $pattern = '/^LKN\s*\/\s*(\d{4})-NAR\s*\/\s*([IVX]+(?:[IVX]+)?)\s*\/\s*(\d{4})\s*\/\s*BNNP-Kalimantan\s+Barat$/';
        
        if (preg_match($pattern, $caseNumber, $matches)) {
            return [
                'sequence' => (int) $matches[1],
                'month_roman' => $matches[2],
                'year' => (int) $matches[3],
                'full' => $caseNumber,
                'short' => "LKN-{$matches[1]}",
                'readable' => "LKN {$matches[1]} {$matches[2]} {$matches[3]}"
            ];
        }
        
        return null;
    }
    
    /**
     * Check if case number is valid format
     */
    public static function isValid(string $caseNumber): bool
    {
        return self::parse($caseNumber) !== null;
    }
    
    /**
     * Extract year from case number
     */
    public static function extractYear(string $caseNumber): ?int
    {
        if (preg_match('/\/\s*(\d{4})\s*\/\s*BNNP/', $caseNumber, $matches)) {
            return (int) $matches[1];
        }
        
        return null;
    }
    
    /**
     * Extract number from case number
     */
    public static function extractNumber(string $caseNumber): ?int
    {
        if (preg_match('/LKN\s*\/\s*(\d+)-/', $caseNumber, $matches)) {
            return (int) $matches[1];
        }
        
        return null;
    }
}