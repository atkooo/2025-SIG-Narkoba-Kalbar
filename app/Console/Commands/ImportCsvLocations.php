<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Database\Seeders\CsvDataSeeder;

class ImportCsvLocations extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'locations:import-csv';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import locations from CSV file';

    /**
     * Execute the console command.
     */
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
