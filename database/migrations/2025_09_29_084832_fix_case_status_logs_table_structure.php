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
        // Drop and recreate case_status_logs table with proper structure
        Schema::dropIfExists('case_status_logs');
        
        Schema::create('case_status_logs', function (Blueprint $table) {
            $table->id('log_id');
            $table->unsignedBigInteger('case_id');
            $table->string('old_status')->nullable();
            $table->string('new_status');
            $table->unsignedBigInteger('changed_by');
            $table->timestamp('changed_at');
            $table->text('reason_for_change')->nullable();
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('case_id')->references('case_id')->on('cases')->onDelete('cascade');
            $table->foreign('changed_by')->references('user_id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('case_status_logs');
    }
};
