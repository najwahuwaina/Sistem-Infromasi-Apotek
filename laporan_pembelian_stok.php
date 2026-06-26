<?php
include "koneksi.php";

// Ambil filter tanggal dari GET request, default bulan ini
$tgl_mulai = isset($_GET['tgl_mulai']) ? $_GET['tgl_mulai'] : date('Y-m-01');
$tgl_akhir = isset($_GET['tgl_akhir']) ? $_GET['tgl_akhir'] : date('Y-m-t');

// Query untuk mengambil data detail pembelian stok dengan JOIN dan filter tanggal
$query = "SELECT 
    dps.*,
    ps.tgl_beli_stok,
    ps.total_pembelian,
    s.nama_suplier,
    o.nama_obat,
    o.jenis_obat,
    o.satuan
    FROM detail_pembelian_stok dps
    LEFT JOIN pembelian_stok ps ON dps.id_pembelian_stok = ps.id_pembelian_stok
    LEFT JOIN suplier s ON ps.id_suplier = s.id_suplier
    LEFT JOIN obat o ON dps.id_obat = o.id_obat
    WHERE ps.tgl_beli_stok BETWEEN '$tgl_mulai' AND '$tgl_akhir'
    ORDER BY ps.tgl_beli_stok DESC, dps.id_detail_pembelian_stok ASC";

$result = mysqli_query($koneksi, $query);

