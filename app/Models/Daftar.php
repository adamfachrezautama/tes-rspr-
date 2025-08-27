<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Daftar extends Model
{
    //
    protected $fillable =
    [
        'no_reg',
        'kode_poli',
        'nama_poli',
        'data_kunjungan',
        'no_mr',
        'dokter_id',
        'cara_bayar',
    ];


    public function pasien()
    {
        return $this->belongsTo(Pasien::class, 'no_mr','no_mr');
    }
    public function aktivitas()
    {
        return $this->hasMany(AktivityTask::class, 'no_reg','no_reg');
    }
}
