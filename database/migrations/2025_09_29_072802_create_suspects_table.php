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
        Schema::create('suspects', function (Blueprint $table) {
            $table->id('suspect_id');
            $table->string('full_name', 100);
            $table->string('alias', 100)->nullable();
            $table->string('father_name', 100)->nullable();
            $table->string('nationality', 50)->default('Indonesia');
            $table->date('date_of_birth');
            $table->text('address');
            $table->string('phone_number', 20)->nullable();
            $table->enum('gender', ['male', 'female']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('suspects');
    }
};
