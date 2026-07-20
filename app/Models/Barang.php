<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $table = 'barang';

    protected $primaryKey = 'id_barang';

    public $timestamps = false;

    protected $fillable = [
        'id_kategori',
        'nama_barang',
        'harga',
        'foto',
        'sku',
        'deskripsi',
        'harga_beli',
        'min_stok',
    ];


    public function kategori()
    {
        return $this->belongsTo(
            Kategori::class,
            'id_kategori'
        );
    }


    public function persediaan()
    {
        return $this->hasOne(
            Persediaan::class,
            'id_barang'
        );
    }


    public function detailTransaksi()
    {
        return $this->hasMany(
            DetailTransaksi::class,
            'id_barang'
        );
    }
}