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
            $table->foreignId('case_id')->constrained('cases', 'case_id');
            $table->foreignId('reporter_id')->constrained('users', 'user_id');
            $table->enum('report_type', ['field_coordination', 'informant_report', 'community_report', 'anonymous_report', 'technical_report', 'case_summary', 'evidence_report']);
            $table->text('report_content');
            $table->string('attachment')->nullable();
            $table->timestamp('submitted_at');
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->foreignId('approved_by')->nullable()->constrained('users', 'user_id');
            $table->timestamp('approved_at')->nullable();
            $table->text('admin_notes')->nullable();
            $table->timestamps();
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
