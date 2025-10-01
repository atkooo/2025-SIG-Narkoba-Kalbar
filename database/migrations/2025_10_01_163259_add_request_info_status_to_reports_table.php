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
        Schema::table('reports', function (Blueprint $table) {
            // Add new status for requesting additional information
            $table->enum('status', ['pending', 'approved', 'rejected', 'need_info'])->change();
            
            // Add field to store requested information details
            $table->text('requested_info')->nullable()->after('admin_notes');
            $table->timestamp('info_requested_at')->nullable()->after('requested_info');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            // Revert status enum to original values
            $table->enum('status', ['pending', 'approved', 'rejected'])->change();
            
            // Remove added fields
            $table->dropColumn(['requested_info', 'info_requested_at']);
        });
    }
};
