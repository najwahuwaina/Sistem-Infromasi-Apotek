<?php
include "koneksi_asif.php";

// Mengambil parameter pencarian dari GET
$search = isset($_GET['search']) ? mysqli_real_escape_string($koneksi, $_GET['search']) : '';
$filter_bulan = isset($_GET['bulan']) ? mysqli_real_escape_string($koneksi, $_GET['bulan']) : '';
$filter_tahun = isset($_GET['tahun']) ? mysqli_real_escape_string($koneksi, $_GET['tahun']) : '';

// Query dengan kondisi pencarian dan filter
$where_conditions = [];

if ($search) {
    $where_conditions[] = "(nama_beban LIKE '%$search%' 
                          OR keterangan LIKE '%$search%'
                          OR id_beban LIKE '%$search%'
                          OR id_pegawai LIKE '%$search%')";
}

if ($filter_bulan && $filter_tahun) {
    $where_conditions[] = "MONTH(tgl) = '$filter_bulan' AND YEAR(tgl) = '$filter_tahun'";
} elseif ($filter_tahun) {
    $where_conditions[] = "YEAR(tgl) = '$filter_tahun'";
}

$where_clause = '';
if (count($where_conditions) > 0) {
    $where_clause = "WHERE " . implode(" AND ", $where_conditions);
}

$query = "SELECT * FROM pencatatan_beban $where_clause ORDER BY tgl DESC, id_beban DESC";
$data = mysqli_query($koneksi, $query);

// Cek error query
if (!$data) {
    die("Error Query: " . mysqli_error($koneksi));
}

// Hitung total beban dengan filter yang sama
$total_query = mysqli_query($koneksi, "SELECT SUM(nominal) as total FROM pencatatan_beban $where_clause");
if ($total_query) {
    $total_data = mysqli_fetch_assoc($total_query);
    $total_beban = $total_data['total'] ?? 0;
} else {
    $total_beban = 0;
}

// Hitung jumlah data
$jumlah_data = mysqli_num_rows($data);

// Hitung total keseluruhan (tanpa filter)
$total_all_query = mysqli_query($koneksi, "SELECT SUM(nominal) as total FROM pencatatan_beban");
$total_all_data = mysqli_fetch_assoc($total_all_query);
$total_beban_all = $total_all_data['total'] ?? 0;

