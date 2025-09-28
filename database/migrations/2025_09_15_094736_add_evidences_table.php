<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('evidences', function (Blueprint $table) {
            $table->id('id_barang_bukti');
            $table->foreignId('id_kasus')
                  ->constrained('cases', 'id_kasus')
                  ->onDelete('cascade');
            $table->string('nama', 150);
            $table->decimal('jumlah', 12, 3)->nullable(); // fleksibel (gram, butir, dll)
            $table->string('satuan', 50)->nullable();
            $table->timestamps();

            $table->index(['id_kasus', 'nama']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evidences');
    }
};
