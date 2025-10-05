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
     * @param string|null $unit
     * @return string
     */
    public static function generate($incidentDate = null, $unit = null)
    {
        // Use incident date or current date
        $date = $incidentDate ? Carbon::parse($incidentDate) : Carbon::now();
        $year = $date->year;
        $month = $date->month;
        
        // Default unit if not provided
        $unit = $unit ?: 'Bid Berantas';
        
        // Generate Roman numeral for month
        $romanMonth = self::toRoman($month);
        
        // Get sequence number for this month/year/unit combination
        $sequence = self::getNextSequence($year, $month, $unit);
        
        // Format sequence with leading zeros (2 digits)
        $formattedSequence = str_pad($sequence, 2, '0', STR_PAD_LEFT);
        
        // Generate case number without spaces
        $unit = str_replace(' ', '', $unit); // Remove spaces from unit
        return "LKN/{$formattedSequence}-{$unit}/{$romanMonth}/{$year}/BNNP-KB";
    }
    
    /**
     * Convert number to Roman numeral
     * 
     * @param int $number
     * @return string
     */
    public static function toRoman($number)
    {
        $romanMonths = [
            1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV', 5 => 'V', 6 => 'VI',
            7 => 'VII', 8 => 'VIII', 9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII'
        ];
        
        return $romanMonths[$number] ?? 'I';
    }
    
    /**
     * Get next sequence number for given year, month, and unit
     * 
     * @param int $year
     * @param int $month
     * @param string $unit
     * @return int
     */
    private static function getNextSequence($year, $month, $unit)
    {
        // Clean the unit for comparison
        $cleanUnit = str_replace(' ', '', $unit);
        
        // Get the last sequence number for this year/month/unit combination
        $lastCase = CaseModel::whereYear('incident_date', $year)
            ->whereMonth('incident_date', $month)
            ->where(function($query) use ($unit, $cleanUnit) {
                $query->where('case_number', 'like', "%{$unit}%")
                      ->orWhere('case_number', 'like', "%{$cleanUnit}%");
            })
            ->orderBy('case_id', 'desc')
            ->first();
        
        if (!$lastCase) {
            return 1;
        }
        
        // Parse the last case number to get sequence
        $parsed = self::parse($lastCase->case_number);
        return ($parsed['sequence'] ?? 0) + 1;
    }
    
    /**
     * Extract information from existing case number
     * 
     * @param string $caseNumber
     * @return array|null
     */
    public static function parse($caseNumber)
    {
        // Clean the case number first
        $caseNumber = self::clean($caseNumber);
        
        // Pattern: LKN/XX-UNIT/ROMAN/YYYY/BNNP-SUFFIX (without spaces)
        // Handle both "BNNP-KB" and "BNNP-KalimantanBarat" formats
        $pattern = '/LKN\/(\d+)-([^\/]+)\/([IVXLCDM]+)\/(\d+)\/BNNP-([^\/]+)/i';
        
        if (preg_match($pattern, $caseNumber, $matches)) {
            return [
                'sequence' => (int) $matches[1],
                'unit' => $matches[2],
                'month_roman' => $matches[3],
                'year' => (int) $matches[4],
                'month' => self::romanToNumber($matches[3]),
                'suffix' => $matches[5]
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

    /**
     * Clean case number by removing all spaces
     * 
     * @param string $caseNumber
     * @return string
     */
    public static function clean($caseNumber)
    {
        return str_replace(' ', '', trim($caseNumber));
    }
}
