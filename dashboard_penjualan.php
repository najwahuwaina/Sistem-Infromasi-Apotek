<?php 
require 'koneksiJarni.php';

// Statistik Umum
$total_transaksi = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM penjualan"));
$query_total_pendapatan = mysqli_query($koneksi, "SELECT SUM(total_penjualan) as total FROM penjualan");
$data_pendapatan = mysqli_fetch_assoc($query_total_pendapatan);
$total_pendapatan = $data_pendapatan['total'] ? $data_pendapatan['total'] : 0;

// Transaksi hari ini
$hari_ini = date('Y-m-d');
$transaksi_hari_ini = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM penjualan WHERE DATE(tgl_jual) = '$hari_ini'"));

// Pendapatan hari ini
$query_pendapatan_hari_ini = mysqli_query($koneksi, "SELECT SUM(total_penjualan) as total FROM penjualan WHERE DATE(tgl_jual) = '$hari_ini'");
$data_pendapatan_hari_ini = mysqli_fetch_assoc($query_pendapatan_hari_ini);
$pendapatan_hari_ini = $data_pendapatan_hari_ini['total'] ? $data_pendapatan_hari_ini['total'] : 0;

// Transaksi bulan ini
$bulan_ini = date('Y-m');
$transaksi_bulan_ini = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM penjualan WHERE DATE_FORMAT(tgl_jual, '%Y-%m') = '$bulan_ini'"));

// Pendapatan bulan ini
$query_pendapatan_bulan_ini = mysqli_query($koneksi, "SELECT SUM(total_penjualan) as total FROM penjualan WHERE DATE_FORMAT(tgl_jual, '%Y-%m') = '$bulan_ini'");
$data_pendapatan_bulan_ini = mysqli_fetch_assoc($query_pendapatan_bulan_ini);
$pendapatan_bulan_ini = $data_pendapatan_bulan_ini['total'] ? $data_pendapatan_bulan_ini['total'] : 0;

