<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Persediaan extends Model
{
    protected $table = 'persediaan';

    protected $primaryKey = 'id_persediaan';

    public $timestamps = false;

    protected $fillable = [
        'id_barang',
        'stok',
    ];


    public function barang()
    {
        return $this->belongsTo(
            Barang::class,
            'id_barang'
        );
    }
}