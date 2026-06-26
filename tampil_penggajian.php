<?php
include "koneksiNadia_penggajian.php";

// Ambil data penggajian dengan JOIN ke tabel pegawai
$penggajian = tampil("SELECT p.id_gaji, p.tgl_penggajian, p.gaji, p.id_pegawai, pg.nama_pegawai 
                          FROM penggajian p 
                          LEFT JOIN pegawai pg ON p.id_pegawai = pg.id_pegawai 
                          ORDER BY p.id_gaji DESC");

// Hitung total gaji
$total_gaji = 0;
foreach ($penggajian as $row) {
    $total_gaji += $row['gaji'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Penggajian - Apotek</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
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
            font-family: 'Segoe UI', sans-serif; 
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
        }
        .btn-pink:hover { 
            background: var(--pink-dark); 
            color: white; 
        }
        .table thead { 
            background-color: var(--pink-light); 
            color: var(--pink-dark); 
        }
        .table tbody tr:hover {
            background-color: var(--pink-light);
            transition: background-color 0.3s ease;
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
        .stats-card {
            background: linear-gradient(135deg, var(--pink-primary) 0%, var(--pink-secondary) 100%);
            color: white;
            border-radius: 15px;
            padding: 2rem;
        }
        .stats-icon {
            font-size: 3rem;
            opacity: 0.8;
        }
    </style>
</head>
<body>
    
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="tampil_penggajian.php">
                <i class="bi bi-heart-pulse-fill"></i> Apotek
            </a>
        </div>
    </nav>

    <div class="container-fluid px-4 py-4">
        
        <!-- Stats Card -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="stats-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-1">Total Pengeluaran Gaji</h6>
                            <h2 class="mb-0">Rp <?= number_format($total_gaji, 0, ',', '.'); ?></h2>
                        </div>
                        <i class="bi bi-cash-stack stats-icon"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stats-card" style="background: linear-gradient(135deg, #a855f7 0%, #c084fc 100%);">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-1">Total Transaksi</h6>
                            <h2 class="mb-0"><?= count($penggajian) ?></h2>
                        </div>
                        <i class="bi bi-receipt stats-icon"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Card -->
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="bi bi-cash-coin"></i> Data Penggajian Pegawai
                    </h4>
                    <div>
                        <a href="laporan_penggajian.php" class="btn btn-warning me-2">
                            <i class="bi bi-file-earmark-pdf"></i> Laporan Penggajian
                        </a>
                        <a href="tambah_penggajian.php" class="btn btn-light">
                            <i class="bi bi-plus-circle"></i> Tambah Penggajian
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                
                <!-- Search -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <input type="text" class="form-control search-box" id="searchInput" placeholder="🔍 Cari penggajian...">
                    </div>
                    <div class="col-md-6 text-end">
                        <span class="badge bg-primary p-2">
                            <i class="bi bi-list-check"></i> <?= count($penggajian) ?> Data Penggajian
                        </span>
                    </div>
                </div>

                <!-- Table -->
                <div class="table-responsive">
                    <table class="table table-hover align-middle" id="payrollTable">
                        <thead>
                            <tr>
                                <th width="5%">No</th>
                                <th width="10%">ID Gaji</th>
                                <th width="12%">Tanggal</th>
                                <th width="20%">Nama Pegawai</th>
                                <th width="12%">ID Pegawai</th>
                                <th width="15%">Gaji Bruto</th>
                                <th width="12%" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($penggajian)): ?>
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <i class="bi bi-inbox" style="font-size: 3rem; color: var(--pink-secondary);"></i>
                                        <p class="mt-3 text-muted">Belum ada data penggajian</p>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php $no = 1; ?>
                                <?php foreach ($penggajian as $row): ?>
                                    <tr>
                                        <td><?= $no++; ?></td>
                                        <td><span class="badge bg-secondary"><?= htmlspecialchars($row['id_gaji']); ?></span></td>
                                        <td><?= date('d/m/Y', strtotime($row['tgl_penggajian'])); ?></td>
                                        <td><strong><?= htmlspecialchars($row['nama_pegawai']); ?></strong></td>
                                        <td><?= htmlspecialchars($row['id_pegawai']); ?></td>
                                        <td><span class="text-success fw-bold">Rp <?= number_format($row['gaji'], 0, ',', '.'); ?></span></td>
                                        <td class="text-center">
                                            <a href="edit_penggajian.php?id=<?= $row['id_gaji']; ?>" class="btn btn-warning btn-sm" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <a href="delete_penggajian.php?id=<?= $row['id_gaji']; ?>" class="btn btn-danger btn-sm" title="Delete" onclick="return confirm('Yakin ingin menghapus data penggajian ini?')">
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('searchInput').addEventListener('keyup', function() {
            let filter = this.value.toLowerCase();
            let rows = document.querySelectorAll('#payrollTable tbody tr');
            
            rows.forEach(row => {
                let text = row.textContent.toLowerCase();
                row.style.display = text.includes(filter) ? '' : 'none';
            });
        });
    </script>
</body>
</html>