// Total obat terjual hari ini
$query_obat_hari_ini = mysqli_query($koneksi, "SELECT SUM(dp.qty) as total 
                                                FROM detail_penjualan dp
                                                JOIN penjualan p ON dp.id_penjualan = p.id_penjualan
                                                WHERE DATE(p.tgl_jual) = '$hari_ini'");
$data_obat_hari_ini = mysqli_fetch_assoc($query_obat_hari_ini);
$obat_terjual_hari_ini = $data_obat_hari_ini['total'] ? $data_obat_hari_ini['total'] : 0;

// Obat terlaris (Top 5)
$query_terlaris = "SELECT 
                    o.nama_obat,
                    o.jenis_obat,
                    SUM(dp.qty) as total_terjual,
                    SUM(dp.subtotal) as total_omset
                   FROM detail_penjualan dp
                   JOIN obat o ON dp.id_obat = o.id_obat
                   JOIN penjualan p ON dp.id_penjualan = p.id_penjualan
                   GROUP BY dp.id_obat
                   ORDER BY total_terjual DESC
                   LIMIT 5";
$result_terlaris = mysqli_query($koneksi, $query_terlaris);

// Transaksi terbaru (5 terakhir)
$query_transaksi_terbaru = "SELECT 
                             p.id_penjualan,
                             p.tgl_jual,
                             p.total_penjualan,
                             COUNT(dp.id_detail_penjualan) as jumlah_item
                            FROM penjualan p
                            LEFT JOIN detail_penjualan dp ON p.id_penjualan = dp.id_penjualan
                            GROUP BY p.id_penjualan
                            ORDER BY p.tgl_jual DESC, p.id_penjualan DESC
                            LIMIT 5";
$result_transaksi_terbaru = mysqli_query($koneksi, $query_transaksi_terbaru);

// Data untuk chart penjualan 7 hari terakhir
$chart_data = [];
for($i = 6; $i >= 0; $i--) {
    $tanggal = date('Y-m-d', strtotime("-$i days"));
    $query_chart = mysqli_query($koneksi, "SELECT SUM(total_penjualan) as total FROM penjualan WHERE DATE(tgl_jual) = '$tanggal'");
    $data_chart = mysqli_fetch_assoc($query_chart);
    $chart_data[] = [
        'tanggal' => date('d M', strtotime($tanggal)),
        'total' => $data_chart['total'] ? $data_chart['total'] : 0
    ];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistem Penjualan Apotek</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 1400px;
            margin: 0 auto;
        }
        
        .dashboard-header {
            background: white;
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 25px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }
        
        .header-title {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .header-icon {
            font-size: 50px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .header-title h1 {
            font-size: 32px;
            color: #2c3e50;
            margin-bottom: 5px;
        }
        
        .header-title p {
            color: #6c757d;
            font-size: 14px;
        }
        
        .header-date {
            text-align: right;
            color: #495057;
        }
        
        .header-date .date-label {
            font-size: 12px;
            color: #6c757d;
            margin-bottom: 5px;
        }
        
        .header-date .date-value {
            font-size: 18px;
            font-weight: 700;
            color: #667eea;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
            position: relative;
            overflow: hidden;
            transition: all 0.3s;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 30px rgba(0,0,0,0.25);
        }
        
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 5px;
            height: 100%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .stat-card.green::before {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        }
        
        .stat-card.orange::before {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }
        
        .stat-card.blue::before {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }
        
        .stat-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 15px;
        }
        
        .stat-icon {
            font-size: 40px;
            opacity: 0.8;
        }
        
        .stat-card.purple .stat-icon { color: #667eea; }
        .stat-card.green .stat-icon { color: #11998e; }
        .stat-card.orange .stat-icon { color: #f5576c; }
        .stat-card.blue .stat-icon { color: #4facfe; }
        
        .stat-content h3 {
            font-size: 14px;
            color: #6c757d;
            font-weight: 600;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .stat-value {
            font-size: 32px;
            font-weight: 800;
            color: #2c3e50;
            margin-bottom: 5px;
        }
        
        .stat-label {
            font-size: 12px;
            color: #6c757d;
        }
        
        .content-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 25px;
            margin-bottom: 25px;
        }
        
        .card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        }
        
        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #e9ecef;
        }
        
        .card-title {
            font-size: 18px;
            font-weight: 700;
            color: #2c3e50;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .card-title i {
            color: #667eea;
        }
        
        .chart-container {
            position: relative;
            height: 300px;
        }
        
        .product-list {
            list-style: none;
        }
        
        .product-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 10px;
            margin-bottom: 10px;
            transition: all 0.3s;
        }
        
        .product-item:hover {
            background: #e9ecef;
            transform: translateX(5px);
        }
        
        .product-info {
            flex: 1;
        }
        
        .product-rank {
            width: 35px;
            height: 35px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            margin-right: 15px;
        }
        
        .product-name {
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 3px;
        }
        
        .product-type {
            font-size: 12px;
            color: #6c757d;
        }
        
        .product-stats {
            text-align: right;
        }
        
        .product-qty {
            font-size: 20px;
            font-weight: 800;
            color: #667eea;
        }
        
        .product-revenue {
            font-size: 12px;
            color: #28a745;
            font-weight: 600;
        }
        
        .transaction-list {
            list-style: none;
        }
        
        .transaction-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px;
            border-bottom: 1px solid #e9ecef;
        }
        
        .transaction-item:last-child {
            border-bottom: none;
        }
        
        .transaction-info {
            flex: 1;
        }
        
        .transaction-id {
            font-weight: 700;
            color: #667eea;
            margin-bottom: 3px;
        }
        
        .transaction-date {
            font-size: 12px;
            color: #6c757d;
        }
        
        .transaction-amount {
            text-align: right;
        }
        
        .transaction-value {
            font-size: 16px;
            font-weight: 700;
            color: #28a745;
            margin-bottom: 3px;
        }
        
        .transaction-items {
            font-size: 11px;
            color: #6c757d;
        }
        
        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 25px;
        }
        
        .action-btn {
            background: white;
            border: 2px solid #e9ecef;
            border-radius: 12px;
            padding: 20px;
            text-decoration: none;
            color: #2c3e50;
            display: flex;
            align-items: center;
            gap: 15px;
            transition: all 0.3s;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }
        
        .action-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
            border-color: #667eea;
        }
        
        .action-icon {
            font-size: 40px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .action-content h4 {
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 3px;
        }
        
        .action-content p {
            font-size: 12px;
            color: #6c757d;
        }
        
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #6c757d;
        }
        
        .empty-icon {
            font-size: 60px;
            opacity: 0.3;
            margin-bottom: 15px;
        }
        
        @media (max-width: 1024px) {
            .content-grid {
                grid-template-columns: 1fr;
            }
        }
        
        @media (max-width: 768px) {
            .dashboard-header {
                flex-direction: column;
                text-align: center;
            }
            
            .header-date {
                text-align: center;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .quick-actions {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <!-- Dashboard Header -->
    <div class="dashboard-header">
        <div class="header-title">
            <i class="bi bi-speedometer2 header-icon"></i>
            <div>
                <h1>Dashboard Apotek</h1>
                <p>Selamat datang di sistem penjualan obat</p>
            </div>
        </div>
        <div class="header-date">
            <div class="date-label"><i class="bi bi-calendar-event"></i> Hari Ini</div>
            <div class="date-value"><?= date('d F Y'); ?></div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="quick-actions">
        <a href="tambah_penjualan.php" class="action-btn">
            <i class="bi bi-cart-plus-fill action-icon"></i>
            <div class="action-content">
                <h4>Transaksi Baru</h4>
                <p>Buat penjualan baru</p>
            </div>
        </a>
        <a href="daftar_penjualan.php" class="action-btn">
            <i class="bi bi-list-ul action-icon"></i>
            <div class="action-content">
                <h4>Daftar Penjualan</h4>
                <p>Lihat semua transaksi</p>
            </div>
        </a>
        <a href="laporan_penjualan.php" class="action-btn">
            <i class="bi bi-file-earmark-bar-graph action-icon"></i>
            <div class="action-content">
                <h4>Laporan</h4>
                <p>Lihat laporan penjualan</p>
            </div>
        </a>
    </div>

    <!-- Statistics Cards -->
    <div class="stats-grid">
        <div class="stat-card purple">
            <div class="stat-header">
                <div class="stat-content">
                    <h3>Total Transaksi</h3>
                    <div class="stat-value"><?= $total_transaksi; ?></div>
                    <div class="stat-label">Semua waktu</div>
                </div>
                <i class="bi bi-receipt-cutoff stat-icon"></i>
            </div>
        </div>

        <div class="stat-card green">
            <div class="stat-header">
                <div class="stat-content">
                    <h3>Total Pendapatan</h3>
                    <div class="stat-value"><?= formatRp($total_pendapatan); ?></div>
                    <div class="stat-label">Semua waktu</div>
                </div>
                <i class="bi bi-cash-stack stat-icon"></i>
            </div>
        </div>

        <div class="stat-card orange">
            <div class="stat-header">
                <div class="stat-content">
                    <h3>Transaksi Hari Ini</h3>
                    <div class="stat-value"><?= $transaksi_hari_ini; ?></div>
                    <div class="stat-label"><?= formatRp($pendapatan_hari_ini); ?></div>
                </div>
                <i class="bi bi-calendar-check stat-icon"></i>
            </div>
        </div>

        <div class="stat-card blue">
            <div class="stat-header">
                <div class="stat-content">
                    <h3>Obat Terjual Hari Ini</h3>
                    <div class="stat-value"><?= $obat_terjual_hari_ini; ?></div>
                    <div class="stat-label">Total unit</div>
                </div>
                <i class="bi bi-box-seam stat-icon"></i>
            </div>
        </div>
    </div>

    <!-- Content Grid -->
    <div class="content-grid">
        <!-- Chart Penjualan -->
        <div class="card">
            <div class="card-header">
                <div class="card-title">
                    <i class="bi bi-graph-up"></i>
                    Grafik Penjualan 7 Hari Terakhir
                </div>
            </div>
            <div class="chart-container">
                <canvas id="salesChart"></canvas>
            </div>
        </div>

        <!-- Obat Terlaris -->
        <div class="card">
            <div class="card-header">
                <div class="card-title">
                    <i class="bi bi-star-fill"></i>
                    Top 5 Obat Terlaris
                </div>
            </div>
            <?php if(mysqli_num_rows($result_terlaris) > 0): ?>
            <ul class="product-list">
                <?php 
                $rank = 1;
                while($terlaris = mysqli_fetch_assoc($result_terlaris)): 
                ?>
                <li class="product-item">
                    <div class="product-rank"><?= $rank++; ?></div>
                    <div class="product-info">
                        <div class="product-name"><?= $terlaris['nama_obat']; ?></div>
                        <div class="product-type"><?= $terlaris['jenis_obat']; ?></div>
                    </div>
                    <div class="product-stats">
                        <div class="product-qty"><?= $terlaris['total_terjual']; ?></div>
                        <div class="product-revenue"><?= formatRp($terlaris['total_omset']); ?></div>
                    </div>
                </li>
                <?php endwhile; ?>
            </ul>
            <?php else: ?>
            <div class="empty-state">
                <div class="empty-icon"><i class="bi bi-inbox"></i></div>
                <p>Belum ada data</p>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Transaksi Terbaru -->
    <div class="card">
        <div class="card-header">
            <div class="card-title">
                <i class="bi bi-clock-history"></i>
                5 Transaksi Terbaru
            </div>
            <a href="daftar_penjualan.php" style="color: #667eea; text-decoration: none; font-size: 14px; font-weight: 600;">
                Lihat Semua <i class="bi bi-arrow-right"></i>
            </a>
        </div>
        <?php if(mysqli_num_rows($result_transaksi_terbaru) > 0): ?>
        <ul class="transaction-list">
            <?php while($transaksi = mysqli_fetch_assoc($result_transaksi_terbaru)): ?>
            <li class="transaction-item">
                <div class="transaction-info">
                    <div class="transaction-id">#<?= $transaksi['id_penjualan']; ?></div>
                    <div class="transaction-date">
                        <i class="bi bi-calendar3"></i> <?= date('d M Y, H:i', strtotime($transaksi['tgl_jual'])); ?>
                    </div>
                </div>
                <div class="transaction-amount">
                    <div class="transaction-value"><?= formatRp($transaksi['total_penjualan']); ?></div>
                    <div class="transaction-items"><?= $transaksi['jumlah_item']; ?> item</div>
                </div>
            </li>
            <?php endwhile; ?>
        </ul>
        <?php else: ?>
        <div class="empty-state">
            <div class="empty-icon"><i class="bi bi-inbox"></i></div>
            <p>Belum ada transaksi</p>
        </div>
        <?php endif; ?>
    </div>
</div>

<script>
// Chart Penjualan 7 Hari Terakhir
const chartData = <?= json_encode($chart_data); ?>;
const ctx = document.getElementById('salesChart').getContext('2d');
const salesChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: chartData.map(item => item.tanggal),
        datasets: [{
            label: 'Penjualan (Rp)',
            data: chartData.map(item => item.total),
            backgroundColor: 'rgba(102, 126, 234, 0.1)',
            borderColor: 'rgba(102, 126, 234, 1)',
            borderWidth: 3,
            fill: true,
            tension: 0.4,
            pointBackgroundColor: 'rgba(102, 126, 234, 1)',
            pointBorderColor: '#fff',
            pointBorderWidth: 2,
            pointRadius: 5,
            pointHoverRadius: 7
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            },
            tooltip: {
                backgroundColor: 'rgba(0, 0, 0, 0.8)',
                padding: 12,
                titleFont: {
                    size: 14,
                    weight: 'bold'
                },
                bodyFont: {
                    size: 13
                },
                callbacks: {
                    label: function(context) {
                        let label = context.dataset.label || '';
                        if (label) {
                            label += ': ';
                        }
                        label += 'Rp ' + context.parsed.y.toLocaleString('id-ID');
                        return label;
                    }
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return 'Rp ' + value.toLocaleString('id-ID');
                    }
                },
                grid: {
                    color: 'rgba(0, 0, 0, 0.05)'
                }
            },
            x: {
                grid: {
                    display: false
                }
            }
        }
    }
});
</script>

</body>
</html>