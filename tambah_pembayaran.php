<?php
include 'koneksipembayarannajwa.php';

// Dropdown data
$pegawai   = mysqli_query($conn, "SELECT * FROM pegawai ORDER BY nama_pegawai");
$penjualan = mysqli_query($conn, "SELECT * FROM penjualan ORDER BY id_penjualan DESC");

// Kode akun kas
$kode_akun_kas = '101';

if (isset($_POST['simpan'])) {
    $total_bayar  = $_POST['total_bayar'];
    $id_pegawai   = $_POST['id_pegawai'];
    $id_penjualan = $_POST['id_penjualan'];
    $kode_akun    = $kode_akun_kas;

    if ($total_bayar <= 0) {
        echo "<script>alert('⚠️ Total bayar harus lebih dari 0!');</script>";
        exit;
    }

    // Insert pembayaran
    $insertPembayaran = mysqli_query($conn, "
        INSERT INTO pembayaran (total_bayar, id_pegawai, id_penjualan, kode_akun)
        VALUES ('$total_bayar', '$id_pegawai', '$id_penjualan', '$kode_akun')
    ");

    if ($insertPembayaran) {
        $id_bayar = mysqli_insert_id($conn);

        // Jurnal Debit (Kas)
        $debit = mysqli_query($conn, "
            INSERT INTO jurnal (id_bayar, kode_akun, posisi, nominal)
            VALUES ('$id_bayar', '$kode_akun', 'D', '$total_bayar')
        ");

        // Jurnal Kredit (Pendapatan)
        $kredit = mysqli_query($conn, "
            INSERT INTO jurnal (id_bayar, kode_akun, posisi, nominal)
            VALUES ('$id_bayar', '401', 'K', '$total_bayar')
        ");

        if ($debit && $kredit) {
            echo "<script>
                alert('✅ Pembayaran berhasil disimpan & jurnal otomatis dibuat!');
                window.location='tampil_pembayaran.php';
            </script>";
        } else {
            echo "<script>alert('⚠️ Pembayaran tersimpan tapi jurnal gagal dibuat!');</script>";
        }
    } else {
        echo "<script>alert('❌ Gagal menyimpan pembayaran!');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Pembayaran</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 100vh;
    padding: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.main-container {
    max-width: 700px;
    width: 100%;
}

.glass-card {
    background: rgba(255, 255, 255, 0.95);
    border-radius: 20px;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
    overflow: hidden;
}

.header-section {
    background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
    color: white;
    padding: 30px;
    text-align: center;
}

.header-section h3 {
    font-size: 28px;
    font-weight: 700;
    margin: 0;
}

.header-section p {
    margin: 10px 0 0 0;
    font-size: 14px;
    opacity: 0.9;
}

.form-section {
    padding: 35px;
}

.info-box {
    background: linear-gradient(135deg, #dbeafe 0%, #eff6ff 100%);
    border-left: 4px solid #2563eb;
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 25px;
}

.info-box-title {
    font-weight: 700;
    color: #1e40af;
    font-size: 14px;
    margin-bottom: 8px;
}

.info-box-text {
    font-size: 13px;
    color: #4b5563;
    margin: 0;
}

.form-group {
    margin-bottom: 25px;
}

.form-label {
    font-weight: 600;
    color: #1f2937;
    margin-bottom: 10px;
    font-size: 14px;
    display: block;
}

.form-label .required {
    color: #ef4444;
    margin-left: 2px;
}

.input-icon {
    position: relative;
}

.input-icon input,
.input-icon select {
    padding-left: 45px;
}

.input-icon .icon {
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 18px;
    color: #6b7280;
    z-index: 1;
}

.form-control,
.form-select {
    border: 2px solid #e5e7eb;
    border-radius: 10px;
    padding: 12px 16px;
    font-size: 15px;
    transition: all 0.3s;
}

.form-control:focus,
.form-select:focus {
    border-color: #2563eb;
    box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
    outline: none;
}

.form-control:disabled,
.form-control:read-only {
    background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%);
    color: #6b7280;
    font-weight: 600;
}

.currency-input {
    position: relative;
}

.currency-input::before {
    content: 'Rp';
    position: absolute;
    left: 50px;
    top: 50%;
    transform: translateY(-50%);
    font-weight: 700;
    color: #10b981;
    z-index: 1;
}

.currency-input input {
    padding-left: 75px;
}

.btn-submit {
    background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
    color: white;
    border: none;
    padding: 14px;
    border-radius: 10px;
    font-weight: 700;
    font-size: 16px;
    width: 100%;
    cursor: pointer;
    transition: all 0.3s;
    margin-bottom: 10px;
}

.btn-submit:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 20px rgba(37, 99, 235, 0.4);
}

.btn-back {
    background: #6b7280;
    color: white;
    border: none;
    padding: 12px;
    border-radius: 10px;
    font-weight: 600;
    font-size: 15px;
    width: 100%;
    cursor: pointer;
    text-decoration: none;
    display: inline-block;
    text-align: center;
    transition: all 0.3s;
}

.btn-back:hover {
    background: #4b5563;
    color: white;
}

.auto-info {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    color: white;
    padding: 12px 16px;
    border-radius: 10px;
    font-size: 13px;
    margin-top: 15px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.auto-info-icon {
    font-size: 20px;
}

@media (max-width: 576px) {
    .form-section {
        padding: 25px;
    }
    
    .header-section h3 {
        font-size: 24px;
    }
}
</style>
</head>
<body>

<div class="main-container">
    <div class="glass-card">
        <!-- Header -->
        <div class="header-section">
            <h3>💰 Tambah Pembayaran Baru</h3>
            <p>Lengkapi formulir pembayaran dan jurnal akan dibuat otomatis</p>
        </div>

        <!-- Form -->
        <div class="form-section">
            <div class="info-box">
                <div class="info-box-title">ℹ️ Informasi Penting</div>
                <p class="info-box-text">
                    • Sistem akan otomatis membuat entry jurnal (Debit: Kas, Kredit: Pendapatan)<br>
                    • Pastikan semua data terisi dengan benar sebelum menyimpan
                </p>
            </div>

            <form method="post" id="formPembayaran">
                <!-- Total Bayar -->
                <div class="form-group">
                    <label class="form-label">
                        💵 Total Pembayaran
                        <span class="required">*</span>
                    </label>
                    <div class="input-icon currency-input">
                        <span class="icon">💵</span>
                        <input type="number" 
                               name="total_bayar" 
                               class="form-control" 
                               placeholder="Masukkan nominal pembayaran" 
                               required
                               min="1"
                               step="0.01"
                               id="total_bayar">
                    </div>
                    <small class="text-muted" style="font-size: 12px; display: block; margin-top: 5px;">
                        Minimal: Rp 1
                    </small>
                </div>

                <!-- Pegawai -->
                <div class="form-group">
                    <label class="form-label">
                        👤 Kasir / Pegawai
                        <span class="required">*</span>
                    </label>
                    <div class="input-icon">
                        <span class="icon">👤</span>
                        <select name="id_pegawai" class="form-select" required>
                            <option value="">-- Pilih Pegawai --</option>
                            <?php 
                            // Reset pointer untuk dropdown
                            mysqli_data_seek($pegawai, 0);
                            while($p = mysqli_fetch_assoc($pegawai)) { 
                            ?>
                                <option value="<?= $p['id_pegawai'] ?>">
                                    <?= $p['nama_pegawai'] ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>
                </div>

                <!-- ID Penjualan -->
                <div class="form-group">
                    <label class="form-label">
                        🔖 ID Penjualan
                        <span class="required">*</span>
                    </label>
                    <div class="input-icon">
                        <span class="icon">🔖</span>
                        <select name="id_penjualan" class="form-select" required>
                            <option value="">-- Pilih ID Penjualan --</option>
                            <?php 
                            // Reset pointer untuk dropdown
                            mysqli_data_seek($penjualan, 0);
                            while($pj = mysqli_fetch_assoc($penjualan)) { 
                            ?>
                                <option value="<?= $pj['id_penjualan'] ?>">
                                    <?= $pj['id_penjualan'] ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>
                </div>

                <!-- Akun Otomatis -->
                <div class="form-group">
                    <label class="form-label">
                        📂 Akun Kas (Otomatis)
                    </label>
                    <div class="input-icon">
                        <span class="icon">📂</span>
                        <input type="text" 
                               class="form-control" 
                               value="101 - Kas" 
                               readonly>
                    </div>
                </div>

                <!-- Auto Info -->
                <div class="auto-info">
                    <span class="auto-info-icon">✨</span>
                    <div>
                        <strong>Jurnal Otomatis:</strong><br>
                        Debit: 101 (Kas) • Kredit: 401 (Pendapatan Penjualan)
                    </div>
                </div>

                <!-- Buttons -->
                <div style="margin-top: 25px;">
                    <button type="submit" name="simpan" class="btn-submit">
                        ✅ Simpan Pembayaran & Buat Jurnal
                    </button>
                    <a href="tampil_pembayaran.php" class="btn-back">
                        ← Kembali ke Daftar Pembayaran
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Format currency input
document.getElementById('total_bayar').addEventListener('input', function(e) {
    // Remove non-numeric characters except decimal point
    let value = e.target.value.replace(/[^\d.]/g, '');
    
    // Ensure only one decimal point
    const parts = value.split('.');
    if (parts.length > 2) {
        value = parts[0] + '.' + parts.slice(1).join('');
    }
    
    e.target.value = value;
});

// Validasi form sebelum submit
document.getElementById('formPembayaran').addEventListener('submit', function(e) {
    const total_bayar = document.querySelector('input[name="total_bayar"]').value;
    const id_pegawai = document.querySelector('select[name="id_pegawai"]').value;
    const id_penjualan = document.querySelector('select[name="id_penjualan"]').value;
    
    if (!total_bayar || !id_pegawai || !id_penjualan) {
        e.preventDefault();
        alert('⚠️ Mohon lengkapi semua field yang wajib diisi!');
        return false;
    }
    
    if (parseFloat(total_bayar) <= 0) {
        e.preventDefault();
        alert('⚠️ Total pembayaran harus lebih dari 0!');
        return false;
    }
    
    // Konfirmasi sebelum submit
    const confirmed = confirm(
        '💰 Konfirmasi Pembayaran\n\n' +
        'Total: Rp ' + parseFloat(total_bayar).toLocaleString('id-ID') + '\n\n' +
        'Jurnal otomatis akan dibuat:\n' +
        '• Debit: 101 (Kas)\n' +
        '• Kredit: 401 (Pendapatan Penjualan)\n\n' +
        'Lanjutkan?'
    );
    
    if (!confirmed) {
        e.preventDefault();
        return false;
    }
});
</script>

</body>
</html>