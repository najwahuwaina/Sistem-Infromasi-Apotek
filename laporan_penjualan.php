<?php 
require 'koneksiJarni_penjualan.php';

// Filter berdasarkan tanggal
$tanggal_dari = isset($_GET['tanggal_dari']) ? $_GET['tanggal_dari'] : date('Y-m-01');
$tanggal_sampai = isset($_GET['tanggal_sampai']) ? $_GET['tanggal_sampai'] : date('Y-m-d');

// Query data penjualan untuk laporan
$query_laporan = "SELECT 
                    p.id_penjualan,
                    p.tgl_jual,
                    p.total_penjualan,
                    o.nama_obat,
                    o.jenis_obat,
                    a.nama_apoteker,
                    dp.qty,
                    dp.harga,
                    dp.subtotal
                  FROM penjualan p
                  JOIN detail_penjualan dp ON p.id_penjualan = dp.id_penjualan
                  JOIN obat o ON dp.id_obat = o.id_obat
                  LEFT JOIN apoteker a ON o.id_apoteker = a.id_apoteker
                  WHERE DATE(p.tgl_jual) BETWEEN '$tanggal_dari' AND '$tanggal_sampai'
                  ORDER BY p.tgl_jual DESC, p.id_penjualan DESC";

$result_laporan = mysqli_query($koneksi, $query_laporan);

if(!$result_laporan) {
    die("Query Error: " . mysqli_error($koneksi));
}

