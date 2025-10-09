<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Database\Seeders\CsvDataSeeder;

class ImportCsvLocations extends Command
{
    
    protected $signature = 'locations:import-csv';

    protected $description = 'Import locations from CSV file';

    public function handle()
    {
        $this->info('Starting CSV location import...');
        
        $seeder = new CsvDataSeeder();
        $seeder->setCommand($this);
        $seeder->run();
        
        $this->info('CSV location import completed!');
        
        return 0;
    }
}
