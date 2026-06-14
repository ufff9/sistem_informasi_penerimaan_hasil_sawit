<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Timbangan extends Model
{
    protected $fillable = [
        'panen_id',
        'berat_bruto',
        'berat_tara',
        'berat_bersih'
    ];

    public function panen()
    {
        return $this->belongsTo(Panen::class);
    }
}