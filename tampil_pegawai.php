<?php
include "koneksiNadia_pegawai.php";

// Ambil data pegawai
$pegawai = tampil("SELECT * FROM pegawai ORDER BY id_pegawai DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pegawai - Apotek</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    
    <style>
        :root {
            --pink-primary: #ec4899;
            --pink-secondary: #f472b6;
            --pink-light: #fce7f3;
            --pink-dark: #be185d;
        }
        
        body {
            background: linear-gradient(135deg, #fce7f3 0%, #ffffff 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .navbar {
            background: linear-gradient(135deg, var(--pink-primary) 0%, var(--pink-dark) 100%);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 8px 16px rgba(236, 72, 153, 0.1);
            transition: transform 0.3s ease;
        }
        
        .card:hover {
            transform: translateY(-5px);
        }
        
        .card-header {
            background: linear-gradient(135deg, var(--pink-primary) 0%, var(--pink-secondary) 100%);
            color: white;
            border-radius: 15px 15px 0 0 !important;
            padding: 1.5rem;
        }
        
        .btn-pink {
            background: linear-gradient(135deg, var(--pink-primary) 0%, var(--pink-secondary) 100%);
            border: none;
            color: white;
            transition: all 0.3s ease;
        }
        
        .btn-pink:hover {
            background: linear-gradient(135deg, var(--pink-dark) 0%, var(--pink-primary) 100%);
            color: white;
            transform: scale(1.05);
        }
        
        .table thead {
            background-color: var(--pink-light);
            color: var(--pink-dark);
        }
        
        .table tbody tr:hover {
            background-color: var(--pink-light);
            transition: background-color 0.3s ease;
        }
        
        .badge-pink {
            background-color: var(--pink-primary);
        }
        
        .stats-card {
            background: linear-gradient(135deg, var(--pink-primary) 0%, var(--pink-secondary) 100%);
            color: white;
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
        }
        
        .stats-icon {
            font-size: 3rem;
            opacity: 0.8;
        }
        
        .btn-action {
            margin: 0 2px;
            padding: 5px 10px;
            font-size: 0.875rem;
        }
        
        .search-box {
            border-radius: 25px;
            border: 2px solid var(--pink-secondary);
            padding: 10px 20px;
        }
        
        .search-box:focus {
            border-color: var(--pink-primary);
            box-shadow: 0 0 0 0.2rem rgba(236, 72, 153, 0.25);
        }
    </style>
</head>
<body>
    
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="tampil_pegawai.php">
                <i class="bi bi-heart-pulse-fill"></i> Apotek 
            </a>
        </div>
    </nav>

    <div class="container-fluid px-4 py-4">
        
        <!-- Stats Card -->
        <div class="row">
            <div class="col-md-4">
                <div class="stats-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-1">Total Pegawai</h6>
                            <h2 class="mb-0"><?= count($pegawai) ?></h2>
                        </div>
                        <i class="bi bi-people-fill stats-icon"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stats-card" style="background: linear-gradient(135deg, #a855f7 0%, #c084fc 100%);">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-1">Data Aktif</h6>
                            <h2 class="mb-0"><?= count($pegawai) ?></h2>
                        </div>
                        <i class="bi bi-check-circle-fill stats-icon"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stats-card" style="background: linear-gradient(135deg, #ec4899 0%, #be185d 100%);">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-1">Database</h6>
                            <h2 class="mb-0">Apotek</h2>
                        </div>
                        <i class="bi bi-database-fill stats-icon"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Card -->
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="bi bi-clipboard-data"></i> Data Pegawai
                    </h4>
                    <a href="tambah_pegawai.php" class="btn btn-light">
                        <i class="bi bi-plus-circle"></i> Tambah Pegawai
                    </a>
                </div>
            </div>
            <div class="card-body">
                
                <!-- Search & Filter -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <input type="text" class="form-control search-box" id="searchInput" placeholder="🔍 Cari pegawai...">
                    </div>
                    <div class="col-md-6 text-end">
                        <span class="badge badge-pink p-2">
                            <i class="bi bi-person-check"></i> <?= count($pegawai) ?> Pegawai Terdaftar
                        </span>
                    </div>
                </div>

                <!-- Table -->
                <div class="table-responsive">
                    <table class="table table-hover align-middle" id="pegawaiTable">
                        <thead>
                            <tr>
                                <th width="5%">No</th>
                                <th width="12%">ID Pegawai</th>
                                <th width="20%">Nama Pegawai</th>
                                <th width="10%">Jenis Kelamin</th>
                                <th width="15%">No. Telp</th>
                                <th width="23%">Alamat</th>
                                <th width="15%" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($pegawai)): ?>
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <i class="bi bi-inbox" style="font-size: 3rem; color: var(--pink-secondary);"></i>
                                        <p class="mt-3 text-muted">Belum ada data pegawai</p>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php $no = 1; ?>
                                <?php foreach ($pegawai as $row): ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><strong><?= htmlspecialchars($row['id_pegawai']) ?></strong></td>
                                        <td><?= htmlspecialchars($row['nama_pegawai']) ?></td>
                                        <td>
                                            <?php if ($row['jenis_kelamin'] == 'L'): ?>
                                                <span class="badge bg-primary">
                                                    <i class="bi bi-gender-male"></i> Laki-laki
                                                </span>
                                            <?php else: ?>
                                                <span class="badge bg-danger">
                                                    <i class="bi bi-gender-female"></i> Perempuan
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= htmlspecialchars($row['no_telp']) ?></td>
                                        <td><?= htmlspecialchars($row['alamat']) ?></td>
                                        <td class="text-center">
                                            <a href="edit_pegawai.php?id=<?= $row['id_pegawai'] ?>" class="btn btn-warning btn-sm btn-action" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <a href="delete_pegawai.php?id=<?= $row['id_pegawai'] ?>" class="btn btn-danger btn-sm btn-action" title="Delete" onclick="return confirm('Yakin ingin menghapus data ini?')">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Search Functionality -->
    <script>
        document.getElementById('searchInput').addEventListener('keyup', function() {
            let filter = this.value.toLowerCase();
            let rows = document.querySelectorAll('#pegawaiTable tbody tr');
            
            rows.forEach(row => {
                let text = row.textContent.toLowerCase();
                row.style.display = text.includes(filter) ? '' : 'none';
            });
        });
    </script>
</body>
</html>