<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Add unique constraint to suspects table
        Schema::table('suspects', function (Blueprint $table) {
            $table->unique(['full_name', 'date_of_birth'], 'unique_suspect_name_birth');
        });

        // Add unique constraint to locations table
        Schema::table('locations', function (Blueprint $table) {
            $table->unique(['location_name', 'address'], 'unique_location_name_address');
        });

        // Add unique constraint to case_suspects table to prevent duplicate case-suspect relationships
        Schema::table('case_suspects', function (Blueprint $table) {
            $table->unique(['case_id', 'suspect_id'], 'unique_case_suspect');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('suspects', function (Blueprint $table) {
            $table->dropUnique('unique_suspect_name_birth');
        });

        Schema::table('locations', function (Blueprint $table) {
            $table->dropUnique('unique_location_name_address');
        });

        Schema::table('case_suspects', function (Blueprint $table) {
            $table->dropUnique('unique_case_suspect');
        });
    }
};