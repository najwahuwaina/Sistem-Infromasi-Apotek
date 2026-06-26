<?php
include "koneksiJarni_apoteker.php";

$id = $_GET['id'];
$q = mysqli_query($koneksi, "SELECT * FROM apoteker WHERE id_apoteker='$id'");
$data = mysqli_fetch_array($q);

if (isset($_POST['update'])) {

    // Jangan ubah id_apoteker dan no_SIPA (read-only)
    $nama    = mysqli_real_escape_string($koneksi, $_POST['nama_apoteker']);
    $telp    = mysqli_real_escape_string($koneksi, $_POST['no_telp_apoteker']);
    $alamat  = mysqli_real_escape_string($koneksi, $_POST['alamat_apoteker']);

    mysqli_query($koneksi, "UPDATE apoteker SET 
        nama_apoteker='$nama',
        no_telp_apoteker='$telp',
        alamat_apoteker='$alamat'
        WHERE id_apoteker='$id' ");

    header("Location: tampil_apoteker.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Apoteker</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <div class="card p-4 col-lg-6 mx-auto">
        <h4 class="mb-3">Edit Apoteker</h4>

        <form method="post">

            <label class="form-label">ID Apoteker</label>
            <input type="text" value="<?= $data['id_apoteker']; ?>" class="form-control mb-3" readonly>

            <label class="form-label">No SIPA</label>
            <input type="text" value="<?= $data['no_SIPA']; ?>" class="form-control mb-3" readonly>

            <label class="form-label">Nama Apoteker</label>
            <input type="text" name="nama_apoteker" value="<?= $data['nama_apoteker']; ?>" class="form-control mb-3">

            <label class="form-label">No Telepon</label>
            <input type="text" name="no_telp_apoteker" value="<?= $data['no_telp_apoteker']; ?>" class="form-control mb-3">

            <label class="form-label">Alamat</label>
            <textarea name="alamat_apoteker" class="form-control mb-3"><?= $data['alamat_apoteker']; ?></textarea>

            <button class="btn btn-warning" name="update">Update</button>
            <a href="tampil_apoteker.php" class="btn btn-secondary">Kembali</a>

        </form>
    </div>
</div>

</body>
</html>