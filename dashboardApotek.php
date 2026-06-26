<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Apotek</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-blue: #0d6efd;
            --light-blue: #e8f4ff;
            --bg-blue: #f0f8ff;
        }
        
        body {
            background-color: var(--bg-blue);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .navbar-custom {
            background-color: var(--primary-blue);
        }
        
        .sidebar {
            background-color: white;
            min-height: 100vh;
            border-right: 1px solid #dee2e6;
        }
        
        .sidebar-header {
            background-color: var(--light-blue);
            padding: 15px;
            text-align: center;
            border-bottom: 1px solid #dee2e6;
        }
        
        .sidebar-menu {
            padding: 15px 0;
        }
        
        .sidebar-menu .menu-item {
            padding: 10px 20px;
            border-left: 3px solid transparent;
            color: #333;
            text-decoration: none;
            display: block;
            transition: all 0.2s;
        }
        
        .sidebar-menu .menu-item:hover {
            background-color: var(--light-blue);
            border-left: 3px solid var(--primary-blue);
        }
        
        .sidebar-menu .menu-item.active {
            background-color: var(--light-blue);
            border-left: 3px solid var(--primary-blue);
            color: var(--primary-blue);
            font-weight: 500;
        }
        
        .sidebar-menu .submenu {
            background-color: #f8f9fa;
            margin-left: 20px;
            border-radius: 5px;
        }
        
        .sidebar-menu .submenu-item {
            padding: 8px 15px;
            color: #555;
            text-decoration: none;
            display: block;
            font-size: 0.9rem;
        }
        
        .sidebar-menu .submenu-item:hover {
            background-color: #e9ecef;
            color: var(--primary-blue);
        }
        
        .main-content {
            padding: 20px;
        }
        
        .dashboard-title {
            color: var(--primary-blue);
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--light-blue);
        }
        
        .transaction-box {
            background-color: white;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            border: 1px solid #dee2e6;
            transition: transform 0.2s;
        }
        
        .transaction-box:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        
        .transaction-icon {
            font-size: 2rem;
            color: var(--primary-blue);
            margin-bottom: 10px;
        }
        
        .transaction-title {
            color: var(--primary-blue);
            font-weight: 500;
            margin-bottom: 10px;
        }
        
        .transaction-btn {
            background-color: var(--primary-blue);
            color: white;
            border: none;
            padding: 5px 15px;
            border-radius: 4px;
            font-size: 0.9rem;
        }
        
        .transaction-btn:hover {
            background-color: #0b5ed7;
            color: white;
        }
        
        .footer {
            background-color: white;
            padding: 15px;
            margin-top: 20px;
            border-top: 1px solid #dee2e6;
            text-align: center;
            color: #666;
        }
    </style>
