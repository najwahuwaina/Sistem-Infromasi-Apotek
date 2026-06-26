<?php
include "koneksi.php";
$result = mysqli_query($koneksi, "SELECT 
    ps.*, 
    s.nama_suplier,
    s.alamat_suplier,
    s.no_telepon
    FROM pembelian_stok ps
    LEFT JOIN suplier s ON ps.id_suplier = s.id_suplier
    ORDER BY ps.id_pembelian_stok ASC");

session_start();

// Notifikasi Sukses
if (isset($_SESSION['success'])) {
    echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
            ' . $_SESSION['success'] . '
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>';
    unset($_SESSION['success']);
}

// Notifikasi Error
if (isset($_SESSION['error'])) {
    echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
            ' . $_SESSION['error'] . '
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>';
    unset($_SESSION['error']);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Pembelian Stok</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background: #f3f6ff;
            font-family: 'Segoe UI', sans-serif;
        }
        .header-app {
            background: linear-gradient(90deg, #2632d7ff, #4613d3ff);
            padding: 25px;
            color: white;
            border-radius: 0 0 20px 20px;
            margin-bottom: 30px;
        }
        .card-custom {
            border-radius: 15px;
            border: none;
            box-shadow: 0px 4px 15px rgba(0,0,0,0.1);
        }
        table th {
            background: #3772e7ff !important;
            color: white;
        }
        .btn-add {
            background: #20bf6b;
            color: white;
        }
        .btn-add:hover {
            background: #1e9e59;
            color: white;
        }
        .btn-detail {
            background: #3498db;
            color: white;
        }
        .btn-detail:hover {
            background: #2980b9;
            color: white;
        }
    </style>
</head>
<body>

<div class="header-app text-center">
    <h2><i class="fa-solid fa-cart-shopping"></i> Data Pembelian Stok</h2>
    <p class="m-0">Aplikasi Apotek — Manajemen Pembelian Stok Obat</p>
</div>

<div class="container">

    <div class="card p-4 card-custom">

        <div class="d-flex justify-content-between mb-3">
            <h4><i class="fa-solid fa-table-list"></i> Tabel Pembelian Stok</h4>
            <div>
                <a href="tambah_pembelian_stok.php" class="btn btn-add">
                    <i class="fa-solid fa-plus"></i> Tambah Pembelian
                </a>
                <a href="laporan_pembelian_stok.php" class="btn btn-add">
                    <i class="fa-solid fa-plus"></i> Laporan
                </a>
            </div>
        </div>

        <table class="table table-hover table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>ID Pembelian</th>
                    <th>Tanggal Beli</th>
                    <th>Total Pembelian</th>
                    <th>ID Suplier</th>
                    <th>Nama Suplier</th>
                    <th>Alamat Suplier</th>
                    <th>Telepon Suplier</th>
                    <th width="15%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1;
                while ($row = mysqli_fetch_array($result)) {
                ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $row['id_pembelian_stok']; ?></td>
                    <td><?= date('d-m-Y', strtotime($row['tgl_beli_stok'])); ?></td>
                    <td>Rp <?= number_format($row['total_pembelian'], 0, ',', '.'); ?></td>
                    <td><?= $row['id_suplier']; ?></td>
                    <td><?= $row['nama_suplier']; ?></td>
                    <td><?= $row['alamat_suplier']; ?></td>
                    <td><?= $row['no_telepon']; ?></td>
                    <td>
                        <a href="edit_pembelian_stok.php?id=<?= $row['id_pembelian_stok']; ?>" class="btn btn-warning btn-sm">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </a>
                        <a href="delete_pembelian_stok.php?id=<?= $row['id_pembelian_stok']; ?>" onclick="return confirm('Yakin ingin menghapus pembelian ini?')" class="btn btn-danger btn-sm">
                            <i class="fa-solid fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>

    </div>
</div>

</body>
</html>