@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-file-invoice-dollar me-2 text-primary"></i>Laporan Penjualan</h2>
    <a href="/cetak-laporan-penjualan" target="_blank"
       class="btn btn-danger fw-bold px-4 py-2 shadow"
       style="border-radius:10px; letter-spacing:0.5px;">
        <i class="fas fa-file-pdf me-2"></i>Cetak / Unduh PDF
    </a>
</div>


<div class="card shadow">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-striped">
                <thead class="table-primary">
                    <tr>
                        <th>No</th>
                        <th>No. Transaksi</th>
                        <th>Tanggal</th>
                        <th>Pelanggan / Penerima</th>
                        <th>Barang</th>
                        <th>Jumlah</th>
                        <th>Total Harga (Omset)</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($penjualan as $index => $item)
                    <tr>
                        <td>{{ $index+1 }}</td>
                        <td><strong>{{ $item->no_transaksi }}</strong></td>
                        <td>{{ date('d/m/Y', strtotime($item->tanggal_keluar)) }}</td>
                        <td>{{ $item->pelanggan }}</td>
                        <td>{{ $item->nama_barang }}</td>
                        <td>{{ $item->jumlah }} {{ $item->satuan }}</td>
                        <td class="text-success fw-bold">Rp {{ number_format($item->total_harga,0,',','.') }}</td>
                        <td>{{ $item->keterangan ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center py-4 text-muted">Belum ada data penjualan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
