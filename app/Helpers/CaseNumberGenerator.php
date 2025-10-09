<?php

namespace App\Helpers;

use App\Models\CaseModel;

class CaseNumberGenerator
{
    
    public static function generate($incidentDate = null, $unit = null): string
    {
        $currentYear = date('Y');
        $currentMonth = date('n');

        if ($incidentDate) {
            $date = is_string($incidentDate) ? \Carbon\Carbon::parse($incidentDate) : $incidentDate;
            $currentYear = $date->year;
            $currentMonth = $date->month;
        }

        $highestNumber = self::getHighestCaseNumberForYear($currentYear);

        $nextNumber = $highestNumber + 1;

        $formattedNumber = str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

        $monthRoman = self::getMonthRoman($currentMonth);

        $caseNumber = "LKN/{$formattedNumber}-NAR/{$monthRoman}/{$currentYear}/BNNP-Kalimantan Barat";
        
        return $caseNumber;
    }

    private static function getHighestCaseNumberForYear(int $year): int
    {
        $cases = CaseModel::where('case_number', 'like', "%{$year}%")
            ->where('case_number', 'like', 'LKN%')
            ->get(['case_number']);
        
        $highestNumber = 0;
        
        foreach ($cases as $case) {

            if (preg_match('/LKN\/(\d+)-/', $case->case_number, $matches)) {
                $number = (int) $matches[1];
                if ($number > $highestNumber) {
                    $highestNumber = $number;
                }
            }
        }
        
        return $highestNumber;
    }

    private static function getMonthRoman(int $month): string
    {
        $romanMonths = [
            1 => 'I',
            2 => 'II',
            3 => 'III',
            4 => 'IV',
            5 => 'V',
            6 => 'VI',
            7 => 'VII',
            8 => 'VIII',
            9 => 'IX',
            10 => 'X',
            11 => 'XI',
            12 => 'XII'
        ];
        
        return $romanMonths[$month] ?? 'I';
    }

    public static function parse(string $caseNumber): ?array
    {
        $pattern = '/^LKN\/(\d{4})-NAR\/([IVX]+(?:[IVX]+)?)\/(\d{4})\/BNNP-Kalimantan\s+Barat$/';
        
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

    public static function isValid(string $caseNumber): bool
    {
        return self::parse($caseNumber) !== null;
    }

    public static function extractYear(string $caseNumber): ?int
    {
        if (preg_match('/\/(\d{4})\/BNNP/', $caseNumber, $matches)) {
            return (int) $matches[1];
        }
        
        return null;
    }

    public static function extractNumber(string $caseNumber): ?int
    {
        if (preg_match('/LKN\/(\d+)-/', $caseNumber, $matches)) {
            return (int) $matches[1];
        }
        
        return null;
    }
}