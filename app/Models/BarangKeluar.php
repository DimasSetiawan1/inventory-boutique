<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BarangKeluar extends Model
{
    use HasFactory;

    protected $fillable = [
        'no_transaksi',
        'nama_barang',
        'sku',
        'label_code',
        'jumlah',
        'satuan',
        'harga_jual',
        'total_harga',
        'tanggal_keluar',
        'keterangan'
    ];

    protected $casts = [
        'jumlah' => 'integer',
        'harga_jual' => 'decimal:2',
        'total_harga' => 'decimal:2',
        'tanggal_keluar' => 'date'
    ];
}