<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CleanCaseNumbers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'clean:case-numbers';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Remove spaces from case numbers in the database';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting to clean case numbers...');
        
        try {
            DB::beginTransaction();
            
            // Get all cases with spaces in case_number
            $cases = DB::table('cases')
                ->where('case_number', 'LIKE', '% %')
                ->get();
            
            $this->info("Found {$cases->count()} cases with spaces in case numbers");
            
            $updated = 0;
            foreach ($cases as $case) {
                $originalNumber = $case->case_number;
                $cleanedNumber = $this->cleanCaseNumber($originalNumber);
                
                if ($originalNumber !== $cleanedNumber) {
                    // Check if cleaned number already exists
                    $existingCase = DB::table('cases')
                        ->where('case_number', $cleanedNumber)
                        ->where('case_id', '!=', $case->case_id)
                        ->first();
                    
                    if ($existingCase) {
                        $this->warn("Skipping case ID {$case->case_id}: cleaned number '{$cleanedNumber}' already exists");
                        continue;
                    }
                    
                    // Update the case number
                    DB::table('cases')
                        ->where('case_id', $case->case_id)
                        ->update(['case_number' => $cleanedNumber]);
                    
                    $this->line("Updated case ID {$case->case_id}: '{$originalNumber}' -> '{$cleanedNumber}'");
                    $updated++;
                }
            }
            
            DB::commit();
            $this->info("Successfully cleaned {$updated} case numbers!");
            
        } catch (\Exception $e) {
            DB::rollBack();
            $this->error('Error cleaning case numbers: ' . $e->getMessage());
            return 1;
        }

        return 0;
    }

    private function cleanCaseNumber($caseNumber)
    {
        // Remove all spaces
        $cleaned = str_replace(' ', '', $caseNumber);
        
        return $cleaned;
    }
}
