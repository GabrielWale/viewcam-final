<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {

            // Tambah hanya jika kolom belum ada
            if (!Schema::hasColumn('users', 'foto_ktp')) {
                $table->string('foto_ktp')->nullable()->after('password');
            }

            if (!Schema::hasColumn('users', 'foto_wajah')) {
                $table->string('foto_wajah')->nullable()->after('foto_ktp');
            }

            if (!Schema::hasColumn('users', 'no_hp')) {
                $table->string('no_hp')->nullable()->after('foto_wajah');
            }

            if (!Schema::hasColumn('users', 'alamat')) {
                $table->text('alamat')->nullable()->after('no_hp');
            }

            if (!Schema::hasColumn('users', 'is_verified')) {
                $table->boolean('is_verified')->default(false)->after('alamat');
            }

            // ROLE DIHAPUS karena SUDAH ADA
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'foto_ktp',
                'foto_wajah',
                'no_hp',
                'alamat',
                'is_verified'
            ]);
        });
    }
};