// Hitung total keseluruhan dengan filter tanggal
$total_query = mysqli_query($koneksi, 
    "SELECT SUM(dps.subtotal) as total_keseluruhan 
     FROM detail_pembelian_stok dps
     LEFT JOIN pembelian_stok ps ON dps.id_pembelian_stok = ps.id_pembelian_stok
     WHERE ps.tgl_beli_stok BETWEEN '$tgl_mulai' AND '$tgl_akhir'");
$total_data = mysqli_fetch_array($total_query);
$total_keseluruhan = $total_data['total_keseluruhan'] ?: 0;

// Hitung jumlah data
$jumlah_data = mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Laporan Pembelian Stok</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background: #f3f6ff;
            font-family: 'Segoe UI', sans-serif;
        }
        .header-app {
            background: linear-gradient(90deg, #2632d7ff, #4613d3ff);
            padding: 25px;
            color: white;
            border-radius: 0 0 20px 20px;
            margin-bottom: 30px;
        }
        .card-custom {
            border-radius: 15px;
            border: none;
            box-shadow: 0px 4px 15px rgba(0,0,0,0.1);
        }
        table th {
            background: #3772e7ff !important;
            color: white;
        }
        .btn-print {
            background: #20bf6b;
            color: white;
        }
        .btn-print:hover {
            background: #1e9e59;
            color: white;
        }
        .total-box {
            background: #e7f3ff;
            padding: 20px;
            border-radius: 10px;
            border: 2px solid #4b7bec;
            margin-top: 20px;
        }
        .btn-back {
            background: #3498db;
            color: white;
        }
        .btn-back:hover {
            background: #2980b9;
            color: white;
        }
        .btn-filter {
            background: #8e44ad;
            color: white;
        }
        .btn-filter:hover {
            background: #7d3c98;
            color: white;
        }
        .filter-card {
            background: #fff;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .date-input {
            max-width: 200px;
        }
    </style>
</head>
<body>

<div class="header-app text-center">
    <h2><i class="fa-solid fa-file-invoice"></i> Laporan Detail Pembelian Stok</h2>
    <p class="m-0">Aplikasi Apotek — Laporan Transaksi Pembelian Obat</p>
</div>

<div class="container">
    <!-- Card Filter -->
    <div class="filter-card card-custom mb-4">
        <h5><i class="fa-solid fa-filter"></i> Filter Laporan</h5>
        <form method="GET" action="" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label">Tanggal Mulai</label>
                <input type="date" name="tgl_mulai" class="form-control date-input" 
                       value="<?= htmlspecialchars($tgl_mulai) ?>" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Tanggal Akhir</label>
                <input type="date" name="tgl_akhir" class="form-control date-input" 
                       value="<?= htmlspecialchars($tgl_akhir) ?>" required>
            </div>
            <div class="col-md-6">
                <button type="submit" class="btn btn-filter">
                    <i class="fa-solid fa-magnifying-glass"></i> Tampilkan
                </button>
                <a href="?tgl_mulai=<?= date('Y-m-01') ?>&tgl_akhir=<?= date('Y-m-t') ?>" 
                   class="btn btn-outline-secondary">
                    Bulan Ini
                </a>
                <a href="?tgl_mulai=<?= date('Y-01-01') ?>&tgl_akhir=<?= date('Y-12-31') ?>" 
                   class="btn btn-outline-secondary">
                    Tahun Ini
                </a>
                <a href="?tgl_mulai=&tgl_akhir=" class="btn btn-outline-secondary">
                    Semua Data
                </a>
            </div>
        </form>
        <?php if(isset($_GET['tgl_mulai']) || isset($_GET['tgl_akhir'])): ?>
        <div class="mt-3">
            <span class="badge bg-info">
                <i class="fa-solid fa-calendar"></i> 
                Periode: <?= date('d M Y', strtotime($tgl_mulai)) ?> - <?= date('d M Y', strtotime($tgl_akhir)) ?>
                | <?= $jumlah_data ?> Data Ditemukan
            </span>
        </div>
        <?php endif; ?>
    </div>

    <!-- Card Laporan -->
    <div class="card p-4 card-custom">
        <div class="d-flex justify-content-between mb-3">
            <h4><i class="fa-solid fa-list"></i> Detail Pembelian Stok</h4>
            <div>
                <button onclick="window.print()" class="btn btn-print">
                    <i class="fa-solid fa-print"></i> Cetak Laporan
                </button>
                <a href="tampil_pembelian_stok.php" class="btn btn-back">
                    <i class="fa-solid fa-arrow-left"></i> Kembali
                </a>
            </div>
        </div>

        <?php if($jumlah_data > 0): ?>
        <table class="table table-hover table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>ID Detail</th>
                    <th>Tanggal Beli</th>
                    <th>Nama Obat</th>
                    <th>Jenis</th>
                    <th>Suplier</th>
                    <th>Jumlah</th>
                    <th>Satuan</th>
                    <th>Harga Satuan</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1;
                while ($row = mysqli_fetch_array($result)) {
                ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $row['id_detail_pembelian_stok']; ?></td>
                    <td><?= date('d-m-Y', strtotime($row['tgl_beli_stok'])); ?></td>
                    <td><?= $row['nama_obat']; ?></td>
                    <td><?= $row['jenis_obat']; ?></td>
                    <td><?= $row['nama_suplier']; ?></td>
                    <td><?= $row['jumlah']; ?></td>
                    <td><?= $row['satuan']; ?></td>
                    <td>Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
                    <td><strong>Rp <?= number_format($row['subtotal'], 0, ',', '.'); ?></strong></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>

        <div class="row">
            <div class="col-md-6"></div>
            <div class="col-md-6">
                <div class="total-box text-end">
                    <h5 class="mb-2">Total Keseluruhan Pembelian</h5>
                    <h3 class="text-primary mb-0">Rp <?= number_format($total_keseluruhan, 0, ',', '.'); ?></h3>
                    <small class="text-muted">
                        *Periode: <?= date('d M Y', strtotime($tgl_mulai)) ?> - <?= date('d M Y', strtotime($tgl_akhir)) ?>
                    </small>
                </div>
            </div>
        </div>
        <?php else: ?>
        <div class="text-center py-5">
            <i class="fa-solid fa-inbox fa-3x text-muted mb-3"></i>
            <h5 class="text-muted">Tidak ada data pembelian</h5>
            <p class="text-muted">Tidak ditemukan data pembelian stok pada periode yang dipilih</p>
        </div>
        <?php endif; ?>

        <div class="mt-4 text-muted text-center">
            <p><i class="fa-solid fa-info-circle"></i> Laporan ini menampilkan detail setiap item pembelian stok obat</p>
            <?php if(isset($_GET['tgl_mulai']) || isset($_GET['tgl_akhir'])): ?>
            <p class="small">Ditampilkan berdasarkan filter tanggal</p>
            <?php endif; ?>
        </div>
    </div>
</div>

</body>
</html>