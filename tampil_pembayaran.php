<?php 
include 'koneksipembayarannajwa.php'; 

// Query dengan JOIN untuk mendapatkan data lengkap
$q = mysqli_query($conn, "
    SELECT 
        p.id_bayar,
        p.total_bayar,
        p.id_pegawai,
        pg.nama_pegawai,
        p.id_penjualan,
        pj.tgl_jual,
        p.kode_akun,
        a.nama_akun
    FROM pembayaran p
    LEFT JOIN pegawai pg ON p.id_pegawai = pg.id_pegawai
    LEFT JOIN penjualan pj ON p.id_penjualan = pj.id_penjualan
    LEFT JOIN akun a ON p.kode_akun = a.kode_akun
    ORDER BY p.id_bayar DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data Pembayaran Apotek</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<style>
    body {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: 100vh;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    
    .main-container {
        background: rgba(255, 255, 255, 0.95);
        border-radius: 20px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        overflow: hidden;
        backdrop-filter: blur(10px);
    }
    
    .header-blue {
        background: linear-gradient(135deg, #2196F3 0%, #1976D2 100%);
        color: white;
        padding: 30px;
        border-bottom: 4px solid #1565C0;
    }
    
    .header-blue h4 {
        margin: 0;
        font-weight: 700;
        font-size: 28px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .btn-light-custom {
        background: white;
        color: #1976D2;
        font-weight: 600;
        padding: 10px 24px;
        border-radius: 10px;
        border: none;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    }
    
    .btn-light-custom:hover {
        background: #f0f7ff;
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
    }
    
    .table-container {
        padding: 30px;
        background: white;
    }
    
    table {
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    }
    
    thead {
        background: linear-gradient(135deg, #2196F3 0%, #1976D2 100%);
        color: white;
    }
    
    thead th {
        padding: 16px;
        font-weight: 600;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border: none;
    }
    
    tbody tr {
        transition: all 0.3s ease;
        border-bottom: 1px solid #e3f2fd;
    }
    
    tbody tr:hover {
        background: #e3f2fd;
        transform: scale(1.01);
        box-shadow: 0 4px 12px rgba(33, 150, 243, 0.15);
    }
    
    tbody td {
        padding: 16px;
        vertical-align: middle;
        border: none;
    }
    
    .badge-success {
        background: linear-gradient(135deg, #43a047 0%, #2e7d32 100%);
        color: white;
        padding: 8px 16px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 13px;
        box-shadow: 0 2px 8px rgba(67, 160, 71, 0.3);
        display: inline-block;
    }
    
    .badge-info {
        background: linear-gradient(135deg, #2196F3 0%, #1976D2 100%);
        color: white;
        padding: 8px 16px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 13px;
        box-shadow: 0 2px 8px rgba(33, 150, 243, 0.3);
        display: inline-block;
    }
    
    .btn-warning {
        background: linear-gradient(135deg, #ffa726 0%, #fb8c00 100%);
        border: none;
        color: white;
        font-weight: 600;
        padding: 8px 16px;
        border-radius: 8px;
        transition: all 0.3s ease;
        box-shadow: 0 2px 8px rgba(255, 167, 38, 0.3);
    }
    
    .btn-warning:hover {
        background: linear-gradient(135deg, #fb8c00 0%, #f57c00 100%);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(255, 167, 38, 0.4);
    }
    
    .btn-danger {
        background: linear-gradient(135deg, #ef5350 0%, #e53935 100%);
        border: none;
        color: white;
        font-weight: 600;
        padding: 8px 16px;
        border-radius: 8px;
        transition: all 0.3s ease;
        box-shadow: 0 2px 8px rgba(239, 83, 80, 0.3);
    }
    
    .btn-danger:hover {
        background: linear-gradient(135deg, #e53935 0%, #c62828 100%);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(239, 83, 80, 0.4);
    }
    
    .btn-blue {
        background: linear-gradient(135deg, #2196F3 0%, #1976D2 100%);
        color: white;
        font-weight: 600;
        padding: 8px 16px;
        border-radius: 8px;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
        border: none;
        box-shadow: 0 2px 8px rgba(33, 150, 243, 0.3);
    }
    
    .btn-blue:hover {
        background: linear-gradient(135deg, #1976D2 0%, #1565C0 100%);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(33, 150, 243, 0.4);
    }
    
    .btn-secondary {
        background: linear-gradient(135deg, #78909c 0%, #546e7a 100%);
        border: none;
        color: white;
        font-weight: 600;
        padding: 10px 20px;
        border-radius: 10px;
        transition: all 0.3s ease;
        box-shadow: 0 2px 8px rgba(120, 144, 156, 0.3);
    }
    
    .btn-secondary:hover {
        background: linear-gradient(135deg, #546e7a 0%, #37474f 100%);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(120, 144, 156, 0.4);
    }
    
    .action-buttons {
        display: flex;
        gap: 6px;
        justify-content: center;
        flex-wrap: wrap;
    }
    
    .text-muted {
        color: #78909c !important;
        font-size: 12px;
    }
    
    .fw-semibold {
        font-weight: 600;
        color: #1976D2;
    }
    
    .footer-actions {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }
    
    .empty-state {
        padding: 60px 30px;
        text-align: center;
        color: #999;
        font-size: 16px;
    }
    
    .empty-state i {
        font-size: 64px;
        color: #bbdefb;
        margin-bottom: 20px;
        display: block;
    }
</style>
</head>
<body>
<div class="container my-5">
<div class="main-container">
<div class="header-blue d-flex justify-content-between align-items-center flex-wrap gap-3">
<h4><i class="bi bi-cash-coin"></i> Data Pembayaran & Transaksi</h4>
<a href="tambah_pembayaran.php" class="btn-light-custom">
    <i class="bi bi-plus-circle"></i> Pembayaran Baru
</a>
</div>

<div class="table-container">
<div class="table-responsive">
<table class="table table-hover text-center align-middle">
<thead>
<tr>
<th><i class="bi bi-hash"></i> ID Bayar</th>
<th><i class="bi bi-currency-dollar"></i> Total Bayar</th>
<th><i class="bi bi-person-badge"></i> Pegawai</th>
<th><i class="bi bi-receipt"></i> ID Penjualan</th>
<th><i class="bi bi-calendar-event"></i> Tanggal</th>
<th><i class="bi bi-wallet2"></i> Akun</th>
<th><i class="bi bi-gear"></i> Aksi</th>
</tr>
</thead>
<tbody>
<?php 
if (mysqli_num_rows($q) > 0) {
    while($r = mysqli_fetch_assoc($q)) { 
?>
<tr>
<td class="fw-semibold"><?= $r['id_bayar'] ?></td>
<td><span class="badge-success">Rp <?= number_format($r['total_bayar'], 0, ',', '.') ?></span></td>
<td>
    <strong><?= $r['nama_pegawai'] ?></strong><br>
    <small class="text-muted">(<?= $r['id_pegawai'] ?>)</small>
</td>
<td><?= $r['id_penjualan'] ?></td>
<td><?= date('d/m/Y', strtotime($r['tgl_jual'])) ?></td>
<td><span class="badge-info"><?= $r['nama_akun'] ?></span></td>
<td>
<div class="action-buttons">
    <a href="edit_pembayaran.php?id=<?= $r['id_bayar'] ?>" class="btn btn-warning btn-sm">
        <i class="bi bi-pencil"></i> Edit
    </a>
    <a href="hapus_pembayaran.php?id=<?= $r['id_bayar'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus data pembayaran ini?\n\nJurnal terkait juga akan dihapus!')">
        <i class="bi bi-trash"></i> Hapus
    </a>
    <a href="detail_jurnal.php?id=<?= $r['id_bayar'] ?>" class="btn btn-sm btn-blue">
        <i class="bi bi-journal-text"></i> Jurnal
    </a>
</div>
</td>
</tr>
<?php 
    }
} else {
    echo '<tr><td colspan="7" class="empty-state">
            <i class="bi bi-inbox"></i>
            <div>Belum ada data pembayaran</div>
          </td></tr>';
}
?>
</tbody>
</table>
</div>

<div class="footer-actions mt-4">
<a href="dashboardApotek.php" class="btn btn-secondary">
    <i class="bi bi-arrow-left-circle"></i> Dashboard
</a>
<a href="laporan_jurnal.php" class="btn-blue">
    <i class="bi bi-bar-chart"></i> Laporan Jurnal Lengkap
</a>
</div>

</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>