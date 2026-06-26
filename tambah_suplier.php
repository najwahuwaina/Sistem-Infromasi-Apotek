<?php 
include "koneksi.php";

// Ambil ID terakhir dari suplier untuk generate ID berikutnya
$last_id_query = mysqli_query($koneksi, "SELECT MAX(id_suplier) as last_id FROM suplier");
$last_id_data = mysqli_fetch_array($last_id_query);
$next_id = ($last_id_data['last_id'] > 0) ? $last_id_data['last_id'] + 1 : 301; // Default 301 jika tabel kosong

if (isset($_POST['simpan'])) {
    // ID sudah otomatis di-generate, tidak perlu dari form
    $nama_suplier = mysqli_real_escape_string($koneksi, $_POST['nama_suplier']);
    $alamat_suplier = mysqli_real_escape_string($koneksi, $_POST['alamat_suplier']);
    $no_telepon = mysqli_real_escape_string($koneksi, $_POST['no_telepon']);

    // Generate ID baru untuk data yang akan disimpan
    // Ambil ulang ID terbaru untuk menghindari koncurrent insert
    $check_id_query = mysqli_query($koneksi, "SELECT MAX(id_suplier) as last_id FROM suplier");
    $check_id_data = mysqli_fetch_array($check_id_query);
    $new_id = ($check_id_data['last_id'] > 0) ? $check_id_data['last_id'] + 1 : 301;

    // Validasi input tidak kosong
    if (empty($nama_suplier) || empty($alamat_suplier) || empty($no_telepon)) {
        $error = "Semua field harus diisi!";
    } else {
        $query = "INSERT INTO suplier (id_suplier, nama_suplier, alamat_suplier, no_telepon)
                  VALUES ('$new_id', '$nama_suplier', '$alamat_suplier', '$no_telepon')";

        $result = mysqli_query($koneksi, $query);

        if ($result) {
            header("Location: tampil_suplier.php");
            exit;
        } else {
            $error = "Gagal menambah data: " . mysqli_error($koneksi);
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Suplier</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f3f6ff;
        }
        .card-custom {
            border-radius: 15px;
            border: none;
            box-shadow: 0px 4px 15px rgba(0,0,0,0.1);
        }
        .btn-primary {
            background: #4b7bec;
            border-color: #4b7bec;
        }
        .btn-primary:hover {
            background: #3867d6;
            border-color: #3867d6;
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="card p-4 col-lg-6 mx-auto card-custom">
        <h4 class="mb-3 text-center"><i class="fa-solid fa-truck"></i> Tambah Data Suplier</h4>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="post">
            <div class="mb-3">
                <label class="form-label">ID Suplier</label>
                <input type="text" value="<?= $next_id; ?>" class="form-control" readonly>
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Suplier</label>
                <input type="text" name="nama_suplier" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <textarea name="alamat_suplier" class="form-control" rows="3" required></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">No Telepon</label>
                <input type="text" name="no_telepon" class="form-control" required>
            </div>

            <div class="d-flex justify-content-between">
                <button type="submit" name="simpan" class="btn btn-primary">
                    <i class="fa-solid fa-save"></i> Simpan
                </button>
                <a href="tampil_suplier.php" class="btn btn-secondary">
                    <i class="fa-solid fa-arrow-left"></i> Kembali
                </a>
            </div>
        </form>
    </div>
</div>

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

</body>
</html>