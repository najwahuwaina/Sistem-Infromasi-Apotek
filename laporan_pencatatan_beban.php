<?php
//koneksi database
include "koneksi_asif.php";

// Filter berdasarkan periode
$filter_bulan = isset($_GET['bulan']) && $_GET['bulan'] !== '' ? mysqli_real_escape_string($koneksi, $_GET['bulan']) : '';
$filter_tahun = isset($_GET['tahun']) && $_GET['tahun'] !== '' ? mysqli_real_escape_string($koneksi, $_GET['tahun']) : date('Y');
$filter_jenis = isset($_GET['jenis']) && $_GET['jenis'] !== '' ? mysqli_real_escape_string($koneksi, $_GET['jenis']) : '';

//filter
$where = [];
if ($filter_bulan && $filter_tahun) {
    $where[] = "MONTH(pb.tgl) = '$filter_bulan' AND YEAR(pb.tgl) = '$filter_tahun'";
} elseif ($filter_tahun) {
    $where[] = "YEAR(pb.tgl) = '$filter_tahun'";
}
if ($filter_jenis) {
    $where[] = "pb.nama_beban = '$filter_jenis'";
}
$where_clause = count($where) > 0 ? "WHERE " . implode(" AND ", $where) : "";

// Query utama dengan JOIN ke tabel pegawai dan akun
$query = "SELECT pb.*, p.nama_pegawai, a.nama_akun 
          FROM pencatatan_beban pb 
          LEFT JOIN pegawai p ON pb.id_pegawai = p.id_pegawai 
          LEFT JOIN akun a ON pb.kode_akun = a.kode_akun 
          $where_clause 
          ORDER BY pb.tgl DESC, pb.id_beban DESC";
$data = mysqli_query($koneksi, $query);

if (!$data) {
    die("Error Query Data: " . mysqli_error($koneksi));
}

// Hitung total beban dengan filter yang sama
$total_query = "SELECT SUM(pb.nominal) as total FROM pencatatan_beban pb $where_clause";
$result_total = mysqli_query($koneksi, $total_query);
if (!$result_total) {
    die("Error Query Total: " . mysqli_error($koneksi));
}
$total_data = mysqli_fetch_assoc($result_total);
$total_beban = $total_data['total'] ?? 0;

// Statistik per jenis beban dengan filter yang sama
$stats_query = "SELECT pb.nama_beban, SUM(pb.nominal) as total, COUNT(*) as jumlah 
                FROM pencatatan_beban pb 
                $where_clause 
                GROUP BY pb.nama_beban 
                ORDER BY total DESC";
$stats_result = mysqli_query($koneksi, $stats_query);
if (!$stats_result) {
    die("Error Query Stats: " . mysqli_error($koneksi));
}

$jumlah_data = mysqli_num_rows($data);

// Daftar bulan
$bulan_list = [
    '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
    '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
    '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
];

