<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BarangMasuk extends Model
{
    use HasFactory;

    protected $table = 'barang_masuk';

    protected $fillable = [
        'no_transaksi',
        'kategori',
        'nama_barang',
        'jumlah',
        'sisa_stok',
        'satuan',
        'harga_beli',
        'total_harga',
        'supplier',
        'tanggal_masuk',
        'keterangan'
    ];

    protected $casts = [
        'jumlah' => 'integer',
        'sisa_stok' => 'integer',
        'harga_beli' => 'decimal:2',
        'total_harga' => 'decimal:2',
        'tanggal_masuk' => 'date',
    ];
}