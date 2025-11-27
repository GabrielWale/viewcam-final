<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Rental;
use Carbon\Carbon;

class RentalSeeder extends Seeder
{
    public function run(): void
    {
        Rental::create([
            'user_id' => 1,
            'camera_id' => 1,
            'tanggal_sewa' => Carbon::now()->subDays(3),
            'tanggal_kembali' => Carbon::now()->subDay(),
            'metode_pembayaran' => 'cash',
            'status' => 'selesai',
            'kode_booking' => 'BK-' . strtoupper(uniqid()), // <--- tambahkan ini
            'kode_pengembalian' => 'VC-' . strtoupper(uniqid()), // sudah ada
        ]);
    }
}
