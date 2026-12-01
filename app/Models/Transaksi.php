<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $fillable = [
        'user_id', 'alat_camping_id', 'tanggal_sewa', 'tanggal_kembali',
        'jumlah', 'total_harga', 'bukti_bayar', 'status', 'denda'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function alat()
    {   
        return $this->belongsTo(Alat::class, 'alat_camping_id');
    }
}