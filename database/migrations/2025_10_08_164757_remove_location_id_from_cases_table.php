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
        Schema::table('cases', function (Blueprint $table) {
            // Drop foreign key constraint first
            $table->dropForeign(['location_id']);
            // Drop the location_id column
            $table->dropColumn('location_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cases', function (Blueprint $table) {
            // Add back the location_id column
            $table->unsignedBigInteger('location_id')->nullable();
            // Add back the foreign key constraint
            $table->foreign('location_id')->references('location_id')->on('locations')->onDelete('set null');
        });
    }
};
