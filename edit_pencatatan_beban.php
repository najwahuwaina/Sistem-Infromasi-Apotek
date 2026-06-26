<?php
include "koneksi_asif.php";

// Cek apakah ada parameter ID
if (!isset($_GET['id'])) {
    header("Location: tampil_pencatatan_beban.php");
    exit;
}

$id = mysqli_real_escape_string($koneksi, $_GET['id']);
$error = "";
$success = "";

// Ambil data berdasarkan ID
$query = mysqli_query($koneksi, "SELECT * FROM pencatatan_beban WHERE id_beban='$id'");

// Cek apakah data ditemukan
if (mysqli_num_rows($query) == 0) {
    header("Location: tampil_pencatatan_beban.php?msg=notfound");
    exit;
}

$data = mysqli_fetch_assoc($query);

// Ambil data pegawai untuk dropdown
$query_pegawai = mysqli_query($koneksi, "SELECT id_pegawai, nama_pegawai FROM pegawai ORDER BY nama_pegawai");

// Ambil data akun untuk dropdown
$query_akun = mysqli_query($koneksi, "SELECT kode_akun, nama_akun FROM akun WHERE header_akun='Beban' AND nama_akun LIKE '%Operasional%' ORDER BY kode_akun");

// Proses update data
if (isset($_POST['update'])) {
    $tanggal_beban = mysqli_real_escape_string($koneksi, $_POST['tgl']);
    $nama_beban = mysqli_real_escape_string($koneksi, $_POST['nama_beban']);
    $nominal_beban = mysqli_real_escape_string($koneksi, $_POST['nominal']);
    $keterangan = mysqli_real_escape_string($koneksi, $_POST['keterangan']);
    $id_pegawai = mysqli_real_escape_string($koneksi, $_POST['id_pegawai']);
    $kode_akun = mysqli_real_escape_string($koneksi, $_POST['kode_akun']);
    
    // Validasi
    if (empty($tanggal_beban)) {
        $error = "Tanggal beban harus diisi!";
    } elseif (empty($nama_beban)) {
        $error = "Nama beban harus diisi!";
    } elseif (empty($nominal_beban) || $nominal_beban <= 0) {
        $error = "Nominal beban harus lebih dari 0!";
    } else {
        $update_query = "UPDATE pencatatan_beban SET
            tgl='$tanggal_beban',
            nama_beban='$nama_beban',
            nominal='$nominal_beban',
            keterangan='$keterangan',
            id_pegawai=" . ($id_pegawai ? "'$id_pegawai'" : "NULL") . ",
            kode_akun=" . ($kode_akun ? "'$kode_akun'" : "NULL") . "
            WHERE id_beban='$id'
        ";
        
        if (mysqli_query($koneksi, $update_query)) {
            $success = "Data berhasil diupdate!";
            header("refresh:1;url=tampil_pencatatan_beban.php");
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
    <title>Edit Pencatatan Beban</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        :root {
            --primary-color: #1e88e5;
            --primary-dark: #1565c0;
            --accent-color: #00acc1;
            --accent-dark: #00838f;
            --card-bg: white;
        }
        
        body {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 15px;
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
        }
        
        .card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            background-color: var(--card-bg);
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

        .card-header {
            background: linear-gradient(135deg, #1e88e5 0%, #1565c0 100%);
            color: white;
            padding: 30px 25px;
            text-align: center;
            border-bottom: none;
        }
        
        .card-header h2 {
            font-weight: 700;
            margin-bottom: 8px;
        }
        
        .card-header p {
            opacity: 0.95;
            font-size: 0.9rem;
        }

        .id-badge {
            display: inline-block;
            background: linear-gradient(135deg, #00acc1 0%, #00838f 100%);
            color: white;
            padding: 8px 20px;
            border-radius: 50px;
            font-weight: 600;
            margin-top: 10px;
            box-shadow: 0 3px 10px rgba(0, 172, 193, 0.4);
        }
        
        .form-floating input:focus, .form-floating textarea:focus, 
        .form-floating input:not(:placeholder-shown), .form-floating textarea:not(:placeholder-shown) {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(30, 136, 229, 0.15);
        }
        
        .form-control, .form-select {
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            transition: all 0.3s ease;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(30, 136, 229, 0.15);
        }

        .form-control:disabled {
            background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
            color: #1565c0;
            font-weight: 600;
        }
        
        .form-select {
            height: calc(3.5rem + 2px);
        }

        .btn-update {
            background: linear-gradient(135deg, #00acc1 0%, #00838f 100%);
            border: none;
            color: white;
            font-weight: 600;
            padding: 12px 30px;
            border-radius: 50px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 172, 193, 0.4);
        }
        .btn-update:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 172, 193, 0.6);
            color: white;
        }
        
        .btn-kembali {
            background: linear-gradient(135deg, #546e7a 0%, #37474f 100%);
            border: none;
            color: white;
            font-weight: 600;
            padding: 12px 30px;
            border-radius: 50px;
            transition: all 0.3s ease;
        }
        .btn-kembali:hover {
            transform: translateY(-2px);
            color: white;
        }
        
        .btn-laporan {
            background: linear-gradient(135deg, #0288d1 0%, #0277bd 100%);
            border: none;
            color: white;
            font-weight: 500;
            border-radius: 20px;
            transition: all 0.3s ease;
        }
        .btn-laporan:hover {
            background: linear-gradient(135deg, #0277bd 0%, #01579b 100%);
            color: white;
            transform: translateY(-2px);
        }
        
        .quick-links {
            background: linear-gradient(135deg, #e1f5fe 0%, #b3e5fc 100%);
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        .quick-links a {
            margin: 0 5px;
        }
        
        .btn-outline-primary {
            color: #1565c0;
            border-color: #1565c0;
            border-radius: 20px;
            transition: all 0.3s ease;
        }
        .btn-outline-primary:hover {
            background: #1565c0;
            border-color: #1565c0;
            color: white;
            transform: translateY(-2px);
        }
        
        label.form-label {
            font-weight: 600;
            color: #01579b;
        }
        
        .form-floating > label {
            color: #666;
        }
        
        .text-danger {
            color: #0277bd !important;
        }

        .alert {
            border: none;
            border-radius: 15px;
            padding: 15px 20px;
            animation: slideIn 0.3s ease-out;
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
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
            color: white;
        }
        
        .alert-success {
            background: linear-gradient(135deg, #00acc1 0%, #00838f 100%);
            color: white;
        }

        .info-box {
            background: #e3f2fd;
            border-left: 4px solid #1e88e5;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .info-box i {
            color: #1e88e5;
            margin-right: 8px;
        }
    </style>
</head>
<body>

<div class="form-container w-100" style="max-width: 750px;">
    <div class="card">
        <div class="card-header">
            <h2 class="mb-0">
                <i class="bi bi-pencil-square me-2"></i> Edit Pencatatan Beban Perusahaan
            </h2>
            <p class="mb-0 fs-6 mt-1">Perbarui informasi beban operasional yang diperlukan</p>
            <span class="id-badge">
                <i class="bi bi-hash"></i> ID Beban: <?= htmlspecialchars($data['id_beban']); ?>
            </span>
        </div>
        
        <div class="card-body p-4 p-lg-5">
            <!-- Quick Links -->
            <div class="quick-links text-center">
                <small class="text-muted fw-bold">Menu Cepat:</small>
                <a href="tampil_pencatatan_beban.php" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-list-ul"></i> Data Beban
                </a>
                <a href="laporan_pencatatan_beban.php" class="btn btn-sm btn-laporan">
                    <i class="bi bi-file-earmark-bar-graph"></i> Laporan
                </a>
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

            <div class="info-box">
                <i class="bi bi-info-circle-fill"></i>
                <small><strong>Catatan:</strong> ID Beban tidak dapat diubah. Pastikan data yang Anda masukkan sudah benar sebelum menyimpan.</small>
            </div>
            
            <form method="post" class="row g-4">
                
                <div class="col-md-4">
                    <div class="form-floating">
                        <input type="text" class="form-control" id="id_beban" value="<?= htmlspecialchars($data['id_beban']); ?>" disabled>
                        <label for="id_beban" class="form-label">ID Beban</label>
                    </div>
                </div>
                <div class="col-md-8">
                    <div class="form-floating">
                        <input type="text" class="form-control" id="nama_beban" name="nama_beban" value="<?= htmlspecialchars($data['nama_beban']); ?>" placeholder="Biaya Listrik Bulanan" required>
                        <label for="nama_beban" class="form-label">Nama Beban <span class="text-danger">*</span></label>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-floating">
                        <input type="date" class="form-control" id="tgl" name="tgl" value="<?= $data['tgl']; ?>" required>
                        <label for="tgl" class="form-label">Tanggal Transaksi <span class="text-danger">*</span></label>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-floating">
                        <input type="number" step="0.01" class="form-control" id="nominal" name="nominal" value="<?= $data['nominal']; ?>" placeholder="150000.00" required>
                        <label for="nominal" class="form-label">Nominal (Rp) <span class="text-danger">*</span></label>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <label for="id_pegawai" class="form-label">Pegawai Bertanggung Jawab <span class="text-danger">*</span></label>
                    <select class="form-select" id="id_pegawai" name="id_pegawai" required>
                        <option value="">-- Pilih Pegawai --</option>
                        <?php 
                        if(mysqli_num_rows($query_pegawai) > 0) {
                            mysqli_data_seek($query_pegawai, 0);
                            while($pegawai = mysqli_fetch_array($query_pegawai)): 
                        ?>
                            <option value="<?= htmlspecialchars($pegawai['id_pegawai']); ?>" <?= $data['id_pegawai'] == $pegawai['id_pegawai'] ? 'selected' : ''; ?>>
                                [<?= htmlspecialchars($pegawai['id_pegawai']); ?>] <?= htmlspecialchars($pegawai['nama_pegawai']); ?>
                            </option>
                        <?php 
                            endwhile;
                        }
                        ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label for="kode_akun" class="form-label">Kode Akun <span class="text-danger">*</span></label>
                    <select class="form-select" id="kode_akun" name="kode_akun" required>
                        <option value="">-- Pilih Akun --</option>
                        <?php 
                        if(mysqli_num_rows($query_akun) > 0) {
                            mysqli_data_seek($query_akun, 0);
                            while($akun = mysqli_fetch_array($query_akun)): 
                        ?>
                            <option value="<?= htmlspecialchars($akun['kode_akun']); ?>" <?= $data['kode_akun'] == $akun['kode_akun'] ? 'selected' : ''; ?>>
                                [<?= htmlspecialchars($akun['kode_akun']); ?>] <?= htmlspecialchars($akun['nama_akun']); ?>
                            </option>
                        <?php 
                            endwhile;
                        } else {
                            echo '<option value="501" ' . ($data['kode_akun'] == '501' ? 'selected' : '') . '>501 - Beban Operasional</option>';
                        }
                        ?>
                    </select>
                </div>
                
                <div class="col-12">
                    <div class="form-floating">
                        <textarea class="form-control" id="keterangan" name="keterangan" rows="3" placeholder="Detail pengeluaran..." required style="height: 100px"><?= htmlspecialchars($data['keterangan']); ?></textarea>
                        <label for="keterangan" class="form-label">Keterangan / Detail Transaksi</label>
                    </div>
                </div>

                <div class="col-12 mt-4 d-flex justify-content-end gap-3">
                    <a href="tampil_pencatatan_beban.php" class="btn btn-kembali">
                        <i class="bi bi-arrow-left-circle me-1"></i> Kembali
                    </a>
                    <button type="submit" name="update" class="btn btn-update">
                        <i class="bi bi-check-circle me-1"></i> Update Data
                    </button>
                </div>
                
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.querySelector('form').addEventListener('submit', function(e) {
    let nominal = document.querySelector('input[name="nominal"]').value;
    let tanggal = document.querySelector('input[name="tgl"]').value;
    let nama_beban = document.querySelector('input[name="nama_beban"]').value;
    
    if (!tanggal) {
        e.preventDefault();
        alert('Tanggal beban harus diisi!');
        return false;
    }
    
    if (!nama_beban) {
        e.preventDefault();
        alert('Nama beban harus diisi!');
        return false;
    }
    
    if (!nominal || nominal <= 0) {
        e.preventDefault();
        alert('Nominal beban harus lebih dari 0!');
        return false;
    }
    
    if (!confirm('Apakah Anda yakin ingin mengupdate data ini?')) {
        e.preventDefault();
        return false;
    }
});
</script>
</body>
</html>