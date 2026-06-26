<?php
/**
 * ========================================================================
 * KONEKSI DATABASE - SISTEM INFORMASI APOTEK
 * ========================================================================
 * File: koneksi_asif.php
 * Deskripsi: File koneksi database dan fungsi-fungsi helper untuk CRUD
 * Author: Asif
 * ========================================================================
 */

// ==================== KONFIGURASI DATABASE ====================
$host = "localhost";
$username = "root";
$password = "";
$database = "apotek";

// Membuat koneksi ke database MySQL
$koneksi = mysqli_connect($host, $username, $password, $database);

// Cek apakah koneksi berhasil
if (!$koneksi) {
    die("
    <!DOCTYPE html>
    <html>
    <head>
        <title>Database Connection Error</title>
        <link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css'>
        <style>
            body {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            }
            .error-container {
                background: white;
                border-radius: 20px;
                padding: 40px;
                box-shadow: 0 20px 60px rgba(0,0,0,0.3);
                text-align: center;
                max-width: 500px;
            }
            .error-icon {
                font-size: 4rem;
                color: #e53935;
                margin-bottom: 20px;
            }
            h2 {
                color: #e53935;
                margin-bottom: 15px;
            }
            .error-detail {
                background: #ffebee;
                padding: 15px;
                border-radius: 10px;
                border-left: 4px solid #e53935;
                margin-top: 20px;
                text-align: left;
            }
        </style>
    </head>
    <body>
        <div class='error-container'>
            <div class='error-icon'>⚠️</div>
            <h2>Koneksi Database Gagal!</h2>
            <p>Tidak dapat terhubung ke database. Pastikan MySQL sudah berjalan dan konfigurasi database sudah benar.</p>
            <div class='error-detail'>
                <strong>Error Detail:</strong><br>
                " . mysqli_connect_error() . "
            </div>
            <div style='margin-top: 20px; font-size: 0.9rem; color: #666;'>
                <strong>Troubleshooting:</strong>
                <ul style='text-align: left; margin-top: 10px;'>
                    <li>Pastikan XAMPP/LAMP sudah running</li>
                    <li>Periksa username dan password database</li>
                    <li>Pastikan database '<strong>apotek</strong>' sudah dibuat</li>
                    <li>Cek port MySQL (default: 3306)</li>
                </ul>
            </div>
        </div>
    </body>
    </html>
    ");
}

// Set charset ke UTF-8
mysqli_set_charset($koneksi, "utf8");

// ==================== FUNGSI HELPER UMUM ====================

/**
 * Fungsi untuk mengambil data dari database
 * @param string $query - Query SQL
 * @return array - Array hasil query
 */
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

/**
 * Fungsi untuk mengambil data apoteker
 * @param string $query - Query SQL
 * @return array - Array hasil query
 */
function tampilApoteker($query) {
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

/**
 * Fungsi untuk format Rupiah
 * @param int $angka - Angka yang akan diformat
 * @return string - Format Rupiah
 */
function formatRp($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

// ==================== FUNGSI CRUD APOTEKER ====================

/**
 * Fungsi untuk menambah data apoteker
 * @param string $table - Nama tabel
 * @param array $data - Data yang akan ditambahkan
 * @return bool - True jika berhasil
 */
function tambahApoteker($table, $data) {
    global $koneksi;
    $kolom = implode(", ", array_keys($data));
    $nilai = "'" . implode("', '", array_values($data)) . "'";
    $query = "INSERT INTO $table ($kolom) VALUES ($nilai)";
    return mysqli_query($koneksi, $query);
}

/**
 * Fungsi untuk edit data apoteker
 * @param string $table - Nama tabel
 * @param array $data - Data yang akan diupdate
 * @param string $where - Kondisi WHERE
 * @return bool - True jika berhasil
 */
function editApoteker($table, $data, $where) {
    global $koneksi;
    $set = [];
    foreach ($data as $kolom => $nilai) {
        $set[] = "$kolom = '$nilai'";
    }
    $set_query = implode(", ", $set);
    $query = "UPDATE $table SET $set_query WHERE $where";
    return mysqli_query($koneksi, $query);
}

/**
 * Fungsi untuk hapus data apoteker
 * @param string $table - Nama tabel
 * @param string $where - Kondisi WHERE
 * @return bool - True jika berhasil
 */
function deleteApoteker($table, $where) {
    global $koneksi;
    $query = "DELETE FROM $table WHERE $where";
    return mysqli_query($koneksi, $query);
}

// ==================== FUNGSI CRUD OBAT ====================

/**
 * Fungsi untuk menambah data obat
 * @param array $data - Data obat
 * @return bool - True jika berhasil
 */
function tambahObat($data) {
    global $koneksi;
    $id_obat = mysqli_real_escape_string($koneksi, $data['id_obat']);
    $nama_obat = mysqli_real_escape_string($koneksi, $data['nama_obat']);
    $jenis_obat = mysqli_real_escape_string($koneksi, $data['jenis_obat']);
    $harga = mysqli_real_escape_string($koneksi, $data['harga']);
    $stok = mysqli_real_escape_string($koneksi, $data['stok']);
    $satuan = mysqli_real_escape_string($koneksi, $data['satuan']);
    $id_apoteker = mysqli_real_escape_string($koneksi, $data['id_apoteker']);
    
    $query = "INSERT INTO obat (id_obat, nama_obat, jenis_obat, harga, stok, satuan, id_apoteker) 
              VALUES ('$id_obat', '$nama_obat', '$jenis_obat', '$harga', '$stok', '$satuan', '$id_apoteker')";
    
    return mysqli_query($koneksi, $query);
}

/**
 * Fungsi untuk edit data obat
 * @param array $data - Data obat
 * @param string $id - ID obat
 * @return bool - True jika berhasil
 */
function editObat($data, $id) {
    global $koneksi;
    $nama_obat = mysqli_real_escape_string($koneksi, $data['nama_obat']);
    $jenis_obat = mysqli_real_escape_string($koneksi, $data['jenis_obat']);
    $harga = mysqli_real_escape_string($koneksi, $data['harga']);
    $stok = mysqli_real_escape_string($koneksi, $data['stok']);
    $satuan = mysqli_real_escape_string($koneksi, $data['satuan']);
    $id_apoteker = mysqli_real_escape_string($koneksi, $data['id_apoteker']);
    
    $query = "UPDATE obat SET 
              nama_obat = '$nama_obat',
              jenis_obat = '$jenis_obat',
              harga = '$harga',
              stok = '$stok',
              satuan = '$satuan',
              id_apoteker = '$id_apoteker'
              WHERE id_obat = '$id'";
    
    return mysqli_query($koneksi, $query);
}

/**
 * Fungsi untuk hapus data obat
 * @param string $id - ID obat
 * @return bool - True jika berhasil
 */
function deleteObat($id) {
    global $koneksi;
    $id = mysqli_real_escape_string($koneksi, $id);
    $query = "DELETE FROM obat WHERE id_obat = '$id'";
    return mysqli_query($koneksi, $query);
}

// ==================== FUNGSI GENERATE ID ====================

/**
 * Generate ID Penjualan
 * @return int - ID penjualan baru
 */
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
        return 701;
    }
}

/**
 * Generate ID Detail Penjualan
 * @return int - ID detail penjualan baru
 */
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
        return 901; 
    }
}

