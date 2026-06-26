<?php
include "koneksiJarni_apoteker.php";
$result = mysqli_query($koneksi, "SELECT * FROM apoteker ORDER BY id_apoteker DESC");
$total_apoteker = mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Apoteker</title>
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
        
        .page-container {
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
            padding: 40px;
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
        
        .header-content {
            position: relative;
            z-index: 1;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }
        
        .header-left h1 {
            font-size: 2.2rem;
            font-weight: 800;
            margin-bottom: 8px;
        }
        
        .header-left p {
            font-size: 1rem;
            opacity: 0.95;
        }
        
        .header-right {
            display: flex;
            gap: 15px;
            align-items: center;
        }
        
        .btn-back {
            background: rgba(255,255,255,0.2);
            color: white;
            border: 2px solid white;
            padding: 12px 25px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .btn-back:hover {
            background: white;
            color: #667eea;
            transform: translateY(-2px);
        }
        
        .btn-add {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 600;
            box-shadow: 0 5px 15px rgba(17, 153, 142, 0.4);
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .btn-add:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(17, 153, 142, 0.6);
            color: white;
        }
        
        .content-wrapper {
            padding: 40px;
        }
        
        .stats-banner {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            border-radius: 15px;
            padding: 25px 35px;
            color: white;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 25px;
            box-shadow: 0 10px 30px rgba(240, 147, 251, 0.3);
        }
        
        .stats-icon {
            font-size: 3rem;
            opacity: 0.9;
        }
        
        .stats-info h3 {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 5px;
        }
        
        .stats-info p {
            font-size: 1.1rem;
            opacity: 0.95;
            margin: 0;
        }
        
        .search-filter-bar {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 30px;
        }
        
        .search-box {
            position: relative;
        }
        
        .search-box input {
            width: 100%;
            padding: 15px 20px 15px 50px;
            border: 2px solid #e9ecef;
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s;
        }
        
        .search-box input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .search-box i {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
            font-size: 1.1rem;
        }
        
        .table-container {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 3px 10px rgba(0,0,0,0.05);
        }
        
        .table {
            margin-bottom: 0;
        }
        
        .table thead th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
            padding: 18px 15px;
            border: none;
        }
        
        .table tbody tr {
            transition: all 0.3s;
        }
        
        .table tbody tr:hover {
            background: #f8f9fa;
            transform: scale(1.01);
        }
        
        .table tbody td {
            padding: 18px 15px;
            vertical-align: middle;
            border-bottom: 1px solid #e9ecef;
        }
        
        .apoteker-name {
            font-weight: 600;
            color: #2c3e50;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .apoteker-avatar-small {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 0.9rem;
        }
        
        .badge-id {
            background: #e9ecef;
            color: #495057;
            padding: 5px 12px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.85rem;
        }
        
        .btn-action {
            padding: 8px 15px;
            border-radius: 8px;
            border: none;
            font-weight: 600;
            font-size: 0.85rem;
            transition: all 0.3s;
            margin-right: 5px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        
        .btn-edit {
            background: linear-gradient(135deg, #ffd32a 0%, #ff9a00 100%);
            color: white;
            box-shadow: 0 3px 10px rgba(255, 211, 42, 0.3);
        }
        
        .btn-edit:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 211, 42, 0.5);
            color: white;
        }
        
        .btn-delete {
            background: linear-gradient(135deg, #fc5c65 0%, #eb3b5a 100%);
            color: white;
            box-shadow: 0 3px 10px rgba(252, 92, 101, 0.3);
        }
        
        .btn-delete:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(252, 92, 101, 0.5);
            color: white;
        }
        
        .empty-state {
            text-align: center;
            padding: 80px 20px;
            color: #6c757d;
        }
        
        .empty-icon {
            font-size: 100px;
            opacity: 0.3;
            margin-bottom: 25px;
        }
        
        .empty-state h4 {
            font-size: 1.5rem;
            font-weight: 700;
            color: #495057;
            margin-bottom: 10px;
        }
        
        .empty-state p {
            font-size: 1rem;
            margin-bottom: 25px;
        }
        
        .no-column {
            font-weight: 600;
            color: #6c757d;
        }
        
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                text-align: center;
            }
            
            .header-left h1 {
                font-size: 1.8rem;
            }
            
            .header-right {
                width: 100%;
                flex-direction: column;
            }
            
            .btn-back, .btn-add {
                width: 100%;
                justify-content: center;
            }
            
            .stats-banner {
                flex-direction: column;
                text-align: center;
            }
            
            .content-wrapper {
                padding: 20px;
            }
            
            .table-container {
                overflow-x: auto;
            }
            
            .table {
                min-width: 800px;
            }
        }
    </style>
