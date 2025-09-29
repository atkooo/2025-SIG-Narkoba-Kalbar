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
            $table->string('district', 100);
            $table->string('regency', 100);
            $table->string('province', 100);
            $table->enum('status', ['reported', 'investigation', 'closed']);
            $table->unsignedBigInteger('reported_by');
            $table->unsignedBigInteger('handled_by')->nullable();
            $table->text('description');
            $table->timestamps();
            
            $table->foreign('reported_by')->references('user_id')->on('users');
            $table->foreign('handled_by')->references('user_id')->on('users');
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