/**
 * Generate ID Obat
 * @return int - ID obat baru
 */
function generateIdObat() {
    global $koneksi;
    $query = "SELECT MAX(id_obat) as max_id FROM obat";
    $result = mysqli_query($koneksi, $query);
    $data = mysqli_fetch_assoc($result);
    
    if ($data['max_id'] == null) {
        return 1;
    } else {
        return $data['max_id'] + 1;
    }
}

/**
 * Generate ID Apoteker
 * @return int - ID apoteker baru
 */
function generateIdApoteker() {
    global $koneksi;
    $query = "SELECT MAX(id_apoteker) as max_id FROM apoteker";
    $result = mysqli_query($koneksi, $query);
    $data = mysqli_fetch_assoc($result);
    
    if ($data['max_id'] == null) {
        return 1;
    } else {
        return $data['max_id'] + 1;
    }
}

// ==================== FUNGSI STATISTIK DASHBOARD ====================

/**
 * Get total transaksi
 * @return int - Total transaksi
 */
function getTotalTransaksi() {
    global $koneksi;
    $query = "SELECT COUNT(*) as total FROM penjualan";
    $result = mysqli_query($koneksi, $query);
    $data = mysqli_fetch_assoc($result);
    return $data['total'];
}

/**
 * Get total pendapatan
 * @return int - Total pendapatan
 */
function getTotalPendapatan() {
    global $koneksi;
    $query = "SELECT SUM(total_penjualan) as total FROM penjualan";
    $result = mysqli_query($koneksi, $query);
    $data = mysqli_fetch_assoc($result);
    return $data['total'] ? $data['total'] : 0;
}

