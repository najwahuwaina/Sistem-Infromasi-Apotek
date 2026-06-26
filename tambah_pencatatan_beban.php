<?php
include "koneksi_asif.php";

// Ambil ID terakhir dan tambahkan 1
$query_id = mysqli_query($koneksi, "SELECT MAX(id_beban) as max_id FROM pencatatan_beban");
$data_id = mysqli_fetch_array($query_id);
$id_baru = $data_id['max_id'] ? $data_id['max_id'] + 1 : 1; 

// Ambil data pegawai untuk dropdown
$query_pegawai = mysqli_query($koneksi, "SELECT id_pegawai, nama_pegawai FROM pegawai ORDER BY nama_pegawai");

// Ambil data akun untuk dropdown
$query_akun = mysqli_query($koneksi, "SELECT kode_akun, nama_akun FROM akun WHERE header_akun='Beban' AND nama_akun LIKE '%Operasional%' ORDER BY kode_akun");
if (isset($_POST['simpan'])) {

    // Escape input
    $id          = mysqli_real_escape_string($koneksi, $_POST['id_beban']);
    $nama_beban  = mysqli_real_escape_string($koneksi, $_POST['nama_beban']);
    $tgl         = mysqli_real_escape_string($koneksi, $_POST['tgl']);
    $keterangan  = mysqli_real_escape_string($koneksi, $_POST['keterangan']);
    $nominal     = mysqli_real_escape_string($koneksi, $_POST['nominal']); 
    $id_pegawai  = mysqli_real_escape_string($koneksi, $_POST['id_pegawai']);
    $kode_akun   = mysqli_real_escape_string($koneksi, $_POST['kode_akun']);

    $query = "INSERT INTO pencatatan_beban 
    (id_beban, nama_beban, tgl, keterangan, nominal, id_pegawai, kode_akun)
    VALUES 
    ('$id','$nama_beban','$tgl','$keterangan','$nominal','$id_pegawai','$kode_akun')";

    $result = mysqli_query($koneksi, $query);

    if ($result) {
        echo '<script>alert("Data Beban berhasil dicatat!"); window.location.href="tampil_pencatatan_beban.php";</script>';
        exit;
    } else {
        echo '<div class="alert alert-danger" role="alert">Gagal menambah data: ' . mysqli_error($koneksi) . '</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pencatatan Beban - Apotek</title>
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
            transition: transform 0.3s ease;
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
        
        .form-select {
            height: calc(3.5rem + 2px);
        }

        .btn-simpan {
            background: linear-gradient(135deg, #00acc1 0%, #00838f 100%);
            border: none;
            color: white;
            font-weight: 600;
            padding: 12px 30px;
            border-radius: 50px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 172, 193, 0.4);
        }
        .btn-simpan:hover {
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
    </style>
</head>
<body>

<div class="form-container w-100" style="max-width: 750px;">
    <div class="card">
        <div class="card-header">
            <h2 class="mb-0">
                <i class="bi bi-wallet-fill me-2"></i> Tambah Pencatatan Beban Perusahaan
            </h2>
            <p class="mb-0 fs-6 mt-1">Sistem Akuntansi Keuangan - Masukkan Data Transaksi Baru</p>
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
            
            <form method="post" class="row g-4">
                
                <div class="col-md-4">
                    <div class="form-floating">
                        <input type="text" class="form-control" id="id_beban" name="id_beban" value="<?= htmlspecialchars($id_baru); ?>" readonly>
                        <label for="id_beban" class="form-label">ID Beban</label>
                    </div>
                </div>
                <div class="col-md-8">
                    <div class="form-floating">
                        <input type="text" class="form-control" id="nama_beban" name="nama_beban" placeholder="Biaya Listrik Bulanan" required>
                        <label for="nama_beban" class="form-label">Nama Beban <span class="text-danger">*</span></label>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-floating">
                        <input type="date" class="form-control" id="tgl" name="tgl" value="<?= date('Y-m-d'); ?>" required>
                        <label for="tgl" class="form-label">Tanggal Transaksi <span class="text-danger">*</span></label>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-floating">
                        <input type="number" step="0.01" class="form-control" id="nominal" name="nominal" placeholder="150000.00" required>
                        <label for="nominal" class="form-label">Nominal (Rp) <span class="text-danger">*</span></label>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <label for="id_pegawai" class="form-label">Pegawai Bertanggung Jawab <span class="text-danger">*</span></label>
                    <select class="form-select" id="id_pegawai" name="id_pegawai" required>
                        <option value="" selected disabled>-- Pilih Pegawai --</option>
                        <?php mysqli_data_seek($query_pegawai, 0); while($pegawai = mysqli_fetch_array($query_pegawai)): ?>
                            <option value="<?= htmlspecialchars($pegawai['id_pegawai']); ?>">
                                [<?= htmlspecialchars($pegawai['id_pegawai']); ?>] <?= htmlspecialchars($pegawai['nama_pegawai']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label for="kode_akun" class="form-label">Kode Akun <span class="text-danger">*</span></label>
                    <select class="form-select" id="kode_akun" name="kode_akun" required>
                        <option value="" selected disabled>-- Pilih Akun --</option>
                        <?php 
                        if(mysqli_num_rows($query_akun) > 0) {
                            mysqli_data_seek($query_akun, 0); 
                            while($akun = mysqli_fetch_array($query_akun)): 
                        ?>
                            <option value="<?= htmlspecialchars($akun['kode_akun']); ?>">
                                [<?= htmlspecialchars($akun['kode_akun']); ?>] <?= htmlspecialchars($akun['nama_akun']); ?>
                            </option>
                        <?php 
                            endwhile; 
                        } else {
                            echo '<option value="501">501 - Beban Operasional</option>';
                        }
                        ?>
                    </select>
                </div>
                
                <div class="col-12">
                    <div class="form-floating">
                        <textarea class="form-control" id="keterangan" name="keterangan" rows="3" placeholder="Detail pengeluaran..." required style="height: 100px"></textarea>
                        <label for="keterangan" class="form-label">Keterangan / Detail Transaksi</label>
                    </div>
                </div>

                <div class="col-12 mt-4 d-flex justify-content-end gap-3">
                    <a href="tampil_pencatatan_beban.php" class="btn btn-kembali">
                        <i class="bi bi-x-circle me-1"></i> Batalkan
                    </a>
                    <button type="submit" name="simpan" class="btn btn-simpan">
                        <i class="bi bi-check-lg me-1"></i> Catat Beban
                    </button>
                </div>
                
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>