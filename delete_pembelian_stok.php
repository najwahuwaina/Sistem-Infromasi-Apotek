<?php 
include "koneksi.php";

// Ambil ID dari URL
$id_pembelian_stok = isset($_GET['id']) ? mysqli_real_escape_string($koneksi, $_GET['id']) : '';

// Validasi ID harus ada
if (empty($id_pembelian_stok)) {
    session_start();
    $_SESSION['error'] = "ID Pembelian Stok tidak valid!";
    header("Location: tampil_pembelian_stok.php");
    exit;
}

// Cek apakah data pembelian stok ada
$query_check = mysqli_query($koneksi, "SELECT * FROM pembelian_stok WHERE id_pembelian_stok = '$id_pembelian_stok'");
$data_pembelian = mysqli_fetch_array($query_check);

if (!$data_pembelian) {
    session_start();
    $_SESSION['error'] = "Data pembelian stok tidak ditemukan!";
    header("Location: tampil_pembelian_stok.php");
    exit;
}

// Mulai transaksi
mysqli_begin_transaction($koneksi);

try {
    // Hapus detail pembelian stok terlebih dahulu (karena foreign key)
    $query_delete_detail = "DELETE FROM detail_pembelian_stok WHERE id_pembelian_stok = '$id_pembelian_stok'";
    $result_delete_detail = mysqli_query($koneksi, $query_delete_detail);
    
    if (!$result_delete_detail) {
        throw new Exception("Gagal menghapus detail pembelian stok: " . mysqli_error($koneksi));
    }
    
    // Hapus data pembelian stok
    $query_delete_pembelian = "DELETE FROM pembelian_stok WHERE id_pembelian_stok = '$id_pembelian_stok'";
    $result_delete_pembelian = mysqli_query($koneksi, $query_delete_pembelian);
    
    if (!$result_delete_pembelian) {
        throw new Exception("Gagal menghapus data pembelian stok: " . mysqli_error($koneksi));
    }
    
    // Commit transaksi
    mysqli_commit($koneksi);
    
    // Set session untuk notifikasi sukses
    session_start();
    $_SESSION['success'] = "Data pembelian stok berhasil dihapus!";
    
    header("Location: tampil_pembelian_stok.php");
    exit;
    
} catch (Exception $e) {
    // Rollback jika terjadi error
    mysqli_rollback($koneksi);
    
    // Set session untuk notifikasi error
    session_start();
    $_SESSION['error'] = $e->getMessage();
    
    header("Location: tampil_pembelian_stok.php");
    exit;
}
?>