/**
 * Get transaksi hari ini
 * @return int - Jumlah transaksi hari ini
 */
function getTransaksiHariIni() {
    global $koneksi;
    $hari_ini = date('Y-m-d');
    $query = "SELECT COUNT(*) as total FROM penjualan WHERE DATE(tgl_jual) = '$hari_ini'";
    $result = mysqli_query($koneksi, $query);
    $data = mysqli_fetch_assoc($result);
    return $data['total'];
}

/**
 * Get obat stok rendah
 * @return int - Jumlah obat stok rendah
 */
function getObatStokRendah() {
    global $koneksi;
    $query = "SELECT COUNT(*) as total FROM obat WHERE stok < 10";
    $result = mysqli_query($koneksi, $query);
    $data = mysqli_fetch_assoc($result);
    return $data['total'];
}

/**
 * Get obat terlaris
 * @param int $limit - Limit data
 * @return array - Data obat terlaris
 */
function getObatTerlaris($limit = 5) {
    global $koneksi;
    $query = "SELECT 
                o.nama_obat,
                o.jenis_obat,
                SUM(dp.qty) as total_terjual,
                SUM(dp.subtotal) as total_omset
              FROM detail_penjualan dp
              JOIN obat o ON dp.id_obat = o.id_obat
              GROUP BY dp.id_obat
              ORDER BY total_terjual DESC
              LIMIT $limit";
    return tampil($query);
}

// ==================== FUNGSI VALIDASI ====================

/**
 * Cek apakah ID sudah ada
 * @param string $table - Nama tabel
 * @param string $column - Nama kolom
 * @param string $id - ID yang dicek
 * @return bool - True jika ID sudah ada
 */
function isIdExist($table, $column, $id) {
    global $koneksi;
    $id = mysqli_real_escape_string($koneksi, $id);
    $query = "SELECT * FROM $table WHERE $column = '$id'";
    $result = mysqli_query($koneksi, $query);
    return mysqli_num_rows($result) > 0;
}

/**
 * Sanitize input data
 * @param string $data - Data yang akan di-sanitize
 * @return string - Data yang sudah di-sanitize
 */
function sanitize($data) {
    global $koneksi;
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    $data = mysqli_real_escape_string($koneksi, $data);
    return $data;
}

/**
 * Format tanggal ke format Indonesia
 * @param string $tanggal - Tanggal format YYYY-MM-DD
 * @return string - Tanggal format Indonesia
 */
function formatTanggalIndo($tanggal) {
    $bulan = array(
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    );
    $pecah = explode('-', $tanggal);
    return $pecah[2] . ' ' . $bulan[(int)$pecah[1]] . ' ' . $pecah[0];
}

/**
 * Generate No SIPA
 * @param int $id_apoteker - ID Apoteker
 * @return string - No SIPA
 */
function generateNoSIPA($id_apoteker) {
    return "SIPA" . str_pad($id_apoteker, 4, "0", STR_PAD_LEFT);
}

// ==================== FUNGSI STOK OBAT ====================

/**
 * Cek stok obat
 * @param string $id_obat - ID Obat
 * @param int $qty_diminta - Quantity yang diminta
 * @return bool - True jika stok mencukupi
 */
function cekStokObat($id_obat, $qty_diminta) {
    global $koneksi;
    $id_obat = mysqli_real_escape_string($koneksi, $id_obat);
    $query = "SELECT stok FROM obat WHERE id_obat = '$id_obat'";
    $result = mysqli_query($koneksi, $query);
    
    if (mysqli_num_rows($result) > 0) {
        $data = mysqli_fetch_assoc($result);
        return $data['stok'] >= $qty_diminta;
    }
    return false;
}

/**
 * Update stok obat
 * @param string $id_obat - ID Obat
 * @param int $qty - Quantity yang dikurangi
 * @return bool - True jika berhasil
 */
function updateStokObat($id_obat, $qty) {
    global $koneksi;
    $id_obat = mysqli_real_escape_string($koneksi, $id_obat);
    $qty = mysqli_real_escape_string($koneksi, $qty);
    $query = "UPDATE obat SET stok = stok - $qty WHERE id_obat = '$id_obat'";
    return mysqli_query($koneksi, $query);
}

// ==================== FUNGSI HELPER TAMBAHAN ====================

/**
 * Fungsi untuk mengambil satu data berdasarkan kondisi
 * @param string $table - Nama tabel
 * @param string $column - Nama kolom
 * @param string $id - ID yang dicari
 * @return array|null - Array data atau null jika tidak ditemukan
 */
