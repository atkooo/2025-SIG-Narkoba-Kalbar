<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $drugTypes = [
            [
                'drug_name' => 'Cannabis/Marijuana',
                'category' => 'Synthetic',
                'unit' => 'gram',
                'description' => 'Marijuana atau ganja',
                'active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'drug_name' => 'Methamphetamine',
                'category' => 'Synthetic',
                'unit' => 'gram',
                'description' => 'Meth atau sabu-sabu',
                'active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'drug_name' => 'Cocaine',
                'category' => 'Natural',
                'unit' => 'gram',
                'description' => 'Kokain',
                'active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'drug_name' => 'Heroin',
                'category' => 'Semi-synthetic',
                'unit' => 'gram',
                'description' => 'Putaw atau heroin',
                'active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'drug_name' => 'Ecstasy (MDMA)',
                'category' => 'Synthetic',
                'unit' => 'tablet',
                'description' => 'Ekstasi atau MDMA',
                'active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'drug_name' => 'LSD',
                'category' => 'Synthetic',
                'unit' => 'hitam',
                'description' => 'Acid atau LSD',
                'active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'drug_name' => 'Ketamine',
                'category' => 'Synthetic',
                'unit' => 'gram',
                'description' => 'Special K atau ketamin',
                'active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'drug_name' => 'Prescription Drugs (Misused)',
                'category' => 'Prescription',
                'unit' => 'tablet',
                'description' => 'Obat-obatan resep yang disalahgunakan',
                'active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'drug_name' => 'Other',
                'category' => 'Other',
                'unit' => 'varies',
                'description' => 'Jenis narkotika lainnya',
                'active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
        ];

        DB::table('drug_types')->insert($drugTypes);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('drug_types')->truncate();
    }
};
