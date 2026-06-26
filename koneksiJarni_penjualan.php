<?php
// Koneksi Database
$koneksi = mysqli_connect("localhost", "root", "", "apotek");

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Fungsi untuk menampilkan data
function tampil($query) {
    global $koneksi;
    $result = mysqli_query($koneksi, $query);
    if (!$result) {
        die("Query Error: " . mysqli_error($koneksi));
    }
    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    return $rows;
}

// Fungsi format rupiah
function formatRp($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

// Fungsi generate ID Penjualan otomatis (701, 702, 703, dst)
function generateIdPenjualan() {
    global $koneksi;
    $query = "SELECT id_penjualan FROM penjualan ORDER BY id_penjualan DESC LIMIT 1";
    $result = mysqli_query($koneksi, $query);
    
    if (mysqli_num_rows($result) > 0) {
        $data = mysqli_fetch_assoc($result);
        $lastId = $data['id_penjualan'];
        $num = (int) $lastId + 1;
        return $num;
    } else {
        return 701; // ID awal
    }
}

// Fungsi generate ID Detail Penjualan otomatis (901, 902, 903, dst)
function generateIdDetailPenjualan() {
    global $koneksi;
    $query = "SELECT id_detail_penjualan FROM detail_penjualan ORDER BY id_detail_penjualan DESC LIMIT 1";
    $result = mysqli_query($koneksi, $query);
    
    if (mysqli_num_rows($result) > 0) {
        $data = mysqli_fetch_assoc($result);
        $lastId = $data['id_detail_penjualan'];
        $num = (int) $lastId + 1;
        return $num;
    } else {
        return 901; // ID awal
    }
}
?>