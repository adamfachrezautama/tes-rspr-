<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dokter extends Model
{
    //
    protected $fillable = [
        'kode_dokter',
        'nama_dokter',
        'spesialisasi',
    ];

}
