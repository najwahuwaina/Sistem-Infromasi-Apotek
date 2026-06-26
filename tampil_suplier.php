<?php
include "koneksi.php";
$result = mysqli_query($koneksi, "SELECT * FROM suplier ORDER BY id_suplier ASC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Suplier</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background: #f3f6ff;
            font-family: 'Segoe UI', sans-serif;
        }
        .header-app {
            background: linear-gradient(90deg, #4b7bec, #3867d6);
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
            background: #4b7bec !important;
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
    </style>
</head>
<body>

<div class="header-app text-center">
    <h2><i class="fa-solid fa-truck"></i> Data Suplier</h2>
    <p class="m-0">Aplikasi Apotek — Manajemen Data Suplier</p>
</div>

<div class="container">

    <div class="card p-4 card-custom">

        <div class="d-flex justify-content-between mb-3">
            <h4><i class="fa-solid fa-table-list"></i> Tabel Suplier</h4>
            <a href="tambah_suplier.php" class="btn btn-add">
                <i class="fa-solid fa-plus"></i> Tambah Data
            </a>
        </div>

        <table class="table table-hover table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>ID Suplier</th>
                    <th>Nama Suplier</th>
                    <th>Alamat</th>
                    <th>No Telepon</th>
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
                    <td><?= $row['id_suplier']; ?></td>
                    <td><?= $row['nama_suplier']; ?></td>
                    <td><?= $row['alamat_suplier']; ?></td>
                    <td><?= $row['no_telepon']; ?></td>
                    <td>
                        <a href="edit_suplier.php?id=<?= $row['id_suplier']; ?>" class="btn btn-warning btn-sm">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </a>
                        <a href="delete_suplier.php?id=<?= $row['id_suplier']; ?>" onclick="return confirm('Yakin ingin menghapus?')" class="btn btn-danger btn-sm">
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