<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Cek apakah kolom camera_id ada
        if (Schema::hasColumn('rentals', 'camera_id')) {

            // 1. Drop FOREIGN KEY jika ada
            try {
                DB::statement('ALTER TABLE rentals DROP FOREIGN KEY rentals_camera_id_foreign;');
            } catch (\Exception $e) {
                // FK mungkin tidak ada → aman
            }

            // 2. Drop INDEX jika ada
            try {
                DB::statement('ALTER TABLE rentals DROP INDEX rentals_camera_id_index;');
            } catch (\Exception $e) {
                // Index tidak ada → aman
            }

            // 3. Drop kolom
            Schema::table('rentals', function (Blueprint $table) {
                $table->dropColumn('camera_id');
            });
        }
    }

    public function down(): void
    {
        Schema::table('rentals', function (Blueprint $table) {
            if (!Schema::hasColumn('rentals', 'camera_id')) {
                $table->unsignedBigInteger('camera_id')->nullable();
            }
        });
    }
};
