<?php

namespace App\Helpers;

use App\Models\CaseModel;
use Carbon\Carbon;

class CaseNumberGenerator
{
    /**
     * Generate automatic case number based on KAS format
     * Format: KAS-YYYY-XXX
     * 
     * @param string|null $incidentDate
     * @param string|null $unit
     * @return string
     */
    public static function generate($incidentDate = null, $unit = null)
    {
        
        $date = $incidentDate ? Carbon::parse($incidentDate) : Carbon::now();
        $year = $date->year;
        
        
        $sequence = self::getNextSequence($year);
        
        
        $formattedSequence = str_pad($sequence, 3, '0', STR_PAD_LEFT);
        
        return "KAS-{$year}-{$formattedSequence}";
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
     * Get next sequence number for given year
     * 
     * @param int $year
     * @return int
     */
    private static function getNextSequence($year)
    {
        
        $lastCase = CaseModel::where('case_number', 'like', "KAS-{$year}-%")
            ->orderBy('case_id', 'desc')
            ->first();
        
        if (!$lastCase) {
            return 1;
        }
        
        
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
        
        $caseNumber = self::clean($caseNumber);
        
        
        
        $pattern = '/KAS-(\d{4})-(\d+)/i';
        
        if (preg_match($pattern, $caseNumber, $matches)) {
            return [
                'sequence' => (int) $matches[2],
                'year' => (int) $matches[1],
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
