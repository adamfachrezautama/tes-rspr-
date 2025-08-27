<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pasien extends Model
{
    //

    protected $primaryKey = 'id';
    protected $fillable = [
        'no_mr',
        'nama_pasien',
        'tgl_lahir',
        'jenis_kelamin',
        'alamat',
        'tgl_daftar',
        'no_bjps',
    ];

      public function daftar()
    {
        return $this->belongsTo(Daftar::class, 'no_reg','no_reg');
    }
}
