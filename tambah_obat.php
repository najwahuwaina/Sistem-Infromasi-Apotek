<?php
include "koneksi_asif.php";

$error = "";
$success = "";

// Generate ID Obat Otomatis
$query_id = mysqli_query($koneksi, "SELECT MAX(id_obat) as max_id FROM obat");
$data_id = mysqli_fetch_assoc($query_id);
$id_obat_baru = $data_id['max_id'] ? $data_id['max_id'] + 1 : 1;

// Ambil data apoteker untuk dropdown
$query_apoteker = mysqli_query($koneksi, "SELECT id_apoteker, nama_apoteker FROM apoteker ORDER BY id_apoteker ASC");

if (isset($_POST['simpan'])) {
    // Validasi input
    $id_obat = mysqli_real_escape_string($koneksi, $_POST['id_obat']);
    $nama_obat = mysqli_real_escape_string($koneksi, $_POST['nama_obat']);
    $jenis_obat = mysqli_real_escape_string($koneksi, $_POST['jenis_obat']);
    $harga = mysqli_real_escape_string($koneksi, $_POST['harga']);
    $satuan = mysqli_real_escape_string($koneksi, $_POST['satuan']);
    $id_apoteker = mysqli_real_escape_string($koneksi, $_POST['id_apoteker']);
    
    // Cek apakah ID sudah ada (sebagai backup validation)
    $check = mysqli_query($koneksi, "SELECT * FROM obat WHERE id_obat='$id_obat'");
    if (mysqli_num_rows($check) > 0) {
        $error = "ID Obat sudah digunakan!";
    } else {
        $query = "INSERT INTO obat (id_obat, nama_obat, jenis_obat, harga, satuan, id_apoteker) 
                  VALUES ('$id_obat', '$nama_obat', '$jenis_obat', '$harga', '$satuan', '$id_apoteker')";
        
        if (mysqli_query($koneksi, $query)) {
            $success = "Data berhasil ditambahkan!";
            // Redirect setelah 1 detik
            header("refresh:1;url=tampil_obat.php");
        } else {
            $error = "Error: " . mysqli_error($koneksi);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Obat - Sistem Apotek</title>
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
            max-width: 700px;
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
        
        .form-header {
            text-align: center;
            margin-bottom: 35px;
            padding-bottom: 20px;
            border-bottom: 3px solid #1e88e5;
        }
        
        .form-header-icon {
            font-size: 3.5rem;
            color: #1565c0;
            margin-bottom: 15px;
        }
        
        .form-header h3 {
            color: #1565c0;
            font-weight: 700;
            margin-bottom: 10px;
            font-size: 2rem;
        }
        
        .form-header p {
            color: #666;
            font-size: 1rem;
            margin: 0;
        }
        
        .form-label {
            font-weight: 600;
            color: #333;
            margin-bottom: 10px;
            font-size: 0.95rem;
        }
        
        .form-label i {
            color: #1565c0;
            margin-right: 5px;
        }
        
        .form-control, .form-select {
            border: 2px solid #e3f2fd;
            border-radius: 10px;
            padding: 12px 15px;
            transition: all 0.3s ease;
            font-size: 0.95rem;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: #1e88e5;
            box-shadow: 0 0 0 0.2rem rgba(30, 136, 229, 0.15);
            background-color: #f8fcff;
        }
        
        .form-select {
            cursor: pointer;
            background-color: white;
        }
        
        .form-select option {
            padding: 10px;
        }
        
        .form-control:disabled {
            background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 50%, #90caf9 100%);
            color: #0d47a1;
            font-weight: 700;
            font-size: 1.1rem;
            border: 2px solid #64b5f6;
            cursor: not-allowed;
        }
        
        .form-control::placeholder {
            color: #999;
        }
        
        .icon-input {
            position: relative;
        }
        
        .icon-input i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #1565c0;
            z-index: 10;
            font-size: 1.1rem;
        }
        
        .icon-input .form-control, .icon-input .form-select {
            padding-left: 45px;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #1e88e5 0%, #1565c0 100%);
            border: none;
            padding: 14px 40px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(30, 136, 229, 0.4);
            width: 100%;
            margin-bottom: 12px;
            font-size: 1rem;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(30, 136, 229, 0.6);
            background: linear-gradient(135deg, #1565c0 0%, #0d47a1 100%);
        }
        
        .btn-secondary {
            background: linear-gradient(135deg, #78909c 0%, #546e7a 100%);
            border: none;
            padding: 14px 40px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(120, 144, 156, 0.3);
            width: 100%;
            font-size: 1rem;
            color: white;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }
        
        .btn-secondary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(120, 144, 156, 0.5);
            background: linear-gradient(135deg, #546e7a 0%, #37474f 100%);
            color: white;
        }
        
        .alert {
            border: none;
            border-radius: 15px;
            padding: 15px 20px;
            animation: slideIn 0.3s ease-out;
            margin-bottom: 25px;
            font-weight: 500;
        }
        
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        .alert-danger {
            background: linear-gradient(135deg, #ef5350 0%, #e53935 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(239, 83, 80, 0.3);
        }
        
        .alert-success {
            background: linear-gradient(135deg, #66bb6a 0%, #43a047 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(102, 187, 106, 0.3);
        }
        
        .alert i {
            margin-right: 8px;
            font-size: 1.1rem;
        }
        
        .mb-3 {
            margin-bottom: 20px !important;
        }
        
        .button-group {
            margin-top: 30px;
        }
        
        .footer-note {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px solid #e0e0e0;
            color: #666;
            font-size: 0.9rem;
        }
        
        .required-mark {
            color: #e53935;
            margin-left: 3px;
        }
        
        .auto-id-badge {
            display: inline-block;
            background: linear-gradient(135deg, #66bb6a 0%, #43a047 100%);
            color: white;
            padding: 6px 15px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            margin-left: 10px;
            box-shadow: 0 2px 8px rgba(102, 187, 106, 0.3);
        }
        
        .auto-id-badge i {
            margin-right: 5px;
        }
        
        .id-info-text {
            color: #43a047;
            font-size: 0.85rem;
            margin-top: 8px;
            font-weight: 500;
        }
        
        .id-info-text i {
            margin-right: 5px;
        }
        
        @media (max-width: 768px) {
            .form-container {
                padding: 30px 20px;
            }
            
            .form-header h3 {
                font-size: 1.5rem;
            }
            
            .form-header-icon {
                font-size: 2.5rem;
            }
        }
    </style>
</head>
<body>

<div class="container mt-4">
    <div class="form-container">
        <div class="form-header">
            <div class="form-header-icon">
                <i class="bi bi-capsule-pill"></i>
            </div>
            <h3>Tambah Data Obat</h3>
            <p>Lengkapi form di bawah ini untuk menambah data obat baru</p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-triangle-fill"></i> <?= $error; ?>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success">
                <i class="bi bi-check-circle-fill"></i> <?= $success; ?> Redirecting...
            </div>
        <?php endif; ?>

        <form method="post">
            <div class="mb-3">
                <label class="form-label">
                    <i class="bi bi-hash"></i> ID Obat
                    <span class="auto-id-badge">
                        <i class="bi bi-lightning-charge-fill"></i>Auto Generate
                    </span>
                </label>
                <div class="icon-input">
                    <i class="bi bi-123"></i>
                    <input type="number" name="id_obat" value="<?= $id_obat_baru; ?>" class="form-control" readonly>
                </div>
                <div class="id-info-text">
                    <i class="bi bi-info-circle-fill"></i> ID ini dibuat secara otomatis oleh sistem
                </div>
            </div>
            
            <div class="mb-3">
                <label class="form-label">
                    <i class="bi bi-capsule"></i> Nama Obat<span class="required-mark">*</span>
                </label>
                <div class="icon-input">
                    <i class="bi bi-card-text"></i>
                    <input type="text" name="nama_obat" class="form-control" placeholder="Masukkan Nama Obat" required>
                </div>
            </div>
            
            <div class="mb-3">
                <label class="form-label">
                    <i class="bi bi-tags"></i> Jenis Obat
                </label>
                <div class="icon-input">
                    <i class="bi bi-tag"></i>
                    <input type="text" name="jenis_obat" class="form-control" placeholder="Contoh: Tablet, Sirup, Kapsul">
                </div>
            </div>
            
            <div class="mb-3">
                <label class="form-label">
                    <i class="bi bi-currency-dollar"></i> Harga
                </label>
                <div class="icon-input">
                    <i class="bi bi-cash-coin"></i>
                    <input type="number" step="0.01" name="harga" class="form-control" placeholder="Masukkan Harga">
                </div>
            </div>
            
            <div class="mb-3">
                <label class="form-label">
                    <i class="bi bi-box"></i> Satuan
                </label>
                <div class="icon-input">
                    <i class="bi bi-boxes"></i>
                    <input type="text" name="satuan" class="form-control" placeholder="Contoh: Strip, Botol, Box">
                </div>
            </div>
            
            <div class="mb-3">
                <label class="form-label">
                    <i class="bi bi-person-badge"></i> Apoteker<span class="required-mark">*</span>
                </label>
                <div class="icon-input">
                    <i class="bi bi-person"></i>
                    <select name="id_apoteker" class="form-select" required>
                        <option value="" selected disabled>-- Pilih Apoteker --</option>
                        <?php while($apoteker = mysqli_fetch_assoc($query_apoteker)): ?>
                            <option value="<?= $apoteker['id_apoteker']; ?>">
                                <?= $apoteker['id_apoteker']; ?> - <?= $apoteker['nama_apoteker']; ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
            </div>

            <div class="button-group">
                <button type="submit" name="simpan" class="btn btn-primary">
                    <i class="bi bi-save"></i> Simpan Data
                </button>
                <a href="tampil_obat.php" class="btn btn-secondary">
                    <i class="bi bi-arrow-left-circle"></i> Kembali ke Daftar Obat
                </a>
            </div>
        </form>

        <div class="footer-note">
            <p><i class="bi bi-info-circle"></i> Field yang ditandai dengan <span class="required-mark">*</span> wajib diisi</p>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>