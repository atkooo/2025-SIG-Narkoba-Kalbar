<?php

namespace App\Helpers;

use App\Models\CaseModel;
use Carbon\Carbon;

class CaseNumberGenerator
{
    /**
     * Generate automatic case number based on BNNP format
     * Format: LKN/ XX-Bid Berantas / ROMAN / YYYY / BNNP-KB
     * 
     * @param string|null $incidentDate
     * @return string
     */
    public static function generate($incidentDate = null)
    {
        // Use incident date or current date
        $date = $incidentDate ? Carbon::parse($incidentDate) : Carbon::now();
        $year = $date->year;
        $month = $date->month;
        
        // Generate Roman numeral for month
        $romanMonths = [
            1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV', 5 => 'V', 6 => 'VI',
            7 => 'VII', 8 => 'VIII', 9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII'
        ];
        
        $romanMonth = $romanMonths[$month] ?? 'I';
        
        // Get sequence number for this month/year
        $sequence = CaseModel::whereYear('incident_date', $year)
            ->whereMonth('incident_date', $month)
            ->count() + 1;
        
        // Format sequence with leading zeros (2 digits)
        $formattedSequence = str_pad($sequence, 2, '0', STR_PAD_LEFT);
        
        // Generate case number
        return "LKN/ {$formattedSequence}-Bid Berantas / {$romanMonth} / {$year} / BNNP-KB";
    }
    
    /**
     * Extract information from existing case number
     * 
     * @param string $caseNumber
     * @return array|null
     */
    public static function parse($caseNumber)
    {
        // Pattern: LKN/ XX-Bid Berantas / ROMAN / YYYY / BNNP-KB
        $pattern = '/LKN\/\s*(\d+)-Bid Berantas\s*\/\s*([IVXLCDM]+)\s*\/\s*(\d+)\s*\/\s*BNNP-KB/i';
        
        if (preg_match($pattern, $caseNumber, $matches)) {
            return [
                'sequence' => (int) $matches[1],
                'month_roman' => $matches[2],
                'year' => (int) $matches[3],
                'month' => self::romanToNumber($matches[2])
            ];
        }
        
        return null;
    }
    
    /**
     * Convert Roman numeral to number
     * 
     * @param string $roman
     * @return int
     */
    private static function romanToNumber($roman)
    {
        $romans = [
            'I' => 1, 'II' => 2, 'III' => 3, 'IV' => 4, 'V' => 5, 'VI' => 6,
            'VII' => 7, 'VIII' => 8, 'IX' => 9, 'X' => 10, 'XI' => 11, 'XII' => 12
        ];
        
        return $romans[$roman] ?? 1;
    }
    
    /**
     * Validate if case number follows BNNP format
     * 
     * @param string $caseNumber
     * @return bool
     */
    public static function isValid($caseNumber)
    {
        return self::parse($caseNumber) !== null;
    }
}
