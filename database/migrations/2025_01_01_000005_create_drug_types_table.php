<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('drug_types', function (Blueprint $table) {
            $table->id('drug_type_id');
            $table->string('drug_name');
            $table->string('category')->nullable();
            $table->string('unit')->nullable();
            $table->text('description')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        // Insert default drug types data
        DB::table('drug_types')->insert([
            [
                'drug_name' => 'Ganja',
                'category' => 'Narkotika Golongan I',
                'unit' => 'gram',
                'description' => 'Tanaman ganja yang mengandung THC',
                'active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'drug_name' => 'Sabu-sabu',
                'category' => 'Psikotropika Golongan I',
                'unit' => 'gram',
                'description' => 'Methamphetamine dalam bentuk kristal',
                'active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'drug_name' => 'Ekstasi',
                'category' => 'Psikotropika Golongan I',
                'unit' => 'butir',
                'description' => 'MDMA dalam bentuk tablet',
                'active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'drug_name' => 'Heroin',
                'category' => 'Narkotika Golongan I',
                'unit' => 'gram',
                'description' => 'Diacetylmorphine',
                'active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'drug_name' => 'Kokain',
                'category' => 'Narkotika Golongan I',
                'unit' => 'gram',
                'description' => 'Alkaloid dari tanaman koka',
                'active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'drug_name' => 'Morphine',
                'category' => 'Narkotika Golongan II',
                'unit' => 'gram',
                'description' => 'Alkaloid opium',
                'active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'drug_name' => 'Codeine',
                'category' => 'Narkotika Golongan III',
                'unit' => 'gram',
                'description' => 'Alkaloid opium dengan efek lebih ringan',
                'active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'drug_name' => 'Diazepam',
                'category' => 'Psikotropika Golongan IV',
                'unit' => 'tablet',
                'description' => 'Benzodiazepine untuk kecemasan',
                'active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('drug_types');
    }
};
