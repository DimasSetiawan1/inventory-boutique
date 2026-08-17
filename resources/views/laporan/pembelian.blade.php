@extends('layouts.app')
@section('content')
<h2><i class="fas fa-file-invoice me-2 text-warning"></i>Laporan Pengeluaran & Pembelanjaan</h2>

<div class="card shadow">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-warning">
                    <tr>
                        <th>No</th>
                        <th>Transaksi</th>
                        <th>Kategori</th>
                        <th>Barang / Pengeluaran</th>
                        <th>Total</th>
                        <th>Supplier</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pembelian as $index => $item)
                    <tr>
                        <td>{{ $index+1 }}</td>
                        <td><strong>{{ $item->no_transaksi }}</strong></td>
                        <td>
                            @if(($item->kategori ?? 'Pembelian Stok') === 'Pembelian Stok')
                                <span class="badge bg-success">Pembelian Stok</span>
                            @else
                                <span class="badge bg-info text-dark">Operasional</span>
                            @endif
                        </td>
                        <td>{{ $item->nama_barang }}</td>
                        <td><strong>Rp {{ number_format($item->total_harga,0,',','.') }}</strong></td>
                        <td>{{ $item->supplier ?? '-' }}</td>
                        <td>{{ date('d/m/Y', strtotime($item->tanggal_masuk)) }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center py-4 text-muted">Belum ada pengeluaran atau pembelanjaan</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection