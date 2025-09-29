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
        // Update location types from English to Indonesian
        DB::table('locations')->where('location_type', 'crime_scene')->update(['location_type' => 'tempat_umum']);
        DB::table('locations')->where('location_type', 'warehouse')->update(['location_type' => 'kantor']);
        DB::table('locations')->where('location_type', 'court')->update(['location_type' => 'kantor']);
        DB::table('locations')->where('location_type', 'prison')->update(['location_type' => 'lainnya']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Reverse the changes
        DB::table('locations')->where('location_type', 'tempat_umum')->update(['location_type' => 'crime_scene']);
        DB::table('locations')->where('location_type', 'kantor')->update(['location_type' => 'warehouse']);
        DB::table('locations')->where('location_type', 'lainnya')->update(['location_type' => 'prison']);
    }
};
