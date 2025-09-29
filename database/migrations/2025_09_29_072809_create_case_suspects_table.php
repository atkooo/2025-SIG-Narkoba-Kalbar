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
            $table->string('role_in_case')->nullable();
            $table->datetime('arrest_date')->nullable();
            $table->string('arrest_location')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            
            // Add foreign key constraints
            $table->foreign('case_id')->references('case_id')->on('cases')->onDelete('cascade');
            $table->foreign('suspect_id')->references('suspect_id')->on('suspects')->onDelete('cascade');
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
