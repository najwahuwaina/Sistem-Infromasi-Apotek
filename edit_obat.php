<?php
include "koneksi_asif.php";

// Validasi apakah parameter ID ada
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("<script>alert('ID Obat tidak valid!'); window.location='tampil_obat.php';</script>");
}

$id = mysqli_real_escape_string($koneksi, $_GET['id']);

// Ambil data obat
$query = mysqli_query($koneksi, "SELECT * FROM obat WHERE id_obat='$id'");

// Cek apakah data ditemukan
if (mysqli_num_rows($query) == 0) {
    die("<script>alert('Data obat tidak ditemukan!'); window.location='tampil_obat.php';</script>");
}

$data = mysqli_fetch_assoc($query);

if (isset($_POST['update'])) {
    $nama_obat = mysqli_real_escape_string($koneksi, $_POST['nama_obat']);
    $jenis_obat = mysqli_real_escape_string($koneksi, $_POST['jenis_obat']);
    $harga = mysqli_real_escape_string($koneksi, $_POST['harga']);
    $satuan = mysqli_real_escape_string($koneksi, $_POST['satuan']);
    $id_apoteker = mysqli_real_escape_string($koneksi, $_POST['id_apoteker']);
    
    $update = mysqli_query($koneksi, "UPDATE obat SET
        nama_obat='$nama_obat',
        jenis_obat='$jenis_obat',
        harga='$harga',
        satuan='$satuan',
        id_apoteker='$id_apoteker'
        WHERE id_obat='$id'
    ");

    if ($update) {
        echo "<script>alert('Data berhasil diupdate!'); window.location='tampil_obat.php';</script>";
    } else {
        echo "<script>alert('Gagal mengupdate data: " . mysqli_error($koneksi) . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Obat</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            min-height: 100vh;
            padding: 40px 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .form-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            padding: 40px;
            max-width: 600px;
            margin: 0 auto;
            animation: slideUp 0.5s ease-out;
        }
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        h3 {
            color: #1565c0;
            font-weight: 700;
            margin-bottom: 10px;
            text-align: center;
        }
        .subtitle {
            text-align: center;
            color: #999;
            margin-bottom: 30px;
            font-size: 0.9rem;
        }
        .form-label {
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
            font-size: 0.9rem;
        }
        .form-control {
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            padding: 12px 15px;
            transition: all 0.3s ease;
            font-size: 0.95rem;
        }
        .form-control:focus {
            border-color: #1e88e5;
            box-shadow: 0 0 0 0.2rem rgba(30, 136, 229, 0.15);
        }
        .form-control:disabled {
            background: #f5f8fa;
            border: 2px solid #e1e8ed;
            color: #1565c0;
            font-weight: 600;
            cursor: not-allowed;
        }
        .btn-primary {
            background: linear-gradient(135deg, #1e88e5 0%, #1565c0 100%);
            border: none;
            padding: 12px 40px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(30, 136, 229, 0.4);
            width: 100%;
            margin-bottom: 10px;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(30, 136, 229, 0.6);
        }
        .btn-secondary {
            background: linear-gradient(135deg, #546e7a 0%, #37474f 100%);
            border: none;
            padding: 12px 40px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(84, 110, 122, 0.3);
            width: 100%;
        }
        .btn-secondary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(84, 110, 122, 0.5);
        }
        .icon-input {
            position: relative;
        }
        .icon-input i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #1e88e5;
            z-index: 10;
        }
        .icon-input .form-control {
            padding-left: 45px;
        }
        .form-header {
            text-align: center;
            margin-bottom: 35px;
        }
        .form-header i {
            font-size: 3rem;
            color: #1e88e5;
            margin-bottom: 10px;
        }
        .id-info-box {
            background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 50%, #90caf9 100%);
            border-left: 4px solid #1e88e5;
            border-radius: 10px;
            padding: 15px 20px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .id-info-box i {
            font-size: 2rem;
            color: #1565c0;
        }
        .id-info-content {
            flex: 1;
        }
        .id-info-label {
            font-size: 0.75rem;
            color: #1565c0;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 2px;
        }
        .id-info-value {
            font-size: 1.5rem;
            color: #0d47a1;
            font-weight: 700;
            line-height: 1;
        }
    </style>
</head>
<body>

<div class="container mt-4">
    <div class="form-container">
        <div class="form-header">
            <i class="bi bi-pencil-square"></i>
            <h3>Edit Data Obat</h3>
            <p class="subtitle">Perbarui informasi obat yang diperlukan</p>
        </div>

        <!-- ID Display Box -->
        <div class="id-info-box">
            <i class="bi bi-shield-check"></i>
            <div class="id-info-content">
                <div class="id-info-label">ID Obat</div>
                <div class="id-info-value"><?= htmlspecialchars($data['id_obat']); ?></div>
            </div>
            <i class="bi bi-lock-fill" style="font-size: 1.5rem; opacity: 0.5;"></i>
        </div>

        <form method="post">
            <div class="mb-3">
                <label class="form-label"><i class="bi bi-capsule"></i> Nama Obat</label>
                <div class="icon-input">
                    <i class="bi bi-card-text"></i>
                    <input type="text" name="nama_obat" value="<?= htmlspecialchars($data['nama_obat']); ?>" class="form-control" required>
                </div>
            </div>
            
            <div class="mb-3">
                <label class="form-label"><i class="bi bi-tags"></i> Jenis Obat</label>
                <div class="icon-input">
                    <i class="bi bi-tag"></i>
                    <input type="text" name="jenis_obat" value="<?= htmlspecialchars($data['jenis_obat']); ?>" class="form-control">
                </div>
            </div>
            
            <div class="mb-3">
                <label class="form-label"><i class="bi bi-currency-dollar"></i> Harga</label>
                <div class="icon-input">
                    <i class="bi bi-cash-coin"></i>
                    <input type="number" step="0.01" name="harga" value="<?= htmlspecialchars($data['harga']); ?>" class="form-control">
                </div>
            </div>
            
            <div class="mb-3">
                <label class="form-label"><i class="bi bi-box"></i> Satuan</label>
                <div class="icon-input">
                    <i class="bi bi-boxes"></i>
                    <input type="text" name="satuan" value="<?= htmlspecialchars($data['satuan']); ?>" class="form-control">
                </div>
            </div>
            
            <div class="mb-4">
                <label class="form-label"><i class="bi bi-person-badge"></i> ID Apoteker</label>
                <div class="icon-input">
                    <i class="bi bi-person"></i>
                    <input type="number" name="id_apoteker" value="<?= htmlspecialchars($data['id_apoteker']); ?>" class="form-control" disabled>
                    <input type="hidden" name="id_apoteker" value="<?= htmlspecialchars($data['id_apoteker']); ?>">
                </div>
                <small class="text-muted">ID Apoteker tidak dapat diubah</small>
            </div>

            <button type="submit" name="update" class="btn btn-primary">
                <i class="bi bi-check-circle"></i> Update Data
            </button>
            <a href="tampil_obat.php" class="btn btn-secondary">
                <i class="bi bi-arrow-left-circle"></i> Kembali
            </a>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>