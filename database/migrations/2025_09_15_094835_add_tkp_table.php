<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tkp', function (Blueprint $table) {
            $table->id('id_tkp');

            $table->foreignId('id_kasus')
                ->constrained('cases', 'id_kasus')
                ->onDelete('cascade');

            // Wilayah (disimpan sebagai kode dari API wilayah)
            $table->string('province_code', 10);
            $table->string('regency_code', 10);
            $table->string('district_code', 10);
            $table->string('village_code', 10);

            // Info TKP
            $table->string('nama_tkp', 150)->nullable();
            $table->text('detail_tkp')->nullable();

            // Koordinat + Geometry
            // Simpan lat/lng untuk kemudahan form & debug, dan geom (POINT) untuk spatial ops
            $table->decimal('lat', 10, 7)->nullable();
            $table->decimal('lng', 10, 7)->nullable();

            // Kolom POINT tanpa deklarasi SRID di DDL agar aman di MariaDB lawas.
            // SRID akan dipaksa oleh trigger.
            $table->point('geom');

            $table->timestamps();

            // Index
            $table->index(['id_kasus', 'regency_code']);
            $table->index(['province_code', 'regency_code', 'district_code', 'village_code']);

            // Spatial index bila DB mendukung (MySQL/MariaDB InnoDB modern)
            try {
                $table->spatialIndex('geom');
            } catch (\Throwable $e) {
                // Lewatkan bila tidak didukung
            }
        });

        // Trigger untuk SET SRID(geom)=4326 dari lat/lng bila ada, dan validasi range lat/lng
        // Catatan:
        // - ST_SRID(g, srid) tersedia di MySQL 8.0.13+ dan MariaDB 10.2.2+.
        // - POINT(lng, lat) urutannya X=lng, Y=lat.
        // BEFORE INSERT
        DB::unprepared("
    CREATE TRIGGER trg_tkp_before_insert
    BEFORE INSERT ON tkp
    FOR EACH ROW
    BEGIN
        -- Validasi lat/lng bila diisi
        IF NEW.lat IS NOT NULL AND (NEW.lat < -90 OR NEW.lat > 90) THEN
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Latitude harus antara -90 dan 90';
        END IF;
        IF NEW.lng IS NOT NULL AND (NEW.lng < -180 OR NEW.lng > 180) THEN
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Longitude harus antara -180 dan 180';
        END IF;

        -- CASE A: lat/lng ada -> buat POINT dengan SRID 4326
        IF NEW.lat IS NOT NULL AND NEW.lng IS NOT NULL THEN
            SET NEW.geom = ST_PointFromText(CONCAT('POINT(', NEW.lng, ' ', NEW.lat, ')'), 4326);

        -- CASE B: geom ada -> sinkronkan lat/lng dari geom lalu rebuild POINT dengan SRID 4326
        ELSEIF NEW.geom IS NOT NULL THEN
            SET @y = ST_Y(NEW.geom);
            SET @x = ST_X(NEW.geom);

            -- validasi sederhana (optional)
            IF @y IS NOT NULL AND (@y < -90 OR @y > 90) THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Latitude dari geom di luar batas';
            END IF;
            IF @x IS NOT NULL AND (@x < -180 OR @x > 180) THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Longitude dari geom di luar batas';
            END IF;

            IF NEW.lat IS NULL THEN SET NEW.lat = @y; END IF;
            IF NEW.lng IS NULL THEN SET NEW.lng = @x; END IF;

            SET NEW.geom = ST_PointFromText(CONCAT('POINT(', NEW.lng, ' ', NEW.lat, ')'), 4326);
        END IF;
    END
");


        // BEFORE UPDATE
        DB::unprepared("
    CREATE TRIGGER trg_tkp_before_update
    BEFORE UPDATE ON tkp
    FOR EACH ROW
    BEGIN
        -- Validasi lat/lng bila diubah
        IF NEW.lat IS NOT NULL AND (NEW.lat < -90 OR NEW.lat > 90) THEN
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Latitude harus antara -90 dan 90';
        END IF;
        IF NEW.lng IS NOT NULL AND (NEW.lng < -180 OR NEW.lng > 180) THEN
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Longitude harus antara -180 dan 180';
        END IF;

        -- Prioritaskan lat/lng terbaru untuk membentuk geom
        IF NEW.lat IS NOT NULL AND NEW.lng IS NOT NULL THEN
            SET NEW.geom = ST_PointFromText(CONCAT('POINT(', NEW.lng, ' ', NEW.lat, ')'), 4326);

        -- Jika lat/lng kosong tapi geom diisi, sinkronkan & rebuild dengan SRID 4326
        ELSEIF NEW.geom IS NOT NULL THEN
            SET @y = ST_Y(NEW.geom);
            SET @x = ST_X(NEW.geom);
            IF NEW.lat IS NULL THEN SET NEW.lat = @y; END IF;
            IF NEW.lng IS NULL THEN SET NEW.lng = @x; END IF;

            SET NEW.geom = ST_PointFromText(CONCAT('POINT(', NEW.lng, ' ', NEW.lat, ')'), 4326);
        END IF;
    END
");
    }

    public function down(): void
    {
        DB::unprepared("DROP TRIGGER IF EXISTS trg_tkp_before_update");
        DB::unprepared("DROP TRIGGER IF EXISTS trg_tkp_before_insert");
        Schema::dropIfExists('tkp');
    }
};
