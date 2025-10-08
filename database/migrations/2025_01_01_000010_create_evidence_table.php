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
            $table->unsignedBigInteger('case_id');
            $table->unsignedBigInteger('drug_type_id');
            $table->decimal('quantity', 10, 2);
            $table->text('description');
            $table->unsignedBigInteger('location_id')->nullable();
            $table->string('storage_location')->nullable();
            $table->datetime('collected_at')->nullable();
            $table->unsignedBigInteger('collected_by')->nullable();
            $table->enum('status', ['active', 'disposed', 'destroyed', 'tersimpan', 'diproses', 'dihancurkan'])->default('active');
            $table->json('photos')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            
            $table->foreign('case_id')->references('case_id')->on('cases')->onDelete('cascade');
            $table->foreign('drug_type_id')->references('drug_type_id')->on('drug_types')->onDelete('cascade');
            $table->foreign('location_id')->references('location_id')->on('locations')->onDelete('set null');
            $table->foreign('collected_by')->references('user_id')->on('users')->onDelete('set null');
            
            $table->index(['case_id', 'status']);
            $table->index(['drug_type_id', 'status']);
            $table->index(['collected_by', 'collected_at']);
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
