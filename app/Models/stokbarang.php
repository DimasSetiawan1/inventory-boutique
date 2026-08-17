<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StokBarang extends Model
{
    protected $fillable = [
        'nama_barang', 'kode_barang', 'stok_saat_ini', 'satuan',
        'harga_beli', 'harga_jual'
    ];

    protected $casts = [
        'harga_beli' => 'decimal:2',
        'harga_jual' => 'decimal:2',
        'stok_saat_ini' => 'integer'
    ];
}