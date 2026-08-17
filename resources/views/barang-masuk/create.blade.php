@extends('layouts.app')
@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-lg border-0">
            <div class="card-header bg-success text-white">
                <h4 class="mb-0"><i class="fas fa-plus-circle me-2"></i>Tambah Pengeluaran & Pembelanjaan</h4>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="/barang-masuk">
                    @csrf
                    <div class="row g-4">
                        <div class="col-12">
                            <label class="form-label fw-bold">Kategori Pengeluaran <span class="text-danger">*</span></label>
                            <select name="kategori" id="kategori" class="form-select fw-bold text-primary" required>
                                <option value="Pembelian Stok" selected>Pembelian Stok (Mempengaruhi Inventaris/FIFO)</option>
                                <option value="Operasional / Lain-lain">Operasional / Pengeluaran Lain-lain</option>
                            </select>
                        </div>

                        <div class="col-md-6" id="col-no-transaksi">
                            <label class="form-label fw-bold">No Transaksi</label>
                            <input type="text" name="no_transaksi" id="no_transaksi" class="form-control" placeholder="Contoh: BM-001 / No. Nota">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Tanggal <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_masuk" class="form-control" 
                                   value="{{ date('Y-m-d') }}" required>
                        </div>
                        
                        <div class="col-md-8" id="col-nama-barang">
                            <label class="form-label fw-bold" id="label-nama-barang">Nama Barang <span class="text-danger">*</span></label>
                            <input type="text" name="nama_barang" id="nama_barang" class="form-control" required 
                                   placeholder="Contoh: Kertas A4 70gsm">
                        </div>
                        <div class="col-md-4" id="col-supplier">
                            <label class="form-label fw-bold">Supplier</label>
                            <input type="text" name="supplier" class="form-control" 
                                   placeholder="Nama supplier">
                        </div>
                        
                        <div class="col-md-6" id="col-jumlah">
                            <label class="form-label fw-bold">Jumlah <span class="text-danger">*</span></label>
                            <input type="number" name="jumlah" id="jumlah" class="form-control" min="1" required value="1">
                        </div>
                        <div class="col-md-6" id="col-satuan">
                            <label class="form-label fw-bold">Satuan</label>
                            <input type="text" name="satuan" class="form-control" value="pcs">
                        </div>
                        
                        <div class="col-12" id="col-total-pengeluaran">
                            <label class="form-label fw-bold" id="label-total-pengeluaran">Total Pengeluaran <span class="text-danger">*</span></label>
                            <input type="text" name="total_pengeluaran" id="total_pengeluaran" class="form-control fw-bold" 
                                   required placeholder="0" style="font-size: 1.25rem; color: #28a745;">
                        </div>
                        
                        <div class="col-12">
                            <label class="form-label">Keterangan</label>
                            <textarea name="keterangan" rows="3" class="form-control"></textarea>
                        </div>
                    </div>
                    
                    <div class="d-grid gap-2 mt-4">
                        <button type="submit" class="btn btn-success btn-lg">
                            <i class="fas fa-save me-2"></i>Simpan Data
                        </button>
                        <a href="/barang-masuk" class="btn btn-secondary">Kembali</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const kategori = document.getElementById('kategori');
    const labelNamaBarang = document.getElementById('label-nama-barang');
    const namaBarang = document.getElementById('nama_barang');
    const labelTotalPengeluaran = document.getElementById('label-total-pengeluaran');
    const jumlah = document.getElementById('jumlah');

    const colSupplier = document.getElementById('col-supplier');
    const colJumlah = document.getElementById('col-jumlah');
    const colSatuan = document.getElementById('col-satuan');
    const colNoTransaksi = document.getElementById('col-no-transaksi');
    
    function updateFormLayout() {
        if (kategori.value === 'Operasional / Lain-lain') {
            labelNamaBarang.innerHTML = 'Nama Pengeluaran / Keterangan <span class="text-danger">*</span>';
            namaBarang.placeholder = 'Contoh: Bayar Listrik Bulanan, Gaji Karyawan, Sewa Ruko';
            labelTotalPengeluaran.innerHTML = 'Nominal Biaya / Pengeluaran <span class="text-danger">*</span>';
            
            // Hide supplier, jumlah, satuan, no transaksi
            if (colSupplier) colSupplier.style.display = 'none';
            if (colJumlah) colJumlah.style.display = 'none';
            if (colSatuan) colSatuan.style.display = 'none';
            if (colNoTransaksi) colNoTransaksi.style.display = 'none';
            
            // Set default values for hidden fields
            if (jumlah) {
                jumlah.value = '1';
                jumlah.required = false;
            }
        } else {
            labelNamaBarang.innerHTML = 'Nama Barang <span class="text-danger">*</span>';
            namaBarang.placeholder = 'Contoh: Kertas A4 70gsm';
            labelTotalPengeluaran.innerHTML = 'Total Pengeluaran <span class="text-danger">*</span>';
            
            // Show fields
            if (colSupplier) colSupplier.style.display = 'block';
            if (colJumlah) colJumlah.style.display = 'block';
            if (colSatuan) colSatuan.style.display = 'block';
            if (colNoTransaksi) colNoTransaksi.style.display = 'block';
            
            if (jumlah) jumlah.required = true;
        }
    }
    
    kategori.addEventListener('change', updateFormLayout);
    
    // Initial call
    updateFormLayout();

    // Auto format angka dengan titik
    const inputNominal = document.getElementById('total_pengeluaran');
    if (inputNominal) {
        inputNominal.addEventListener('keyup', function(e) {
            let val = this.value.replace(/[^0-9]/g, '');
            if (val !== '') {
                this.value = parseInt(val, 10).toLocaleString('id-ID').replace(/,/g, '.');
            } else {
                this.value = '';
            }
        });
    }
});
</script>
@endsection