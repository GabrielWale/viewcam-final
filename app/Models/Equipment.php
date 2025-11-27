<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Equipment extends Model
{
    use HasFactory;
    protected $table = 'equipment';


    protected $fillable = [
        'kode',
        'nama',
        'kategori',
        'jenis',
        'deskripsi',
        'harga_sewa',
        'stok',
        'status',
        'gambar',
    ];

    // Relasi: 1 kamera bisa punya banyak rental
    public function rentals()
    {
        return $this->hasMany(Rental::class);
    }
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
    public function avgRating()
    {
        return $this->reviews()->avg('rating') ?? 0;
    }
}
