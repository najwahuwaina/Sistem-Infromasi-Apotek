<?php 
include 'koneksiakunnajwa.php';
mysqli_query($conn, "DELETE FROM akun WHERE kode_akun='$_GET[kode]'");
header("Location:tampil_akun.php"); 
?>