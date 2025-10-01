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
        Schema::create('report_followups', function (Blueprint $table) {
            $table->id('followup_id');
            $table->unsignedBigInteger('report_id');
            $table->text('additional_info');
            $table->string('attachment')->nullable();
            $table->timestamp('submitted_at');
            $table->unsignedBigInteger('submitted_by');
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('report_id')->references('report_id')->on('reports')->onDelete('cascade');
            $table->foreign('submitted_by')->references('user_id')->on('users')->onDelete('cascade');
            
            // Indexes
            $table->index('report_id');
            $table->index('submitted_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('report_followups');
    }
};