function getDataById($table, $column, $id) {
    global $koneksi;
    $id = mysqli_real_escape_string($koneksi, $id);
    $query = "SELECT * FROM $table WHERE $column = '$id'";
    $result = mysqli_query($koneksi, $query);
    
    if ($result && mysqli_num_rows($result) > 0) {
        return mysqli_fetch_assoc($result);
    }
    return null;
}

/**
 * Fungsi untuk validasi ID obat
 * @param string $id_obat - ID Obat
 * @return bool - True jika valid
 */
function validateObatId($id_obat) {
    global $koneksi;
    $id_obat = mysqli_real_escape_string($koneksi, $id_obat);
    $query = "SELECT id_obat FROM obat WHERE id_obat = '$id_obat'";
    $result = mysqli_query($koneksi, $query);
    return ($result && mysqli_num_rows($result) > 0);
}

/**
 * Fungsi untuk validasi ID apoteker
 * @param string $id_apoteker - ID Apoteker
 * @return bool - True jika valid
 */
function validateApotekerId($id_apoteker) {
    global $koneksi;
    $id_apoteker = mysqli_real_escape_string($koneksi, $id_apoteker);
    $query = "SELECT id_apoteker FROM apoteker WHERE id_apoteker = '$id_apoteker'";
    $result = mysqli_query($koneksi, $query);
    return ($result && mysqli_num_rows($result) > 0);
}

/**
 * Fungsi untuk redirect dengan pesan
 * @param string $url - URL tujuan
 * @param string $message - Pesan
 * @param string $type - Tipe pesan (success/error/warning/info)
 */
function redirectWithMessage($url, $message, $type = 'success') {
    session_start();
    $_SESSION['message'] = $message;
    $_SESSION['message_type'] = $type;
    header("Location: $url");
    exit();
}

/**
 * Fungsi untuk validasi input kosong
 * @param array $data - Data yang akan divalidasi
 * @param array $fields - Field yang wajib diisi
 * @return array - Array error
 */
function validateRequired($data, $fields) {
    $errors = [];
    foreach ($fields as $field) {
        if (!isset($data[$field]) || empty(trim($data[$field]))) {
            $errors[] = ucfirst(str_replace('_', ' ', $field)) . " tidak boleh kosong";
        }
    }
    return $errors;
}

/**
 * Fungsi untuk validasi numeric
 * @param mixed $value - Value yang akan divalidasi
 * @param string $fieldName - Nama field
 * @return string|null - Error message atau null
 */
function validateNumeric($value, $fieldName) {
    if (!is_numeric($value) || $value < 0) {
        return "$fieldName harus berupa angka positif";
    }
    return null;
}

/**
 * Log activity (placeholder - bisa dikembangkan lebih lanjut)
 * @param string $activity - Aktivitas yang dilakukan
 * @param string $description - Deskripsi aktivitas
 */
function logActivity($activity, $description) {
    global $koneksi;
    $activity = mysqli_real_escape_string($koneksi, $activity);
    $description = mysqli_real_escape_string($koneksi, $description);
    $timestamp = date('Y-m-d H:i:s');
    // Bisa ditambahkan query insert ke tabel log jika ada
}

/**
 * Set message untuk session
 * @param string $type - Tipe pesan
 * @param string $message - Isi pesan
 */
function setMessage($type, $message) {
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    $_SESSION['message_type'] = $type;
    $_SESSION['message'] = $message;
}

/**
 * Display message dari session
 */
function displayMessage() {
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    
    if (isset($_SESSION['message'])) {
        $type = $_SESSION['message_type'];
        $message = $_SESSION['message'];
        $alert_class = '';
        
        switch($type) {
            case 'success':
                $alert_class = 'alert-success';
                break;
            case 'error':
                $alert_class = 'alert-danger';
                break;
            case 'warning':
                $alert_class = 'alert-warning';
                break;
            case 'info':
                $alert_class = 'alert-info';
                break;
        }
        
        echo "<div class='alert $alert_class alert-dismissible fade show' role='alert'>
                $message
                <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
              </div>";
        
        unset($_SESSION['message']);
        unset($_SESSION['message_type']);
    }
}

/**
 * Close database connection
 */
function closeConnection() {
    global $koneksi;
    mysqli_close($koneksi);
}

// ==================== NOTIFIKASI KONEKSI BERHASIL ====================
// Uncomment baris di bawah untuk debugging (pastikan di-comment untuk production)
// echo "<!-- Database connection successful -->";

?>