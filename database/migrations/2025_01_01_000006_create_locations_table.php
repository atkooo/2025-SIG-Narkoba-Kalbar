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
            $table->id('location_id');
            $table->string('location_name');
            $table->text('address');
            $table->string('district');
            $table->string('regency');
            $table->string('province');
            $table->decimal('latitude', 10, 6)->nullable();
            $table->decimal('longitude', 10, 6)->nullable();
            $table->enum('location_type', ['tempat_kejadian', 'tempat_penyimpanan', 'tempat_penangkapan', 'tempat_lainnya'])->default('tempat_lainnya');
            $table->timestamps();
            
            $table->unique(['location_name', 'address'], 'unique_location');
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
