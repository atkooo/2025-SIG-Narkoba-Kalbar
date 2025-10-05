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
            $table->string('action'); // created, updated, deleted, status_changed
            $table->string('field_name')->nullable(); // field yang diubah
            $table->text('old_value')->nullable(); // nilai lama
            $table->text('new_value')->nullable(); // nilai baru
            $table->text('description')->nullable(); // deskripsi perubahan
            $table->unsignedBigInteger('user_id')->nullable(); // user yang melakukan perubahan
            $table->json('metadata')->nullable(); // data tambahan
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
