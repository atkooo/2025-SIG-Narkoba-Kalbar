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
        Schema::create('locations', function (Blueprint $table) {
            $table->id('location_id')->comment('Primary key untuk identifikasi unik lokasi');
            $table->string('location_name')->comment('Nama lokasi atau tempat');
            $table->text('address')->comment('Alamat lengkap lokasi');
            $table->string('district')->nullable()->comment('Nama kecamatan');
            $table->string('regency')->nullable()->comment('Nama kabupaten/kota');
            $table->string('province')->comment('Nama provinsi');
            $table->decimal('latitude', 10, 6)->nullable()->comment('Koordinat lintang (latitude)');
            $table->decimal('longitude', 10, 6)->nullable()->comment('Koordinat bujur (longitude)');
            $table->timestamps();
            
            $table->unique(['location_name', 'address'], 'unique_location');
            $table->index('province');
            $table->index('regency');
            $table->index('district');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('locations');
    }
};
