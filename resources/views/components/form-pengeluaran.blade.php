<form method="POST" action="/barang-masuk" class="ajax-form">
    @csrf
    <div class="row g-4">
        <div class="col-12">
            <label class="form-label fw-bold">Kategori Pengeluaran <span class="text-danger">*</span></label>
            <select name="kategori" id="kategori_modal" class="form-select fw-bold text-primary" required>
                <option value="Pembelian Stok" selected>Pembelian Stok (Mempengaruhi Inventaris/FIFO)</option>
                <option value="Operasional / Lain-lain">Operasional / Pengeluaran Lain-lain</option>
            </select>
        </div>

        <div class="col-md-6" id="col-no-transaksi_modal">
            <label class="form-label fw-bold">No Transaksi</label>
            <input type="text" name="no_transaksi" id="no_transaksi_modal" class="form-control" placeholder="Contoh: BM-001 / No. Nota">
        </div>
        <div class="col-md-6">
            <label class="form-label fw-bold">Tanggal <span class="text-danger">*</span></label>
            <input type="date" name="tanggal_masuk" class="form-control" 
                   value="{{ date('Y-m-d') }}" required>
        </div>
        
        <div class="col-md-8" id="col-nama-barang_modal">
            <label class="form-label fw-bold" id="label-nama-barang_modal">Nama Barang <span class="text-danger">*</span></label>
            <input type="text" name="nama_barang" id="nama_barang_modal" class="form-control" required 
                   placeholder="Contoh: Kertas A4 70gsm">
        </div>
        <div class="col-md-4" id="col-supplier_modal">
            <label class="form-label fw-bold">Supplier</label>
            <input type="text" name="supplier" class="form-control" 
                   placeholder="Nama supplier">
        </div>
        
        <div class="col-md-6" id="col-jumlah_modal">
            <label class="form-label fw-bold">Jumlah <span class="text-danger">*</span></label>
            <input type="number" name="jumlah" id="jumlah_modal" class="form-control" min="1" required value="1">
        </div>
        <div class="col-md-6" id="col-satuan_modal">
            <label class="form-label fw-bold">Satuan</label>
            <input type="text" name="satuan" class="form-control" value="pcs">
        </div>
        
        <div class="col-12" id="col-total-pengeluaran_modal">
            <label class="form-label fw-bold" id="label-total-pengeluaran_modal">Total Pengeluaran <span class="text-danger">*</span></label>
            <input type="text" name="total_pengeluaran" id="total_pengeluaran_modal" class="form-control fw-bold" 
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
    </div>
</form>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const kategori = document.getElementById('kategori_modal');
    if (!kategori) return;
    
    const labelNamaBarang = document.getElementById('label-nama-barang_modal');
    const namaBarang = document.getElementById('nama_barang_modal');
    const labelTotalPengeluaran = document.getElementById('label-total-pengeluaran_modal');
    const jumlah = document.getElementById('jumlah_modal');

    const colSupplier = document.getElementById('col-supplier_modal');
    const colJumlah = document.getElementById('col-jumlah_modal');
    const colSatuan = document.getElementById('col-satuan_modal');
    const colNoTransaksi = document.getElementById('col-no-transaksi_modal');
    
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
    const inputNominal = document.getElementById('total_pengeluaran_modal');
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
