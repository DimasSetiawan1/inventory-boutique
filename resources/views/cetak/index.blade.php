@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>
        <i class="fas fa-print me-2 text-primary"></i>
        Cetak Surat Jalan & Tanda Terima
    </h2>
    <span class="badge bg-secondary fs-6">{{ count($data) }} Transaksi Tersimpan</span>
</div>

<div class="card shadow mb-4">
    <div class="card-body">
        <div class="row align-items-center">
            <div class="col-md-8">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0">
                        <i class="fas fa-search text-muted"></i>
                    </span>
                    <input type="text" 
                           id="searchPT" 
                           class="form-control border-start-0 ps-0" 
                           placeholder="Ketik Nama PT / Nama Penerima / Nomor Transaksi / Barang untuk mencari...">
                </div>
            </div>
            <div class="col-md-4 text-end mt-2 mt-md-0">
                <button onclick="document.getElementById('searchPT').value = ''; document.getElementById('searchPT').dispatchEvent(new Event('input'));" class="btn btn-outline-secondary">
                    <i class="fas fa-sync me-2"></i>Reset Pencarian
                </button>
            </div>
        </div>
    </div>
</div>

<div class="card shadow">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="transactionTable">
                <thead class="table-dark">
                    <tr>
                        <th style="width: 50px;" class="text-center">No</th>
                        <th>Nomor Transaksi</th>
                        <th>Nama Penerima (PT)</th>
                        <th>Barang</th>
                        <th>SKU</th>
                        <th>Label Code</th>
                        <th class="text-center">Qty / Satuan</th>
                        <th>Tanggal Keluar</th>
                        <th style="width: 100px;" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $index => $item)
                    <tr>
                        <td class="text-center text-muted">{{ $index + 1 }}</td>
                        <td>
                            <span class="badge bg-secondary font-monospace trans-no">
                                {{ $item->no_transaksi }}
                            </span>
                        </td>
                        <td>
                            <strong class="pt-name text-primary">{{ $item->pelanggan }}</strong>
                        </td>
                        <td>
                            <span class="item-name">{{ $item->nama_barang }}</span>
                        </td>
                        <td class="text-muted">
                            {{ $item->sku ?? '-' }}
                        </td>
                        <td class="text-muted">
                            {{ $item->label_code ?? '-' }}
                        </td>
                        <td class="text-center">
                            <strong>{{ number_format($item->jumlah, 0, ',', '.') }}</strong> {{ $item->satuan }}
                        </td>
                        <td>
                            {{ date('d/m/Y', strtotime($item->tanggal_keluar)) }}
                        </td>
                        <td class="text-center">
                            <a href="/surat-jalan/{{ urlencode($item->no_transaksi) }}" 
                               class="btn btn-success btn-sm px-3" 
                               title="Cetak Tanda Terima">
                                <i class="fas fa-print me-1"></i> Cetak
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-5 text-muted">
                            <i class="fas fa-info-circle fa-2x mb-3 text-secondary"></i>
                            <p class="mb-0">Belum ada data pengiriman barang keluar yang disimpan.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchPT');
    const tableRows = document.querySelectorAll('#transactionTable tbody tr');
    
    searchInput.addEventListener('input', function() {
        const filter = this.value.toLowerCase().trim();
        
        tableRows.forEach(row => {
            // Check if this row is the empty row
            if (row.cells.length < 9) return;
            
            const ptName = row.querySelector('.pt-name').textContent.toLowerCase();
            const transNo = row.querySelector('.trans-no').textContent.toLowerCase();
            const itemName = row.querySelector('.item-name').textContent.toLowerCase();
            const sku = row.cells[4].textContent.toLowerCase();
            const labelCode = row.cells[5].textContent.toLowerCase();
            
            if (ptName.includes(filter) || 
                transNo.includes(filter) || 
                itemName.includes(filter) ||
                sku.includes(filter) ||
                labelCode.includes(filter)) {
                row.style.setProperty('display', '', 'important');
            } else {
                row.style.setProperty('display', 'none', 'important');
            }
        });
    });
});
</script>

@endsection
