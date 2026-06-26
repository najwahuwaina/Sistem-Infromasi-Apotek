<?php
include 'koneksiakunnajwa.php';

if (isset($_POST['simpan'])) {
  $kode   = $_POST['kode'];
  $header = $_POST['header'];
  $nama   = $_POST['nama'];

  // cek kode akun
  $cekKode = mysqli_query($conn, "SELECT * FROM akun WHERE kode_akun='$kode'");

  if (mysqli_num_rows($cekKode) > 0) {
    echo "<script>
            alert('Kode akun sudah digunakan!');
            window.location='tambah_akun.php';
          </script>";
    exit;
  }

  // cek nama akun
  $cekNama = mysqli_query($conn, "SELECT * FROM akun WHERE nama_akun='$nama'");

  if (mysqli_num_rows($cekNama) > 0) {
    echo "<script>
            alert('Nama akun sudah ada!');
            window.location='tambah_akun.php';
          </script>";
    exit;
  }

  // jika aman, lakukan insert
  mysqli_query($conn, "INSERT INTO akun VALUES ('$kode','$header','$nama')");
  header("Location:tampil_akun.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<title>Tambah Akun</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 100vh;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    padding: 20px 0;
}

.glass {
    background: rgba(255, 255, 255, 0.95);
    border-radius: 20px;
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.3);
}

.header-lux {
    background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
    color: white;
    padding: 25px 30px;
    border-radius: 20px 20px 0 0;
}

.header-lux h5 {
    margin: 0;
    font-weight: 600;
    letter-spacing: 0.5px;
}

.shadow-lg {
    box-shadow: 0 20px 60px rgba(37, 99, 235, 0.3) !important;
}

.form-label {
    color: #1e40af;
    font-weight: 600;
    margin-bottom: 8px;
}

.form-control, .form-select {
    border: 2px solid #e0e7ff;
    border-radius: 10px;
    padding: 12px 15px;
    transition: all 0.3s ease;
    background: #f8fafc;
}

.form-control:focus, .form-select:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
    background: white;
}

.form-select {
    cursor: pointer;
}

.btn-lux {
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    color: white;
    border: none;
    padding: 14px 20px;
    border-radius: 12px;
    font-weight: 600;
    font-size: 1rem;
    transition: all 0.3s ease;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.btn-lux:hover {
    background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(37, 99, 235, 0.4);
    color: white;
}

.btn-lux:active {
    transform: translateY(0);
}

.mb-3 {
    margin-bottom: 1.5rem;
}

label {
    display: block;
    margin-bottom: 8px;
    color: #1e40af;
    font-weight: 600;
}

.form-control:hover, .form-select:hover {
    border-color: #60a5fa;
}

.form-select option {
    padding: 10px;
}
</style>
</head>
<body>
<div class="container my-5">
<div class="glass shadow-lg col-lg-6 mx-auto">
<div class="header-lux text-center">
    <h5>➕ Tambah Akun Baru</h5>
</div>
<div class="p-4">
<form method="post">
<div class="mb-3">
<label class="form-label">Kode Akun</label>
<input type="number" name="kode" class="form-control" placeholder="Masukkan kode akun" required>
</div>
<div class="mb-3">
<label class="form-label">Header Akun</label>
<select name="header" class="form-select" required>
<option value="" selected disabled>Pilih header akun</option>
<option value="Aset">Aset</option>
<option value="Kewajiban">Kewajiban</option>
<option value="Ekuitas">Ekuitas</option>
<option value="Pendapatan">Pendapatan</option>
<option value="Beban">Beban</option>
</select>
</div>
<div class="mb-3">
<label class="form-label">Nama Akun</label>
<input type="text" name="nama" class="form-control" placeholder="Masukkan nama akun" required>
</div>
<button class="btn btn-lux w-100" name="simpan" type="submit">
💾 Simpan Akun
</button>
<a href="tampil_akun.php" class="btn btn-outline-secondary w-100 mt-3">
← Kembali
</a>
</form>
</div>
</div>
</div>
</body>
</html>