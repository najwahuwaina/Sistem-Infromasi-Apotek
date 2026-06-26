<?php
include 'koneksipembayarannajwa.php';

if (!isset($_GET['id'])) {
    header("Location: tampil_pembayaran.php");
    exit;
}

$id = $_GET['id'];


$hapusJurnal = mysqli_query($conn, "DELETE FROM jurnal WHERE id_bayar='$id'");

$hapusPembayaran = mysqli_query($conn, "DELETE FROM pembayaran WHERE id_bayar='$id'");

if ($hapusPembayaran) {
    echo "<script>
        alert('✅ Pembayaran berhasil dihapus!\\n✅ Jurnal terkait juga telah dihapus!');
        window.location='tampil_pembayaran.php';
    </script>";
} else {
    echo "<script>
        alert('❌ Gagal menghapus pembayaran!');
        window.location='tampil_pembayaran.php';
    </script>";
}
?>
