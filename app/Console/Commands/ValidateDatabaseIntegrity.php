<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\CaseModel;
use App\Models\Suspect;
use App\Models\Evidence;
use App\Models\Report;
use App\Models\User;

class ValidateDatabaseIntegrity extends Command
{
    protected $signature = 'db:validate';
    protected $description = 'Validate database integrity and check for inconsistencies';

    public function handle()
    {
        $this->info('Starting database validation...');
        
        $issues = [];
        
        // Check for orphaned records
        $issues = array_merge($issues, $this->checkOrphanedRecords());
        
        // Check for duplicate records
        $issues = array_merge($issues, $this->checkDuplicateRecords());
        
        // Check for invalid foreign keys
        $issues = array_merge($issues, $this->checkInvalidForeignKeys());
        
        // Check for data inconsistencies
        $issues = array_merge($issues, $this->checkDataInconsistencies());
        
        if (empty($issues)) {
            $this->info('✅ Database validation passed! No issues found.');
        } else {
            $this->error('❌ Found ' . count($issues) . ' issues:');
            foreach ($issues as $issue) {
                $this->error("  - {$issue}");
            }
        }
        
        return empty($issues) ? 0 : 1;
    }
    
    private function checkOrphanedRecords()
    {
        $issues = [];
        
        // Check for cases without valid reporters
        $orphanedCases = DB::table('cases')
            ->leftJoin('users', 'cases.reported_by', '=', 'users.user_id')
            ->whereNull('users.user_id')
            ->count();
            
        if ($orphanedCases > 0) {
            $issues[] = "Found {$orphanedCases} cases with invalid reported_by user";
        }
        
        // Check for evidence without valid cases
        $orphanedEvidence = DB::table('evidence')
            ->leftJoin('cases', 'evidence.case_id', '=', 'cases.case_id')
            ->whereNull('cases.case_id')
            ->count();
            
        if ($orphanedEvidence > 0) {
            $issues[] = "Found {$orphanedEvidence} evidence records with invalid case_id";
        }
        
        return $issues;
    }
    
    private function checkDuplicateRecords()
    {
        $issues = [];
        
        // Check for duplicate case numbers
        $duplicateCases = DB::table('cases')
            ->select('case_number', DB::raw('COUNT(*) as count'))
            ->groupBy('case_number')
            ->having('count', '>', 1)
            ->get();
            
        if ($duplicateCases->count() > 0) {
            $issues[] = "Found duplicate case numbers: " . $duplicateCases->pluck('case_number')->implode(', ');
        }
        
        // Check for duplicate suspects (same name and birth date)
        $duplicateSuspects = DB::table('suspects')
            ->select('full_name', 'date_of_birth', DB::raw('COUNT(*) as count'))
            ->groupBy('full_name', 'date_of_birth')
            ->having('count', '>', 1)
            ->get();
            
        if ($duplicateSuspects->count() > 0) {
            $issues[] = "Found duplicate suspects: " . $duplicateSuspects->pluck('full_name')->implode(', ');
        }
        
        return $issues;
    }
    
    private function checkInvalidForeignKeys()
    {
        $issues = [];
        
        // Check for invalid drug_type_id in evidence
        $invalidDrugTypes = DB::table('evidence')
            ->leftJoin('drug_types', 'evidence.drug_type_id', '=', 'drug_types.drug_type_id')
            ->whereNull('drug_types.drug_type_id')
            ->count();
            
        if ($invalidDrugTypes > 0) {
            $issues[] = "Found {$invalidDrugTypes} evidence records with invalid drug_type_id";
        }
        
        // Check for invalid collected_by in evidence
        $invalidCollectors = DB::table('evidence')
            ->leftJoin('users', 'evidence.collected_by', '=', 'users.user_id')
            ->whereNull('users.user_id')
            ->count();
            
        if ($invalidCollectors > 0) {
            $issues[] = "Found {$invalidCollectors} evidence records with invalid collected_by user";
        }
        
        return $issues;
    }
    
    private function checkDataInconsistencies()
    {
        $issues = [];
        
        // Check for cases with invalid status
        $validStatuses = ['dilaporkan', 'investigasi', 'pengembangan', 'kasasi', 'ditutup'];
        $invalidStatuses = DB::table('cases')
            ->whereNotIn('status', $validStatuses)
            ->pluck('status')
            ->unique();
            
        if ($invalidStatuses->count() > 0) {
            $issues[] = "Found cases with invalid status: " . $invalidStatuses->implode(', ');
        }
        
        // Check for users with invalid roles
        $validRoles = ['admin', 'investigator', 'reporter'];
        $invalidRoles = DB::table('users')
            ->whereNotIn('role', $validRoles)
            ->pluck('role')
            ->unique();
            
        if ($invalidRoles->count() > 0) {
            $issues[] = "Found users with invalid roles: " . $invalidRoles->implode(', ');
        }
        
        return $issues;
    }
}
