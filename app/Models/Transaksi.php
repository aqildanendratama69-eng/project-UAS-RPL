<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $table = 'transaksi';

    protected $primaryKey = 'id_transaksi';

    public $timestamps = false;

    protected $fillable = [
        'id_user',
        'tanggal_transaksi',
        'total_harga',
    ];


    public function user()
    {
        return $this->belongsTo(
            User::class,
            'id_user'
        );
    }


    public function detail()
    {
        return $this->hasMany(
            DetailTransaksi::class,
            'id_transaksi'
        );
    }
}