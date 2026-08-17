<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class DashboardController extends Controller
{
    public function index()
    {
        if (!Session::has('user_id')) {
            return redirect('/');
        }

        $masuk = DB::table('barang_masuk')
            ->sum('total_harga') ?? 0;

        $keluar = DB::table('barang_keluar')
            ->sum('total_harga') ?? 0;

        $hariIni = DB::table('barang_masuk')->whereDate('tanggal_masuk', date('Y-m-d'))->count() +
                   DB::table('barang_keluar')->whereDate('tanggal_keluar', date('Y-m-d'))->count();

        $stokItem = DB::table('barang_masuk')->sum('sisa_stok') ?? 0;

        $fifoBatches = DB::table('barang_masuk')
            ->where('sisa_stok', '>', 0)
            ->orderBy('tanggal_masuk', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $stok = DB::table('barang_masuk')
            ->select('nama_barang', 'satuan', DB::raw('SUM(sisa_stok) as total_stok'), DB::raw('MAX(harga_beli) as harga_beli'))
            ->groupBy('nama_barang', 'satuan')
            ->having('total_stok', '>', 0)
            ->get();

        return view('dashboard.index', compact('masuk', 'keluar', 'hariIni', 'stokItem', 'fifoBatches', 'stok'));
    }
}
