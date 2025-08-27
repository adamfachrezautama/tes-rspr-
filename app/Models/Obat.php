<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Obat extends Model
{
    //
    protected $table = 'Obat';
    protected $primaryKey = 'id';
    protected $fillable = [
        'kode_obat',
        'nama_obat',
        'stock',
        'harga',

    ];
}
