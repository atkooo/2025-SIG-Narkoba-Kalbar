<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
        Schema::table('cases', function (Blueprint $table) {

            $table->dropForeign(['location_id']);

            $table->dropColumn('location_id');
        });
    }

    public function down(): void
    {
        Schema::table('cases', function (Blueprint $table) {

            $table->unsignedBigInteger('location_id')->nullable();

            $table->foreign('location_id')->references('location_id')->on('locations')->onDelete('set null');
        });
    }
};
