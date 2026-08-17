@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-tachometer-alt me-2 text-primary"></i>Dashboard</h2>
    <span class="badge bg-success fs-6">Admin Online</span>
</div>

<div class="row g-4">
    <div class="col-lg-3 col-md-6">
        <div class="card bg-primary text-white shadow h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <i class="fas fa-wallet fa-2x opacity-75 me-3"></i>
                    <div>
                        <h6 class="card-subtitle mb-1 opacity-75">Total Pengeluaran</h6>
                        <h3 class="card-title mb-0">Rp {{ number_format($masuk, 0, ',', '.') }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="card bg-success text-white shadow h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <i class="fas fa-chart-line fa-2x opacity-75 me-3"></i>
                    <div>
                        <h6 class="card-subtitle mb-1 opacity-75">Omset (Penjualan)</h6>
                        <h3 class="card-title mb-0">Rp {{ number_format($keluar, 0, ',', '.') }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="card bg-info text-white shadow h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <i class="fas fa-calendar fa-2x opacity-75 me-3"></i>
                    <div>
                        <h6 class="card-subtitle mb-1 opacity-75">Transaksi Hari Ini</h6>
                        <h3 class="card-title mb-0">{{ $hariIni }} Transaksi</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="card bg-warning text-white shadow h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <i class="fas fa-box fa-2x opacity-75 me-3"></i>
                    <div>
                        <h6 class="card-subtitle mb-1 opacity-75">Stok Aktif FIFO</h6>
                        <h3 class="card-title mb-0">{{ number_format($stokItem, 0, ',', '.') }} Item</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card mt-4 shadow">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0"><i class="fas fa-rocket me-2"></i>Aksi Cepat</h5>
    </div>
    <div class="card-body">
        <div class="row g-2">
            <div class="col-md-3"><button class="btn btn-primary w-100" data-bs-toggle="modal" data-bs-target="#modalPengeluaran"><i class="fas fa-plus-circle me-1"></i>+ Pengeluaran</button></div>
            <div class="col-md-3"><button class="btn btn-success w-100" data-bs-toggle="modal" data-bs-target="#modalBarangKeluar"><i class="fas fa-minus-circle me-1"></i>+ Barang Keluar</button></div>
            <div class="col-md-3"><a href="/omset" class="btn btn-info w-100 text-white"><i class="fas fa-chart-bar me-1"></i>Lihat Omset</a></div>
            <div class="col-md-3"><a href="/laporan" class="btn btn-warning w-100 text-white"><i class="fas fa-file-alt me-1"></i>Laporan</a></div>
        </div>
    </div>
</div>

<div class="card mt-4 shadow">
    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="fas fa-boxes me-2"></i>Tabel Batch Stok FIFO</h5>
        <span class="badge bg-warning text-dark">{{ $fifoBatches->count() }} Batch Aktif</span>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No. Transaksi BM</th>
                        <th>Nama Barang</th>
                        <th>Sisa Stok / Kuantiti Asal</th>
                        <th>Tanggal</th>
                        <th>Supplier</th>
                        <th>Status Batch</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($fifoBatches as $batch)
                        <tr>
                            <td><span class="badge bg-secondary font-monospace">{{ $batch->no_transaksi }}</span></td>
                            <td><strong>{{ $batch->nama_barang }}</strong></td>
                            <td>
                                <span class="badge bg-success fs-6">{{ $batch->sisa_stok }}</span> 
                                <span class="text-muted">/ {{ $batch->jumlah }} {{ $batch->satuan }}</span>
                            </td>
                            <td>{{ \Carbon\Carbon::parse($batch->tanggal_masuk)->format('d-m-Y') }}</td>
                            <td>{{ $batch->supplier ?? '-' }}</td>
                            <td>
                                @if($batch->sisa_stok == $batch->jumlah)
                                    <span class="badge bg-primary">Utuh (Full Batch)</span>
                                @else
                                    <span class="badge bg-warning text-dark">Terpotong (Partial FIFO)</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                <i class="fas fa-info-circle me-1"></i> Tiada batch stok aktif tersedia (Semua stok telah habis atau belum didaftarkan).
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
</div>

<!-- Modal Pengeluaran -->
<div class="modal fade" id="modalPengeluaran" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="fas fa-plus-circle me-2"></i>Tambah Pengeluaran / Pembelanjaan</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                @include('components.form-pengeluaran')
            </div>
        </div>
    </div>
</div>

<!-- Modal Barang Keluar -->
<div class="modal fade" id="modalBarangKeluar" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title"><i class="fas fa-minus-circle me-2"></i>Barang Keluar (Penjualan / Produksi)</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                @include('components.form-barang-keluar')
            </div>
        </div>
    </div>
</div>

@endsection