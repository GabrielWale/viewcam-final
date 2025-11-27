<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // 🛡️ Tambahkan kolom hanya jika belum ada
            if (!Schema::hasColumn('users', 'foto_wajah')) {
                $table->string('foto_wajah')->nullable()->after('password');
            }
            if (!Schema::hasColumn('users', 'foto_ktp')) {
                $table->string('foto_ktp')->nullable()->after('foto_wajah');
            }
            if (!Schema::hasColumn('users', 'no_hp')) {
                $table->string('no_hp')->nullable()->after('foto_ktp');
            }
            if (!Schema::hasColumn('users', 'alamat')) {
                $table->text('alamat')->nullable()->after('no_hp');
            }
        });
    }

    /**
     * Balikkan migrasi.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['foto_wajah', 'foto_ktp', 'no_hp', 'alamat']);
        });
    }
};
