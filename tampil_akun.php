<?php include 'koneksiakunnajwa.php'; $q=mysqli_query($conn,"SELECT * FROM akun"); ?>
<!DOCTYPE html>
<html lang="id">
<head>
<title>Dashboard Akun Apotek</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<style>
body {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 100vh;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.glass {
    background: rgba(255, 255, 255, 0.95);
    border-radius: 20px;
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.3);
}

.header-lux {
    background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
    color: white;
    padding: 25px 30px;
    border-radius: 20px 20px 0 0;
}

.header-lux h4 {
    margin: 0;
    font-weight: 600;
    letter-spacing: 0.5px;
}

.btn-light {
    background: white;
    color: #2563eb;
    border: none;
    padding: 10px 20px;
    border-radius: 10px;
    transition: all 0.3s ease;
    font-weight: 600;
}

.btn-light:hover {
    background: #f0f9ff;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(37, 99, 235, 0.3);
}

.table {
    margin-bottom: 0;
}

.table thead {
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    color: white;
}

.table thead th {
    border: none;
    padding: 15px;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.85rem;
    letter-spacing: 0.5px;
}

.table tbody tr {
    transition: all 0.3s ease;
}

.table tbody tr:hover {
    background: linear-gradient(to right, #eff6ff 0%, #dbeafe 100%);
    transform: scale(1.01);
}

.table tbody td {
    padding: 15px;
    vertical-align: middle;
}

.badge-gold {
    background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%);
    color: white;
    padding: 8px 16px;
    border-radius: 20px;
    font-weight: 500;
    font-size: 0.85rem;
}

.btn-warning {
    background: linear-gradient(135deg, #60a5fa 0%, #3b82f6 100%);
    border: none;
    color: white;
    padding: 8px 16px;
    border-radius: 8px;
    font-weight: 500;
    transition: all 0.3s ease;
}

.btn-warning:hover {
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(59, 130, 246, 0.4);
    color: white;
}

.btn-danger {
    background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
    border: none;
    color: white;
    padding: 8px 16px;
    border-radius: 8px;
    font-weight: 500;
    transition: all 0.3s ease;
}

.btn-danger:hover {
    background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(239, 68, 68, 0.4);
    color: white;
}

.btn-sm {
    margin: 0 3px;
}

.fw-semibold {
    color: #1e40af;
    font-weight: 600;
}

.shadow-lg {
    box-shadow: 0 20px 60px rgba(37, 99, 235, 0.3) !important;
}

.footer-actions {
    padding: 20px 30px;
    border-top: 1px solid rgba(37, 99, 235, 0.1);
    background: linear-gradient(to bottom, transparent, rgba(37, 99, 235, 0.02));
    border-radius: 0 0 20px 20px;
}

.btn-dashboard {
    background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
    color: white;
    border: none;
    padding: 12px 28px;
    border-radius: 12px;
    font-weight: 600;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    font-size: 15px;
    text-decoration: none;
    box-shadow: 0 4px 15px rgba(37, 99, 235, 0.3);
}

.btn-dashboard:hover {
    background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%);
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(37, 99, 235, 0.4);
    color: white;
}

.btn-dashboard i {
    font-size: 18px;
    transition: transform 0.3s ease;
}

.btn-dashboard:hover i {
    transform: translateX(-3px);
}
</style>
</head>
<body>
<div class="container my-5">
<div class="glass shadow-lg">
<div class="header-lux d-flex justify-content-between align-items-center">
<h4>📊 Chart of Account – Pharmacy</h4>
<a href="tambah_akun.php" class="btn btn-light fw-semibold">+ Akun Baru</a>
</div>
<div class="p-4">
<table class="table table-hover text-center align-middle">
<thead>
<tr>
<th>Kode</th><th>Header</th><th>Nama Akun</th><th>Aksi</th>
</tr>
</thead>
<tbody>
<?php while($r=mysqli_fetch_assoc($q)){ ?>
<tr>
<td class="fw-semibold"><?= $r['kode_akun'] ?></td>
<td><span class="badge badge-gold"><?= $r['header_akun'] ?></span></td>
<td><?= $r['nama_akun'] ?></td>
<td>
<a href="edit_akun.php?kode=<?= $r['kode_akun'] ?>" class="btn btn-warning btn-sm">Edit</a>
<a href="hapus_akun.php?kode=<?= $r['kode_akun'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus akun?')">Hapus</a>
</td>
</tr>
<?php } ?>
</tbody>
</table>
</div>
<div class="footer-actions">
<a href="dashboardApotek.php" class="btn-dashboard">
    <i class="bi bi-arrow-left-circle-fill"></i>
    <span>Kembali ke Dashboard</span>
</a>
</div>
</div>
</div>
</body>
</html>