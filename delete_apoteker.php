<?php
include "koneksiJarni_apoteker.php";

$id = $_GET['id'];

mysqli_query($koneksi, "DELETE FROM apoteker WHERE id_apoteker='$id'");

header("Location: tampil_apoteker.php");
?>
