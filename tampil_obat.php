<?php
// Mengimpor file koneksi.php yang berisi konfigurasi koneksi database
include "koneksi_asif.php";

// Mengambil parameter pencarian dari GET
$search = isset($_GET['search']) ? mysqli_real_escape_string($koneksi, $_GET['search']) : '';

// Query dengan kondisi pencarian
if ($search) {
    $query = "SELECT * FROM obat 
              WHERE nama_obat LIKE '%$search%' 
              OR jenis_obat LIKE '%$search%'
              OR id_obat LIKE '%$search%'
              OR satuan LIKE '%$search%'
              ORDER BY id_obat ASC";
} else {
    $query = "SELECT * FROM obat ORDER BY id_obat ASC";
}

$data = mysqli_query($koneksi, $query);
$jumlah_data = mysqli_num_rows($data);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Obat - Sistem Apotek</title>
    
    <!-- Mengimpor Bootstrap CSS versi 5.3.0 dari CDN untuk styling -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    
    <!-- Mengimpor Bootstrap Icons untuk ikon-ikon di halaman -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        /* Styling untuk body - membuat background gradient dan mengatur tinggi minimum */
        body {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%); /* Gradient biru */
            min-height: 100vh; /* Tinggi minimum 100% viewport height */
            padding: 20px 0; /* Padding atas bawah 20px */
        }
        
        /* Container utama - kotak putih yang menampung semua konten */
        .main-container {
            background: white; /* Background putih */
            border-radius: 20px; /* Sudut melengkung */
            box-shadow: 0 20px 60px rgba(0,0,0,0.3); /* Bayangan untuk efek 3D */
            padding: 40px; /* Padding dalam container */
            animation: slideUp 0.5s ease-out; /* Animasi muncul dari bawah */
        }
        
        /* Animasi slideUp - efek muncul dari bawah dengan fade in */
        @keyframes slideUp {
            from {
                opacity: 0; /* Dimulai transparan */
                transform: translateY(30px); /* Posisi awal 30px ke bawah */
            }
            to {
                opacity: 1; /* Menjadi terlihat penuh */
                transform: translateY(0); /* Kembali ke posisi normal */
            }
        }
        
        /* Styling untuk heading h3 */
        h3 {
            color: #1565c0; /* Warna biru */
            font-weight: 700; /* Tebal font */
            margin-bottom: 30px; /* Jarak bawah 30px */
            position: relative; /* Untuk menempatkan garis bawah */
            display: inline-block; /* Agar garis bawah hanya sepanjang teks */
        }
        
        /* Garis bawah dekoratif pada h3 */
        h3:after {
            content: ''; /* Konten kosong */
            position: absolute; /* Posisi absolut relatif terhadap h3 */
            bottom: -10px; /* 10px di bawah teks */
            left: 0; /* Dari kiri */
            width: 60px; /* Lebar garis 60px */
            height: 4px; /* Tinggi garis 4px */
            background: linear-gradient(to right, #1e88e5, #1565c0); /* Gradient biru */
            border-radius: 2px; /* Sudut sedikit melengkung */
        }
        
        /* Styling tombol primary (Tambah Obat) */
        .btn-primary {
            background: linear-gradient(135deg, #1e88e5 0%, #1565c0 100%); /* Gradient biru */
            border: none; /* Tanpa border */
            padding: 12px 30px; /* Padding dalam tombol */
            border-radius: 50px; /* Tombol berbentuk pill (oval) */
            font-weight: 600; /* Font semi-bold */
            transition: all 0.3s ease; /* Transisi halus untuk semua perubahan */
            box-shadow: 0 4px 15px rgba(30, 136, 229, 0.4); /* Bayangan tombol */
        }
        
        /* Efek hover pada tombol primary */
        .btn-primary:hover {
            transform: translateY(-2px); /* Tombol terangkat 2px ke atas */
            box-shadow: 0 6px 20px rgba(30, 136, 229, 0.6); /* Bayangan lebih besar */
        }
        
        /* Search Box Styling */
        .search-container {
            background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(30, 136, 229, 0.1);
        }
        
        .search-box {
            position: relative;
            max-width: 600px;
            margin: 0 auto;
        }
        
        .search-box input {
            width: 100%;
            padding: 15px 50px 15px 50px;
            border: 2px solid #1e88e5;
            border-radius: 50px;
            font-size: 1rem;
            transition: all 0.3s ease;
            box-shadow: 0 3px 10px rgba(30, 136, 229, 0.2);
        }
        
        .search-box input:focus {
            outline: none;
            border-color: #1565c0;
            box-shadow: 0 5px 20px rgba(30, 136, 229, 0.3);
        }
        
        .search-box .search-icon {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: #1565c0;
            font-size: 1.3rem;
        }
        
        .search-box .clear-icon {
            position: absolute;
            right: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: #999;
            font-size: 1.2rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: none;
        }
        
        .search-box .clear-icon:hover {
            color: #e53935;
        }
        
        .search-box input:not(:placeholder-shown) ~ .clear-icon {
            display: block;
        }
        
        .search-info {
            text-align: center;
            margin-top: 15px;
            color: #1565c0;
            font-weight: 600;
        }
        
        /* Stats Info */
        .stats-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #f8f9fa;
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            border-left: 4px solid #1e88e5;
        }
        
        .stats-info .stat-item {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .stats-info .stat-icon {
            font-size: 1.5rem;
            color: #1565c0;
        }
        
        .stats-info .stat-value {
            font-size: 1.3rem;
            font-weight: 700;
            color: #1565c0;
        }
        
        .stats-info .stat-label {
            font-size: 0.85rem;
            color: #666;
        }
        
        /* Container untuk tabel dengan scroll horizontal jika diperlukan */
        .table-container {
            overflow-x: auto; /* Scroll horizontal jika tabel terlalu lebar */
            border-radius: 15px; /* Sudut melengkung */
            box-shadow: 0 5px 20px rgba(30, 136, 229, 0.15); /* Bayangan halus biru */
        }
        
        /* Styling tabel */
        .table {
            margin-bottom: 0; /* Hapus margin bawah default */
            border-radius: 15px; /* Sudut melengkung */
            overflow: hidden; /* Sembunyikan overflow untuk border-radius */
        }
        
        /* Header tabel (thead) */
        .table thead {
            background: linear-gradient(135deg, #1e88e5 0%, #1565c0 100%); /* Gradient biru */
            color: white; /* Teks putih */
        }
        
        /* Cell header tabel (th) */
        .table thead th {
            border: none; /* Tanpa border */
            padding: 18px 15px; /* Padding dalam cell */
            font-weight: 600; /* Font semi-bold */
            text-transform: uppercase; /* Teks huruf kapital semua */
            font-size: 0.85rem; /* Ukuran font lebih kecil */
            letter-spacing: 0.5px; /* Jarak antar huruf */
        }
        
        /* Baris dalam body tabel (tr) */
        .table tbody tr {
            transition: all 0.3s ease; /* Transisi halus */
            border-bottom: 1px solid #f0f0f0; /* Garis bawah tipis */
        }
        
        /* Efek hover pada baris tabel */
        .table tbody tr:hover {
            background-color: #e3f2fd; /* Background biru muda */
            transform: scale(1.01); /* Sedikit membesar (1%) */
            box-shadow: 0 3px 10px rgba(30, 136, 229, 0.15); /* Bayangan saat hover */
        }
        
        /* Cell data tabel (td) */
        .table tbody td {
            padding: 15px; /* Padding dalam cell */
            vertical-align: middle; /* Vertikal align tengah */
            color: #333; /* Warna teks abu-abu gelap */
        }
        
        /* Highlight untuk hasil pencarian */
        .highlight {
            background-color: #ffeb3b;
            padding: 2px 4px;
            border-radius: 3px;
            font-weight: 600;
        }
        
        /* Tombol warning (Edit) - gradient cyan/teal */
        .btn-warning {
            background: linear-gradient(135deg, #00acc1 0%, #00838f 100%); /* Gradient cyan */
            border: none; /* Tanpa border */
            color: white; /* Teks putih */
            padding: 8px 20px; /* Padding dalam tombol */
            border-radius: 50px; /* Bentuk pill */
            font-weight: 600; /* Font semi-bold */
            transition: all 0.3s ease; /* Transisi halus */
            box-shadow: 0 3px 10px rgba(0, 172, 193, 0.3); /* Bayangan cyan */
        }
        
        /* Efek hover tombol warning */
        .btn-warning:hover {
            transform: translateY(-2px); /* Terangkat 2px */
            box-shadow: 0 5px 15px rgba(0, 172, 193, 0.5); /* Bayangan lebih besar */
            color: white; /* Pertahankan warna putih */
        }
        
        /* Tombol danger (Hapus) - gradient biru muda */
        .btn-danger {
            background: linear-gradient(135deg, #0288d1 0%, #0277bd 100%); /* Gradient biru muda */
            border: none; /* Tanpa border */
            padding: 8px 20px; /* Padding dalam tombol */
            border-radius: 50px; /* Bentuk pill */
            font-weight: 600; /* Font semi-bold */
            transition: all 0.3s ease; /* Transisi halus */
            box-shadow: 0 3px 10px rgba(2, 136, 209, 0.3); /* Bayangan biru */
        }
        
        /* Efek hover tombol danger */
        .btn-danger:hover {
            transform: translateY(-2px); /* Terangkat 2px */
            box-shadow: 0 5px 15px rgba(2, 136, 209, 0.5); /* Bayangan lebih besar */
        }
        
        /* Styling badge (label ID Obat) */
        .badge {
            padding: 8px 15px; /* Padding dalam badge */
            border-radius: 50px; /* Bentuk pill */
            font-weight: 600; /* Font semi-bold */
        }
        
        /* Badge dengan background biru */
        .badge.bg-secondary {
            background: linear-gradient(135deg, #546e7a 0%, #37474f 100%) !important;
        }
        
        /* Section header yang berisi judul dan tombol tambah */
        .header-section {
            display: flex; /* Flexbox layout */
            justify-content: space-between; /* Item di ujung kiri dan kanan */
            align-items: center; /* Vertikal align tengah */
            margin-bottom: 30px; /* Jarak bawah 30px */
            flex-wrap: wrap; /* Wrap ke baris baru jika tidak muat */
            gap: 20px; /* Jarak antar item */
        }
        
        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #999;
        }
        
        .empty-state i {
            font-size: 4rem;
            margin-bottom: 20px;
            opacity: 0.5;
            color: #1e88e5;
        }
        
        .empty-state h5 {
            color: #666;
            margin-bottom: 15px;
        }
        
        .btn-reset {
            background: linear-gradient(135deg, #546e7a 0%, #37474f 100%);
            border: none;
            color: white;
            padding: 10px 25px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-reset:hover {
            transform: translateY(-2px);
            color: white;
        }
        
        /* Responsive design untuk layar kecil (mobile) */
        @media (max-width: 768px) {
            .header-section {
                flex-direction: column; /* Stack vertikal */
                align-items: flex-start; /* Align ke kiri */
            }
            
            .search-box input {
                padding: 12px 45px 12px 45px;
                font-size: 0.9rem;
            }
            
            .stats-info {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
        }
    </style>
</head>
<body>

<!-- Container Bootstrap dengan margin top -->
<div class="container mt-4">
    <!-- Container utama dengan styling custom -->
    <div class="main-container">
        <!-- Section header dengan judul dan tombol -->
        <div class="header-section">
            <!-- Bagian judul halaman -->
            <div>
                <h3>
                    <!-- Icon kapsul dari Bootstrap Icons -->
                    <i class="bi bi-capsule"></i> Master Data Obat
                </h3>
            </div>
            <!-- Tombol untuk menambah obat baru -->
            <a href="tambah_obat.php" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Tambah Obat
            </a>
        </div>

        <!-- Search Container -->
        <div class="search-container">
            <form method="GET" action="">
                <div class="search-box">
                    <i class="bi bi-search search-icon"></i>
                    <input 
                        type="text" 
                        name="search" 
                        id="searchInput"
                        placeholder="Cari nama obat, jenis, ID, atau satuan..." 
                        value="<?= htmlspecialchars($search); ?>"
                        autocomplete="off"
                    >
                    <i class="bi bi-x-circle-fill clear-icon" onclick="clearSearch()"></i>
                </div>
            </form>
            <?php if ($search): ?>
            <div class="search-info">
                <i class="bi bi-info-circle"></i> 
                Menampilkan hasil pencarian untuk: "<strong><?= htmlspecialchars($search); ?></strong>" 
                (<?= $jumlah_data; ?> data ditemukan)
            </div>
            <?php endif; ?>
        </div>

        <!-- Stats Info -->
        <div class="stats-info">
            <div class="stat-item">
                <i class="bi bi-capsule-pill stat-icon"></i>
                <div>
                    <div class="stat-value"><?= $jumlah_data; ?></div>
                    <div class="stat-label"><?= $search ? 'Hasil Ditemukan' : 'Total Obat'; ?></div>
                </div>
            </div>
            <?php if ($search): ?>
            <a href="tampil_obat.php" class="btn btn-reset">
                <i class="bi bi-arrow-clockwise"></i> Reset Pencarian
            </a>
            <?php endif; ?>
        </div>

        <?php if ($jumlah_data > 0): ?>
        <!-- Container tabel dengan scroll horizontal -->
        <div class="table-container">
            <!-- Tabel dengan class Bootstrap hover effect -->
            <table class="table table-hover">
                <!-- Header tabel -->
                <thead>
                    <tr>
                        <th><i class="bi bi-hash"></i> ID Obat</th>
                        <th><i class="bi bi-capsule"></i> Nama Obat</th>
                        <th><i class="bi bi-tags"></i> Jenis</th>
                        <th><i class="bi bi-currency-dollar"></i> Harga</th>
                        <th><i class="bi bi-box"></i> Satuan</th>
                        <th><i class="bi bi-person-badge"></i> ID Apoteker</th>
                        <th><i class="bi bi-gear"></i> Aksi</th>
                    </tr>
                </thead>
                <!-- Body tabel -->
                <tbody>
                    <?php 
                    // Function untuk highlight hasil pencarian (dipindahkan keluar dari loop)
                    function highlightText($text, $search) {
                        if (empty($search)) return htmlspecialchars($text);
                        $highlighted = preg_replace(
                            '/(' . preg_quote($search, '/') . ')/i',
                            '<span class="highlight">$1</span>',
                            htmlspecialchars($text)
                        );
                        return $highlighted;
                    }
                    
                    while ($row = mysqli_fetch_assoc($data)) { 
                    ?>
                    <tr>
                        <td>
                            <span class="badge bg-secondary">
                                <?= highlightText($row['id_obat'], $search); ?>
                            </span>
                        </td>
                        <td><strong><?= highlightText($row['nama_obat'], $search); ?></strong></td>
                        <td><?= highlightText($row['jenis_obat'], $search); ?></td>
                        <td><strong>Rp <?= number_format($row['harga'], 0, ',', '.'); ?></strong></td>
                        <td><?= highlightText($row['satuan'], $search); ?></td>
                        <td><?= htmlspecialchars($row['id_apoteker']); ?></td>
                        <td>
                            <a href="edit_obat.php?id=<?= $row['id_obat']; ?>" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil-square"></i> Edit
                            </a>
                            <a href="delete_obat.php?id=<?= $row['id_obat']; ?>" 
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Hapus data obat <?= htmlspecialchars($row['nama_obat']); ?>?')">
                                <i class="bi bi-trash"></i> Hapus
                            </a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
        <!-- Empty State jika tidak ada data -->
        <div class="empty-state">
            <i class="bi bi-inbox"></i>
            <?php if ($search): ?>
                <h5>Tidak Ada Hasil Ditemukan</h5>
                <p>Tidak ada obat yang cocok dengan pencarian "<strong><?= htmlspecialchars($search); ?></strong>"</p>
                <a href="tampil_obat.php" class="btn btn-reset mt-3">
                    <i class="bi bi-arrow-clockwise"></i> Tampilkan Semua Data
                </a>
            <?php else: ?>
                <h5>Belum Ada Data Obat</h5>
                <p>Klik tombol "Tambah Obat" untuk menambahkan data pertama Anda.</p>
                <a href="tambah_obat.php" class="btn btn-primary mt-3">
                    <i class="bi bi-plus-circle"></i> Tambah Obat Sekarang
                </a>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Mengimpor Bootstrap JavaScript Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
// Auto-submit form saat mengetik (dengan delay)
let searchTimeout;
const searchInput = document.getElementById('searchInput');

searchInput.addEventListener('input', function() {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
        this.form.submit();
    }, 500); // Delay 500ms setelah user berhenti mengetik
});

// Function untuk clear search
function clearSearch() {
    window.location.href = 'tampil_obat.php';
}

// Focus pada search input saat halaman dimuat
window.addEventListener('load', function() {
    if (searchInput.value === '') {
        searchInput.focus();
    }
});

// Keyboard shortcut: Ctrl+K atau Cmd+K untuk focus ke search
document.addEventListener('keydown', function(e) {
    if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
        e.preventDefault();
        searchInput.focus();
        searchInput.select();
    }
});
</script>
</body>
</html>