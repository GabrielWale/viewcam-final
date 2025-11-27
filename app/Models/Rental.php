<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rental extends Model
{
    use HasFactory;

    protected $fillable = [
    'user_id',
    'equipment_id',
    'tanggal_pinjam',
    'tanggal_kembali',
    'catatan',
    'status',
    'metode_pembayaran',
    'kode_booking',
    'total_harga',
    'denda',
    'kode_pengembalian',
];

    public function equipment()
    {
        return $this->belongsTo(Equipment::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke Payment
    public function payment()
    {
        return $this->hasOne(Payment::class);
    }
}
