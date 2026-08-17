<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class BarangKeluarController extends Controller
{
    public function index()
    {
        if (!Session::has('user_id')) {
            return redirect('/');
        }

        $stok = DB::table('barang_masuk')
            ->select('nama_barang', 'satuan', DB::raw('SUM(sisa_stok) as total_stok'), DB::raw('MAX(harga_beli) as harga_beli'))
            ->groupBy('nama_barang', 'satuan')
            ->having('total_stok', '>', 0)
            ->get();

        return view('barang-keluar.index', compact('stok'));
    }

    public function store(Request $request)
    {
        if (!Session::has('user_id')) {
            return redirect('/');
        }

        DB::beginTransaction();
        try {
            $nama_barang = $request->nama_barang;
            $jumlah_keluar = intval($request->jumlah);

            // Hitung total stok yang tersedia secara keseluruhan untuk barang ini
            $total_stok = DB::table('barang_masuk')
                ->where('nama_barang', $nama_barang)
                ->sum('sisa_stok');

            if ($total_stok < $jumlah_keluar) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Stok tidak mencukupi! Stok tersedia: ' . $total_stok]);
            }
            return back()->with('error', 'Stok tidak mencukupi! Stok tersedia: ' . $total_stok);
            }

            // Ambil batch barang masuk tertua yang masih mempunyai sisa_stok (FIFO)
            $batches = DB::table('barang_masuk')
                ->where('nama_barang', $nama_barang)
                ->where('sisa_stok', '>', 0)
                ->orderBy('tanggal_masuk', 'asc')
                ->orderBy('id', 'asc')
                ->get();

            $sisa_perlu_potong = $jumlah_keluar;
            $total_hpp = 0;
            $allocations = [];

            foreach ($batches as $batch) {
                if ($sisa_perlu_potong <= 0) {
                    break;
                }

                if ($batch->sisa_stok >= $sisa_perlu_potong) {
                    // Potong sebahagian atau sepenuhnya dari batch ini
                    DB::table('barang_masuk')
                        ->where('id', $batch->id)
                        ->update([
                            'sisa_stok' => $batch->sisa_stok - $sisa_perlu_potong
                        ]);
                    
                    $total_hpp += $sisa_perlu_potong * $batch->harga_beli;
                    $allocations[] = $sisa_perlu_potong . " unit dari " . $batch->no_transaksi . " (Rp " . number_format($batch->harga_beli, 0, ',', '.') . "/unit)";
                    $sisa_perlu_potong = 0;
                } else {
                    // Habiskan batch ini sepenuhnya
                    DB::table('barang_masuk')
                        ->where('id', $batch->id)
                        ->update([
                            'sisa_stok' => 0
                        ]);
                    
                    $total_hpp += $batch->sisa_stok * $batch->harga_beli;
                    $allocations[] = $batch->sisa_stok . " unit dari " . $batch->no_transaksi . " (Rp " . number_format($batch->harga_beli, 0, ',', '.') . "/unit)";
                    $sisa_perlu_potong -= $batch->sisa_stok;
                }
            }

            $no_transaksi = $request->no_transaksi;
            $total_harga_clean = str_replace('.', '', $request->total_harga);
            $total_harga = floatval($total_harga_clean);
            $harga_jual = $jumlah_keluar > 0 ? ($total_harga / $jumlah_keluar) : 0;
            $laba = $total_harga - $total_hpp;
            $fifo_log = implode(", ", $allocations);

            DB::table('barang_keluar')->insert([
                'no_transaksi'      => $no_transaksi,
                'nama_barang'       => $nama_barang,
                'sku'               => $request->sku,
                'label_code'        => $request->label_code,
                'jumlah'            => $jumlah_keluar,
                'satuan'            => $request->satuan,
                'harga_jual'        => $harga_jual,
                'total_harga'       => $total_harga,
                'total_hpp'         => $total_hpp,
                'laba'              => $laba,
                'fifo_log'          => $fifo_log,
                'pelanggan'         => $request->pelanggan,
                'alamat_pengiriman' => $request->alamat_pengiriman,
                'tanggal_keluar'    => date('Y-m-d'),
                'keterangan'        => $request->keterangan,
                'created_at'        => now()
            ]);

            if ($request->has('is_produksi') && $request->is_produksi == '1') {
                $jumlah_produk = intval($request->jumlah_produk_baru);
                $harga_beli_produk = $jumlah_produk > 0 ? ($total_hpp / $jumlah_produk) : 0;
                
                DB::table('barang_masuk')->insert([
                    'no_transaksi' => 'PRD-' . date('YmdHis'),
                    'kategori' => 'Produksi Internal',
                    'nama_barang' => $request->nama_produk_baru,
                    'jumlah' => $jumlah_produk,
                    'sisa_stok' => $jumlah_produk,
                    'satuan' => $request->satuan_produk_baru,
                    'harga_beli' => $harga_beli_produk,
                    'total_harga' => $total_hpp,
                    'supplier' => 'Internal',
                    'tanggal_masuk' => date('Y-m-d'),
                    'keterangan' => 'Produksi dari ' . $jumlah_keluar . ' ' . $request->satuan . ' ' . $nama_barang
                ]);

                DB::commit();
                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json(['success' => true, 'message' => 'Produksi berhasil dicatat! Bahan baku dipotong dan produk baru ditambahkan.']);
                }
                return redirect('/laporan-penjualan')->with('success', 'Produksi berhasil dicatat! Bahan baku dipotong dan produk baru ditambahkan.');
            }

            DB::commit();
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => true, 'message' => 'Transaksi barang keluar berhasil disimpan dengan metode FIFO!']);
            }
            return redirect("/surat-jalan/" . urlencode($no_transaksi))->with('success', 'Transaksi barang keluar berhasil disimpan dengan metode FIFO!');
        } catch (\Exception $e) {
            DB::rollBack();
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Terjadi ralat: ' . $e->getMessage()]);
            }
            return back()->with('error', 'Terjadi ralat: ' . $e->getMessage());
        }
    }

    public function suratJalan($no_transaksi)
    {
        if (!Session::has('user_id')) {
            return redirect('/');
        }

        $no_transaksi = urldecode($no_transaksi);

        $data = DB::table('barang_keluar')
            ->where('no_transaksi', $no_transaksi)
            ->first();

        if (!$data) {
            return redirect('/barang-keluar')
                ->with('error', 'Data tidak ditemukan: ' . $no_transaksi);
        }

        return view('cetak.surat-jalan', compact('data'));
    }

    public function cetakSuratJalan()
    {
        if (!Session::has('user_id')) {
            return redirect('/');
        }

        $data = DB::table('barang_keluar')
            ->orderBy('id', 'desc')
            ->get();

        return view('cetak.index', compact('data'));
    }
}