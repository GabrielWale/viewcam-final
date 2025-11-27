<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'rental_id',
        'order_id',
        'payment_type',
        'provider',
        'va_number',
        'qr_url',
        'qr_image',
        'redirect_url',          // ⭐ TAMBAH INI
        'transaction_id',
        'gross_amount',
        'status',
        'expiry_time',
        'kode_verifikasi',       // ⭐ TAMBAH INI (untuk cash)
    ];

    protected $casts = [
        'expiry_time' => 'datetime',
    ];

    public function rental()
    {
        return $this->belongsTo(Rental::class);
    }
}