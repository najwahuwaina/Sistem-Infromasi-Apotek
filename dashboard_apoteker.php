<?php
include "koneksiJarni.php";

// Hitung statistik apoteker
$total_apoteker = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM apoteker"));

// Ambil data apoteker terbaru
$query_terbaru = mysqli_query($koneksi, "SELECT * FROM apoteker ORDER BY id_apoteker DESC LIMIT 5");

// Hitung total obat yang ditangani per apoteker
$query_obat_per_apoteker = mysqli_query($koneksi, "
    SELECT a.nama_apoteker, COUNT(o.id_obat) as total_obat
    FROM apoteker a
    LEFT JOIN obat o ON a.id_apoteker = o.id_apoteker
    GROUP BY a.id_apoteker
    ORDER BY total_obat DESC
    LIMIT 5
");

// Hitung total obat yang dikelola
$query_total_obat = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM obat");
$data_obat = mysqli_fetch_assoc($query_total_obat);
$total_obat = $data_obat['total'];

// Hitung total SIPA terdaftar
$query_sipa = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM apoteker WHERE no_SIPA IS NOT NULL AND no_SIPA != ''");
$data_sipa = mysqli_fetch_assoc($query_sipa);
$total_sipa = $data_sipa['total'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Apoteker</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { 
            font-family: 'Inter', sans-serif; 
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .dashboard-container {
            max-width: 1400px;
            margin: 0 auto;
        }
        
        .main-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
            animation: fadeIn 0.6s ease-out;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .header-hero {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 50px 40px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .header-hero::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 400px;
            height: 400px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
        }
        
        .header-hero::after {
            content: '';
            position: absolute;
            bottom: -30%;
            left: -5%;
            width: 300px;
            height: 300px;
            background: rgba(255,255,255,0.05);
            border-radius: 50%;
        }
        
        .header-hero h1 {
            font-size: 2.8rem;
            font-weight: 800;
            margin-bottom: 10px;
            position: relative;
            z-index: 1;
        }
        
        .header-hero p {
            font-size: 1.1rem;
            opacity: 0.95;
            position: relative;
            z-index: 1;
        }
        
        .header-icon {
            font-size: 4rem;
            margin-bottom: 20px;
            animation: bounce 2s infinite;
        }
        
        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        
        .content-wrapper {
            padding: 40px;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }
        
        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 20px;
            padding: 35px;
            color: white;
            text-align: center;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
        }
        
        .stat-card::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200px;
            height: 200px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
        }
        
        .stat-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(102, 126, 234, 0.5);
        }
        
        .stat-card.green {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            box-shadow: 0 10px 30px rgba(17, 153, 142, 0.3);
        }
        
        .stat-card.orange {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            box-shadow: 0 10px 30px rgba(240, 147, 251, 0.3);
        }
        
        .stat-icon {
            font-size: 3.5rem;
            margin-bottom: 15px;
            position: relative;
            z-index: 1;
        }
        
        .stat-value {
            font-size: 3rem;
            font-weight: 800;
            margin: 15px 0;
            position: relative;
            z-index: 1;
        }
        
        .stat-label {
            font-size: 1.1rem;
            opacity: 0.95;
            position: relative;
            z-index: 1;
        }
        
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }
        
        .menu-card {
            background: white;
            border: 3px solid #e9ecef;
            border-radius: 20px;
            padding: 40px 30px;
            text-align: center;
            transition: all 0.3s;
            cursor: pointer;
            text-decoration: none;
            color: inherit;
            display: block;
        }
        
        .menu-card:hover {
            transform: translateY(-8px);
            border-color: #667eea;
            box-shadow: 0 15px 40px rgba(102, 126, 234, 0.3);
        }
        
        .menu-icon {
            font-size: 4rem;
            margin-bottom: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .menu-card.green .menu-icon {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .menu-card.orange .menu-icon {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .menu-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 10px;
        }
        
        .menu-desc {
            color: #6c757d;
            font-size: 0.95rem;
        }
        
        .section-title {
            font-size: 1.8rem;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 3px solid #667eea;
        }
        
        .recent-card {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
        }
        
        .apoteker-item {
            background: white;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 20px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.05);
            transition: all 0.3s;
        }
        
        .apoteker-item:hover {
            transform: translateX(5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        
        .apoteker-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            font-weight: 700;
            flex-shrink: 0;
        }
        
        .apoteker-info {
            flex: 1;
        }
        
        .apoteker-name {
            font-size: 1.1rem;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 5px;
        }
        
        .apoteker-sipa {
            font-size: 0.9rem;
            color: #6c757d;
        }
        
        .badge-custom {
            background: #667eea;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }
        
        .chart-container {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.05);
        }
        
        .chart-bar {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }
        
        .chart-label {
            width: 180px;
            font-weight: 600;
            color: #2c3e50;
            font-size: 0.95rem;
        }
        
        .chart-bar-fill {
            flex: 1;
            height: 35px;
            background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
            border-radius: 17px;
            display: flex;
            align-items: center;
            padding: 0 15px;
            color: white;
            font-weight: 700;
            transition: all 0.5s;
        }
        
        .footer-info {
            background: #f8f9fa;
            padding: 30px;
            text-align: center;
            border-top: 3px solid #e9ecef;
            margin-top: 40px;
        }
        
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #6c757d;
        }
        
        .empty-icon {
            font-size: 80px;
            opacity: 0.3;
            margin-bottom: 20px;
        }
        
        @media (max-width: 768px) {
            .header-hero h1 {
                font-size: 2rem;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .menu-grid {
                grid-template-columns: 1fr;
            }
            
            .content-wrapper {
                padding: 20px;
            }
            
            .apoteker-item {
                flex-direction: column;
                text-align: center;
            }
            
            .chart-bar {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .chart-label {
                margin-bottom: 5px;
            }
        }
    </style>
</head>
<body>

<div class="dashboard-container">
    <div class="main-card">
        <div class="header-hero">
            <div class="header-icon">
                <i class="fas fa-user-nurse"></i>
            </div>
            <h1>DASHBOARD APOTEKER</h1>
            <p>Sistem Informasi Manajemen Data Apoteker</p>
        </div>

        <div class="content-wrapper">
            <!-- Statistik Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-user-md"></i>
                    </div>
                    <div class="stat-value"><?= $total_apoteker; ?></div>
                    <div class="stat-label">Total Apoteker</div>
                </div>
                
                <div class="stat-card green">
                    <div class="stat-icon">
                        <i class="fas fa-certificate"></i>
                    </div>
                    <div class="stat-value"><?= $total_sipa; ?></div>
                    <div class="stat-label">Sertifikat SIPA</div>
                </div>
                
                <div class="stat-card orange">
                    <div class="stat-icon">
                        <i class="fas fa-pills"></i>
                    </div>
                    <div class="stat-value"><?= $total_obat; ?></div>
                    <div class="stat-label">Total Obat Dikelola</div>
                </div>
            </div>

            <!-- Menu Cards -->
            <div class="menu-grid">
                <a href="tampil_apoteker.php" class="menu-card">
                    <div class="menu-icon">
                        <i class="fas fa-table-list"></i>
                    </div>
                    <div class="menu-title">Data Apoteker</div>
                    <div class="menu-desc">Lihat dan kelola semua data apoteker</div>
                </a>
                
                <a href="tambah_apoteker.php" class="menu-card green">
                    <div class="menu-icon">
                        <i class="fas fa-user-plus"></i>
                    </div>
                    <div class="menu-title">Tambah Apoteker</div>
                    <div class="menu-desc">Daftarkan apoteker baru ke sistem</div>
                </a>
            </div>

            <!-- Apoteker Terbaru -->
            <div class="section-title">
                <i class="fas fa-clock"></i> Apoteker Terbaru
            </div>
            
            <div class="recent-card">
                <?php 
                if(mysqli_num_rows($query_terbaru) > 0) {
                    while($apoteker = mysqli_fetch_assoc($query_terbaru)): 
                        $initial = strtoupper(substr($apoteker['nama_apoteker'], 0, 1));
                ?>
                <div class="apoteker-item">
                    <div class="apoteker-avatar"><?= $initial; ?></div>
                    <div class="apoteker-info">
                        <div class="apoteker-name">
                            <i class="fas fa-user"></i> <?= $apoteker['nama_apoteker']; ?>
                        </div>
                        <div class="apoteker-sipa">
                            <i class="fas fa-id-card"></i> <?= $apoteker['no_SIPA']; ?> | 
                            <i class="fas fa-phone"></i> <?= $apoteker['no_telp_apoteker']; ?>
                        </div>
                    </div>
                    <span class="badge-custom">ID: <?= $apoteker['id_apoteker']; ?></span>
                </div>
                <?php 
                    endwhile;
                } else {
                ?>
                <div class="empty-state">
                    <div class="empty-icon">
                        <i class="fas fa-user-slash"></i>
                    </div>
                    <h4>Belum Ada Data Apoteker</h4>
                    <p>Silakan tambahkan data apoteker terlebih dahulu</p>
                </div>
                <?php } ?>
            </div>

            <!-- Chart Obat per Apoteker -->
            <?php if(mysqli_num_rows($query_obat_per_apoteker) > 0): ?>
            <div class="section-title">
                <i class="fas fa-chart-bar"></i> Top 5 Apoteker (Berdasarkan Jumlah Obat)
            </div>
            
            <div class="chart-container">
                <?php 
                $max_obat = 0;
                $data_chart = [];
                
                // Reset pointer dan ambil data
                mysqli_data_seek($query_obat_per_apoteker, 0);
                while($row = mysqli_fetch_assoc($query_obat_per_apoteker)) {
                    $data_chart[] = $row;
                    if($row['total_obat'] > $max_obat) {
                        $max_obat = $row['total_obat'];
                    }
                }
                
                // Tampilkan chart
                if(count($data_chart) > 0) {
                    foreach($data_chart as $row):
                        $percentage = $max_obat > 0 ? ($row['total_obat'] / $max_obat) * 100 : 0;
                ?>
                <div class="chart-bar">
                    <div class="chart-label">
                        <i class="fas fa-user-nurse"></i> <?= $row['nama_apoteker']; ?>
                    </div>
                    <div class="chart-bar-fill" style="width: <?= $percentage; ?>%;">
                        <i class="fas fa-pills"></i> <?= $row['total_obat']; ?> obat
                    </div>
                </div>
                <?php 
                    endforeach;
                } else {
                ?>
                <div class="empty-state">
                    <div class="empty-icon">
                        <i class="fas fa-chart-simple"></i>
                    </div>
                    <h4>Belum Ada Data Obat</h4>
                    <p>Data obat per apoteker belum tersedia</p>
                </div>
                <?php } ?>
            </div>
            <?php endif; ?>

            <!-- Footer Info -->
            <div class="footer-info">
                <p class="mb-2">
                    <i class="fas fa-shield-check text-success"></i> 
                    <strong>Sistem Manajemen Apoteker v1.0</strong>
                </p>
                <p class="text-muted mb-0">
                    Kelola data apoteker dengan mudah dan efisien
                </p>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>