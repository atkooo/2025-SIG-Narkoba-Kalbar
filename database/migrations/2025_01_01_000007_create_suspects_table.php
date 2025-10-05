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
        Schema::create('suspects', function (Blueprint $table) {
            $table->id('suspect_id');
            $table->string('full_name');
            $table->string('nik', 16)->nullable(); // Made nullable for CSV import compatibility
            $table->string('alias')->nullable();
            $table->string('father_name')->nullable();
            $table->string('nationality')->default('Indonesia');
            $table->date('date_of_birth')->nullable(); // Made nullable for CSV import compatibility
            $table->string('birth_place')->nullable();
            $table->integer('age')->nullable();
            $table->text('address')->nullable(); // Made nullable for CSV import compatibility
            $table->string('occupation')->nullable();
            $table->string('phone_number', 20)->nullable();
            $table->enum('gender', ['laki-laki', 'perempuan'])->nullable(); // Changed to Indonesian values and made nullable
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('suspects');
    }
};
