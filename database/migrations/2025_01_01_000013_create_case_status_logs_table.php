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
        Schema::create('case_status_logs', function (Blueprint $table) {
            $table->id('log_id');
            $table->unsignedBigInteger('case_id');
            $table->enum('old_status', ['dilaporkan', 'investigasi', 'ditutup'])->nullable();
            $table->enum('new_status', ['dilaporkan', 'investigasi', 'ditutup']);
            $table->unsignedBigInteger('changed_by');
            $table->datetime('changed_at');
            $table->text('reason_for_change')->nullable();
            $table->timestamps();
            
            $table->foreign('case_id')->references('case_id')->on('cases')->onDelete('cascade');
            $table->foreign('changed_by')->references('user_id')->on('users')->onDelete('cascade');
            
            $table->index(['case_id', 'changed_at']);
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
