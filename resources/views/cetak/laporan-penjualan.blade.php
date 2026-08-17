<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Penjualan - CV Boutique Design Indonesia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600;700&family=Inter:wght@400;500;600;700;800&family=Montserrat:ital,wght@0,600;0,700;1,700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #1a1a2e;
            --accent: #d90429;
            --gold: #c8a96e;
            --light-gray: #f8f9fa;
            --border: #dee2e6;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #e8eaf0;
            color: #222;
            font-size: 11px;
            line-height: 1.5;
        }

        /* ---- ACTION BAR (No Print) ---- */
        .action-bar {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            padding: 16px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 20px rgba(0,0,0,0.3);
        }
        .action-bar-left h5 {
            color: #fff;
            font-weight: 700;
            font-size: 15px;
            margin-bottom: 2px;
        }
        .action-bar-left small {
            color: rgba(255,255,255,0.6);
            font-size: 11px;
        }
        .btn-cetak {
            background: linear-gradient(135deg, #d90429, #c81a3a);
            color: white;
            border: none;
            padding: 10px 24px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 13px;
            cursor: pointer;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 15px rgba(217,4,41,0.4);
        }
        .btn-cetak:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(217,4,41,0.5);
        }
        .btn-kembali {
            background: rgba(255,255,255,0.15);
            color: white;
            border: 1px solid rgba(255,255,255,0.3);
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 13px;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
            margin-right: 10px;
        }
        .btn-kembali:hover {
            background: rgba(255,255,255,0.25);
            color: white;
        }

        /* ---- PRINT DOCUMENT ---- */
        .print-wrapper {
            max-width: 1050px;
            margin: 30px auto;
            padding: 0 20px 40px;
        }

        .print-container {
            background: #fff;
            border-radius: 4px;
            box-shadow: 0 8px 40px rgba(0,0,0,0.15);
            overflow: hidden;
        }

        /* Header */
        .doc-header {
            padding: 28px 36px 20px;
            border-bottom: 3px solid #1a1a2e;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }
        .doc-logo img {
            height: 70px;
            width: auto;
        }
        .doc-company {
            margin-top: 8px;
            font-size: 10px;
            color: #555;
            line-height: 1.6;
        }
        .doc-company strong {
            font-size: 11px;
            color: #1a1a2e;
            font-weight: 700;
        }

        .doc-title-area {
            text-align: right;
        }
        .doc-title-badge {
            display: inline-block;
            background: linear-gradient(135deg, #1a1a2e, #0f3460);
            color: white;
            padding: 6px 20px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 800;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 10px;
        }
        .doc-title-badge span.red-line {
            display: inline-block;
            width: 3px;
            height: 16px;
            background: #d90429;
            margin: 0 8px;
            vertical-align: middle;
            border-radius: 2px;
        }
        .doc-meta table td {
            padding: 2px 0;
            font-size: 10.5px;
            color: #444;
        }
        .doc-meta .label {
            font-weight: 600;
            width: 95px;
            color: #222;
        }
        .doc-meta .colon {
            width: 12px;
            text-align: center;
        }
        .doc-meta .val {
            border-bottom: 1px dotted #aaa;
            min-width: 160px;
            padding-bottom: 1px;
        }

        /* Summary Cards */
        .summary-bar {
            display: flex;
            gap: 0;
            border-bottom: 2px solid #eee;
        }
        .summary-card {
            flex: 1;
            padding: 14px 20px;
            text-align: center;
            border-right: 1px solid #eee;
        }
        .summary-card:last-child {
            border-right: none;
        }
        .summary-card .card-label {
            font-size: 9.5px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #888;
            margin-bottom: 4px;
        }
        .summary-card .card-value {
            font-size: 14px;
            font-weight: 800;
            color: #1a1a2e;
        }
        .summary-card.green .card-value { color: #198754; }
        .summary-card.red .card-value { color: #dc3545; }
        .summary-card.blue .card-value { color: #0d6efd; }
        .summary-card .card-icon {
            font-size: 16px;
            margin-bottom: 4px;
            opacity: 0.7;
        }

        /* Table */
        .doc-body {
            padding: 20px 36px 36px;
        }
        .section-title {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #888;
            border-bottom: 1px solid #eee;
            padding-bottom: 6px;
            margin-bottom: 12px;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10.5px;
        }
        .data-table thead tr {
            background: #1a1a2e;
            color: white;
        }
        .data-table thead th {
            padding: 9px 8px;
            text-align: left;
            font-weight: 600;
            font-size: 9.5px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            border: none;
        }
        .data-table thead th:first-child {
            border-radius: 0;
            text-align: center;
            width: 32px;
        }
        .data-table thead th.text-end { text-align: right; }
        .data-table thead th.text-center { text-align: center; }
        .data-table tbody tr {
            border-bottom: 1px solid #f0f0f0;
            transition: background 0.2s;
        }
        .data-table tbody tr:nth-child(even) {
            background: #fafafa;
        }
        .data-table tbody tr:hover {
            background: #f0f4ff;
        }
        .data-table tbody td {
            padding: 8px 8px;
            vertical-align: middle;
            color: #333;
        }
        .data-table tbody td:first-child {
            text-align: center;
            color: #888;
            font-size: 10px;
        }
        .data-table .no-transaksi {
            font-family: monospace;
            font-size: 10px;
            background: #f0f4ff;
            padding: 2px 6px;
            border-radius: 4px;
            color: #1a1a2e;
            font-weight: 600;
        }
        .data-table .nama-barang { font-weight: 600; color: #1a1a2e; }
        .data-table .jumlah-cell { text-align: center; }
        .data-table .total-cell { text-align: right; color: #198754; font-weight: 700; }
        .data-table tfoot tr {
            background: #1a1a2e;
            color: white;
        }
        .data-table tfoot td {
            padding: 10px 8px;
            font-weight: 700;
            font-size: 11px;
            color: white;
        }
        .data-table tfoot td.total-cell {
            color: #7fffb0;
            font-size: 12px;
        }

        /* Empty state */
        .empty-row td {
            text-align: center;
            color: #aaa;
            padding: 30px;
            font-style: italic;
        }

        /* Footer */
        .doc-footer {
            padding: 20px 36px 30px;
            border-top: 2px solid #eee;
        }
        .signature-section {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-top: 10px;
        }
        .signature-block {
            text-align: center;
            min-width: 150px;
        }
        .signature-block .title {
            font-size: 10.5px;
            font-weight: 600;
            color: #555;
            margin-bottom: 60px;
        }
        .signature-block .line {
            border-bottom: 1px solid #333;
            padding-bottom: 2px;
            font-size: 10px;
            color: #333;
        }
        .footer-note {
            font-size: 9px;
            color: #aaa;
            text-align: center;
            margin-top: 16px;
        }

        /* ===== PRINT STYLES ===== */
        @page {
            size: A4 landscape;
            margin: 1cm 1.2cm;
        }

        @media print {
            body {
                background: #fff;
                font-size: 10px;
            }
            .no-print {
                display: none !important;
            }
            .print-wrapper {
                margin: 0;
                padding: 0;
                max-width: 100%;
            }
            .print-container {
                box-shadow: none;
                border-radius: 0;
            }
            .action-bar {
                display: none !important;
            }
            .doc-header {
                padding: 16px 24px 12px;
            }
            .doc-body {
                padding: 12px 24px 20px;
            }
            .doc-footer {
                padding: 12px 24px 16px;
            }
            .data-table tbody tr:hover {
                background: inherit;
            }
        }
    </style>
</head>
<body>

    {{-- ===== ACTION BAR (No Print) ===== --}}
    <div class="action-bar no-print">
        <div class="action-bar-left">
            <h5><i class="fas fa-file-pdf me-2"></i>Preview Laporan Keuangan Penjualan</h5>
            <small>Klik "Cetak / Simpan PDF" untuk mencetak atau mengunduh sebagai PDF</small>
        </div>
        <div>
            <a href="/laporan-penjualan" class="btn-kembali">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
            <button onclick="window.print()" class="btn-cetak">
                <i class="fas fa-print"></i> Cetak / Simpan PDF
            </button>
        </div>
    </div>

    {{-- ===== PRINT DOCUMENT ===== --}}
    <div class="print-wrapper">
        <div class="print-container">

            {{-- Header --}}
            <div class="doc-header">
                {{-- Logo & Company --}}
                <div class="doc-logo">
                    <img src="/logo-boutique-v3.png" alt="Boutique Design Logo">
                    <div class="doc-company">
                        <strong>CV BOUTIQUE DESIGN INDONESIA</strong><br>
                        Jl. Persatuan No. 5C, RT. 002 / RW. 04<br>
                        Sukabumi Selatan - Kel. Kebon Jeruk Jakarta - Barat<br>
                        Hp. 085693174242 &nbsp;|&nbsp; Email: boutique.design@yahoo.co.id<br>
                        NPWP: 70.007.006.3-035.000
                    </div>
                </div>

                {{-- Title & Meta --}}
                <div class="doc-title-area">
                    <div class="doc-title-badge">
                        Laporan <span class="red-line"></span> Penjualan
                    </div>
                    <div class="doc-meta">
                        @php
                            $indonesian_months = [
                                'January' => 'Januari', 'February' => 'Februari', 'March' => 'Maret',
                                'April' => 'April', 'May' => 'Mei', 'June' => 'Juni',
                                'July' => 'Juli', 'August' => 'Agustus', 'September' => 'September',
                                'October' => 'Oktober', 'November' => 'November', 'December' => 'Desember'
                            ];
                            $now = now();
                            $monthNow = $indonesian_months[$now->format('F')] ?? $now->format('F');
                            $printDate = $now->format('j') . ' ' . $monthNow . ' ' . $now->format('Y');
                            $totalOmset = $penjualan->sum('total_harga');
                            $totalHPP = $penjualan->sum('total_hpp');
                            $totalLaba = $penjualan->sum('laba');
                            $totalQty = $penjualan->sum('jumlah');
                        @endphp
                        <table>
                            <tr>
                                <td class="label">Tanggal Cetak</td>
                                <td class="colon">:</td>
                                <td class="val">{{ $printDate }}</td>
                            </tr>
                            <tr>
                                <td class="label">Total Transaksi</td>
                                <td class="colon">:</td>
                                <td class="val">{{ $penjualan->count() }} transaksi</td>
                            </tr>
                            <tr>
                                <td class="label">Dicetak Oleh</td>
                                <td class="colon">:</td>
                                <td class="val">{{ session('user_name', 'Administrator') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Summary Cards --}}
            <div class="summary-bar">
                <div class="summary-card green">
                    <div class="card-label">Total Omset (Pendapatan)</div>
                    <div class="card-value">Rp {{ number_format($totalOmset, 0, ',', '.') }}</div>
                </div>
                <div class="summary-card red">
                    <div class="card-label">Total HPP / Modal (FIFO)</div>
                    <div class="card-value">Rp {{ number_format($totalHPP, 0, ',', '.') }}</div>
                </div>
                <div class="summary-card blue">
                    <div class="card-label">Total Laba Bersih</div>
                    <div class="card-value">Rp {{ number_format($totalLaba, 0, ',', '.') }}</div>
                </div>
                <div class="summary-card">
                    <div class="card-label">Total Barang Terjual</div>
                    <div class="card-value">{{ number_format($totalQty, 0, ',', '.') }} pcs</div>
                </div>
            </div>

            {{-- Body / Table --}}
            <div class="doc-body">
                <div class="section-title">Rincian Transaksi Penjualan</div>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>No. Transaksi</th>
                            <th>Tanggal</th>
                            <th>Pelanggan / Penerima</th>
                            <th>Barang</th>
                            <th class="text-center">Jumlah</th>
                            <th class="text-end">Harga Jual/Unit</th>
                            <th class="text-end">Total Pendapatan</th>
                            <th class="text-end">HPP FIFO (Modal)</th>
                            <th class="text-end">Laba Kotor</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($penjualan as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td><span class="no-transaksi">{{ $item->no_transaksi }}</span></td>
                            <td>
                                @php
                                    $tgl = strtotime($item->tanggal_keluar);
                                    $mn = $indonesian_months[date('F', $tgl)] ?? date('F', $tgl);
                                @endphp
                                {{ date('j', $tgl) . ' ' . $mn . ' ' . date('Y', $tgl) }}
                            </td>
                            <td>{{ $item->pelanggan ?? '-' }}</td>
                            <td><span class="nama-barang">{{ $item->nama_barang }}</span></td>
                            <td class="jumlah-cell">{{ number_format($item->jumlah, 0, ',', '.') }} {{ $item->satuan }}</td>
                            <td style="text-align:right;">Rp {{ number_format($item->harga_jual, 0, ',', '.') }}</td>
                            <td class="total-cell">Rp {{ number_format($item->total_harga, 0, ',', '.') }}</td>
                            <td style="text-align:right; color:#dc3545;">Rp {{ number_format($item->total_hpp, 0, ',', '.') }}</td>
                            <td style="text-align:right; color:#0d6efd; font-weight:700;">Rp {{ number_format($item->laba, 0, ',', '.') }}</td>
                            <td style="font-size:9.5px; color:#666;">{{ $item->keterangan ?? '-' }}</td>
                        </tr>
                        @empty
                        <tr class="empty-row">
                            <td colspan="11">Belum ada data penjualan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                    @if($penjualan->count() > 0)
                    <tfoot>
                        <tr>
                            <td colspan="5" style="font-weight:700; font-size:11px;">
                                TOTAL KESELURUHAN &nbsp;({{ $penjualan->count() }} Transaksi)
                            </td>
                            <td style="text-align:center; font-weight:700;">{{ number_format($totalQty, 0, ',', '.') }} pcs</td>
                            <td></td>
                            <td class="total-cell">Rp {{ number_format($totalOmset, 0, ',', '.') }}</td>
                            <td style="text-align:right; color:#ffb3b3; font-weight:700;">Rp {{ number_format($totalHPP, 0, ',', '.') }}</td>
                            <td style="text-align:right; color:#a8d8ff; font-weight:700;">Rp {{ number_format($totalLaba, 0, ',', '.') }}</td>
                            <td></td>
                        </tr>
                    </tfoot>
                    @endif
                </table>
            </div>

            {{-- Footer --}}
            <div class="doc-footer">
                <div class="signature-section">
                    <div>
                        <div style="font-size:10px; color:#888; margin-bottom:4px;">
                            <i>Dokumen ini dicetak secara otomatis dari sistem Inventory Boutique</i>
                        </div>
                        <div style="font-size:9.5px; color:#aaa;">
                            Dicetak pada: {{ $printDate }} &nbsp;|&nbsp; Metode Penilaian Stok: <strong>FIFO</strong>
                        </div>
                    </div>
                    <div class="signature-block">
                        <div class="title">Mengetahui,<br>Pimpinan</div>
                        <div class="line">( ..................................... )</div>
                    </div>
                    <div class="signature-block">
                        <div class="title">Dibuat Oleh,<br>{{ session('user_name', 'Administrator') }}</div>
                        <div class="line">( ..................................... )</div>
                    </div>
                </div>
                <div class="footer-note">
                    CV BOUTIQUE DESIGN INDONESIA &bull; Jl. Persatuan No. 5C, RT. 002 / RW. 04, Sukabumi Selatan, Kebon Jeruk, Jakarta Barat &bull; NPWP: 70.007.006.3-035.000
                </div>
            </div>

        </div>{{-- end print-container --}}
    </div>{{-- end print-wrapper --}}

</body>
</html>
