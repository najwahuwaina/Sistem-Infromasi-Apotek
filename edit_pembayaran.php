<?php
include 'koneksipembayarannajwa.php';

if (!isset($_GET['id'])) {
    header("Location: tampil_pembayaran.php");
    exit;
}

$id = $_GET['id'];
$d = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM pembayaran WHERE id_bayar='$id'"));

if (!$d) {
    echo "<script>alert('Data tidak ditemukan!'); window.location='tampil_pembayaran.php';</script>";
    exit;
}

$pegawai   = mysqli_query($conn, "SELECT * FROM pegawai ORDER BY nama_pegawai");
$penjualan = mysqli_query($conn, "SELECT * FROM penjualan ORDER BY id_penjualan DESC");
$akun      = mysqli_query($conn, "SELECT * FROM akun WHERE header_akun='Aset' ORDER BY kode_akun");

if (isset($_POST['update'])) {
    $total_bayar  = $_POST['total_bayar'];
    $id_pegawai   = $_POST['id_pegawai'];
    $id_penjualan = $_POST['id_penjualan'];
    $kode_akun    = $_POST['kode_akun'];

    if ($total_bayar <= 0) {
        echo "<script>alert('Total bayar harus lebih dari 0');</script>";
    } else {
        $updatePembayaran = mysqli_query($conn, "
            UPDATE pembayaran SET 
            total_bayar='$total_bayar',
            id_pegawai='$id_pegawai',
            id_penjualan='$id_penjualan',
            kode_akun='$kode_akun'
            WHERE id_bayar='$id'
        ");

        if ($updatePembayaran) {
            mysqli_query($conn, "
                UPDATE jurnal SET 
                kode_akun='$kode_akun',
                nominal='$total_bayar'
                WHERE id_bayar='$id' AND posisi='D'
            ");

            mysqli_query($conn, "
                UPDATE jurnal SET 
                nominal='$total_bayar'
                WHERE id_bayar='$id' AND posisi='K'
            ");

            echo "<script>
                alert('Pembayaran & jurnal berhasil diupdate dan BALANCE');
                window.location='tampil_pembayaran.php';
            </script>";
        } else {
            echo "<script>alert('Gagal update pembayaran');</script>";
        }
    }
}

$currentBalance = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT 
        SUM(CASE WHEN posisi='D' THEN nominal ELSE 0 END) as total_debit,
        SUM(CASE WHEN posisi='K' THEN nominal ELSE 0 END) as total_kredit
    FROM jurnal WHERE id_bayar='$id'
"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Pembayaran - Apotek</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<style>
    body {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: 100vh;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    
    .main-container {
        background: rgba(255, 255, 255, 0.95);
        border-radius: 20px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        overflow: hidden;
        backdrop-filter: blur(10px);
    }
    
    .header-blue {
        background: linear-gradient(135deg, #2196F3 0%, #1976D2 100%);
        color: white;
        padding: 30px;
        border-bottom: 4px solid #1565C0;
        text-align: center;
    }
    
    .header-blue h4 {
        margin: 0;
        font-weight: 700;
        font-size: 28px;
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }
    
    .form-container {
        padding: 40px;
        background: white;
    }
    
    .balance-box {
        background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
        border: 2px solid #2196F3;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 30px;
        box-shadow: 0 4px 15px rgba(33, 150, 243, 0.2);
    }
    
    .balance-box h6 {
        color: #1565C0;
        font-weight: 700;
        margin-bottom: 15px;
        font-size: 16px;
    }
    
    .balance-status {
        padding: 6px 16px;
        border-radius: 8px;
        font-weight: 700;
        font-size: 13px;
        display: inline-block;
    }
    
    .balance-status.balanced {
        background: linear-gradient(135deg, #43a047 0%, #2e7d32 100%);
        color: white;
        box-shadow: 0 2px 8px rgba(67, 160, 71, 0.3);
    }
    
    .balance-status.not-balanced {
        background: linear-gradient(135deg, #ef5350 0%, #e53935 100%);
        color: white;
        box-shadow: 0 2px 8px rgba(239, 83, 80, 0.3);
    }
    
    .form-label {
        font-weight: 600;
        color: #1976D2;
        margin-bottom: 8px;
        font-size: 14px;
    }
    
    .form-control, .form-select {
        border: 2px solid #e3f2fd;
        border-radius: 10px;
        padding: 12px 16px;
        transition: all 0.3s ease;
        font-size: 14px;
    }
    
    .form-control:focus, .form-select:focus {
        border-color: #2196F3;
        box-shadow: 0 0 0 0.2rem rgba(33, 150, 243, 0.25);
    }
    
    .form-control:read-only {
        background: #f5f5f5;
        color: #666;
    }
    
    .alert-info-custom {
        background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
        border: 2px solid #2196F3;
        border-radius: 12px;
        padding: 16px;
        margin-bottom: 20px;
        color: #1565C0;
    }
    
    .alert-info-custom strong {
        color: #0d47a1;
        display: block;
        margin-bottom: 5px;
    }
    
    .btn-primary-custom {
        background: linear-gradient(135deg, #2196F3 0%, #1976D2 100%);
        border: none;
        color: white;
        font-weight: 600;
        padding: 14px 24px;
        border-radius: 10px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(33, 150, 243, 0.3);
        width: 100%;
        font-size: 16px;
    }
    
    .btn-primary-custom:hover {
        background: linear-gradient(135deg, #1976D2 0%, #1565C0 100%);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(33, 150, 243, 0.4);
    }
    
    .btn-secondary-custom {
        background: linear-gradient(135deg, #78909c 0%, #546e7a 100%);
        border: none;
        color: white;
        font-weight: 600;
        padding: 14px 24px;
        border-radius: 10px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(120, 144, 156, 0.3);
        width: 100%;
        text-decoration: none;
        display: block;
        text-align: center;
        font-size: 16px;
    }
    
    .btn-secondary-custom:hover {
        background: linear-gradient(135deg, #546e7a 0%, #37474f 100%);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(120, 144, 156, 0.4);
    }
    
    .readonly-field {
        background: linear-gradient(135deg, #f5f5f5 0%, #eeeeee 100%);
        border: 2px solid #e0e0e0;
    }
</style>
</head>
<body>
<div class="container my-5">
<div class="main-container col-lg-8 mx-auto">

<div class="header-blue">
    <h4><i class="bi bi-pencil-square"></i> Edit Pembayaran</h4>
</div>

<div class="form-container">

    <div class="balance-box">
        <h6><i class="bi bi-graph-up"></i> Status Jurnal Saat Ini</h6>
        <div class="row text-center">
            <div class="col-md-4">
                <div class="mb-2"><i class="bi bi-plus-circle text-success"></i> <strong>Debit</strong></div>
                <div class="h5 text-success">Rp <?= number_format($currentBalance['total_debit'],0,',','.') ?></div>
            </div>
            <div class="col-md-4">
                <div class="mb-2"><i class="bi bi-dash-circle text-danger"></i> <strong>Kredit</strong></div>
                <div class="h5 text-danger">Rp <?= number_format($currentBalance['total_kredit'],0,',','.') ?></div>
            </div>
            <div class="col-md-4">
                <div class="mb-2"><strong>Status</strong></div>
                <span class="balance-status <?= ($currentBalance['total_debit']==$currentBalance['total_kredit']) ? 'balanced' : 'not-balanced' ?>">
                    <?= ($currentBalance['total_debit']==$currentBalance['total_kredit']) ? '✓ BALANCE' : '✗ NOT BALANCE' ?>
                </span>
            </div>
        </div>
    </div>

    <form method="post">

        <div class="row">
            <div class="col-md-6 mb-4">
                <label class="form-label"><i class="bi bi-hash"></i> ID Pembayaran</label>
                <input type="text" class="form-control readonly-field" value="<?= $d['id_bayar'] ?>" readonly>
            </div>

            <div class="col-md-6 mb-4">
                <label class="form-label"><i class="bi bi-currency-dollar"></i> Total Bayar (Rp)</label>
                <input type="number" name="total_bayar" class="form-control" value="<?= $d['total_bayar'] ?>" min="1" required>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-4">
                <label class="form-label"><i class="bi bi-person-badge"></i> Pegawai</label>
                <select name="id_pegawai" class="form-select" required>
                    <option value="">-- Pilih Pegawai --</option>
                    <?php while($p=mysqli_fetch_assoc($pegawai)){ ?>
                    <option value="<?= $p['id_pegawai'] ?>" <?= ($p['id_pegawai']==$d['id_pegawai'])?'selected':'' ?>>
                        <?= $p['nama_pegawai'] ?>
                    </option>
                    <?php } ?>
                </select>
            </div>

            <div class="col-md-6 mb-4">
                <label class="form-label"><i class="bi bi-receipt"></i> ID Penjualan</label>
                <select name="id_penjualan" class="form-select" required>
                    <option value="">-- Pilih Penjualan --</option>
                    <?php while($pj=mysqli_fetch_assoc($penjualan)){ ?>
                    <option value="<?= $pj['id_penjualan'] ?>" <?= ($pj['id_penjualan']==$d['id_penjualan'])?'selected':'' ?>>
                        <?= $pj['id_penjualan'] ?>
                    </option>
                    <?php } ?>
                </select>
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label"><i class="bi bi-wallet2"></i> Akun Kas / Bank (Debit)</label>
            <select name="kode_akun" class="form-select" required>
                <option value="">-- Pilih Akun --</option>
                <?php while($a=mysqli_fetch_assoc($akun)){ ?>
                <option value="<?= $a['kode_akun'] ?>" <?= ($a['kode_akun']==$d['kode_akun'])?'selected':'' ?>>
                    <?= $a['kode_akun'] ?> - <?= $a['nama_akun'] ?>
                </option>
                <?php } ?>
            </select>
        </div>

        <div class="alert-info-custom">
            <strong><i class="bi bi-info-circle"></i> Informasi Jurnal:</strong>
            Debit & Kredit akan otomatis disamakan sesuai total pembayaran untuk menjaga keseimbangan jurnal.
        </div>

        <button type="submit" class="btn-primary-custom" name="update">
            <i class="bi bi-check-circle"></i> Update Pembayaran
        </button>
        
        <a href="tampil_pembayaran.php" class="btn-secondary-custom mt-3">
            <i class="bi bi-arrow-left-circle"></i> Kembali
        </a>

    </form>

</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>