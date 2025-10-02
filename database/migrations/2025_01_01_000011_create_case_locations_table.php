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
        Schema::create('case_locations', function (Blueprint $table) {
            $table->id('case_location_id');
            $table->unsignedBigInteger('case_id');
            $table->unsignedBigInteger('location_id');
            $table->enum('location_role', ['tempat_kejadian', 'tempat_penyimpanan', 'tempat_penangkapan', 'tempat_lainnya'])->default('tempat_kejadian');
            $table->text('description')->nullable();
            $table->timestamps();
            
            $table->foreign('case_id')->references('case_id')->on('cases')->onDelete('cascade');
            $table->foreign('location_id')->references('location_id')->on('locations')->onDelete('cascade');
            
            $table->unique(['case_id', 'location_id', 'location_role'], 'unique_case_location_role');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('case_locations');
    }
};
