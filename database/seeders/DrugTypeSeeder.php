<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DrugType;

class DrugTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $drugTypes = [
            [
                'drug_name' => 'Sabu-sabu',
                'category' => 'Psikotropika Golongan I',
                'unit' => 'gram',
                'description' => 'Methamphetamine dalam bentuk kristal',
                'active' => true,
            ],
            [
                'drug_name' => 'Ekstasi',
                'category' => 'Psikotropika Golongan I',
                'unit' => 'butir',
                'description' => 'MDMA dalam bentuk tablet',
                'active' => true,
            ],
            [
                'drug_name' => 'Ganja',
                'category' => 'Narkotika Golongan I',
                'unit' => 'gram',
                'description' => 'Tanaman ganja yang mengandung THC',
                'active' => true,
            ],
            [
                'drug_name' => 'Heroin',
                'category' => 'Narkotika Golongan I',
                'unit' => 'gram',
                'description' => 'Diacetylmorphine',
                'active' => true,
            ],
        ];

        foreach ($drugTypes as $drugType) {
            DrugType::firstOrCreate(
                ['drug_name' => $drugType['drug_name']],
                $drugType
            );
        }

        $this->command->info('Drug types seeded successfully!');
    }
}