</head>
<body>

<div class="page-container">
    <div class="main-card">
        <div class="header-hero">
            <div class="header-content">
                <div class="header-left">
                    <h1><i class="fas fa-table-list"></i> Data Apoteker</h1>
                    <p>Kelola dan pantau semua data apoteker terdaftar</p>
                </div>
                <div class="header-right">
                    <a href="dashboard_apoteker.php" class="btn-back">
                        <i class="fas fa-arrow-left"></i> Dashboard
                    </a>
                    <a href="tambah_apoteker.php" class="btn-add">
                        <i class="fas fa-user-plus"></i> Tambah Apoteker
                    </a>
                </div>
            </div>
        </div>

        <div class="content-wrapper">
            <!-- Stats Banner -->
            <div class="stats-banner">
                <div class="stats-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stats-info">
                    <h3><?= $total_apoteker; ?></h3>
                    <p>Total Apoteker Terdaftar</p>
                </div>
            </div>

            <!-- Search Filter Bar -->
            <div class="search-filter-bar">
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" id="searchInput" placeholder="Cari berdasarkan nama, SIPA, atau nomor telepon..." onkeyup="searchTable()">
                </div>
            </div>

            <!-- Table -->
            <div class="table-container">
                <?php if($total_apoteker > 0): ?>
                <table class="table table-hover" id="apotekerTable">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th width="10%">ID</th>
                            <th width="25%">Nama Apoteker</th>
                            <th width="15%">No SIPA</th>
                            <th width="15%">No Telepon</th>
                            <th width="20%">Alamat</th>
                            <th width="10%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        mysqli_data_seek($result, 0);
                        while ($row = mysqli_fetch_array($result)) {
                            $initial = strtoupper(substr($row['nama_apoteker'], 0, 1));
                        ?>
                        <tr>
                            <td class="no-column"><?= $no++; ?></td>
                            <td><span class="badge-id"><?= $row['id_apoteker']; ?></span></td>
                            <td>
                                <div class="apoteker-name">
                                    <div class="apoteker-avatar-small"><?= $initial; ?></div>
                                    <?= $row['nama_apoteker']; ?>
                                </div>
                            </td>
                            <td><i class="fas fa-certificate text-muted"></i> <?= $row['no_SIPA']; ?></td>
                            <td><i class="fas fa-phone text-muted"></i> <?= $row['no_telp_apoteker']; ?></td>
                            <td><i class="fas fa-map-marker-alt text-muted"></i> <?= $row['alamat_apoteker']; ?></td>
                            <td class="text-center">
                                <a href="edit_apoteker.php?id=<?= $row['id_apoteker']; ?>" class="btn-action btn-edit">
                                    <i class="fas fa-pen-to-square"></i>
                                </a>
                                <a href="delete_apoteker.php?id=<?= $row['id_apoteker']; ?>" onclick="return confirm('Yakin ingin menghapus data apoteker ini?')" class="btn-action btn-delete">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
                <?php else: ?>
                <div class="empty-state">
                    <div class="empty-icon">
                        <i class="fas fa-user-slash"></i>
                    </div>
                    <h4>Belum Ada Data Apoteker</h4>
                    <p>Silakan tambahkan data apoteker terlebih dahulu</p>
                    <a href="tambah_apoteker.php" class="btn-add">
                        <i class="fas fa-user-plus"></i> Tambah Apoteker Pertama
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function searchTable() {
    const input = document.getElementById('searchInput');
    const filter = input.value.toLowerCase();
    const table = document.getElementById('apotekerTable');
    const tr = table.getElementsByTagName('tr');

    for (let i = 1; i < tr.length; i++) {
        const td = tr[i].getElementsByTagName('td');
        let found = false;
        
        for (let j = 0; j < td.length; j++) {
            if (td[j]) {
                const txtValue = td[j].textContent || td[j].innerText;
                if (txtValue.toLowerCase().indexOf(filter) > -1) {
                    found = true;
                    break;
                }
            }
        }
        
        tr[i].style.display = found ? '' : 'none';
    }
}
</script>

</body>
</html>