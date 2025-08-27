<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Billing extends Model
{
    //



    protected $fillable = [
        'no_reg','total_obat','total_jasa','total_tagihan','status_pembayaran','tgl_billing',
    ];

    public function daftar()
    {
        return $this->belongsTo(Daftar::class, 'no_reg','no_reg');
    }
}
