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
        // Add indexes to cases table
        Schema::table('cases', function (Blueprint $table) {
            $table->index('case_number');
            $table->index('status');
            $table->index('incident_date');
            $table->index('reported_by');
            $table->index('handled_by');
            $table->index(['district', 'regency', 'province']);
        });

        // Add indexes to suspects table
        Schema::table('suspects', function (Blueprint $table) {
            $table->index('full_name');
            $table->index('date_of_birth');
            $table->index('gender');
            $table->index('nationality');
        });

        // Add indexes to evidence table
        Schema::table('evidence', function (Blueprint $table) {
            $table->index('case_id');
            $table->index('drug_type_id');
            $table->index('status');
            $table->index('collected_at');
            $table->index('collected_by');
        });

        // Add indexes to reports table
        Schema::table('reports', function (Blueprint $table) {
            $table->index('case_id');
            $table->index('reporter_id');
            $table->index('report_type');
            $table->index('status');
            $table->index('submitted_at');
        });

        // Add indexes to locations table
        Schema::table('locations', function (Blueprint $table) {
            $table->index('location_type');
            $table->index(['district', 'regency', 'province']);
        });

        // Add indexes to case_status_logs table
        Schema::table('case_status_logs', function (Blueprint $table) {
            $table->index('case_id');
            $table->index('changed_by');
            $table->index('changed_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove indexes from cases table
        Schema::table('cases', function (Blueprint $table) {
            $table->dropIndex(['case_number']);
            $table->dropIndex(['status']);
            $table->dropIndex(['incident_date']);
            $table->dropIndex(['reported_by']);
            $table->dropIndex(['handled_by']);
            $table->dropIndex(['district', 'regency', 'province']);
        });

        // Remove indexes from suspects table
        Schema::table('suspects', function (Blueprint $table) {
            $table->dropIndex(['full_name']);
            $table->dropIndex(['date_of_birth']);
            $table->dropIndex(['gender']);
            $table->dropIndex(['nationality']);
        });

        // Remove indexes from evidence table
        Schema::table('evidence', function (Blueprint $table) {
            $table->dropIndex(['case_id']);
            $table->dropIndex(['drug_type_id']);
            $table->dropIndex(['status']);
            $table->dropIndex(['collected_at']);
            $table->dropIndex(['collected_by']);
        });

        // Remove indexes from reports table
        Schema::table('reports', function (Blueprint $table) {
            $table->dropIndex(['case_id']);
            $table->dropIndex(['reporter_id']);
            $table->dropIndex(['report_type']);
            $table->dropIndex(['status']);
            $table->dropIndex(['submitted_at']);
        });

        // Remove indexes from locations table
        Schema::table('locations', function (Blueprint $table) {
            $table->dropIndex(['location_type']);
            $table->dropIndex(['district', 'regency', 'province']);
        });

        // Remove indexes from case_status_logs table
        Schema::table('case_status_logs', function (Blueprint $table) {
            $table->dropIndex(['case_id']);
            $table->dropIndex(['changed_by']);
            $table->dropIndex(['changed_at']);
        });
    }
};