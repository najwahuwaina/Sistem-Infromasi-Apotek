<?php
include "koneksi_asif.php";
if (!isset($_GET['id'])) {
    header("Location: tampil_pencatatan_beban.php");
    exit;
}
$id = mysqli_real_escape_string($koneksi, $_GET['id']);
$check = mysqli_query($koneksi, "SELECT * FROM pencatatan_beban WHERE id_beban='$id'");
if (mysqli_num_rows($check) > 0) {
    $query = "DELETE FROM pencatatan_beban WHERE id_beban='$id'";
    if (mysqli_query($koneksi, $query)) {
        // Berhasil dihapus
        header("Location: tampil_pencatatan_beban.php?msg=deleted");
    } else {
        // Gagal menghapus
        header("Location: tampil_pencatatan_beban.php?msg=error&detail=" . urlencode(mysqli_error($koneksi)));
    }
} else {
    // Data tidak ditemukan
    header("Location: tampil_pencatatan_beban.php?msg=notfound");
}
exit;
?>