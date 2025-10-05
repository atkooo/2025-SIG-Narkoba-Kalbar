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
            $table->id('case_location_id')->comment('Primary key untuk identifikasi unik relasi kasus-lokasi');
            $table->unsignedBigInteger('case_id')->comment('Foreign key ke tabel cases');
            $table->unsignedBigInteger('location_id')->comment('Foreign key ke tabel locations');
            $table->enum('location_role', ['tempat_kejadian', 'tempat_penyimpanan', 'tempat_penangkapan', 'tempat_lainnya'])->default('tempat_kejadian')->comment('Peran lokasi dalam kasus');
            $table->text('description')->nullable()->comment('Deskripsi tambahan tentang lokasi dalam konteks kasus');
            $table->timestamps();
            
            $table->foreign('case_id')->references('case_id')->on('cases')->onDelete('cascade');
            $table->foreign('location_id')->references('location_id')->on('locations')->onDelete('cascade');
            
            $table->unique(['case_id', 'location_id', 'location_role'], 'unique_case_location_role');
            $table->index('location_role');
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
