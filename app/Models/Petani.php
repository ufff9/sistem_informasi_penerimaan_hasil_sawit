<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Petani extends Model
{
    protected $fillable = [
        'kode_petani',
        'nama_petani',
        'alamat',
        'telepon',
        'desa'
    ];

    public function panens()
{
    return $this->hasMany(Panen::class);
}
}