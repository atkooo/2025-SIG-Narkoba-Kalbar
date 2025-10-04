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
        Schema::table('suspects', function (Blueprint $table) {
            // Make NIK nullable since we don't have NIK data in CSV
            $table->string('nik', 16)->nullable()->change();
            
            // Make date_of_birth nullable since we don't have birth date data
            $table->date('date_of_birth')->nullable()->change();
            
            // Make address nullable since we don't have address data
            $table->text('address')->nullable()->change();
            
            // Change gender enum to use Indonesian values
            $table->enum('gender', ['laki-laki', 'perempuan'])->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('suspects', function (Blueprint $table) {
            // Revert changes
            $table->string('nik', 16)->change();
            $table->date('date_of_birth')->change();
            $table->text('address')->change();
            $table->enum('gender', ['male', 'female'])->change();
        });
    }
};