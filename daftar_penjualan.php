<?php 
require 'koneksiJarni_penjualan.php';

// Filter berdasarkan tanggal
$tanggal_dari = isset($_GET['tanggal_dari']) ? $_GET['tanggal_dari'] : date('Y-m-01');
$tanggal_sampai = isset($_GET['tanggal_sampai']) ? $_GET['tanggal_sampai'] : date('Y-m-d');

// Query data penjualan
$query = "SELECT 
            p.id_penjualan,
            p.tgl_jual,
            p.total_penjualan,
            COUNT(dp.id_detail_penjualan) as jumlah_item
          FROM penjualan p
          LEFT JOIN detail_penjualan dp ON p.id_penjualan = dp.id_penjualan
          WHERE DATE(p.tgl_jual) BETWEEN '$tanggal_dari' AND '$tanggal_sampai'
          GROUP BY p.id_penjualan
          ORDER BY p.tgl_jual DESC, p.id_penjualan DESC";

$result = mysqli_query($koneksi, $query);

if(!$result) {
    die("Query Error: " . mysqli_error($koneksi));
}

// Hitung statistik
$total_transaksi = mysqli_num_rows($result);
$total_pendapatan = 0;

if($result && $total_transaksi > 0){
    mysqli_data_seek($result, 0);
    while($row = mysqli_fetch_assoc($result)){
        $total_pendapatan += $row['total_penjualan'];
    }
    mysqli_data_seek($result, 0);
}

// Proses hapus transaksi
if(isset($_GET['hapus'])){
    $id_hapus = mysqli_real_escape_string($koneksi, $_GET['hapus']);
    
    // Hapus detail penjualan dulu
    mysqli_query($koneksi, "DELETE FROM detail_penjualan WHERE id_penjualan = '$id_hapus'");
    
    // Hapus penjualan
    mysqli_query($koneksi, "DELETE FROM penjualan WHERE id_penjualan = '$id_hapus'");
    
    echo "<script>alert('Transaksi berhasil dihapus!'); window.location.href='daftarPenjualan.php';</script>";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Penjualan Obat</title>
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
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 15px;
            padding: 30px;
            color: white;
            text-align: center;
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.3);
        }
        
        .stat-card.green {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        }
        
        .stat-icon {
            font-size: 50px;
            margin-bottom: 15px;
        }
        
        .stat-value {
            font-size: 32px;
            font-weight: 800;
            margin: 10px 0;
        }
        
        .stat-label {
            font-size: 16px;
            opacity: 0.95;
        }
        
        .filter-section {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 30px;
            border: 2px solid #e9ecef;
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
            font-size: 18px;
            padding: 15px 40px;
        }
        
        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(17, 153, 142, 0.4);
        }
        
        .btn-info {
            background: #17a2b8;
            color: white;
            padding: 8px 16px;
            font-size: 14px;
        }
        
        .btn-danger {
            background: #dc3545;
            color: white;
            padding: 8px 16px;
            font-size: 14px;
        }
        
        .table-wrapper {
            overflow-x: auto;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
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
            padding: 16px 12px;
            text-align: left;
            font-weight: 600;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        table td {
            padding: 16px 12px;
            border-bottom: 1px solid #e9ecef;
        }
        
        table tbody tr:hover {
            background: #f8f9fa;
        }
        
        .badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            display: inline-block;
        }
        
        .badge-primary {
            background: #007bff;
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
            font-size: 80px;
            opacity: 0.3;
            margin-bottom: 20px;
        }
        
        .action-buttons {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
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
                padding: 10px 6px;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="main-card">
        <div class="header">
            <h1>📋 DAFTAR PENJUALAN OBAT</h1>
            <p>Lihat dan kelola semua transaksi penjualan obat</p>
        </div>

        <div class="content">
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">📊</div>
                    <div class="stat-value"><?= $total_transaksi; ?></div>
                    <div class="stat-label">Total Transaksi</div>
                </div>
                
                <div class="stat-card green">
                    <div class="stat-icon">💰</div>
                    <div class="stat-value"><?= formatRp($total_pendapatan); ?></div>
                    <div class="stat-label">Total Pendapatan</div>
                </div>
            </div>

            <div class="filter-section">
                <form method="GET" action="" class="filter-form">
                    <div class="form-group">
                        <label class="form-label">📅 Tanggal Dari</label>
                        <input type="date" name="tanggal_dari" class="form-control" value="<?= $tanggal_dari; ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">📅 Tanggal Sampai</label>
                        <input type="date" name="tanggal_sampai" class="form-control" value="<?= $tanggal_sampai; ?>">
                    </div>
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">
                            🔍 Filter Data
                        </button>
                    </div>
                </form>
            </div>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>ID TRANSAKSI</th>
                            <th>TANGGAL</th>
                            <th>JUMLAH ITEM</th>
                            <th>TOTAL PENJUALAN</th>
                            <th>AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if($total_transaksi > 0): ?>
                            <?php $no = 1; while($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td>
                                    <span class="badge badge-primary"><?= $row['id_penjualan']; ?></span>
                                </td>
                                <td><?= date('d/m/Y', strtotime($row['tgl_jual'])); ?></td>
                                <td class="text-center">
                                    <span class="badge badge-info"><?= $row['jumlah_item']; ?> Item</span>
                                </td>
                                <td><strong><?= formatRp($row['total_penjualan']); ?></strong></td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="detailPenjualan.php?id=<?= $row['id_penjualan']; ?>" class="btn btn-info">
                                            👁️ Detail
                                        </a>
                                        <a href="?hapus=<?= $row['id_penjualan']; ?>" 
                                           class="btn btn-danger"
                                           onclick="return confirm('Yakin ingin menghapus transaksi ini?')">
                                            🗑️ Hapus
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6">
                                    <div class="empty-state">
                                        <div class="empty-icon">📭</div>
                                        <h3>Tidak Ada Data</h3>
                                        <p>Belum ada transaksi penjualan pada periode ini</p>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="text-center" style="margin-top: 30px;">
                <a href="tambahPenjualan.php" class="btn btn-success">
                    ➕ Buat Transaksi Baru
                </a>
            </div>
        </div>
    </div>
</div>

</body>
</html>