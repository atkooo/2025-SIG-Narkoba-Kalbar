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
        Schema::create('case_suspects', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('case_id');
            $table->unsignedBigInteger('suspect_id');
            $table->enum('role_in_case', ['pelaku_utama', 'pelaku_pendukung', 'saksi', 'korban'])->default('pelaku_utama');
            $table->datetime('arrest_date')->nullable();
            $table->unsignedBigInteger('location_id')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            
            $table->foreign('case_id')->references('case_id')->on('cases')->onDelete('cascade');
            $table->foreign('suspect_id')->references('suspect_id')->on('suspects')->onDelete('cascade');
            $table->foreign('location_id')->references('location_id')->on('locations')->onDelete('set null');
            
            $table->unique(['case_id', 'suspect_id'], 'unique_case_suspect');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('case_suspects');
    }
};