</head>
<body>
    <!-- Navbar atas -->
    <nav class="navbar navbar-custom navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand text-white fw-bold" href="#">
                <img src="https://cdn-icons-png.flaticon.com/512/206/206875.png" alt="Logo" width="30" height="30" class="d-inline-block align-text-top me-2">
                APOTEK SEHAT
            </a>
            <div class="navbar-text text-white">
                Sistem Manajemen Apotek
            </div>
        </div>
    </nav>
    
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar kiri - diperbaiki -->
            <div class="col-lg-2 col-md-3 p-0">
                <div class="sidebar">
                    <div class="sidebar-header">
                        <h6 class="mb-0 text-primary">MENU UTAMA</h6>
                    </div>
                    
                    <div class="sidebar-menu">
                        <a href="#" class="menu-item active" id="masterMenu">
                            <i class="bi bi-database me-2"></i> Master Data
                        </a>
                        
                        <!-- Submenu Master Data -->
                        <div class="submenu mt-2 mb-3" id="masterSubmenu">
                            <a href="tampil_suplier.php" class="submenu-item">
                                <i class="bi bi-person-circle me-2"></i> Data Supplier
                            </a>
                            <a href="tampil_obat.php" class="submenu-item">
                                <i class="bi bi-capsule me-2"></i> Data Obat
                                <!-- href="master_obat.php" -->
                            </a>
                            <a href="tampil_pegawai.php" class="submenu-item">
                                <i class="bi bi-people me-2"></i> Data Pegawai
                                <!-- href="master_pegawai.php" -->
                            </a>
                            <a href="tampil_apoteker.php" class="submenu-item">
                                <i class="bi bi-person-badge me-2"></i> Data Apoteker
                                <!-- href="master_apoteker.php" -->
                            </a>
                            <a href="tampil_akun.php" class="submenu-item">
                                <i class="bi bi-person-lock me-2"></i> Data Akun
                                <!-- href="master_akun.php" -->
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Konten utama -->
            <div class="col-lg-10 col-md-9">
                <div class="main-content">
                    <!-- Header utama -->
                    <h1 class="dashboard-title">APOTEK</h1>
                    
                    <!-- 5 Transaksi -->
                    <div class="row">
                        <!-- Penggajian -->
                        <div class="col-lg-4 col-md-6 mb-3">
                            <div class="transaction-box">
                                <div class="transaction-icon">
                                    <i class="bi bi-cash-stack"></i>
                                </div>
                                <h6 class="transaction-title">Penggajian</h6>
                                <p class="small text-muted">Proses pembayaran gaji untuk pegawai dan apoteker.</p>
                                <a href="tampil_penggajian.php" class="btn transaction-btn">
                                    Kelola
                                    <!-- href="penggajian.php" -->
                                </a>
                            </div>
                        </div>
                        
                        <!-- Pencatatan Beban -->
                        <div class="col-lg-4 col-md-6 mb-3">
                            <div class="transaction-box">
                                <div class="transaction-icon">
                                    <i class="bi bi-journal-text"></i>
                                </div>
                                <h6 class="transaction-title">Pencatatan Beban</h6>
                                <p class="small text-muted">Mencatat berbagai beban operasional apotek.</p>
                                <a href="tampil_pencatatan_beban.php" class="btn transaction-btn">
                                    Kelola
                                    <!-- href="pencatatan_beban.php" -->
                                </a>
                            </div>
                        </div>
                        
                        <!-- Pembelian Stok -->
                        <div class="col-lg-4 col-md-6 mb-3">
                            <div class="transaction-box">
                                <div class="transaction-icon">
                                    <i class="bi bi-cart-plus"></i>
                                </div>
                                <h6 class="transaction-title">Pembelian Stok</h6>
                                <p class="small text-muted">Pembelian obat dan perlengkapan dari supplier.</p>
                                <a href="tampil_pembelian_stok.php" class="btn transaction-btn">
                                    Kelola
                                </a>
                            </div>
                        </div>
                        
                        <!-- Pembayaran -->
                        <div class="col-lg-4 col-md-6 mb-3">
                            <div class="transaction-box">
                                <div class="transaction-icon">
                                    <i class="bi bi-credit-card"></i>
                                </div>
                                <h6 class="transaction-title">Pembayaran</h6>
                                <p class="small text-muted">Transaksi pembayaran yang diterima dari pelanggan.</p>
                                <a href="tampil_pembayaran.php" class="btn transaction-btn">
                                    Kelola
                                    <!-- href="pembayaran.php" -->
                                </a>
                            </div>
                        </div>
                        
                        <!-- Penjualan -->
                        <div class="col-lg-4 col-md-6 mb-3">
                            <div class="transaction-box">
                                <div class="transaction-icon">
                                    <i class="bi bi-bag-check"></i>
                                </div>
                                <h6 class="transaction-title">Penjualan</h6>
                                <p class="small text-muted">Transaksi penjualan obat kepada pelanggan.</p>
                                <a href="daftar_penjualan.php" class="btn transaction-btn">
                                    Kelola
                                    <!-- href="penjualan.php" -->
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Info tambahan -->
                    <div class="mt-4 p-3 bg-white rounded border">
                        <h6 class="text-primary">Informasi</h6>
                        <p class="small mb-0">Dashboard sistem manajemen apotek untuk mengelola data dan transaksi.</p>
                    </div>
                </div>
                
                <!-- Footer -->
                <div class="footer">
                    <p class="mb-0 small">© 2023 Dashboard Apotek - Versi Sederhana</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap JS dan Popper.js -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    
    <script>
        // Toggle submenu Master Data
        document.getElementById('masterMenu').addEventListener('click', function(e) {
            e.preventDefault();
            const submenu = document.getElementById('masterSubmenu');
            if (submenu.style.display === 'none') {
                submenu.style.display = 'block';
            } else {
                submenu.style.display = 'none';
            }
        });
        
        // Set submenu awal terbuka
        document.getElementById('masterSubmenu').style.display = 'block';
        
        // Efek aktif pada menu
        document.querySelectorAll('.menu-item, .submenu-item').forEach(item => {
            item.addEventListener('click', function() {
                // Hapus aktif dari semua
                document.querySelectorAll('.menu-item').forEach(i => i.classList.remove('active'));
                // Tambah aktif ke yang diklik
                if (this.classList.contains('menu-item')) {
                    this.classList.add('active');
                }
            });
        });
    </script>
</body>
</html>