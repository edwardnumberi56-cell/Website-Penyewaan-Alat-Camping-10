<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlatCamping extends Model
{
    protected $fillable = [
        'nama_alat', 'kategori', 'deskripsi', 'harga_per_hari', 'stok', 'gambar'
    ];

    public function transaksis()
    {
        return $this->hasMany(Transaksi::class);
    }
}