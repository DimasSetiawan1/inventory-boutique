@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-chart-line me-2 text-primary"></i>Laporan Omset & Laba Rugi (FIFO)</h2>
    <span class="badge bg-primary fs-6">Metode FIFO Active</span>
</div>

<!-- Statistik Cards -->
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card bg-success text-white shadow h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <i class="fas fa-wallet fa-2x opacity-75 me-3"></i>
                    <div>
                        <h6 class="card-subtitle mb-1 opacity-75">Total Penjualan (Omset)</h6>
                        <h3 class="card-title mb-0">Rp {{ number_format($totalOmset, 0, ',', '.') }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-danger text-white shadow h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <i class="fas fa-tags fa-2x opacity-75 me-3"></i>
                    <div>
                        <h6 class="card-subtitle mb-1 opacity-75">Total HPP FIFO (Cost)</h6>
                        <h3 class="card-title mb-0">Rp {{ number_format($totalHPP, 0, ',', '.') }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-primary text-white shadow h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <i class="fas fa-percentage fa-2x opacity-75 me-3"></i>
                    <div>
                        <h6 class="card-subtitle mb-1 opacity-75">Total Laba Bersih</h6>
                        <h3 class="card-title mb-0">Rp {{ number_format($totalLaba, 0, ',', '.') }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- Chart -->
    <div class="col-md-12">
        <div class="card shadow">
            <div class="card-header bg-white py-3">
                <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-chart-area me-1"></i>Grafik Tren Penjualan Harian</h6>
            </div>
            <div class="card-body">
                <canvas id="omsetChart" height="80"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Rincian Transaksi FIFO -->
<div class="card shadow">
    <div class="card-header bg-dark text-white">
        <h5 class="mb-0"><i class="fas fa-file-invoice-dollar me-2"></i>Rincian Transaksi Penjualan & Alokasi HPP FIFO</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No. Transaksi</th>
                        <th>Barang</th>
                        <th>Jumlah Jual</th>
                        <th>Harga Jual Unit</th>
                        <th>Pendapatan</th>
                        <th>HPP FIFO (Modal)</th>
                        <th>Laba Kotor</th>
                        <th>Alokasi Batch FIFO (Log Pengambilan)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transaksi as $tx)
                        <tr>
                            <td><span class="badge bg-secondary font-monospace">{{ $tx->no_transaksi }}</span></td>
                            <td><strong>{{ $tx->nama_barang }}</strong></td>
                            <td>{{ $tx->jumlah }} {{ $tx->satuan }}</td>
                            <td>Rp {{ number_format($tx->harga_jual, 0, ',', '.') }}</td>
                            <td class="text-success fw-bold">Rp {{ number_format($tx->total_harga, 0, ',', '.') }}</td>
                            <td class="text-danger">Rp {{ number_format($tx->total_hpp, 0, ',', '.') }}</td>
                            <td class="text-primary fw-bold">Rp {{ number_format($tx->laba, 0, ',', '.') }}</td>
                            <td>
                                <small class="text-muted"><i class="fas fa-info-circle me-1 text-info"></i>{{ $tx->fifo_log ?? 'Stok manual (tidak terlacak)' }}</small>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                <i class="fas fa-info-circle me-1"></i> Belum ada transaksi penjualan (barang keluar).
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('omsetChart').getContext('2d');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: @json($chartData->pluck('tanggal')),
        datasets: [{
            label: 'Penjualan (Omset)',
            data: @json($chartData->pluck('total')),
            borderColor: 'rgb(40, 167, 69)',
            backgroundColor: 'rgba(40, 167, 69, 0.1)',
            fill: true,
            tension: 0.3
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
</script>
@endsection