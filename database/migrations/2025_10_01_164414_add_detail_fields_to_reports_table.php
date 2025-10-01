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
        Schema::table('reports', function (Blueprint $table) {
            // Tanggal detail dengan jam
            $table->timestamp('incident_datetime')->nullable()->after('submitted_at');
            
            // Lokasi dengan koordinat dan alamat detail
            $table->decimal('latitude', 10, 8)->nullable()->after('incident_datetime');
            $table->decimal('longitude', 11, 8)->nullable()->after('latitude');
            $table->text('detailed_address')->nullable()->after('longitude');
            
            // Status rahasia/anonim
            $table->boolean('is_confidential')->default(false)->after('detailed_address');
            $table->boolean('is_anonymous')->default(false)->after('is_confidential');
            
            // Status publikasi
            $table->boolean('can_be_publicized')->default(true)->after('is_anonymous');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            $table->dropColumn([
                'incident_datetime',
                'latitude', 
                'longitude',
                'detailed_address',
                'is_confidential',
                'is_anonymous',
                'can_be_publicized'
            ]);
        });
    }
};
