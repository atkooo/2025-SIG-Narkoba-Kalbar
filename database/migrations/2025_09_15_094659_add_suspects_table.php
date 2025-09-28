<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('suspects', function (Blueprint $table) {
            $table->id('id_tersangka');
            $table->foreignId('id_kasus')
                  ->constrained('cases', 'id_kasus')
                  ->onDelete('cascade');
            $table->string('nama', 150);
            $table->string('kewarganegaraan', 100)->nullable();
            $table->unsignedSmallInteger('usia')->nullable();
            $table->timestamps();

            $table->index(['id_kasus', 'nama']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('suspects');
    }
};
