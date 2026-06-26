<?php
include "koneksiNadia_pegawai.php";

// 1. Ambil ID dari URL
$id = isset($_GET['id']) ? $_GET['id'] : '';

if (!empty($id)) {
    // 2. Gunakan mysqli_real_escape_string agar aman dari karakter aneh
    $id_pegawai = mysqli_real_escape_string($koneksi, $id);

    // 3. Eksekusi Query Hapus
    $query = "DELETE FROM pegawai WHERE id_pegawai = '$id_pegawai'";
    $hasil = mysqli_query($koneksi, $query);

    if ($hasil) {
        // Jika berhasil, arahkan ke halaman tampil dengan notifikasi browser
        echo "<script>
                alert('Data Pegawai Berhasil Dihapus!');
                window.location='tampil_pegawai.php';
              </script>";
    } else {
        // Jika gagal (biasanya karena relasi database/ada data gaji)
        echo "<script>
                alert('Gagal menghapus! Data ini mungkin terhubung dengan tabel penggajian.');
                console.log('Error: " . mysqli_error($koneksi) . "');
                window.location='tampil_pegawai.php';
              </script>";
    }
} else {
    echo "<script>
            alert('ID Pegawai tidak ditemukan!');
            window.location='tampil_pegawai.php';
          </script>";
}

exit;
?>