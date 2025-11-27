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
    Schema::table('users', function (Blueprint $table) {
        $table->string('alamat')->nullable();
        $table->string('no_hp')->nullable();
        $table->string('foto_ktp')->nullable();
        $table->string('foto_wajah')->nullable();
        $table->boolean('is_verified')->default(false);
    });
}

public function down(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn(['alamat', 'no_hp', 'foto_ktp', 'foto_wajah', 'is_verified']);
    });
}

};
