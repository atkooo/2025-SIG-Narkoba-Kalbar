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
        Schema::create('cases', function (Blueprint $table) {
            $table->id('case_id');
            $table->string('case_number', 100)->unique();
            $table->date('incident_date');
            $table->unsignedBigInteger('location_id')->nullable();
            $table->enum('status', ['dilaporkan', 'investigasi', 'ditutup'])->default('dilaporkan');
            $table->enum('source', ['laporan', 'internal'])->default('laporan');
            $table->string('unit', 50)->default('Bid Berantas');
            $table->unsignedBigInteger('reported_by')->nullable();
            $table->unsignedBigInteger('handled_by')->nullable();
            $table->text('description');
            $table->timestamps();
            
            $table->foreign('location_id')->references('location_id')->on('locations')->onDelete('set null');
            $table->foreign('reported_by')->references('user_id')->on('users')->onDelete('set null');
            $table->foreign('handled_by')->references('user_id')->on('users')->onDelete('set null');
            
            $table->index(['status', 'incident_date']);
            $table->index(['source', 'status']);
            $table->index(['unit', 'incident_date']);
            $table->index(['case_number']);
            $table->index(['reported_by', 'handled_by']);
            $table->index(['incident_date', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cases');
    }
};
