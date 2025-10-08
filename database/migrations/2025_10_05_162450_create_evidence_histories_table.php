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
        Schema::create('evidence_histories', function (Blueprint $table) {
            $table->id('history_id');
            $table->unsignedBigInteger('evidence_id');
            $table->string('action'); 
            $table->string('field_name')->nullable(); 
            $table->text('old_value')->nullable(); 
            $table->text('new_value')->nullable(); 
            $table->text('description')->nullable(); 
            $table->unsignedBigInteger('user_id')->nullable(); 
            $table->json('metadata')->nullable(); 
            $table->timestamps();
            
            $table->foreign('evidence_id')->references('evidence_id')->on('evidence')->onDelete('cascade');
            $table->foreign('user_id')->references('user_id')->on('users')->onDelete('set null');
            
            $table->index(['evidence_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('evidence_histories');
    }
};
