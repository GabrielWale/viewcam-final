<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rentals', function (Blueprint $table) {
            if (!Schema::hasColumn('rentals', 'tanggal_sewa')) {
                $table->dateTime('tanggal_sewa')->nullable();
            }
            if (!Schema::hasColumn('rentals', 'tanggal_kembali')) {
                $table->dateTime('tanggal_kembali')->nullable();
            }
            if (!Schema::hasColumn('rentals', 'metode_pembayaran')) {
                $table->string('metode_pembayaran')->nullable();
            }
            if (!Schema::hasColumn('rentals', 'kode_pengembalian')) {
                $table->string('kode_pengembalian')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('rentals', function (Blueprint $table) {
            $table->dropColumn(['tanggal_sewa', 'tanggal_kembali', 'metode_pembayaran', 'kode_pengembalian']);
        });
    }
};
