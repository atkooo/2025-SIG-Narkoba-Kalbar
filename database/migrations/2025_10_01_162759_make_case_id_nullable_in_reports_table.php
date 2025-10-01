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
        // Try to modify column directly
        try {
            DB::statement('ALTER TABLE reports MODIFY case_id BIGINT NULL');
        } catch (\Exception $e) {
            // If that fails, try dropping and recreating foreign key
            try {
                DB::statement('ALTER TABLE reports DROP FOREIGN KEY reports_case_id_foreign');
                DB::statement('ALTER TABLE reports MODIFY case_id BIGINT NULL');
                DB::statement('ALTER TABLE reports ADD CONSTRAINT reports_case_id_foreign FOREIGN KEY (case_id) REFERENCES cases(case_id)');
            } catch (\Exception $e2) {
                // If foreign key doesn't exist, just modify the column
                DB::statement('ALTER TABLE reports MODIFY case_id BIGINT NULL');
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Use raw SQL to revert changes
        DB::statement('ALTER TABLE reports MODIFY case_id BIGINT NOT NULL');
        DB::statement('ALTER TABLE reports ADD CONSTRAINT reports_case_id_foreign FOREIGN KEY (case_id) REFERENCES cases(case_id)');
    }
};
