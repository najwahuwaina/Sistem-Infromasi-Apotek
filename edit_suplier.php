<?php
include "koneksi.php";

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Error: ID suplier tidak ditemukan!");
}

$id_suplier = $_GET['id'];
$q = mysqli_query($koneksi, "SELECT * FROM suplier WHERE id_suplier='$id_suplier'");
$data = mysqli_fetch_array($q);

if (!$data) {
    die("Error: Data suplier tidak ditemukan!");
}

if (isset($_POST['update'])) {
    $nama_suplier = mysqli_real_escape_string($koneksi, $_POST['nama_suplier']);
    $alamat_suplier = mysqli_real_escape_string($koneksi, $_POST['alamat_suplier']);
    $no_telepon = mysqli_real_escape_string($koneksi, $_POST['no_telepon']);
    
    mysqli_query($koneksi, "UPDATE suplier SET 
        nama_suplier='$nama_suplier',
        alamat_suplier='$alamat_suplier',
        no_telepon='$no_telepon'
        WHERE id_suplier='$id_suplier'");

    header("Location: tampil_suplier.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Suplier</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <div class="card p-4 col-lg-6 mx-auto">
        <h4 class="mb-3">Edit Suplier</h4>

        <form method="post">
            <div class="mb-3">
                <label class="form-label">ID Suplier</label>
                <input type="text" value="<?= htmlspecialchars($data['id_suplier']); ?>" class="form-control" readonly>
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Suplier</label>
                <input type="text" name="nama_suplier" value="<?= htmlspecialchars($data['nama_suplier']); ?>" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <textarea name="alamat_suplier" class="form-control" rows="3" required><?= htmlspecialchars($data['alamat_suplier']); ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">No Telepon</label>
                <input type="text" name="no_telepon" value="<?= htmlspecialchars($data['no_telepon']); ?>" class="form-control" required>
            </div>

            <button class="btn btn-warning" name="update">Update</button>
            <a href="tampil_suplier.php" class="btn btn-secondary">Kembali</a>

        </form>
    </div>
</div>

</body>
</html>