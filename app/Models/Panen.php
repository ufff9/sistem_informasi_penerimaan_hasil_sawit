<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Panen extends Model
{
    protected $fillable = [
        'no_transaksi',
        'petani_id',
        'tanggal',
        'berat',
        'harga_perkg',
        'total_bayar',
        'status'
    ];

    public function petani()
    {
        return $this->belongsTo(Petani::class);
    }

    public function timbangan()
{
    return $this->hasOne(Timbangan::class);
}
}