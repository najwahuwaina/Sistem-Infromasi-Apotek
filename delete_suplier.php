<?php
include "koneksi.php";

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Error: ID suplier tidak ditemukan!");
}

$id_suplier = $_GET['id'];

// Hapus data dari tabel suplier
mysqli_query($koneksi, "DELETE FROM suplier WHERE id_suplier='$id_suplier'");

header("Location: tampil_suplier.php");
exit();
?>