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
        // Update old English status values to Indonesian
        $statusMapping = [
            'reported' => 'dilaporkan',
            'investigation' => 'investigasi',
            'closed' => 'ditutup'
        ];

        foreach ($statusMapping as $oldStatus => $newStatus) {
            DB::table('cases')
                ->where('status', $oldStatus)
                ->update(['status' => $newStatus]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Reverse the status mapping
        $statusMapping = [
            'dilaporkan' => 'reported',
            'investigasi' => 'investigation',
            'ditutup' => 'closed'
        ];

        foreach ($statusMapping as $indonesianStatus => $englishStatus) {
            DB::table('cases')
                ->where('status', $indonesianStatus)
                ->update(['status' => $englishStatus]);
        }
    }
};