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
        Schema::table('suspects', function (Blueprint $table) {
            $table->string('nik', 16)->unique()->after('full_name');
            $table->integer('age')->after('date_of_birth');
            $table->string('birth_place', 100)->after('date_of_birth');
            $table->string('occupation', 100)->after('address');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('suspects', function (Blueprint $table) {
            $table->dropUnique(['nik']);
            $table->dropColumn(['nik', 'age', 'birth_place', 'occupation']);
        });
    }
};
