<?php
include "koneksiNadia_penggajian.php";

// 1. Ambil ID dari URL
$id = isset($_GET['id']) ? $_GET['id'] : '';

if (!empty($id)) {
    // 2. Gunakan function delete_penggajian dari koneksi
    if (delete_penggajian($id)) {
        // Jika berhasil, arahkan ke halaman tampil dengan notifikasi
        echo "<script>
                alert('✅ Data Penggajian Berhasil Dihapus!');
                window.location='tampil_penggajian.php';
              </script>";
    } else {
        // Jika gagal
        echo "<script>
                alert('❌ Gagal menghapus data penggajian!');
                window.location='tampil_penggajian.php';
              </script>";
    }
} else {
    echo "<script>
            alert('⚠️ ID Penggajian tidak ditemukan!');
            window.location='tampil_penggajian.php';
          </script>";
}

exit;
?>