// Daftar bulan
$bulan_list = [
    '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
    '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
    '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pencatatan Beban - Sistem Apotek</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            min-height: 100vh;
            padding: 20px 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .main-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            padding: 40px;
            animation: slideUp 0.5s ease-out;
        }
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        h3 {
            color: #1565c0;
            font-weight: 700;
            margin-bottom: 30px;
            position: relative;
            display: inline-block;
        }
        h3:after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 60px;
            height: 4px;
            background: linear-gradient(to right, #1e88e5, #1565c0);
            border-radius: 2px;
        }
        .btn-primary {
            background: linear-gradient(135deg, #1e88e5 0%, #1565c0 100%);
            border: none;
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(30, 136, 229, 0.4);
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(30, 136, 229, 0.6);
        }
        .btn-success {
            background: linear-gradient(135deg, #00acc1 0%, #00838f 100%);
            border: none;
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 172, 193, 0.4);
        }
        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 172, 193, 0.6);
        }
        
        /* Search and Filter Styles */
        .search-filter-container {
            background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(30, 136, 229, 0.1);
        }
        
        .search-box {
            position: relative;
            margin-bottom: 20px;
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
        
        .filter-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-top: 15px;
        }
        
        .filter-item label {
            display: block;
            font-weight: 600;
            color: #1565c0;
            margin-bottom: 8px;
            font-size: 0.9rem;
        }
        
        .filter-item select {
            width: 100%;
            padding: 10px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            transition: all 0.3s ease;
        }
        
        .filter-item select:focus {
            border-color: #1e88e5;
            outline: none;
            box-shadow: 0 0 0 0.2rem rgba(30, 136, 229, 0.15);
        }
        
        .filter-actions {
            display: flex;
            gap: 10px;
            align-items: flex-end;
            margin-top: 10px;
        }
        
        .btn-filter {
            background: linear-gradient(135deg, #1e88e5 0%, #1565c0 100%);
            border: none;
            color: white;
            padding: 10px 25px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-filter:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(30, 136, 229, 0.4);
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
        
        .search-info {
            text-align: center;
            margin-top: 15px;
            padding: 10px;
            background: white;
            border-radius: 10px;
            color: #1565c0;
            font-weight: 600;
        }
        
        /* Highlight untuk hasil pencarian */
        .highlight {
            background-color: #ffeb3b;
            padding: 2px 4px;
            border-radius: 3px;
            font-weight: 600;
        }
        
        .table-container {
            overflow-x: auto;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(30, 136, 229, 0.15);
            margin-top: 20px;
        }
        .table {
            margin-bottom: 0;
            border-radius: 15px;
            overflow: hidden;
        }
        .table thead {
            background: linear-gradient(135deg, #1e88e5 0%, #1565c0 100%);
            color: white;
        }
        .table thead th {
            border: none;
            padding: 18px 15px;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
        }
        .table tbody tr {
            transition: all 0.3s ease;
            border-bottom: 1px solid #f0f0f0;
        }
        .table tbody tr:hover {
            background-color: #e3f2fd;
            transform: scale(1.01);
            box-shadow: 0 3px 10px rgba(30, 136, 229, 0.15);
        }
        .table tbody td {
            padding: 15px;
            vertical-align: middle;
            color: #333;
        }
        .btn-warning {
            background: linear-gradient(135deg, #00acc1 0%, #00838f 100%);
            border: none;
            color: white;
            padding: 8px 20px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 3px 10px rgba(0, 172, 193, 0.3);
            font-size: 0.85rem;
        }
        .btn-warning:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 172, 193, 0.5);
            color: white;
        }
        .btn-danger {
            background: linear-gradient(135deg, #0288d1 0%, #0277bd 100%);
            border: none;
            padding: 8px 20px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 3px 10px rgba(2, 136, 209, 0.3);
            font-size: 0.85rem;
        }
        .btn-danger:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(2, 136, 209, 0.5);
        }
        .badge {
            padding: 8px 15px;
            border-radius: 50px;
            font-weight: 600;
        }
        .badge.bg-secondary {
            background: linear-gradient(135deg, #546e7a 0%, #37474f 100%) !important;
        }
        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 20px;
        }
        .button-group {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        .stats-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(30, 136, 229, 0.15);
            border-left: 4px solid #1e88e5;
            transition: transform 0.3s ease;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
        .stat-value {
            font-size: 1.8rem;
            font-weight: 700;
            color: #1565c0;
        }
        .stat-label {
            color: #666;
            font-size: 0.9rem;
            margin-top: 5px;
        }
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
        @media (max-width: 768px) {
            .header-section {
                flex-direction: column;
                align-items: flex-start;
            }
            .button-group {
                width: 100%;
            }
            .button-group .btn {
                flex: 1;
            }
            .btn-sm {
                padding: 6px 15px;
                font-size: 0.8rem;
            }
            .filter-row {
                grid-template-columns: 1fr;
            }
            .filter-actions {
                flex-direction: column;
                width: 100%;
            }
            .filter-actions .btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>

<div class="container mt-4">
    <div class="main-container">
        <div class="header-section">
            <div>
                <h3><i class="bi bi-cash-stack"></i> Pencatatan Beban Perusahaan</h3>
            </div>
            <div class="button-group">
                <a href="laporan_pencatatan_beban.php" class="btn btn-success">
                    <i class="bi bi-file-earmark-bar-graph"></i> Lihat Laporan
                </a>
                <a href="tambah_pencatatan_beban.php" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Tambah Beban
                </a>
            </div>
        </div>

        <!-- Search and Filter Container -->
        <div class="search-filter-container">
            <form method="GET" action="" id="searchForm">
                <!-- Search Box -->
                <div class="search-box">
                    <i class="bi bi-search search-icon"></i>
                    <input 
                        type="text" 
                        name="search" 
                        id="searchInput"
                        placeholder="Cari jenis beban, keterangan, ID beban, atau ID pegawai..." 
                        value="<?= htmlspecialchars($search); ?>"
                        autocomplete="off"
                    >
                    <i class="bi bi-x-circle-fill clear-icon" onclick="clearSearch()"></i>
                </div>
                
                <!-- Filter Row -->
                <div class="filter-row">
                    <div class="filter-item">
                        <label><i class="bi bi-calendar-month"></i> Bulan</label>
                        <select name="bulan" id="filterBulan" onchange="applyFilter()">
                            <option value="">Semua Bulan</option>
                            <?php foreach ($bulan_list as $key => $value): ?>
                                <option value="<?= $key; ?>" <?= $filter_bulan == $key ? 'selected' : ''; ?>>
                                    <?= $value; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="filter-item">
                        <label><i class="bi bi-calendar"></i> Tahun</label>
                        <select name="tahun" id="filterTahun" onchange="applyFilter()">
                            <option value="">Semua Tahun</option>
                            <?php for ($i = 2020; $i <= date('Y') + 1; $i++): ?>
                                <option value="<?= $i; ?>" <?= $filter_tahun == $i ? 'selected' : ''; ?>>
                                    <?= $i; ?>
                                </option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    
                    <div class="filter-actions">
                        <button type="submit" class="btn btn-filter">
                            <i class="bi bi-funnel"></i> Terapkan Filter
                        </button>
                        <?php if ($search || $filter_bulan || $filter_tahun): ?>
                        <a href="tampil_pencatatan_beban.php" class="btn btn-reset">
                            <i class="bi bi-arrow-clockwise"></i> Reset
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </form>
            
            <?php if ($search || $filter_bulan || $filter_tahun): ?>
            <div class="search-info">
                <i class="bi bi-info-circle"></i> 
                <?php if ($search): ?>
                    Hasil pencarian "<strong><?= htmlspecialchars($search); ?></strong>"
                <?php endif; ?>
                <?php if ($filter_bulan && $filter_tahun): ?>
                    untuk periode <strong><?= $bulan_list[$filter_bulan]; ?> <?= $filter_tahun; ?></strong>
                <?php elseif ($filter_tahun): ?>
                    untuk tahun <strong><?= $filter_tahun; ?></strong>
                <?php endif; ?>
                - Ditemukan <strong><?= $jumlah_data; ?></strong> data
            </div>
            <?php endif; ?>
        </div>

        <!-- Stats Row -->
        <div class="stats-row">
            <div class="stat-card">
                <div class="stat-value">
                    <i class="bi bi-calculator"></i> Rp <?= number_format($total_beban, 0, ',', '.'); ?>
                </div>
                <div class="stat-label">
                    <?= ($search || $filter_bulan || $filter_tahun) ? 'Total Beban (Filter)' : 'Total Beban Keseluruhan'; ?>
                </div>
            </div>
            <div class="stat-card" style="border-left-color: #0277bd;">
                <div class="stat-value" style="color: #0277bd;">
                    <i class="bi bi-file-earmark-text"></i> <?= $jumlah_data; ?>
                </div>
                <div class="stat-label">
                    <?= ($search || $filter_bulan || $filter_tahun) ? 'Transaksi Ditemukan' : 'Total Transaksi'; ?>
                </div>
            </div>
            <?php if ($search || $filter_bulan || $filter_tahun): ?>
            <div class="stat-card" style="border-left-color: #00acc1;">
                <div class="stat-value" style="color: #00acc1;">
                    <i class="bi bi-graph-up"></i> Rp <?= number_format($total_beban_all, 0, ',', '.'); ?>
                </div>
                <div class="stat-label">Total Keseluruhan Data</div>
            </div>
            <?php endif; ?>
        </div>

        <?php if ($jumlah_data > 0): ?>
        <div class="table-container">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th><i class="bi bi-hash"></i> ID</th>
                        <th><i class="bi bi-calendar3"></i> Tanggal</th>
                        <th><i class="bi bi-tags"></i> Jenis Beban</th>
                        <th><i class="bi bi-currency-dollar"></i> Nominal</th>
                        <th><i class="bi bi-chat-left-text"></i> Keterangan</th>
                        <th><i class="bi bi-person-badge"></i> ID Pegawai</th>
                        <th style="text-align: center;"><i class="bi bi-gear"></i> Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    // Function untuk highlight hasil pencarian
                    function highlightText($text, $search) {
                        if (empty($search) || empty($text)) return htmlspecialchars($text);
                        $highlighted = preg_replace(
                            '/(' . preg_quote($search, '/') . ')/i',
                            '<span class="highlight">$1</span>',
                            htmlspecialchars($text)
                        );
                        return $highlighted;
                    }
                    
                    while ($row = mysqli_fetch_assoc($data)): 
                    ?>
                    <tr>
                        <td>
                            <span class="badge bg-secondary">
                                <?= highlightText($row['id_beban'], $search); ?>
                            </span>
                        </td>
                        <td><?= date('d/m/Y', strtotime($row['tgl'])); ?></td>
                        <td><strong><?= highlightText($row['nama_beban'], $search); ?></strong></td>
                        <td><strong style="color: #0277bd;">Rp <?= number_format($row['nominal'], 0, ',', '.'); ?></strong></td>
                        <td>
                            <?php 
                            $keterangan = $row['keterangan'] ?? '';
                            if ($keterangan) {
                                $ket_display = strlen($keterangan) > 50 ? substr($keterangan, 0, 50) . '...' : $keterangan;
                                echo highlightText($ket_display, $search);
                            } else {
                                echo '-';
                            }
                            ?>
                        </td>
                        <td><?= highlightText($row['id_pegawai'] ?? '-', $search); ?></td>
                        <td style="white-space: nowrap; text-align: center;">
                            <a href="edit_pencatatan_beban.php?id=<?= $row['id_beban']; ?>" class="btn btn-warning btn-sm" title="Edit Data">
                                <i class="bi bi-pencil-square"></i> Edit
                            </a>
                            <a href="delete_pencatatan_beban.php?id=<?= $row['id_beban']; ?>" 
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Yakin ingin menghapus data beban \'<?= htmlspecialchars($row['nama_beban']); ?>\' dengan nominal Rp <?= number_format($row['nominal'], 0, ',', '.'); ?>?')"
                               title="Hapus Data">
                                <i class="bi bi-trash"></i> Hapus
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
        <div class="empty-state">
            <i class="bi bi-inbox"></i>
            <?php if ($search || $filter_bulan || $filter_tahun): ?>
                <h5>Tidak Ada Hasil Ditemukan</h5>
                <p>Tidak ada data beban yang sesuai dengan pencarian atau filter Anda.</p>
                <a href="tampil_pencatatan_beban.php" class="btn btn-reset mt-3">
                    <i class="bi bi-arrow-clockwise"></i> Tampilkan Semua Data
                </a>
            <?php else: ?>
                <h5>Belum Ada Data Beban</h5>
                <p>Klik tombol "Tambah Beban" untuk menambahkan data pertama Anda.</p>
                <a href="tambah_pencatatan_beban.php" class="btn btn-primary mt-3">
                    <i class="bi bi-plus-circle"></i> Tambah Beban Sekarang
                </a>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
// Auto-submit form saat mengetik (dengan delay)
let searchTimeout;
const searchInput = document.getElementById('searchInput');
const searchForm = document.getElementById('searchForm');

searchInput.addEventListener('input', function() {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
        searchForm.submit();
    }, 700); // Delay 700ms setelah user berhenti mengetik
});

// Function untuk clear search
function clearSearch() {
    const currentUrl = new URL(window.location.href);
    currentUrl.searchParams.delete('search');
    window.location.href = currentUrl.toString();
}

// Function untuk apply filter
function applyFilter() {
    searchForm.submit();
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

// Check URL parameters for messages
const urlParams = new URLSearchParams(window.location.search);
const msg = urlParams.get('msg');

if (msg === 'deleted') {
    alert('✅ Data berhasil dihapus!');
    window.history.replaceState({}, document.title, window.location.pathname);
} else if (msg === 'error') {
    alert('❌ Terjadi kesalahan saat menghapus data!');
    window.history.replaceState({}, document.title, window.location.pathname);
} else if (msg === 'notfound') {
    alert('⚠️ Data tidak ditemukan!');
    window.history.replaceState({}, document.title, window.location.pathname);
}
</script>
</body>
</html>