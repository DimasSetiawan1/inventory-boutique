<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class LaporanController extends Controller
{
    public function omset()
    {
        if (!Session::has('user_id')) {
            return redirect('/');
        }

        $chartData = DB::table('barang_keluar')
            ->select(DB::raw('DATE(tanggal_keluar) as tanggal'), DB::raw('SUM(total_harga) as total'))
            ->groupBy('tanggal_keluar')
            ->orderBy('tanggal_keluar', 'asc')
            ->get();

        $transaksi = DB::table('barang_keluar')
            ->orderBy('created_at', 'desc')
            ->get();

        $totalOmset = DB::table('barang_keluar')->sum('total_harga') ?? 0;
        $totalHPP = DB::table('barang_keluar')->sum('total_hpp') ?? 0;
        $totalLaba = DB::table('barang_keluar')->sum('laba') ?? 0;

        return view('laporan.omset', compact('chartData', 'transaksi', 'totalOmset', 'totalHPP', 'totalLaba'));
    }

    public function pembelian()
    {
        if (!Session::has('user_id')) {
            return redirect('/');
        }

        $pembelian = DB::table('barang_masuk')
            ->where('kategori', '!=', 'Produksi Internal')
            ->orderBy('id', 'desc')
            ->get();

        return view('laporan.pembelian', compact('pembelian'));
    }

    public function penjualan()
    {
        if (!Session::has('user_id')) {
            return redirect('/');
        }

        $penjualan = DB::table('barang_keluar')
            ->orderBy('id', 'desc')
            ->get();

        return view('laporan.penjualan', compact('penjualan'));
    }

    public function cetakPenjualan()
    {
        if (!Session::has('user_id')) {
            return redirect('/');
        }

        $penjualan = DB::table('barang_keluar')
            ->orderBy('tanggal_keluar', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        return view('cetak.laporan-penjualan', compact('penjualan'));
    }
}