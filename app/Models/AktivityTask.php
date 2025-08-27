<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class AktivityTask extends Model
{
    //
    protected $fillable = [
        'no_reg',
        'activity',
        'status',
        'tgl_mulai',
        'tgl_selesai',
        'petugas',
    ];

    public function daftar()
    {
        return $this->belongsTo(Daftar::class, 'no_reg','no_reg');
    }

}
