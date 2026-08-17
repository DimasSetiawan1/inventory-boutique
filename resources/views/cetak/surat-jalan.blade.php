<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tanda Terima - {{ $data->no_transaksi }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600;700&family=Playball&family=Inter:wght@400;500;600;700&family=Montserrat:ital,wght@1,700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            color: #333;
            background-color: #fff;
            font-size: 11px;
            line-height: 1.4;
        }
        
        .print-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            background: #fff;
        }

        /* Logo Styling */
        .logo-box {
            position: relative;
            display: inline-block;
            margin-bottom: 5px;
        }
        .logo-text {
            font-family: 'Dancing Script', cursive;
            font-size: 52px;
            font-weight: 700;
            color: #616668;
            letter-spacing: -1px;
            line-height: 0.9;
        }
        .logo-design {
            font-family: 'Montserrat', sans-serif;
            font-weight: 700;
            font-style: italic;
            font-size: 16px;
            color: #d90429;
            position: absolute;
            bottom: -5px;
            right: 15px;
        }
        
        .company-details {
            font-size: 10.5px;
            color: #444;
            line-height: 1.35;
        }
        
        /* Tanda Terima Capsule */
        .capsule-container {
            display: inline-flex;
            align-items: center;
            border-radius: 20px;
            overflow: hidden;
            font-size: 18px;
            font-weight: 700;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .capsule-tanda {
            background-color: #cbd2d6 !important;
            color: #fff !important;
            padding: 6px 20px;
            border-top-left-radius: 20px;
            border-bottom-left-radius: 20px;
        }
        .capsule-divider {
            width: 3px;
            height: 38px;
            background-color: #d90429;
        }
        .capsule-terima {
            background-color: #5d666d !important;
            color: #fff !important;
            padding: 6px 20px;
            border-top-right-radius: 20px;
            border-bottom-right-radius: 20px;
        }
        
        /* Dotted Table Details */
        .details-table {
            width: 100%;
            margin-top: 15px;
        }
        .details-table td {
            vertical-align: top;
            padding: 2px 0;
            font-size: 11px;
        }
        .details-label {
            width: 90px;
            font-weight: 600;
            color: #444;
        }
        .details-colon {
            width: 15px;
            text-align: center;
        }
        .details-value {
            border-bottom: 1px dotted #888;
            padding-bottom: 2px;
            min-height: 18px;
        }
        .details-value-container {
            display: flex;
            flex-direction: column;
        }
        .details-value-line {
            border-bottom: 1px dotted #888;
            padding-bottom: 2px;
            min-height: 18px;
            width: 100%;
        }
        
        /* Content intro text */
        .intro-text {
            font-weight: 600;
            font-size: 11px;
            margin: 30px 0 10px 0;
        }

        /* Items Table */
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 40px;
        }
        .items-table th {
            border: 1px solid #000;
            padding: 6px;
            text-align: center;
            font-weight: 700;
            font-size: 10.5px;
            background-color: #fff;
        }
        .items-table td {
            border: 1px solid #000;
            padding: 6px;
            font-size: 10.5px;
            vertical-align: top;
        }
        .text-center {
            text-align: center;
        }
        .text-end {
            text-align: right;
        }
        
        /* Footer signatures */
        .footer-section {
            margin-top: 60px;
            font-size: 11px;
        }
        .signature-title {
            margin-bottom: 80px;
        }
        .signature-line {
            border-bottom: none;
        }
        
        @media print {
            body {
                background-color: #fff;
                color: #000;
                margin: 0;
                padding: 0;
            }
            .no-print {
                display: none !important;
            }
            .print-container {
                padding: 10px;
                max-width: 100%;
                border: none !important;
                box-shadow: none !important;
            }
        }
    </style>
