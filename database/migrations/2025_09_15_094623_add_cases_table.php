<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('cases', function (Blueprint $table) {
            $table->id('id_kasus');
            $table->string('nomor_lkn', 100);
            $table->date('tanggal_kasus')->nullable();
            $table->timestamps();

            $table->index('tanggal_kasus');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cases');
    }
};
