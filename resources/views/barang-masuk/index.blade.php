@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <h2>
        <i class="fas fa-wallet me-2 text-success"></i>
        Pengeluaran & Pembelanjaan
    </h2>

    <div>

        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalPengeluaran">
            <i class="fas fa-plus me-2"></i> Tambah
        </button>

        <form action="{{ route('reset.data') }}"
              method="POST"
              class="d-inline confirm-form"
              data-confirm-message="Yakin ingin reset semua data? Tindakan ini tidak bisa dibatalkan!">

            @csrf
            @method('DELETE')

            <button type="submit"
                    class="btn btn-danger">

                <i class="fas fa-trash me-2"></i>
                Reset

            </button>

        </form>

    </div>

</div>


@if(session('success'))

<div class="alert alert-success">

    {{ session('success') }}

</div>

@endif


<!-- Nav Tabs -->
<ul class="nav nav-pills mb-4" id="pills-tab" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active fw-bold px-4 py-2" id="pills-stok-tab" data-bs-toggle="pill" data-bs-target="#pills-stok" type="button" role="tab">
            <i class="fas fa-boxes me-2"></i>Pembelian Stok Barang
            <span class="badge bg-light text-dark ms-2">{{ count($pembelianStok) }}</span>
        </button>
    </li>
    <li class="nav-item ms-2" role="presentation">
        <button class="nav-link fw-bold px-4 py-2" id="pills-operasional-tab" data-bs-toggle="pill" data-bs-target="#pills-operasional" type="button" role="tab">
            <i class="fas fa-receipt me-2"></i>Pengeluaran Operasional & Lain-lain
            <span class="badge bg-light text-dark ms-2">{{ count($operasional) }}</span>
        </button>
    </li>
</ul>

<div class="tab-content" id="pills-tabContent">
    <!-- TAB 1: PEMBELIAN STOK -->
    <div class="tab-pane fade show active" id="pills-stok" role="tabpanel">
        <div class="card shadow border-0">
            <div class="card-header bg-success text-white py-3">
                <h5 class="mb-0 fw-bold"><i class="fas fa-boxes me-2"></i>Daftar Riwayat Pembelian Stok Barang</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-striped mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th class="ps-3">No. Transaksi</th>
                                <th>Nama Barang</th>
                                <th>Supplier</th>
                                <th>Jumlah</th>
                                <th>Total Pengeluaran</th>
                                <th class="pe-3">Tanggal Masuk</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pembelianStok as $item)
                            <tr>
                                <td class="ps-3">
                                    <span class="badge bg-secondary font-monospace">{{ $item->no_transaksi }}</span>
                                </td>
                                <td class="fw-bold">{{ $item->nama_barang }}</td>
                                <td>{{ $item->supplier ?? '-' }}</td>
                                <td>
                                    <span class="badge bg-success">{{ $item->jumlah }} {{ $item->satuan }}</span>
                                </td>
                                <td class="fw-bold text-success">
                                    Rp {{ number_format($item->total_harga, 0, ',', '.') }}
                                </td>
                                <td class="pe-3 text-muted">
                                    {{ date('d/m/Y', strtotime($item->tanggal_masuk)) }}
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">Belum ada riwayat pembelian stok barang.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- TAB 2: PENGELUARAN OPERASIONAL -->
    <div class="tab-pane fade" id="pills-operasional" role="tabpanel">
        <div class="card shadow border-0">
            <div class="card-header bg-info text-dark py-3">
                <h5 class="mb-0 fw-bold"><i class="fas fa-file-invoice-dollar me-2"></i>Daftar Pengeluaran Operasional & Non-Stok</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-striped mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th class="ps-3" style="width: 60px;">No</th>
                                <th>Nama Pengeluaran / Keterangan</th>
                                <th>Total Pengeluaran</th>
                                <th>Tanggal</th>
                                <th class="pe-3">Catatan Tambahan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($operasional as $index => $item)
                            <tr>
                                <td class="ps-3 text-muted">{{ $index + 1 }}</td>
                                <td class="fw-bold">{{ $item->nama_barang }}</td>
                                <td class="fw-bold text-danger">
                                    Rp {{ number_format($item->total_harga, 0, ',', '.') }}
                                </td>
                                <td>{{ date('d/m/Y', strtotime($item->tanggal_masuk)) }}</td>
                                <td class="pe-3 text-muted">{{ $item->keterangan ?? '-' }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">Belum ada catatan pengeluaran operasional.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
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

@endsection