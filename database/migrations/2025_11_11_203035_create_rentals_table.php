<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // 🛡️ Cek dulu, hanya buat tabel kalau belum ada
        if (!Schema::hasTable('rentals')) {
            Schema::create('rentals', function (Blueprint $table) {
                $table->id();

                // 🔹 Relasi ke tabel users
                $table->foreignId('user_id')
                      ->constrained()
                      ->onDelete('cascade');

                // 🔹 Relasi ke tabel equipment
                $table->foreignId('equipment_id')
                      ->constrained('equipment')
                      ->onDelete('cascade');

                // 🔹 Kolom peminjaman
                $table->date('tanggal_pinjam');
                $table->date('tanggal_kembali');
                $table->string('status')->default('pending');

                // 🔹 Kolom tambahan opsional (kalau kamu mau catatan dsb)
                $table->text('catatan')->nullable();

                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('rentals');
    }
};
