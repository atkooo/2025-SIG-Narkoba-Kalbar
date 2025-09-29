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
        Schema::create('evidence', function (Blueprint $table) {
            $table->id('evidence_id');
            $table->foreignId('case_id')->constrained('cases', 'case_id')->onDelete('cascade');
            $table->foreignId('drug_type_id')->constrained('drug_types', 'drug_type_id');
            $table->decimal('quantity', 10, 2);
            $table->text('description');
            $table->string('storage_location');
            $table->dateTime('collected_at');
            $table->foreignId('collected_by')->constrained('users', 'user_id');
            $table->enum('status', ['active', 'disposed', 'destroyed'])->default('active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('evidence');
    }
};
