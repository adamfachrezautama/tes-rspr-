<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Resep extends Model
{
    //
    protected $fillable = [
        'no_reg',
        'kode_obat',
        'no_reg',
        'kode_obat',
        'jumlah',
    ];

    public function daftar()
    {
        return $this->belongsTo(Daftar::class, 'no_reg','no_reg');
    }
    public function obat()
    {
        return $this->belongsTo(Obat::class, 'kode_obat','kode_obat');
    }
}
