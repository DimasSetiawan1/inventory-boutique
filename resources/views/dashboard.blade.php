<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Inventory Boutique</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-gradient" style="background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);">
        <div class="container">
            <a class="navbar-brand fw-bold fs-4" href="/dashboard">
                <img src="/logo-boutique-v3.png" alt="Logo" style="height: 40px; width: auto; object-fit: contain; filter: brightness(0) invert(1);" class="me-2">Inventory Boutique
            </a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="/logout">
                    <i class="fas fa-sign-out-alt me-2"></i>Logout ({{ session('username') }})
                </a>
            </div>
        </div>
    </nav>

    <div class="container-fluid mt-4 pt-3">
        <!-- Header -->
        <div class="row mb-4">
            <div class="col">
                <div class="alert alert-success">
                    <i class="fas fa-check-circle me-2"></i>
                    <h4>✅ SELAMAT DATANG {{ strtoupper(session('name')) }}!</h4>
                    <small>Sistem Inventory Percetakan Siap Digunakan</small>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="row g-4 mb-5">
            <div class="col-xl-3 col-md-6">
                <div class="card bg-gradient text-white shadow h-100">
                    <div class="card-body">
                        <div class="row">
                            <div class="col">
                                <h6 class="mb-2">Total Barang Masuk</h6>
                                <h3 class="mb-0">Rp {{ number_format($total_masuk ?? 0, 0, ',', '.') }}</h3>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-arrow-down fa-2x opacity-75"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-xl-3 col-md-6">
                <div class="card bg-gradient text-white shadow h-100" style="background: linear-gradient(45deg, #00c6ff, #0072ff);">
                    <div class="card-body">
                        <div class="row">
                            <div class="col">
                                <h6 class="mb-2">Transaksi Keluar</h6>
                                <h3 class="mb-0">{{ $total_keluar ?? 0 }}</h3>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-arrow-up fa-2x opacity-75"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-xl-3 col-md-6">
                <div class