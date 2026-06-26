<?php
include "koneksiNadia_pegawai.php";

// Generate ID Pegawai Otomatis
$query = "SELECT id_pegawai FROM pegawai ORDER BY id_pegawai DESC LIMIT 1";
$result = mysqli_query($koneksi, $query);

if (mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $lastId = $row['id_pegawai'];
    
    // Ambil angka dari ID terakhir (misal: PG001 -> 001)
    $number = (int) substr($lastId, 3);
    $newNumber = $number + 1;
    
    // Format ID baru (misal: PGW002)
    $newId = "PG" . str_pad($newNumber, 3, "0", STR_PAD_LEFT);
} else {
    // Jika belum ada data, mulai dari PG001
    $newId = "PG001";
}

if (isset($_POST['simpan'])) {
    if (tambah_pegawai($_POST)) {
        echo "<script>
                alert('Data Pegawai Berhasil Ditambahkan!');
                window.location='tampil_pegawai.php';
              </script>";
        exit;
    } else {
        echo "<script>
                alert('Gagal menambahkan data!');
              </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pegawai - Apotek</title>
    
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
    
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="tampil_pegawai.php">
                <i class="bi bi-heart-pulse-fill"></i> Apotek Management
            </a>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="card col-lg-6 mx-auto">
            <div class="card-header">
                <h4 class="mb-0">
                    <i class="bi bi-person-plus-fill"></i> Tambah Pegawai Baru
                </h4>
            </div>
            <div class="card-body p-4">
                <form method="post">
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="bi bi-card-text"></i> ID Pegawai
                        </label>
                        <input type="text" name="id_pegawai" class="form-control bg-light" value="<?= $newId ?>" readonly>
                        <small class="text-muted"><i class="bi bi-info-circle"></i> ID otomatis ter-generate</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            <i class="bi bi-person"></i> Nama Pegawai
                        </label>
                        <input type="text" name="nama_pegawai" class="form-control" placeholder="Masukkan Nama Lengkap" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            <i class="bi bi-gender-ambiguous"></i> Jenis Kelamin
                        </label>
                        <select name="jenis_kelamin" class="form-select" required>
                            <option value="">-- Pilih Jenis Kelamin --</option>
                            <option value="L">Laki-laki</option>
                            <option value="P">Perempuan</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            <i class="bi bi-telephone"></i> No Telepon
                        </label>
                        <input type="text" name="no_telp" class="form-control" placeholder="Contoh: 081234567890">
                    </div>

                    <div class="mb-4">
                        <label class="form-label">
                            <i class="bi bi-geo-alt"></i> Alamat
                        </label>
                        <textarea name="alamat" class="form-control" rows="3" placeholder="Masukkan Alamat Lengkap"></textarea>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-pink btn-lg" name="simpan">
                            <i class="bi bi-save"></i> Simpan Data
                        </button>
                        <a href="tampil_pegawai.php" class="btn btn-outline-secondary btn-lg">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>