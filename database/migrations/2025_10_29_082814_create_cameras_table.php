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
    Schema::create('cameras', function (Blueprint $table) {
        $table->id();
        $table->string('kode_alat')->unique(); // ID unik setiap alat
        $table->string('nama');
        $table->string('jenis');
        $table->text('deskripsi')->nullable();
        $table->decimal('harga_sewa', 10, 2);
        $table->integer('stok');
        $table->string('status')->default('tersedia'); // tersedia / disewa
        $table->string('gambar')->nullable();
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cameras');
    }
};