// Hitung statistik
$total_transaksi_query = mysqli_query($koneksi, "SELECT COUNT(DISTINCT id_penjualan) as total 
                                                  FROM penjualan 
                                                  WHERE DATE(tgl_jual) BETWEEN '$tanggal_dari' AND '$tanggal_sampai'");
$data_transaksi = mysqli_fetch_assoc($total_transaksi_query);
$total_transaksi = $data_transaksi['total'];

$total_pendapatan = 0;
$total_item = 0;

// Hitung total pendapatan dan item
$temp_result = mysqli_query($koneksi, $query_laporan);
while($row = mysqli_fetch_assoc($temp_result)){
    $total_item += $row['qty'];
}

$pendapatan_query = mysqli_query($koneksi, "SELECT SUM(total_penjualan) as total 
                                             FROM penjualan 
                                             WHERE DATE(tgl_jual) BETWEEN '$tanggal_dari' AND '$tanggal_sampai'");
$data_pendapatan = mysqli_fetch_assoc($pendapatan_query);
$total_pendapatan = $data_pendapatan['total'] ? $data_pendapatan['total'] : 0;

// Query untuk obat terlaris
$query_terlaris = "SELECT 
                    o.nama_obat,
                    o.jenis_obat,
                    SUM(dp.qty) as total_terjual,
                    SUM(dp.subtotal) as total_omset
                   FROM detail_penjualan dp
                   JOIN obat o ON dp.id_obat = o.id_obat
                   JOIN penjualan p ON dp.id_penjualan = p.id_penjualan
                   WHERE DATE(p.tgl_jual) BETWEEN '$tanggal_dari' AND '$tanggal_sampai'
                   GROUP BY dp.id_obat
                   ORDER BY total_terjual DESC
                   LIMIT 5";

$result_terlaris = mysqli_query($koneksi, $query_terlaris);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Penjualan Obat</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 1400px;
            margin: 0 auto;
        }
        
        .main-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
            overflow: hidden;
            margin-bottom: 20px;
        }
        
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px;
            text-align: center;
        }
        
        .header h1 {
            font-size: 32px;
            margin-bottom: 10px;
        }
        
        .header p {
            font-size: 16px;
            opacity: 0.9;
        }
        
        .content {
            padding: 30px;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 15px;
            padding: 25px;
            color: white;
            text-align: center;
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.3);
        }
        
        .stat-card.green {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        }
        
        .stat-card.orange {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }
        
        .stat-icon {
            font-size: 45px;
            margin-bottom: 10px;
        }
        
        .stat-value {
            font-size: 28px;
            font-weight: 800;
            margin: 10px 0;
        }
        
        .stat-label {
            font-size: 14px;
            opacity: 0.95;
        }
        
        .filter-section {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 30px;
            border: 2px solid #e9ecef;
        }
        
        .filter-header {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 20px;
            color: #495057;
        }
        
        .filter-form {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            align-items: end;
        }
        
        .form-group {
            display: flex;
            flex-direction: column;
        }
        
        .form-label {
            font-weight: 600;
            margin-bottom: 8px;
            color: #495057;
        }
        
        .form-control {
            padding: 12px;
            border: 2px solid #dee2e6;
            border-radius: 8px;
            font-size: 14px;
        }
        
        .form-control:focus {
            outline: none;
            border-color: #667eea;
        }
        
        .btn {
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        
        .btn-success {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            color: white;
        }
        
        .btn-danger {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
        }
        
        .section-title {
            font-size: 20px;
            font-weight: 700;
            color: #495057;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 3px solid #667eea;
        }
        
        .table-wrapper {
            overflow-x: auto;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }
        
        table thead {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        table th {
            padding: 14px 10px;
            text-align: left;
            font-weight: 600;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        table td {
            padding: 14px 10px;
            border-bottom: 1px solid #e9ecef;
            font-size: 14px;
        }
        
        table tbody tr:hover {
            background: #f8f9fa;
        }
        
        .badge {
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }
        
        .badge-primary {
            background: #007bff;
            color: white;
        }
        
        .badge-success {
            background: #28a745;
            color: white;
        }
        
        .badge-info {
            background: #17a2b8;
            color: white;
        }
        
        .text-center {
            text-align: center;
        }
        
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #6c757d;
        }
        
        .empty-icon {
            font-size: 70px;
            opacity: 0.3;
            margin-bottom: 15px;
        }
        
        .button-group {
            display: flex;
            gap: 10px;
            justify-content: center;
            flex-wrap: wrap;
            margin-top: 20px;
        }
        
        .top-products {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 30px;
        }
        
        .product-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px;
            background: white;
            border-radius: 8px;
            margin-bottom: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }
        
        .product-info {
            flex: 1;
        }
        
        .product-name {
            font-weight: 700;
            color: #495057;
            margin-bottom: 5px;
        }
        
        .product-type {
            font-size: 12px;
            color: #6c757d;
        }
        
        .product-stats {
            text-align: right;
        }
        
        .product-qty {
            font-size: 20px;
            font-weight: 800;
            color: #667eea;
        }
        
        .product-revenue {
            font-size: 12px;
            color: #28a745;
            font-weight: 600;
        }
        
        @media print {
            body {
                background: white;
                padding: 0;
            }
            
            .main-card {
                box-shadow: none;
                border-radius: 0;
            }
            
            .no-print {
                display: none !important;
            }
            
            .filter-section {
                display: none;
            }
            
            .button-group {
                display: none;
            }
        }
        
        @media (max-width: 768px) {
            .header h1 {
                font-size: 24px;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .filter-form {
                grid-template-columns: 1fr;
            }
            
            table {
                font-size: 12px;
            }
            
            table th, table td {
                padding: 8px 5px;
            }
            
            .product-item {
                flex-direction: column;
                text-align: center;
            }
            
            .product-stats {
                text-align: center;
                margin-top: 10px;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="main-card">
        <div class="header">
            <h1>📊 LAPORAN PENJUALAN OBAT</h1>
            <p>Periode: <?= date('d/m/Y', strtotime($tanggal_dari)); ?> - <?= date('d/m/Y', strtotime($tanggal_sampai)); ?></p>
        </div>

        <div class="content">
            <!-- Statistik Summary -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">📋</div>
                    <div class="stat-value"><?= $total_transaksi; ?></div>
                    <div class="stat-label">Total Transaksi</div>
                </div>
                
                <div class="stat-card green">
                    <div class="stat-icon">💰</div>
                    <div class="stat-value"><?= formatRp($total_pendapatan); ?></div>
                    <div class="stat-label">Total Pendapatan</div>
                </div>
                
                <div class="stat-card orange">
                    <div class="stat-icon">📦</div>
                    <div class="stat-value"><?= $total_item; ?></div>
                    <div class="stat-label">Total Item Terjual</div>
                </div>
            </div>

            <!-- Filter Section -->
            <div class="filter-section no-print">
                <div class="filter-header">🔍 Filter Periode Laporan</div>
                <form method="GET" action="" class="filter-form">
                    <div class="form-group">
                        <label class="form-label">📅 Tanggal Dari</label>
                        <input type="date" name="tanggal_dari" class="form-control" value="<?= $tanggal_dari; ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">📅 Tanggal Sampai</label>
                        <input type="date" name="tanggal_sampai" class="form-control" value="<?= $tanggal_sampai; ?>" required>
                    </div>
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">
                            🔍 Tampilkan Laporan
                        </button>
                    </div>
                </form>
            </div>

            <!-- Obat Terlaris -->
            <?php if(mysqli_num_rows($result_terlaris) > 0): ?>
            <div class="top-products">
                <div class="section-title">🏆 Top 5 Obat Terlaris</div>
                <?php 
                $rank = 1;
                while($terlaris = mysqli_fetch_assoc($result_terlaris)): 
                ?>
                <div class="product-item">
                    <div class="product-info">
                        <div class="product-name"><?= $rank++; ?>. <?= $terlaris['nama_obat']; ?></div>
                        <div class="product-type"><?= $terlaris['jenis_obat']; ?></div>
                    </div>
                    <div class="product-stats">
                        <div class="product-qty"><?= $terlaris['total_terjual']; ?> terjual</div>
                        <div class="product-revenue"><?= formatRp($terlaris['total_omset']); ?></div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
            <?php endif; ?>

            <!-- Detail Laporan Penjualan -->
            <div class="section-title">📄 Detail Laporan Penjualan</div>
            
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>ID TRANSAKSI</th>
                            <th>TANGGAL</th>
                            <th>NAMA OBAT</th>
                            <th>JENIS</th>
                            <th>APOTEKER</th>
                            <th>QTY</th>
                            <th>HARGA</th>
                            <th>SUBTOTAL</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(mysqli_num_rows($result_laporan) > 0): ?>
                            <?php 
                            $no = 1;
                            $current_transaction = '';
                            $transaction_total = 0;
                            
                            while($row = mysqli_fetch_assoc($result_laporan)): 
                                // Jika transaksi berubah, tampilkan total transaksi sebelumnya
                                if($current_transaction != '' && $current_transaction != $row['id_penjualan']){
                                    ?>
                                    <tr style="background: #e3f2fd; font-weight: bold;">
                                        <td colspan="8" style="text-align: right;">TOTAL TRANSAKSI <?= $current_transaction; ?>:</td>
                                        <td style="color: #1976d2;"><?= formatRp($transaction_total); ?></td>
                                    </tr>
                                    <?php
                                    $transaction_total = 0;
                                }
                                
                                $current_transaction = $row['id_penjualan'];
                                $transaction_total += $row['subtotal'];
                            ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><span class="badge badge-primary"><?= $row['id_penjualan']; ?></span></td>
                                <td><?= date('d/m/Y', strtotime($row['tgl_jual'])); ?></td>
                                <td><strong><?= $row['nama_obat']; ?></strong></td>
                                <td><span class="badge badge-info"><?= $row['jenis_obat']; ?></span></td>
                                <td><?= $row['nama_apoteker']; ?></td>
                                <td class="text-center"><span class="badge badge-success"><?= $row['qty']; ?></span></td>
                                <td><?= formatRp($row['harga']); ?></td>
                                <td><strong><?= formatRp($row['subtotal']); ?></strong></td>
                            </tr>
                            <?php 
                            endwhile;
                            
                            // Tampilkan total untuk transaksi terakhir
                            if($current_transaction != ''){
                                ?>
                                <tr style="background: #e3f2fd; font-weight: bold;">
                                    <td colspan="8" style="text-align: right;">TOTAL TRANSAKSI <?= $current_transaction; ?>:</td>
                                    <td style="color: #1976d2;"><?= formatRp($transaction_total); ?></td>
                                </tr>
                                <?php
                            }
                            ?>
                            
                            <!-- Grand Total -->
                            <tr style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); color: white; font-weight: bold;">
                                <td colspan="8" style="text-align: right; font-size: 16px;">GRAND TOTAL:</td>
                                <td style="font-size: 16px;"><?= formatRp($total_pendapatan); ?></td>
                            </tr>
                            
                        <?php else: ?>
                            <tr>
                                <td colspan="9">
                                    <div class="empty-state">
                                        <div class="empty-icon">📭</div>
                                        <h3>Tidak Ada Data</h3>
                                        <p>Tidak ada transaksi pada periode yang dipilih</p>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Action Buttons -->
            <div class="button-group no-print">
                <button onclick="window.print()" class="btn btn-success">
                    🖨️ Cetak Laporan
                </button>
                <a href="daftar_penjualan.php" class="btn btn-primary">
                    📋 Daftar Penjualan
                </a>
                <a href="tambah_penjualan.php" class="btn btn-danger">
                    ➕ Transaksi Baru
                </a>
            </div>
        </div>
    </div>
</div>

</body>
</html>