</head>
<body class="bg-light py-4">

    <!-- Action Bar (No Print) -->
    <div class="container no-print mb-4" style="max-width: 800px;">
        <div class="card bg-white p-3 rounded shadow-sm d-flex flex-row justify-content-between align-items-center">
            <div>
                <h5 class="mb-1 text-success fw-bold"><i class="fas fa-check-circle me-2"></i>Tanda Terima Siap Dicetak</h5>
                <small class="text-muted">Desain telah disesuaikan dengan template asli</small>
            </div>
            <div class="btn-group">
                <button onclick="window.print()" class="btn btn-success"><i class="fas fa-print me-2"></i>CETAK SEKARANG</button>
                <a href="/barang-keluar" class="btn btn-secondary"><i class="fas fa-arrow-left me-2"></i>Kembali</a>
            </div>
        </div>
    </div>

    <!-- Main Print Container -->
    <div class="print-container shadow-sm border rounded bg-white">
        <div class="row">
            <!-- Left Side: Logo & Company Address -->
            <div class="col-6">
                <div class="logo-box">
                    <img src="/logo-boutique-v3.png" alt="Boutique Design Logo" style="height: 100px; width: auto; display: block; margin-left: -10px;">
                </div>
                <div class="company-details mt-2">
                    <strong style="font-size: 11.5px; color: #111;">CV BOUTIQUE DESIGN INDONESIA</strong><br>
                    Jl. Persatuan No. 5C, RT. 002 / RW. 04<br>
                    Sukabumi Selatan - Kel. Kebon Jeruk Jakarta - Barat<br>
                    Hp. 085693174242<br>
                    Email : boutique.design@yahoo.co.id<br>
                    NPWP : 70.007.006.3-035.000
                </div>
            </div>
            
            <!-- Right Side: Tanda Terima Pill & Info Details -->
            <div class="col-6 text-end">
                <div class="capsule-container mb-3">
                    <span class="capsule-tanda">Tanda</span>
                    <span class="capsule-divider"></span>
                    <span class="capsule-terima">Terima</span>
                </div>
                
                @php
                    $indonesian_months = [
                        'January' => 'Januari', 'February' => 'Februari', 'March' => 'Maret',
                        'April' => 'April', 'May' => 'Mei', 'June' => 'Juni',
                        'July' => 'Juli', 'August' => 'Agustus', 'September' => 'September',
                        'October' => 'Oktober', 'November' => 'November', 'December' => 'Desember'
                    ];
                    $indonesian_days = [
                        'Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa',
                        'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat',
                        'Saturday' => 'Sabtu'
                    ];
                    
                    $timestamp = strtotime($data->tanggal_keluar);
                    $dayName = date('l', $timestamp);
                    $monthName = date('F', $timestamp);
                    
                    $dayIndo = $indonesian_days[$dayName] ?? $dayName;
                    $monthIndo = $indonesian_months[$monthName] ?? $monthName;
                    
                    $formattedDate = date('j', $timestamp) . ' ' . $monthIndo . ' ' . date('Y', $timestamp);
                    
                    // Split address by commas or newlines to display as multiple dotted lines
                    $addressLines = preg_split('/[,\n\r]+/', $data->alamat_pengiriman);
                    $addressLines = array_map('trim', $addressLines);
                    $addressLines = array_filter($addressLines);
                @endphp
                
                <table class="details-table text-start ms-auto">
                    <tr>
                        <td class="details-label">Hari / Tanggal</td>
                        <td class="details-colon">:</td>
                        <td class="details-value">{{ $formattedDate }}</td>
                    </tr>
                    <tr>
                        <td class="details-label">Kepada</td>
                        <td class="details-colon">:</td>
                        <td>
                            <div class="details-value-container">
                                <div class="details-value-line" style="font-weight: 700;">{{ $data->pelanggan }}</div>
                                @foreach($addressLines as $line)
                                    <div class="details-value-line">{{ $line }}</div>
                                @endforeach
                                <!-- Fallback if address is short, to keep alignment clean -->
                                @if(count($addressLines) < 2)
                                    <div class="details-value-line" style="height: 18px;">&nbsp;</div>
                                @endif
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td class="details-label">Nomor</td>
                        <td class="details-colon">:</td>
                        <td class="details-value" style="font-weight: 600;">{{ $data->no_transaksi }}</td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- Description Paragraph -->
        <div class="intro-text">
            Berikut ini kami lampirkan pengiriman barang sebagai berikut :
        </div>

        <!-- Items Table -->
        <table class="items-table">
            <thead>
                <tr>
                    <th style="width: 5%;">NO</th>
                    <th style="width: 15%;">SKU</th>
                    <th style="width: 18%;">Label Code</th>
                    <th style="width: 42%; text-align: left;">PRODUCT</th>
                    <th style="width: 10%;">QTY/PCS</th>
                    <th style="width: 10%;">KETERANGAN</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="text-center">1</td>
                    <td class="text-center">{{ $data->sku ?? '-' }}</td>
                    <td class="text-center">{{ $data->label_code ?? '-' }}</td>
                    <td>
                        <strong>{{ $data->nama_barang }}</strong>
                    </td>
                    <td class="text-center" style="font-weight: 600;">
                        {{ number_format($data->jumlah, 0, ',', '.') }}
                    </td>
                    <td>
                        {{ $data->keterangan ?? '-' }}
                    </td>
                </tr>
                <!-- Dummy empty rows for visual appeal if needed, similar to the invoice format -->
                @for ($i = 0; $i < 3; $i++)
                <tr>
                    <td class="text-center" style="color: transparent;">{{ $i + 2 }}</td>
                    <td class="text-center"></td>
                    <td class="text-center"></td>
                    <td></td>
                    <td class="text-center"></td>
                    <td></td>
                </tr>
                @endfor
            </tbody>
        </table>

        <!-- Signatures and footer -->
        <div class="row footer-section text-center">
            <div class="col-4">
                <div class="signature-title">Diterima oleh</div>
                <div class="signature-line">( ........................................ )</div>
            </div>
            
            <div class="col-4 d-flex align-items-end justify-content-center">
                <div style="font-weight: 500; font-size: 11px; margin-bottom: 2px;">
                    1 &gt; Lampiran Asli
                </div>
            </div>
            
            <div class="col-4">
                <div class="signature-title">Hormat kami</div>
                <div class="signature-line"><strong>( {{ session('user_name') ?? 'Iwan Stiawan' }} )</strong></div>
            </div>
        </div>
    </div>

    <!-- Include FontAwesome (for icons) -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</body>
</html>