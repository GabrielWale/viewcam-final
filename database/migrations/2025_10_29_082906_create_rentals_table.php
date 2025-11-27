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
    Schema::create('rentals', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
        $table->foreignId('camera_id')->constrained('cameras')->onDelete('cascade');
        $table->date('tanggal_pinjam');
        $table->date('tanggal_kembali');
        $table->string('status')->default('menunggu'); // menunggu, disetujui, ditolak, dikembalikan
        $table->string('metode_pembayaran')->nullable(); // qris, bank, cash
        $table->string('kode_booking')->unique();
        $table->decimal('total_harga', 10, 2);
        $table->decimal('denda', 10, 2)->default(0);
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rentals');
    }
};
