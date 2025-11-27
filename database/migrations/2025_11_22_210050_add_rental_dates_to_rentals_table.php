<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('rentals', function (Blueprint $table) {

        if (!Schema::hasColumn('rentals', 'tanggal_pinjam')) {
            $table->date('tanggal_pinjam')->after('equipment_id');
        }

        if (!Schema::hasColumn('rentals', 'tanggal_kembali')) {
            $table->date('tanggal_kembali')->after('tanggal_pinjam');
        }

        if (!Schema::hasColumn('rentals', 'catatan')) {
            $table->string('catatan')->nullable()->after('tanggal_kembali');
        }
    });
}

public function down()
{
    Schema::table('rentals', function (Blueprint $table) {
        if (Schema::hasColumn('rentals', 'tanggal_pinjam')) {
            $table->dropColumn('tanggal_pinjam');
        }
        if (Schema::hasColumn('rentals', 'tanggal_kembali')) {
            $table->dropColumn('tanggal_kembali');
        }
        if (Schema::hasColumn('rentals', 'catatan')) {
            $table->dropColumn('catatan');
        }
    });
}

};
