<?php
include "koneksiNadia_penggajian.php";

$id = $_GET['id'];
$data = tampil("SELECT * FROM penggajian WHERE id_gaji='$id'")[0];

// Ambil data pegawai untuk dropdown
$pegawai = tampil("SELECT id_pegawai, nama_pegawai FROM pegawai ORDER BY nama_pegawai ASC");

if (isset($_POST['update'])) {
    if (edit_penggajian($_POST)) {
        echo "<script>
                alert('✅ Data penggajian berhasil diupdate!');
                window.location='tampil_penggajian.php';
              </script>";
        exit;
    } else {
        echo "<script>
                alert('❌ Gagal mengupdate data!');
              </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Penggajian - Apotek</title>
    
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
            padding: 12px 30px;
            font-weight: 600;
        }
        
        .btn-pink:hover {
            background: linear-gradient(135deg, var(--pink-dark) 0%, var(--pink-primary) 100%);
            color: white;
            transform: scale(1.05);
        }
        
        .form-label {
            color: var(--pink-dark);
            font-weight: 600;
            margin-bottom: 8px;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--pink-primary);
            box-shadow: 0 0 0 0.2rem rgba(236, 72, 153, 0.25);
        }
        
        .form-control, .form-select {
            border-radius: 10px;
            border: 2px solid #e5e7eb;
            padding: 10px 15px;
        }
        
        .btn-outline-secondary {
            border: 2px solid #6b7280;
            border-radius: 10px;
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-outline-secondary:hover {
            background-color: #6b7280;
            transform: scale(1.05);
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

    <div class="container mt-5">
        <div class="card col-lg-6 mx-auto">
            <div class="card-header">
                <h4 class="mb-0">
                    <i class="bi bi-pencil-square"></i> Edit Data Penggajian
                </h4>
            </div>
            <div class="card-body p-4">
                <form method="post">
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="bi bi-card-text"></i> ID Gaji
                        </label>
                        <input type="text" name="id_gaji" class="form-control bg-light" 
                               value="<?= htmlspecialchars($data['id_gaji']); ?>" readonly>
                        <small class="text-muted"><i class="bi bi-lock"></i> ID tidak dapat diubah</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            <i class="bi bi-calendar"></i> Tanggal Penggajian
                        </label>
                        <input type="date" name="tgl_penggajian" class="form-control" 
                               value="<?= htmlspecialchars($data['tgl_penggajian']); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            <i class="bi bi-person"></i> Pegawai
                        </label>
                        <select name="id_pegawai" class="form-select" required>
                            <option value="">-- Pilih Pegawai --</option>
                            <?php foreach ($pegawai as $p): ?>
                                <option value="<?= htmlspecialchars($p['id_pegawai']); ?>"
                                    <?= $data['id_pegawai'] == $p['id_pegawai'] ? 'selected' : ''; ?>>
                                    <?= htmlspecialchars($p['id_pegawai']); ?> - <?= htmlspecialchars($p['nama_pegawai']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">
                            <i class="bi bi-cash-stack"></i> Gaji
                        </label>
                        <input type="number" name="gaji" class="form-control" 
                               value="<?= htmlspecialchars($data['gaji']); ?>" 
                               placeholder="Contoh: 3000000" required>
                        <small class="text-muted"><i class="bi bi-info-circle"></i> Masukkan nominal tanpa titik atau koma</small>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-pink btn-lg" name="update">
                            <i class="bi bi-check-circle"></i> Update Data
                        </button>
                        <a href="tampil_penggajian.php" class="btn btn-outline-secondary btn-lg">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>