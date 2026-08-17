<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class BarangMasukController extends Controller
{
    public function index()
    {
        if (!Session::has('user_id')) {
            return redirect('/');
        }

        $pembelianStok = DB::table('barang_masuk')
            ->where(function($query) {
                $query->where('kategori', 'Pembelian Stok')
                      ->orWhereNull('kategori');
            })
            ->orderBy('id', 'desc')
            ->get();

        $operasional = DB::table('barang_masuk')
            ->where('kategori', 'Operasional / Lain-lain')
            ->orderBy('id', 'desc')
            ->get();

        return view('barang-masuk.index', compact('pembelianStok', 'operasional'));
    }

    public function create()
    {
        if (!Session::has('user_id')) {
            return redirect('/');
        }

        return view('barang-masuk.create');
    }

    public function store(Request $request)
    {
        if (!Session::has('user_id')) {
            return redirect('/');
        }

        $kategori = $request->kategori ?? 'Pembelian Stok';
        
        $total_pengeluaran_clean = str_replace('.', '', $request->total_pengeluaran);
        $total_pengeluaran = floatval($total_pengeluaran_clean);

        if ($kategori === 'Operasional / Lain-lain') {
            $jumlah = 1;
            $sisa_stok = 0;
            $satuan = 'pcs';
            $total_harga = $total_pengeluaran;
            $harga_beli = $total_pengeluaran;
            $supplier = null;
        } else {
            $jumlah = intval($request->jumlah);
            $sisa_stok = $jumlah;
            $satuan = $request->satuan ?? 'pcs';
            $total_harga = $total_pengeluaran;
            $harga_beli = $jumlah > 0 ? ($total_pengeluaran / $jumlah) : 0;
            $supplier = $request->supplier;
        }

        DB::table('barang_masuk')->insert([
            'no_transaksi' => $request->no_transaksi ?: ('BM-' . date('YmdHis')),
            'kategori' => $kategori,
            'nama_barang' => $request->nama_barang,
            'jumlah' => $jumlah,
            'sisa_stok' => $sisa_stok,
            'satuan' => $satuan,
            'harga_beli' => $harga_beli,
            'total_harga' => $total_harga,
            'supplier' => $supplier,
            'tanggal_masuk' => $request->tanggal_masuk,
            'keterangan' => $request->keterangan
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Data berhasil disimpan!']);
        }

        return redirect('/barang-masuk')
            ->with('success', 'Data berhasil disimpan!');
    }
}