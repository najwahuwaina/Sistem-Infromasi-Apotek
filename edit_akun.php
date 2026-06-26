<?php 
include 'koneksiakunnajwa.php';

if (!isset($_GET['kode'])) {
    header("Location: tampil_akun.php");
    exit;
}

$d = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM akun WHERE kode_akun='$_GET[kode]'"));

if (!$d) {
    echo "<script>alert('❌ Data akun tidak ditemukan!'); window.location='tampil_akun.php';</script>";
    exit;
}

if (isset($_POST['update'])) {
    $header = $_POST['header'];
    $nama = $_POST['nama'];
    $kode = $_GET['kode'];
    
    // Cek apakah nama akun sudah digunakan oleh akun lain
    $cekNama = mysqli_query($conn, "SELECT * FROM akun WHERE nama_akun='$nama' AND kode_akun != '$kode'");
    
    if (mysqli_num_rows($cekNama) > 0) {
        echo "<script>
                alert('⚠️ Nama akun sudah digunakan oleh akun lain!');
              </script>";
    } else {
        mysqli_query($conn, "UPDATE akun SET header_akun='$header', nama_akun='$nama' WHERE kode_akun='$kode'");
        echo "<script>
                alert('✅ Akun berhasil diupdate!');
                window.location='tampil_akun.php';
              </script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Akun</title>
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
    max-width: 600px;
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
    background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
    border-left: 4px solid #f59e0b;
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 25px;
}

.info-box-title {
    font-weight: 700;
    color: #d97706;
    font-size: 14px;
    margin-bottom: 8px;
}

.info-box-text {
    font-size: 13px;
    color: #92400e;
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

.form-label .readonly-badge {
    background: #e5e7eb;
    color: #6b7280;
    padding: 2px 8px;
    border-radius: 4px;
    font-size: 11px;
    margin-left: 8px;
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
    color: #1f2937;
    font-weight: 700;
    cursor: not-allowed;
}

.kode-display {
    background: linear-gradient(135deg, #dbeafe 0%, #eff6ff 100%);
    border: 2px solid #3b82f6;
    color: #1e40af;
    font-weight: 700;
    font-size: 18px;
}

.btn-submit {
    background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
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
    box-shadow: 0 5px 20px rgba(245, 158, 11, 0.4);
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
            <h3>✏️ Edit Akun</h3>
            <p>Perbarui informasi akun yang sudah ada</p>
        </div>

        <!-- Form -->
        <div class="form-section">
            <div class="info-box">
                <div class="info-box-title">⚠️ Perhatian</div>
                <p class="info-box-text">
                    • Kode akun tidak dapat diubah untuk menjaga integritas data<br>
                    • Pastikan nama akun tidak duplikat dengan akun lain
                </p>
            </div>

            <form method="post" id="formEdit">
                <!-- Kode Akun (Read Only) -->
                <div class="form-group">
                    <label class="form-label">
                        🔢 Kode Akun
                        <span class="readonly-badge">TIDAK DAPAT DIUBAH</span>
                    </label>
                    <div class="input-icon">
                        <span class="icon">🔒</span>
                        <input type="text" 
                               class="form-control kode-display" 
                               value="<?= $d['kode_akun'] ?>" 
                               readonly>
                    </div>
                </div>

                <!-- Header Akun -->
                <div class="form-group">
                    <label class="form-label">
                        📂 Header Akun
                        <span class="required">*</span>
                    </label>
                    <div class="input-icon">
                        <span class="icon">📂</span>
                        <select name="header" class="form-select" required>
                            <option value="">-- Pilih Header Akun --</option>
                            <option value="Aset" <?= $d['header_akun'] == 'Aset' ? 'selected' : '' ?>>Aset</option>
                            <option value="Kewajiban" <?= $d['header_akun'] == 'Kewajiban' ? 'selected' : '' ?>>Kewajiban</option>
                            <option value="Ekuitas" <?= $d['header_akun'] == 'Ekuitas' ? 'selected' : '' ?>>Ekuitas</option>
                            <option value="Pendapatan" <?= $d['header_akun'] == 'Pendapatan' ? 'selected' : '' ?>>Pendapatan</option>
                            <option value="Beban" <?= $d['header_akun'] == 'Beban' ? 'selected' : '' ?>>Beban</option>
                        </select>
                    </div>
                </div>

                <!-- Nama Akun -->
                <div class="form-group">
                    <label class="form-label">
                        📝 Nama Akun
                        <span class="required">*</span>
                    </label>
                    <div class="input-icon">
                        <span class="icon">📝</span>
                        <input type="text" 
                               name="nama" 
                               class="form-control" 
                               value="<?= $d['nama_akun'] ?>"
                               placeholder="Contoh: Kas, Bank, Piutang Usaha" 
                               required
                               maxlength="100">
                    </div>
                </div>

                <!-- Buttons -->
                <div style="margin-top: 25px;">
                    <button type="submit" name="update" class="btn-submit">
                        💾 Update Akun
                    </button>
                    <a href="tampil_akun.php" class="btn-back">
                        ← Kembali ke Daftar Akun
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Validasi form sebelum submit
document.getElementById('formEdit').addEventListener('submit', function(e) {
    const header = document.querySelector('select[name="header"]').value;
    const nama = document.querySelector('input[name="nama"]').value;
    
    if (!header || !nama) {
        e.preventDefault();
        alert('⚠️ Mohon lengkapi semua field yang wajib diisi!');
        return false;
    }
    
    // Konfirmasi sebelum update
    const confirmed = confirm(
        '📝 Konfirmasi Update\n\n' +
        'Header: ' + header + '\n' +
        'Nama: ' + nama + '\n\n' +
        'Apakah Anda yakin ingin mengupdate akun ini?'
    );
    
    if (!confirmed) {
        e.preventDefault();
        return false;
    }
});
</script>

</body>
</html>