// Daftar jenis beban
$jenis_beban = ['Listrik', 'Air', 'Internet', 'Konsumsi', 'Sewa Gedung', 
                'Alat Tulis', 'Pemeliharaan', 'Transportasi',];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Pencatatan Beban - Apotek</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
    :root {
        --primary-color: #1e88e5;
        --primary-dark: #1565c0;
        --accent-color: #00acc1;
        --accent-dark: #00838f;
        --card-bg: white;
    }
    
    /* Styling untuk tampilan layar */
    @media screen {
        body {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            min-height: 100vh;
            padding: 20px 0;
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
        }
        .report-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            padding: 40px;
            animation: slideUp 0.5s ease-out;
        }
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
    }

    /* ==================== STYLING UNTUK CETAK ==================== */
    @media print {
        @page {
            size: A4 landscape;
            margin: 0.8cm;
        }
        
        /* Reset untuk cetak */
        body { 
            background: white !important;
            padding: 0 !important;
            margin: 0 !important;
            font-family: 'Calibri', 'Arial', sans-serif !important;
            font-size: 10pt !important;
            color: #000 !important;
            line-height: 1.3 !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        
        /* Container utama */
        .report-container { 
            box-shadow: none !important;
            padding: 0 !important;
            margin: 0 !important;
            border-radius: 0 !important;
            max-width: 100% !important;
            width: 100% !important;
        }
        .container {
            max-width: 100% !important;
            padding: 0 !important;
            margin: 0 !important;
        }
        
        /* Sembunyikan elemen yang tidak perlu dicetak */
        .filter-section, 
        .btn-print, 
        .btn-back, 
        .no-print, 
        .summary-cards,
        .btn,
        .bi::before,
        .empty-state {
            display: none !important;
        }
        
        /* ========= HEADER LAPORAN CETAK ========= */
        .report-header {
            border-bottom: 3px double #000 !important;
            padding-bottom: 10px !important;
            margin-bottom: 15px !important;
            text-align: center !important;
            page-break-after: avoid !important;
        }
        
        .report-header .company-name {
            font-size: 14pt !important;
            font-weight: bold !important;
            margin-bottom: 3px !important;
            color: #000 !important;
            text-transform: uppercase !important;
            letter-spacing: 1px !important;
        }
        
        .report-header .company-info {
            font-size: 9pt !important;
            color: #000 !important;
            line-height: 1.3 !important;
            margin-bottom: 8px !important;
        }
        
        .report-header h2 {
            font-size: 13pt !important;
            font-weight: bold !important;
            margin: 5px 0 !important;
            color: #000 !important;
            text-transform: uppercase !important;
            letter-spacing: 1px !important;
            border: none !important;
        }
        
        /* ========= INFO PERIODE CETAK ========= */
        .print-period-info {
            display: block !important;
            margin-bottom: 12px !important;
            padding: 8px 10px !important;
            border: 1px solid #000 !important;
            background: #f8f8f8 !important;
            border-radius: 3px !important;
            page-break-inside: avoid !important;
        }
        
        .print-period-info table {
            width: 100% !important;
            margin: 0 !important;
            border-collapse: collapse !important;
        }
        
        .print-period-info td {
            padding: 3px 5px !important;
            border: none !important;
            font-size: 9pt !important;
            vertical-align: top !important;
        }
        
        .print-period-info td:first-child {
            width: 140px !important;
            font-weight: bold !important;
        }
        
        /* ========= STATISTIK CETAK ========= */
        .stats-section {
            background: white !important;
            border: 1px solid #000 !important;
            padding: 10px !important;
            margin-bottom: 12px !important;
            page-break-inside: avoid !important;
            border-radius: 3px !important;
        }
        
        .stats-section h5 {
            font-size: 10pt !important;
            font-weight: bold !important;
            margin-bottom: 8px !important;
            color: #000 !important;
            border-bottom: 1px solid #000 !important;
            padding-bottom: 4px !important;
        }
        
        .stat-item {
            background: white !important;
            padding: 5px 8px !important;
            border-bottom: 1px dashed #999 !important;
            margin-bottom: 3px !important;
            font-size: 8.5pt !important;
            display: flex !important;
            justify-content: space-between !important;
            align-items: center !important;
            border-left: none !important;
            border-radius: 0 !important;
            transform: none !important;
            box-shadow: none !important;
        }
        
        .stat-item:last-child {
            border-bottom: none !important;
        }
        
        .stat-item-name {
            font-weight: 600 !important;
            color: #000 !important;
            font-size: 9pt !important;
        }
        
        .stat-item-value {
            font-weight: bold !important;
            color: #000 !important;
            font-size: 9pt !important;
        }
        
        .stat-item-count {
            font-size: 8pt !important;
            color: #666 !important;
            margin-top: 2px !important;
        }
        
        /* ========= TABEL CETAK ========= */
        .table-section-title {
            font-size: 11pt !important;
            font-weight: bold !important;
            margin-bottom: 8px !important;
            color: #000 !important;
            border-bottom: 2px solid #000 !important;
            padding-bottom: 4px !important;
            page-break-after: avoid !important;
        }
        
        .table-container {
            box-shadow: none !important;
            border-radius: 0 !important;
            margin-bottom: 15px !important;
            overflow: visible !important;
            page-break-inside: auto !important;
        }
        
        .table {
            font-size: 8pt !important;
            border-collapse: collapse !important;
            width: 100% !important;
            table-layout: fixed !important;
            margin-bottom: 10px !important;
            page-break-inside: auto !important;
        }
        
        /* Header tabel cetak */
        .table thead {
            background: #333 !important;
            color: white !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        
        .table thead th {
            border: 1px solid #000 !important;
            padding: 6px 4px !important;
            font-weight: bold !important;
            font-size: 8.5pt !important;
            text-align: center !important;
            vertical-align: middle !important;
            word-wrap: break-word !important;
            page-break-inside: avoid !important;
        }
        
        /* Lebar kolom yang dioptimalkan untuk cetak */
        .table thead th:nth-child(1) { width: 4% !important; }  /* No */
        .table thead th:nth-child(2) { width: 7% !important; }  /* ID Beban */
        .table thead th:nth-child(3) { width: 9% !important; }  /* Tanggal */
        .table thead th:nth-child(4) { width: 13% !important; } /* Jenis Beban */
        .table thead th:nth-child(5) { width: 12% !important; } /* Nominal */
        .table thead th:nth-child(6) { width: 30% !important; } /* Keterangan */
        .table thead th:nth-child(7) { width: 12% !important; } /* Pegawai */
        .table thead th:nth-child(8) { width: 13% !important; } /* Akun */
        
        /* Body tabel cetak */
        .table tbody tr {
            page-break-inside: avoid !important;
            page-break-after: auto !important;
            border: 1px solid #000 !important;
        }
        
        .table tbody td {
            padding: 5px 4px !important;
            border: 1px solid #000 !important;
            font-size: 8pt !important;
            vertical-align: top !important;
            word-wrap: break-word !important;
            overflow-wrap: break-word !important;
            line-height: 1.2 !important;
        }
        
        .table tbody td:nth-child(1) { 
            text-align: center !important; 
            font-weight: normal !important;
        } /* No */
        
        .table tbody td:nth-child(5) { 
            text-align: right !important;
            font-family: 'Courier New', monospace !important;
            font-weight: bold !important;
        } /* Nominal */
        
        /* Footer tabel cetak */
        .table tfoot {
            background: #e0e0e0 !important;
            font-weight: bold !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
            page-break-inside: avoid !important;
        }
        
        .table tfoot td {
            border: 1px solid #000 !important;
            padding: 7px 4px !important;
            font-size: 9pt !important;
            text-align: right !important;
        }
        
        .table tfoot td[colspan="4"] {
            text-align: right !important;
            padding-right: 10px !important;
        }
        
        /* ========= ID BEBAN CETAK ========= */
        .badge {
            border: 1px solid #000 !important;
            padding: 1px 5px !important;
            background: #ffffffff !important;
            color: #ffffffff !important;
            font-size: 8pt !important;
            font-weight: bold !important;
            display: inline-block !important;
            border-radius: 2px !important;
            font-family: 'Courier New', monospace !important;
            letter-spacing: 0.5px !important;
        }
        
        /* ========= KETERANGAN PANJANG ========= */
        .keterangan-cell {
            max-width: 100% !important;
            word-wrap: break-word !important;
            overflow-wrap: break-word !important;
            hyphens: auto !important;
            font-size: 7.5pt !important;
        }
        
        /* ========= FOOTER TANDA TANGAN ========= */
        .signature-section {
            margin-top: 25px !important;
            page-break-inside: avoid !important;
            border-top: 1px solid #000 !important;
            padding-top: 15px !important;
        }
        
        .signature-section .row {
            display: flex !important;
            justify-content: space-between !important;
        }
        
        .signature-box {
            text-align: center !important;
            display: inline-block !important;
            width: 200px !important;
            margin-top: 20px !important;
        }
        
        .signature-line {
            border-top: 1px solid #000 !important;
            margin-top: 60px !important;
            padding-top: 5px !important;
            font-weight: bold !important;
            font-size: 9pt !important;
        }
        
        /* ========= INFO CETAK ========= */
        .print-info {
            font-size: 7pt !important;
            color: #666 !important;
            margin-top: 5px !important;
            font-style: italic !important;
        }
        
        /* ========= PAGE BREAK ========= */
        .page-break {
            page-break-before: always !important;
        }
        
        /* Mencegah pemotongan baris tabel */
        tr {
            page-break-inside: avoid !important;
            page-break-after: auto !important;
        }
        
        /* Memastikan tidak ada background gradient di cetak */
        * {
            background-image: none !important;
            background: white !important;
        }
    }

    /* Styling umum untuk tampilan layar */
    .report-header {
        text-align: center;
        margin-bottom: 40px;
        padding-bottom: 20px;
        border-bottom: 3px solid var(--primary-color);
    }
    .report-header h2 {
        color: var(--primary-dark);
        font-weight: 700;
        margin-bottom: 10px;
    }
    .report-header .company-info {
        color: #666;
        font-size: 0.95rem;
        line-height: 1.6;
    }
    .report-header .company-name {
        font-weight: bold;
        font-size: 1.1rem;
        color: var(--primary-color);
    }

    /* Print Period Info - hidden on screen */
    .print-period-info {
        display: none;
    }

    .filter-section {
        background: linear-gradient(135deg, #e1f5fe 0%, #b3e5fc 100%);
        padding: 25px;
        border-radius: 15px;
        margin-bottom: 30px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    .filter-section h5 {
        color: var(--primary-dark);
        margin-bottom: 20px;
        font-weight: 600;
    }
    .summary-cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }
    .summary-card {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
        color: white;
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(30, 136, 229, 0.3);
        transition: transform 0.3s ease;
    }
    .summary-card:hover {
        transform: translateY(-5px);
    }
    .summary-card.green {
        background: linear-gradient(135deg, var(--accent-color) 0%, var(--accent-dark) 100%);
        box-shadow: 0 10px 30px rgba(0, 172, 193, 0.3);
    }
    .summary-card.orange {
        background: linear-gradient(135deg, #0288d1 0%, #0277bd 100%);
        box-shadow: 0 10px 30px rgba(2, 119, 189, 0.3);
    }
    .summary-card h6 {
        font-size: 0.9rem;
        opacity: 0.9;
        margin-bottom: 10px;
        font-weight: 500;
    }
    .summary-card h3 {
        font-size: 1.8rem;
        font-weight: 700;
        margin: 0;
    }
    .stats-section {
        background: #f8f9fa;
        border-radius: 15px;
        padding: 25px;
        margin-bottom: 30px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }
    .stats-section h5 {
        color: var(--primary-dark);
        margin-bottom: 20px;
        font-weight: 600;
    }
    .stat-item {
        background: white;
        padding: 15px;
        border-radius: 10px;
        margin-bottom: 10px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        transition: all 0.3s ease;
        border-left: 4px solid var(--primary-color);
    }
    .stat-item:hover {
        transform: translateX(5px);
        box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        border-left-color: var(--accent-color);
    }
    .stat-item-name {
        font-weight: 600;
        color: #333;
    }
    .stat-item-value {
        font-weight: 700;
        color: var(--primary-dark);
    }
    .stat-item-count {
        font-size: 0.85rem;
        color: #666;
    }
    .table-container {
        overflow-x: auto;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        margin-bottom: 30px;
    }
    .table {
        margin-bottom: 0;
        font-size: 0.95rem;
    }
    .table thead {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
        color: white;
    }
    .table thead th {
        border: none;
        padding: 15px 12px;
        font-weight: 600;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .table tbody tr {
        transition: all 0.2s ease;
        border-bottom: 1px solid #f0f0f0;
    }
    .table tbody tr:hover {
        background-color: #f8f9ff;
        transform: scale(1.005);
    }
    .table tbody td {
        padding: 12px;
        vertical-align: middle;
    }
    .table tfoot {
        background: #f8f9fa;
        font-weight: 700;
    }
    
    /* Tombol yang konsisten dengan form tambah */
    .btn-print {
        background: linear-gradient(135deg, var(--accent-color) 0%, var(--accent-dark) 100%);
        border: none;
        color: white;
        padding: 12px 30px;
        border-radius: 50px;
        font-weight: 600;
        box-shadow: 0 4px 15px rgba(0, 172, 193, 0.4);
        transition: all 0.3s ease;
    }
    .btn-print:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(0, 172, 193, 0.6);
        color: white;
    }
    .btn-back {
        background: linear-gradient(135deg, #546e7a 0%, #37474f 100%);
        border: none;
        color: white;
        padding: 12px 30px;
        border-radius: 50px;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    .btn-back:hover {
        transform: translateY(-2px);
        color: white;
    }
    
    /* Tombol filter yang konsisten */
    .btn-primary {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
        border: none;
        color: white;
        font-weight: 600;
        padding: 10px 20px;
        border-radius: 50px;
        transition: all 0.3s ease;
    }
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(30, 136, 229, 0.4);
        color: white;
    }
    
    /* Form control styling yang konsisten */
    .form-control, .form-select {
        border: 2px solid #e0e0e0;
        border-radius: 10px;
        transition: all 0.3s ease;
    }
    .form-control:focus, .form-select:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 0.2rem rgba(30, 136, 229, 0.15);
    }
    
    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #999;
    }
    .empty-state i {
        font-size: 4rem;
        margin-bottom: 20px;
        opacity: 0.5;
        color: var(--primary-color);
    }
    
    /* Tombol reset filter */
    .btn-outline-primary {
        color: var(--primary-dark);
        border-color: var(--primary-dark);
        border-radius: 20px;
        transition: all 0.3s ease;
    }
    .btn-outline-primary:hover {
        background: var(--primary-dark);
        border-color: var(--primary-dark);
        color: white;
        transform: translateY(-2px);
    }
    
    /* Badge styling */
    .badge.bg-secondary {
        background: linear-gradient(135deg, #546e7a 0%, #37474f 100%) !important;
        color: white;
        font-weight: 500;
    }

    @media (max-width: 768px) {
        .report-container {
            padding: 20px;
        }
        .summary-cards {
            grid-template-columns: 1fr;
        }
        .table {
            font-size: 0.85rem;
        }
    }
</style>
</head>
<body>

<div class="container">
    <div class="report-container">
        <!-- Header Laporan -->
        <div class="report-header">
            <div class="company-name">APOTEK SEHAT</div>
            <div class="company-info">
                Jl. Sukabirus No. 123, Bandung, Jawa Barat 40111<br>
                Telp: (022) 1234567 | Email: apoteksehat@gmail.com
            </div>
            <h2 style="margin-top: 20px;">LAPORAN PENCATATAN BEBAN</h2>
        </div>

        <!-- Info Periode untuk Print -->
        <div class="print-period-info">
            <table>
                <tr>
                    <td>Periode Laporan</td>
                    <td>: <?php 
                        if ($filter_bulan) {
                            echo $bulan_list[$filter_bulan] . ' ' . $filter_tahun;
                        } else {
                            echo 'Tahun ' . $filter_tahun;
                        }
                        if ($filter_jenis) {
                            echo ' - ' . htmlspecialchars($filter_jenis);
                        }
                    ?></td>
                </tr>
                <tr>
                    <td>Total Beban</td>
                    <td>: Rp <?= number_format($total_beban, 0, ',', '.'); ?></td>
                </tr>
                <tr>
                    <td>Jumlah Transaksi</td>
                    <td>: <?= $jumlah_data; ?> Transaksi</td>
                </tr>
                <tr>
                    <td>Tanggal Cetak</td>
                    <td>: <?= date('d F Y, H:i:s'); ?> WIB</td>
                </tr>
            </table>
        </div>

        <!-- Filter -->
        <div class="filter-section no-print">
            <h5><i class="bi bi-funnel"></i> Filter Laporan</h5>
            <form method="GET" action="" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label fw-bold"><i class="bi bi-calendar-month"></i> Bulan</label>
                    <select name="bulan" class="form-select">
                        <option value="">Semua Bulan</option>
                        <?php foreach ($bulan_list as $key => $value): ?>
                            <option value="<?= $key; ?>" <?= $filter_bulan == $key ? 'selected' : ''; ?>>
                                <?= $value; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-bold"><i class="bi bi-calendar"></i> Tahun</label>
                    <select name="tahun" class="form-select">
                        <?php for ($i = 2020; $i <= date('Y') + 1; $i++): ?>
                            <option value="<?= $i; ?>" <?= $filter_tahun == $i ? 'selected' : ''; ?>>
                                <?= $i; ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold"><i class="bi bi-tag"></i> Nama Beban</label>
                    <select name="jenis" class="form-select">
                        <option value="">Semua Jenis</option>
                        <?php foreach ($jenis_beban as $jenis): ?>
                            <option value="<?= $jenis; ?>" <?= $filter_jenis == $jenis ? 'selected' : ''; ?>>
                                <?= $jenis; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold">&nbsp;</label>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search"></i> Tampilkan Laporan
                    </button>
                </div>
            </form>
        </div>
        
        <!-- Summary Cards -->
        <div class="summary-cards no-print">
            <div class="summary-card">
                <h6><i class="bi bi-calendar-range"></i> Periode Laporan</h6>
                <h3>
                    <?php 
                    if ($filter_bulan) {
                        echo $bulan_list[$filter_bulan] . ' ' . $filter_tahun;
                    } else {
                        echo 'Tahun ' . $filter_tahun;
                    }
                    ?>
                </h3>
                <?php if ($filter_jenis): ?>
                    <small style="opacity: 0.9;">Jenis: <?= htmlspecialchars($filter_jenis); ?></small>
                <?php endif; ?>
            </div>
            <div class="summary-card green">
                <h6><i class="bi bi-cash-stack"></i> Total Beban</h6>
                <h3>Rp <?= number_format($total_beban, 0, ',', '.'); ?></h3>
            </div>
            <div class="summary-card orange">
                <h6><i class="bi bi-file-text"></i> Jumlah Transaksi</h6>
                <h3><?= $jumlah_data; ?> Transaksi</h3>
            </div>
        </div>

        <!-- Statistik Per Jenis Beban -->
        <?php if (mysqli_num_rows($stats_result) > 0): ?>
        <div class="stats-section">
            <h5 class="no-print"><i class="bi bi-bar-chart"></i> Ringkasan Berdasarkan Jenis Beban</h5>
            <h5 class="d-none d-print-block">RINGKASAN BERDASARKAN JENIS BEBAN</h5>
            <?php while ($stat = mysqli_fetch_assoc($stats_result)): ?>
            <div class="stat-item">
                <div>
                    <div class="stat-item-name"><?= htmlspecialchars($stat['nama_beban']); ?></div>
                    <div class="stat-item-count"><?= $stat['jumlah']; ?> transaksi</div>
                </div>
                <div class="d-flex align-items-center">
                    <div class="stat-item-value">Rp <?= number_format($stat['total'], 0, ',', '.'); ?></div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
        <?php endif; ?>

        <!-- Tabel Detail Transaksi -->
        <h5 class="mb-3 table-section-title no-print" style="color: var(--primary-dark); font-weight: 600;">
            <i class="bi bi-table"></i> Detail Transaksi Beban
        </h5>
        <h5 class="mb-3 table-section-title d-none d-print-block">DETAIL TRANSAKSI BEBAN</h5>
        
        <?php if ($jumlah_data > 0): ?>
        <div class="table-container">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>ID Beban</th>
                        <th>Tanggal</th>
                        <th>Jenis Beban</th>
                        <th class="text-end">Nominal (Rp)</th>
                        <th>Keterangan</th>
                        <th>Pegawai</th>
                        <th>Akun</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    mysqli_data_seek($data, 0);
                    while ($row = mysqli_fetch_assoc($data)): 
                    ?>
                    <tr>
                        <td class="text-center"><?= $no++; ?></td>
                        <td>
                            <span class="badge bg-secondary"><?= $row['id_beban']; ?></span>
                        </td>
                        <td><?= date('d/m/Y', strtotime($row['tgl'])); ?></td>
                        <td><strong><?= htmlspecialchars($row['nama_beban']); ?></strong></td>
                        <td class="text-end">
                            <strong class="nominal-value"><?= number_format($row['nominal'], 0, ',', '.'); ?></strong>
                        </td>
                        <td class="keterangan-cell">
                            <?php 
                            if ($row['keterangan']) {
                                echo htmlspecialchars($row['keterangan']);
                            } else {
                                echo '-';
                            }
                            ?>
                        </td>
                        <td><?= $row['nama_pegawai'] ? htmlspecialchars($row['nama_pegawai']) : '-'; ?></td>
                        <td><small><?= $row['nama_akun'] ? htmlspecialchars($row['nama_akun']) : '-'; ?></small></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="4" class="text-end"><strong>TOTAL KESELURUHAN:</strong></td>
                        <td class="text-end"><strong style="font-size: 1.1rem;">Rp <?= number_format($total_beban, 0, ',', '.'); ?></strong></td>
                        <td colspan="3"></td>
                    </tr>
                </tfoot>
            </table>
        </div>
        
        <!-- Total pada footer -->
        <div class="d-print-block d-none text-end mb-3">
            <strong>TOTAL BEBAN: Rp <?= number_format($total_beban, 0, ',', '.'); ?></strong>
        </div>
        
        <?php else: ?>
        <div class="empty-state">
            <i class="bi bi-inbox"></i>
            <h5>Tidak Ada Data</h5>
            <p>Tidak ada data beban untuk periode yang dipilih.</p>
            <a href="laporan_pencatatan_beban.php?tahun=<?= date('Y'); ?>" class="btn btn-primary mt-3">
                <i class="bi bi-arrow-clockwise"></i> Reset Filter
            </a>
            <a href="tampil_pencatatan_beban.php" class="btn btn-secondary mt-3">
                <i class="bi bi-arrow-left"></i> Kembali ke Data Beban
            </a>
        </div>
        <?php endif; ?>

        <!-- Footer Tanda Tangan -->
        <?php if ($jumlah_data > 0): ?>
        <div class="signature-section">
            <div class="row">
                <div class="col-md-6">
                    <p class="print-info">
                        Dicetak dari Sistem Akuntansi Apotek Sehat<br>
                        Tanggal Cetak: <?= date('d F Y, H:i:s'); ?> WIB
                    </p>
                </div>
                <div class="col-md-6 text-end">
                    <div class="signature-box">
                        <div>Bandung, <?= date('d F Y'); ?></div>
                        <div style="margin-top: 15px; margin-bottom: 5px;">Mengetahui,</div>
                        <div class="signature-line">Kepala Bagian Keuangan</div>
                        <div style="margin-top: 5px; font-size: 9pt;">(__________________________)</div>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Tombol Aksi -->
        <div class="mt-4 text-center no-print">
            <button onclick="window.print()" class="btn btn-print">
                <i class="bi bi-printer-fill"></i> Cetak Laporan
            </button>
            <a href="tampil_pencatatan_beban.php" class="btn btn-back">
                <i class="bi bi-arrow-left-circle-fill"></i> Kembali ke Data
            </a>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
