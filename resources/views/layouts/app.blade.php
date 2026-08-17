<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Boutique - @yield('title', 'Dashboard')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- SweetAlert2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.3/dist/sweetalert2.min.css" rel="stylesheet">
    <style>
        .sidebar { min-height: 100vh; }
        .nav-link { 
            border-radius: 10px; 
            margin-bottom: 8px; 
            transition: all 0.3s;
        }
        .nav-link:hover { 
            background: rgba(255,255,255,0.1) !important; 
            transform: translateX(5px);
        }
        .nav-link.active { 
            background: linear-gradient(45deg, #007bff, #0056b3) !important; 
            box-shadow: 0 4px 15px rgba(0,123,255,0.3);
        }
        .logo { 
            /* background: linear-gradient(45deg, #007bff, #6610f2); */
            /* border-radius: 15px; */
        }
    </style>
</head>
<body class="bg-light">
    <div class="d-flex">
        <!-- SIDEBAR -->
        <div class="bg-dark sidebar shadow-lg">
            <div class="logo p-4 text-white text-center">
                <img src="/logo-boutique-v3.png" alt="Logo Boutique" style="height: 60px; width: auto; object-fit: contain; filter: brightness(0) invert(1);" class="mb-2">
                <h4 class="mb-0 fw-bold">Inventory</h4>
            </div>
            
            <nav class="p-3">
                <!-- Dashboard -->
                <a class="nav-link {{ request()->is('dashboard') ? 'active' : '' }} text-white" href="/dashboard">
                    <i class="fas fa-tachometer-alt me-3"></i>
                    <span>Dashboard</span>
                </a>
                
                <!-- Pengeluaran & Pembelanjaan -->
                <a class="nav-link {{ request()->is('barang-masuk*') ? 'active' : '' }} text-white" href="/barang-masuk">
                    <i class="fas fa-wallet me-3 text-success"></i>
                    <span>Pengeluaran & Pembelanjaan</span>
                </a>
                
                <!-- Barang Keluar -->
                <a class="nav-link {{ request()->is('barang-keluar*') ? 'active' : '' }} text-white" href="/barang-keluar">
                    <i class="fas fa-arrow-up me-3 text-danger"></i>
                    <span>Barang Keluar</span>
                </a>
                
                <!-- Omset -->
                <a class="nav-link {{ request()->is('omset') ? 'active' : '' }} text-white" href="/omset">
                    <i class="fas fa-chart-line me-3 text-info"></i>
                    <span>Hasil Omset</span>
                </a>
                

                
                <!-- Laporan Penjualan -->
                <a class="nav-link {{ request()->is('laporan-penjualan') ? 'active' : '' }} text-white" href="/laporan-penjualan">
                    <i class="fas fa-chart-pie me-3 text-primary"></i>
                    <span>Laporan Penjualan</span>
                </a>
                
                <!-- Cetak Surat Jalan -->
                <a class="nav-link {{ request()->is('cetak-surat-jalan*') || request()->is('surat-jalan*') ? 'active' : '' }} text-white" href="/cetak-surat-jalan">
                    <i class="fas fa-print me-3 text-secondary"></i>
                    <span>Cetak Surat Jalan</span>
                </a>
                
                <!-- Manajemen Admin -->
                <a class="nav-link {{ request()->is('admin*') ? 'active' : '' }} text-white" href="/admin">
                    <i class="fas fa-users-cog me-3 text-warning"></i>
                    <span>Manajemen Admin</span>
                </a>
                
                <hr class="text-white my-4">
                
                <!-- User Info -->
                <div class="text-center text-white-50 mb-3">
                    @if(session('user_photo'))
                        <img src="{{ asset('uploads/profiles/' . session('user_photo')) }}" alt="Profile" class="rounded-circle mb-2" style="width: 60px; height: 60px; object-fit: cover; border: 2px solid white;">
                    @else
                        <i class="fas fa-user-circle fa-3x mb-2"></i>
                    @endif
                    <div>
                        <strong>{{ session('user_name', 'Admin') }}</strong><br>
                        <small>Administrator</small>
                    </div>
                </div>
                
                <!-- Logout -->
                <a class="nav-link text-danger fw-bold border-start border-danger border-3 ps-4" href="/logout">
                    <i class="fas fa-sign-out-alt me-3"></i>
                    <span>Keluar</span>
                </a>
            </nav>
        </div>

        <!-- MAIN CONTENT -->
        <div class="flex-grow-1 p-4">
            <div class="container-fluid">
                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif
                
                @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Active menu highlight
        document.querySelectorAll('.nav-link').forEach(link => {
            if (link.href === window.location.href) {
                link.classList.add('active');
            }
        });

        function printSuratJalan() {
            alert('Fitur cetak surat jalan - Pilih transaksi terlebih dahulu!');
        }

        // Global Confirmation Form Handler
        document.addEventListener('submit', function(e) {
            if (e.target.classList.contains('confirm-form')) {
                e.preventDefault();
                const form = e.target;
                const message = form.getAttribute('data-confirm-message') || 'Apakah Anda yakin ingin melanjutkan tindakan ini?';
                
                Swal.fire({
                    title: 'Konfirmasi',
                    text: message,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Ya, Lanjutkan!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.classList.remove('confirm-form'); // Prevent infinite loop
                        form.submit();
                    }
                });
            }
        });

        // Global AJAX Form Handler
        document.addEventListener('submit', function(e) {
            if (e.target.classList.contains('ajax-form')) {
                e.preventDefault();
                const form = e.target;
                const submitBtn = form.querySelector('button[type="submit"]');
                const originalBtnText = submitBtn.innerHTML;
                
                // Show loading state
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Loading...';
                submitBtn.disabled = true;

                const formData = new FormData(form);
                
                fetch(form.action, {
                    method: form.method || 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                })
                .then(async response => {
                    const data = await response.json();
                    if (!response.ok) {
                        if (response.status === 422) {
                            let errors = Object.values(data.errors).flat().join('<br>');
                            throw new Error(errors);
                        }
                        throw new Error(data.message || 'Terjadi kesalahan server.');
                    }
                    return data;
                })
                .then(data => {
                    if (data.success) {
                        const modals = document.querySelectorAll('.modal.show');
                        modals.forEach(modal => {
                            const modalInstance = bootstrap.Modal.getInstance(modal);
                            if (modalInstance) modalInstance.hide();
                        });

                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: data.message,
                            timer: 2000,
                            showConfirmButton: false
                        }).then(() => {
                            window.location.reload();
                        });
                    } else {
                        Swal.fire('Gagal!', data.message || 'Terjadi kesalahan.', 'error');
                        submitBtn.innerHTML = originalBtnText;
                        submitBtn.disabled = false;
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops!',
                        html: error.message || 'Terjadi kesalahan server.'
                    });
                    submitBtn.innerHTML = originalBtnText;
                    submitBtn.disabled = false;
                });
            }
        });
    </script>
    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.3/dist/sweetalert2.all.min.js"></script>
</body>
</html>