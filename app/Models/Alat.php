<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alat extends Model
{
    public const LOW_STOCK_THRESHOLD = 3;

    protected $table = 'alats';

    protected $fillable = [
        'nama_alat',
        'kategori',
        'deskripsi',
        'harga_per_hari',
        'stok',
        'gambar',
    ];
}
