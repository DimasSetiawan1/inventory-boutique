@extends('layouts.app')

@section('content')

<div class="row justify-content-center">

    <div class="col-lg-12">

        <div class="card shadow">

            <div class="card-header bg-primary text-white">

                <h5 class="mb-0">

                    <i class="fas fa-truck me-2"></i>
                    Barang Keluar

                </h5>

            </div>

            <div class="card-body">

                <form method="POST" action="/barang-keluar" class="ajax-form">

                    @csrf

                    {{-- Baris 1: No Transaksi | Pilih Barang --}}
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">
                                Nomor Transaksi <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   name="no_transaksi"
                                   class="form-control"
                                   placeholder="Contoh: 5/VII/26/BDI"
                                   required>
                        </div>
                        <div class="col-md-8 mb-3">
                            <label class="form-label fw-bold">
                                Pilih Barang Stok <span class="text-danger">*</span>
                            </label>
                            <select name="nama_barang"
                                    id="produk"
                                    class="form-select"
                                    required>
                                <option value="">-- Pilih Barang --</option>
                                @foreach($stok as $item)
                                <option
                                    value="{{ $item->nama_barang }}"
                                    data-jumlah="{{ $item->total_stok }}"
                                    data-satuan="{{ $item->satuan }}"
                                    data-harga="{{ $item->harga_beli }}">
                                    {{ $item->nama_barang }} | Stok: {{ $item->total_stok }} {{ $item->satuan }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- Baris 2: SKU | Label Code | Jumlah | Satuan | Total --}}
                    <div class="row">
                        <div class="col-md-2 mb-3">
                            <label class="form-label fw-bold">SKU</label>
                            <input type="text" name="sku" class="form-control" placeholder="Contoh: 053160">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label fw-bold">Label Code</label>
                            <input type="text" name="label_code" class="form-control" placeholder="Contoh: 514LAB000125ID">
                        </div>
                        <div class="col-md-2 mb-3">
                            <label class="form-label fw-bold">Jumlah <span class="text-danger">*</span></label>
                            <input type="number" name="jumlah" id="jumlah" class="form-control" required>
                        </div>
                        <div class="col-md-2 mb-3">
                            <label class="form-label fw-bold">Satuan</label>
                            <input type="text" name="satuan" id="satuan" class="form-control" readonly>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label fw-bold">Total <span class="text-danger">*</span></label>
                            <input type="text" name="total_harga" id="total_harga" class="form-control" required>
                        </div>
                    </div>

                    {{-- Baris 3: Nama Penerima | Alamat Pengiriman | Keterangan --}}
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label class="form-label fw-bold">Nama Penerima <span class="text-danger">*</span></label>
                            <input type="text" name="pelanggan" class="form-control" required>
                        </div>
                        <div class="col-md-5 mb-3">
                            <label class="form-label fw-bold">Alamat Pengiriman <span class="text-danger">*</span></label>
                            <textarea name="alamat_pengiriman" class="form-control" rows="1" required></textarea>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">Keterangan</label>
                            <textarea name="keterangan" class="form-control" rows="1"></textarea>
                        </div>
                    </div>

                    {{-- Toggle Produksi --}}
                    <div class="mb-3 form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="is_produksi" name="is_produksi" value="1">
                        <label class="form-check-label fw-bold" for="is_produksi">Gunakan untuk Produksi (Jadikan Produk Baru)</label>
                    </div>

                    <div id="produksi_fields" style="display: none; background-color: #f8f9fa; padding: 15px; border-radius: 5px; margin-bottom: 15px; border: 1px solid #dee2e6;">
                        <h6 class="fw-bold text-primary mb-3">Detail Produk Hasil Produksi</h6>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold">Nama Produk Baru <span class="text-danger">*</span></label>
                                <input type="text" name="nama_produk_baru" id="nama_produk_baru" class="form-control" placeholder="Contoh: Stiker Custom Klien A">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold">Jumlah Produk Jadi <span class="text-danger">*</span></label>
                                <input type="number" name="jumlah_produk_baru" id="jumlah_produk_baru" class="form-control">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold">Satuan Produk Jadi <span class="text-danger">*</span></label>
                                <input type="text" name="satuan_produk_baru" id="satuan_produk_baru" class="form-control" placeholder="Contoh: pcs, pack">
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-success px-5">
                        <i class="fas fa-paper-plane me-2"></i>
                        Simpan & Cetak Surat Jalan
                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

<script>

    const produk = document.getElementById('produk');
    const jumlah = document.getElementById('jumlah');
    const satuan = document.getElementById('satuan');

    produk.addEventListener('change', function () {
        let selected = produk.options[produk.selectedIndex];
        if (selected.value === "") {
            jumlah.value = "";
            jumlah.max = "";
            satuan.value = "";
            return;
        }

        let maxStok = selected.getAttribute('data-jumlah');
        jumlah.max = maxStok;
        jumlah.value = "1";
        jumlah.placeholder = "Max: " + maxStok;
        satuan.value = selected.getAttribute('data-satuan');
    });

    jumlah.addEventListener('input', function() {
        let maxStok = parseInt(jumlah.max) || 0;
        let val = parseInt(jumlah.value) || 0;
        if (val > maxStok) {
            alert('Jumlah melebihi stok yang tersedia (' + maxStok + ')!');
            jumlah.value = maxStok;
        }
    });

    const totalHargaInput = document.getElementById('total_harga');
    totalHargaInput.addEventListener('keyup', function(e) {
        let val = this.value.replace(/[^0-9]/g, '');
        if (val !== '') {
            this.value = parseInt(val, 10).toLocaleString('id-ID').replace(/,/g, '.');
        } else {
            this.value = '';
        }
    });

    const isProduksi = document.getElementById('is_produksi');
    const produksiFields = document.getElementById('produksi_fields');
    const btnSubmit = document.querySelector('button[type="submit"]');
    const formInputs = [document.getElementById('nama_produk_baru'), document.getElementById('jumlah_produk_baru'), document.getElementById('satisan_produk_baru')];

    isProduksi.addEventListener('change', function() {
        if(this.checked) {
            produksiFields.style.display = 'block';
            formInputs.forEach(input => { if(input) input.required = true; });
            btnSubmit.innerHTML = '<i class="fas fa-industry me-2"></i> Proses Produksi';
        } else {
            produksiFields.style.display = 'none';
            formInputs.forEach(input => { if(input) input.required = false; });
            btnSubmit.innerHTML = '<i class="fas fa-paper-plane me-2"></i> Simpan & Cetak Surat Jalan';
        }
    });

</script>

@endsection