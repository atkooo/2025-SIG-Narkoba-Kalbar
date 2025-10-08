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
        Schema::create('reports', function (Blueprint $table) {
            $table->id('report_id');
            $table->unsignedBigInteger('case_id')->nullable();
            $table->unsignedBigInteger('reporter_id')->nullable();
            $table->enum('report_type', ['investigasi', 'pengawasan', 'penutup', 'statistik'])->default('investigasi');
            $table->string('title');
            $table->text('report_content');
            $table->string('attachment')->nullable();
            $table->datetime('submitted_at')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected', 'need_info'])->default('pending');
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->datetime('approved_at')->nullable();
            $table->text('admin_notes')->nullable();
            $table->text('requested_info')->nullable();
            $table->datetime('info_requested_at')->nullable();
            $table->string('report_number')->unique();
            $table->datetime('incident_datetime')->nullable();
            $table->unsignedBigInteger('location_id')->nullable();
            $table->boolean('is_confidential')->default(false);
            $table->boolean('is_anonymous')->default(false);
            $table->timestamps();
            
            $table->foreign('case_id')->references('case_id')->on('cases')->onDelete('set null');
            $table->foreign('reporter_id')->references('user_id')->on('users')->onDelete('set null');
            $table->foreign('approved_by')->references('user_id')->on('users')->onDelete('set null');
            $table->foreign('location_id')->references('location_id')->on('locations')->onDelete('set null');
            
            $table->index(['status', 'submitted_at']);
            $table->index(['report_type', 'status']);
            $table->index(['case_id', 'status']);
            $table->index(['reporter_id', 'submitted_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
