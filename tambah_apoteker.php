<?php 
include "koneksiJarni_apoteker.php";

// Ambil ID terakhir dan tambahkan 1
$query_id = mysqli_query($koneksi, "SELECT MAX(id_apoteker) as max_id FROM apoteker");
$data_id = mysqli_fetch_array($query_id);

// Perbaikan: Cek jika data kosong (tabel masih kosong)
if ($data_id['max_id'] == null) {
    $id_baru = 1; // ID awal jika tabel kosong
} else {
    $id_baru = $data_id['max_id'] + 1;
}

// Generate No SIPA otomatis
$no_sipa_baru = "SIPA" . str_pad($id_baru, 4, "0", STR_PAD_LEFT);

if (isset($_POST['simpan'])) {

    // Escape input
    $id      = mysqli_real_escape_string($koneksi, $_POST['id_apoteker']);
    $sipa    = mysqli_real_escape_string($koneksi, $_POST['no_SIPA']);
    $nama    = mysqli_real_escape_string($koneksi, $_POST['nama_apoteker']);
    $telp    = mysqli_real_escape_string($koneksi, $_POST['no_telp_apoteker']);
    $alamat  = mysqli_real_escape_string($koneksi, $_POST['alamat_apoteker']);

    // Perbaikan: Urutan kolom sesuai dengan VALUES
    $query = "INSERT INTO apoteker 
    (id_apoteker, no_SIPA, nama_apoteker, no_telp_apoteker, alamat_apoteker)
    VALUES 
    ('$id','$sipa','$nama','$telp','$alamat')";

    $result = mysqli_query($koneksi, $query);

    if ($result) {
        echo "<script>
            alert('Data apoteker berhasil ditambahkan!');
            window.location.href = 'tampil_apoteker.php';
        </script>";
        exit;
    } else {
        $error_message = mysqli_error($koneksi);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Apoteker</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { 
            font-family: 'Inter', sans-serif; 
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .form-container {
            max-width: 700px;
            width: 100%;
            animation: slideUp 0.6s ease-out;
        }
        
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .main-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
        }
        
        .header-form {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .header-form::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 300px;
            height: 300px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
        }
        
        .header-icon {
            font-size: 3.5rem;
            margin-bottom: 15px;
            position: relative;
            z-index: 1;
        }
        
        .header-form h1 {
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 8px;
            position: relative;
            z-index: 1;
        }
        
        .header-form p {
            font-size: 1rem;
            opacity: 0.95;
            position: relative;
            z-index: 1;
        }
        
        .form-wrapper {
            padding: 40px;
        }
        
        .form-section {
            margin-bottom: 30px;
        }
        
        .section-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e9ecef;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .section-title i {
            color: #667eea;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-label {
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.95rem;
        }
        
        .form-label i {
            color: #667eea;
        }
        
        .required-mark {
            color: #fc5c65;
            margin-left: 3px;
        }
        
        .input-group-custom {
            position: relative;
        }
        
        .input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
            font-size: 1.1rem;
            z-index: 10;
        }
        
        .form-control {
            border: 2px solid #e9ecef;
            border-radius: 12px;
            padding: 15px 20px;
            font-size: 1rem;
            transition: all 0.3s;
        }
        
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
            outline: none;
        }
        
        .form-control.readonly-field {
            background: #f8f9fa;
            border-color: #dee2e6;
            color: #495057;
            font-weight: 600;
        }
        
        .auto-generated-badge {
            display: inline-block;
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            color: white;
            padding: 4px 12px;
            border-radius: 8px;
            font-size: 0.75rem;
            font-weight: 600;
            margin-left: 8px;
        }
        
        textarea.form-control {
            resize: vertical;
            min-height: 100px;
        }
        
        .char-counter {
            font-size: 0.85rem;
            color: #6c757d;
            text-align: right;
            margin-top: 5px;
        }
        
        .button-group {
            display: flex;
            gap: 15px;
            margin-top: 35px;
            padding-top: 25px;
            border-top: 2px solid #e9ecef;
        }
        
        .btn-submit {
            flex: 1;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.3s;
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.6);
        }
        
        .btn-back {
            flex: 1;
            background: white;
            color: #6c757d;
            border: 2px solid #e9ecef;
            padding: 15px 30px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.3s;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        
        .btn-back:hover {
            background: #f8f9fa;
            border-color: #667eea;
            color: #667eea;
            transform: translateY(-2px);
        }
        
        .alert-error {
            background: linear-gradient(135deg, #fc5c65 0%, #eb3b5a 100%);
            color: white;
            padding: 15px 20px;
            border-radius: 12px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 15px;
            animation: shake 0.5s;
        }
        
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-10px); }
            75% { transform: translateX(10px); }
        }
        
        .alert-error i {
            font-size: 1.5rem;
        }
        
        .info-card {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .info-card i {
            font-size: 2rem;
            opacity: 0.9;
        }
        
        .info-card-content h4 {
            font-size: 1rem;
            font-weight: 700;
            margin-bottom: 5px;
        }
        
        .info-card-content p {
            font-size: 0.9rem;
            opacity: 0.95;
            margin: 0;
        }
        
        .form-hint {
            font-size: 0.85rem;
            color: #6c757d;
            margin-top: 5px;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .form-hint i {
            font-size: 0.75rem;
        }
        
        @media (max-width: 768px) {
            body {
                padding: 10px;
            }
            
            .form-wrapper {
                padding: 25px 20px;
            }
            
            .header-form {
                padding: 30px 20px;
            }
            
            .header-form h1 {
                font-size: 1.6rem;
            }
            
            .button-group {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>

<div class="form-container">
    <div class="main-card">
        <div class="header-form">
            <div class="header-icon">
                <i class="fas fa-user-plus"></i>
            </div>
            <h1>Tambah Apoteker Baru</h1>
            <p>Isi formulir di bawah untuk menambahkan data apoteker</p>
        </div>

        <div class="form-wrapper">
            <?php if(isset($error_message)): ?>
            <div class="alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <div>
                    <strong>Gagal Menyimpan Data!</strong><br>
                    <?= $error_message; ?>
                </div>
            </div>
            <?php endif; ?>

            <div class="info-card">
                <i class="fas fa-info-circle"></i>
                <div class="info-card-content">
                    <h4>Informasi</h4>
                    <p>ID dan No SIPA akan dibuat otomatis oleh sistem</p>
                </div>
            </div>

            <form method="post" id="apotekerForm">
                
                <!-- ID & SIPA Section -->
                <div class="form-section">
                    <div class="section-title">
                        <i class="fas fa-fingerprint"></i>
                        Identitas Sistem
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-hashtag"></i> ID Apoteker
                                    <span class="auto-generated-badge">
                                        <i class="fas fa-robot"></i> Auto
                                    </span>
                                </label>
                                <input type="number" name="id_apoteker" value="<?= $id_baru; ?>" class="form-control readonly-field" readonly>
                                <div class="form-hint">
                                    <i class="fas fa-info-circle"></i>
                                    ID dibuat otomatis oleh sistem
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-certificate"></i> No SIPA
                                    <span class="auto-generated-badge">
                                        <i class="fas fa-robot"></i> Auto
                                    </span>
                                </label>
                                <input type="text" name="no_SIPA" value="<?= $no_sipa_baru; ?>" class="form-control readonly-field" readonly>
                                <div class="form-hint">
                                    <i class="fas fa-info-circle"></i>
                                    Nomor SIPA dibuat otomatis
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Data Apoteker Section -->
                <div class="form-section">
                    <div class="section-title">
                        <i class="fas fa-user-edit"></i>
                        Data Apoteker
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-user"></i> Nama Lengkap Apoteker
                            <span class="required-mark">*</span>
                        </label>
                        <input type="text" name="nama_apoteker" class="form-control" placeholder="Masukkan nama lengkap apoteker" required maxlength="100" id="namaInput">
                        <div class="form-hint">
                            <i class="fas fa-info-circle"></i>
                            Masukkan nama sesuai dengan ijazah/SIPA
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-phone"></i> Nomor Telepon
                            <span class="required-mark">*</span>
                        </label>
                        <input type="tel" name="no_telp_apoteker" class="form-control" placeholder="Contoh: 081234567890" required maxlength="15" pattern="[0-9]+" id="telpInput">
                        <div class="form-hint">
                            <i class="fas fa-info-circle"></i>
                            Nomor telepon aktif yang dapat dihubungi
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-map-marker-alt"></i> Alamat Lengkap
                            <span class="required-mark">*</span>
                        </label>
                        <textarea name="alamat_apoteker" class="form-control" placeholder="Masukkan alamat lengkap apoteker" required maxlength="300" id="alamatInput"></textarea>
                        <div class="char-counter">
                            <span id="charCount">0</span> / 300 karakter
                        </div>
                    </div>
                </div>

                <!-- Button Group -->
                <div class="button-group">
                    <a href="tampil_apoteker.php" class="btn-back">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                    <button type="submit" name="simpan" class="btn-submit">
                        <i class="fas fa-save"></i> Simpan Data
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Character counter untuk textarea
const alamatInput = document.getElementById('alamatInput');
const charCount = document.getElementById('charCount');

alamatInput.addEventListener('input', function() {
    charCount.textContent = this.value.length;
});

// Validasi nomor telepon (hanya angka)
const telpInput = document.getElementById('telpInput');
telpInput.addEventListener('input', function() {
    this.value = this.value.replace(/[^0-9]/g, '');
});

// Capitalize nama otomatis
const namaInput = document.getElementById('namaInput');
namaInput.addEventListener('blur', function() {
    this.value = this.value.split(' ')
        .map(word => word.charAt(0).toUpperCase() + word.slice(1).toLowerCase())
        .join(' ');
});

// Konfirmasi sebelum submit
const apotekerForm = document.getElementById('apotekerForm');
apotekerForm.addEventListener('submit', function(e) {
    const nama = document.querySelector('[name="nama_apoteker"]').value;
    const telp = document.querySelector('[name="no_telp_apoteker"]').value;
    const alamat = document.querySelector('[name="alamat_apoteker"]').value;
    
    if (!confirm(`Apakah data yang dimasukkan sudah benar?\n\nNama: ${nama}\nTelepon: ${telp}\nAlamat: ${alamat}`)) {
        e.preventDefault();
    }
});
</script>

</body>
</html>