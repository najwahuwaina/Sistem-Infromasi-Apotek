<?php 
require 'koneksiJarni_penjualan.php';

// Generate ID Penjualan baru
if (isset($_GET['id'])) {
    $id_penjualan = mysqli_real_escape_string($koneksi, $_GET['id']);
} else {
    $id_penjualan = generateIdPenjualan();
}

// Cek apakah transaksi sudah ada
$cek_transaksi = mysqli_query($koneksi, "SELECT * FROM penjualan WHERE id_penjualan='$id_penjualan'");
$transaksi_ada = mysqli_num_rows($cek_transaksi) > 0;

// Ambil data obat untuk dropdown
$data_obat = tampil("SELECT o.*, a.nama_apoteker 
                     FROM obat o 
                     LEFT JOIN apoteker a ON o.id_apoteker = a.id_apoteker 
                     ORDER BY o.nama_obat ASC");

// Proses tambah obat ke penjualan
if(isset($_POST['tambah_obat'])){
    $id_penjualan = $_POST['id_penjualan'];
    $tanggal_jual = date('Y-m-d'); // Hanya tanggal, tanpa waktu
    $id_obat = $_POST['id_obat'];
    $harga = $_POST['harga'];
    $qty = $_POST['qty'];
    $subtotal = $harga * $qty;
    
    // Cek apakah id_penjualan sudah ada di tabel penjualan
    $cek = mysqli_query($koneksi, "SELECT * FROM penjualan WHERE id_penjualan = '$id_penjualan'");
    if(mysqli_num_rows($cek) == 0){
        // Insert ke tabel penjualan
        mysqli_query($koneksi, "INSERT INTO penjualan (id_penjualan, tgl_jual, total_penjualan) VALUES ('$id_penjualan', '$tanggal_jual', 0)");
    }
    
    // Generate ID Detail baru
    $id_detail = generateIdDetailPenjualan();
    
    // Cek apakah obat sudah ada di detail penjualan
    $cek_detail = mysqli_query($koneksi, "SELECT * FROM detail_penjualan WHERE id_penjualan='$id_penjualan' AND id_obat='$id_obat'");
    if(mysqli_num_rows($cek_detail) > 0){
        // Update qty dan subtotal jika obat sudah ada
        $data_detail = mysqli_fetch_array($cek_detail);
        $qty_baru = $data_detail['qty'] + $qty;
        $subtotal_baru = $harga * $qty_baru;
        mysqli_query($koneksi, "UPDATE detail_penjualan SET qty = $qty_baru, subtotal = $subtotal_baru WHERE id_penjualan='$id_penjualan' AND id_obat='$id_obat'");
    } else {
        // Insert baru
        mysqli_query($koneksi, "INSERT INTO detail_penjualan VALUES ('$id_detail', '$id_penjualan', '$id_obat', '$qty', '$harga', '$subtotal')");
    }
    
    // Update total penjualan
    $query_total = "SELECT SUM(subtotal) as total FROM detail_penjualan WHERE id_penjualan = '$id_penjualan'";
    $result_total = mysqli_query($koneksi, $query_total);
    $total_data = mysqli_fetch_assoc($result_total);
    $total_bayar = $total_data['total'] ? $total_data['total'] : 0;
    mysqli_query($koneksi, "UPDATE penjualan SET total_penjualan = '$total_bayar' WHERE id_penjualan = '$id_penjualan'");
    
    echo "<script>window.location.href='?id=$id_penjualan';</script>";
}

// Proses hapus item
if(isset($_GET['hapus'])){
    $id_obat_hapus = $_GET['hapus'];
    $id_penjualan_hapus = $_GET['id'];
    
    mysqli_query($koneksi, "DELETE FROM detail_penjualan WHERE id_penjualan='$id_penjualan_hapus' AND id_obat='$id_obat_hapus'");
    
    // Update total penjualan
    $query_total = "SELECT SUM(subtotal) as total FROM detail_penjualan WHERE id_penjualan = '$id_penjualan_hapus'";
    $result_total = mysqli_query($koneksi, $query_total);
    $total_data = mysqli_fetch_assoc($result_total);
    $total_bayar = $total_data['total'] ? $total_data['total'] : 0;
    mysqli_query($koneksi, "UPDATE penjualan SET total_penjualan = '$total_bayar' WHERE id_penjualan = '$id_penjualan_hapus'");
    
    echo "<script>window.location.href='?id=$id_penjualan_hapus';</script>";
}

// Proses simpan transaksi
if(isset($_POST['simpan_transaksi'])){
    echo "<script>alert('Transaksi berhasil disimpan!'); window.location.href='daftarPenjualan.php';</script>";
}

// Ambil data obat yang sudah ditambahkan
if($transaksi_ada){
    $detail_obat = tampil("SELECT o.nama_obat, o.jenis_obat, o.satuan, o.id_obat, d.qty, d.harga, d.subtotal
                           FROM detail_penjualan d
                           JOIN obat o ON d.id_obat = o.id_obat
                           WHERE d.id_penjualan = '$id_penjualan'");
} else {
    $detail_obat = [];
}

// Hitung total
$total_penjualan = 0;
foreach($detail_obat as $data){
    $total_penjualan += $data['subtotal'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Penjualan Obat</title>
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
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .main-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
            overflow: hidden;
            margin-bottom: 20px;
        }
        
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .header h1 {
            font-size: 28px;
            margin-bottom: 5px;
        }
        
        .info-banner {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
            padding: 20px;
            display: flex;
            justify-content: space-around;
            flex-wrap: wrap;
        }
        
        .info-item {
            padding: 10px;
        }
        
        .info-item strong {
            font-size: 16px;
        }
        
        .content {
            padding: 30px;
        }
        
        .form-section {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 25px;
            border: 2px solid #e9ecef;
        }
        
        .section-title {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 18px;
            font-weight: 600;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: #495057;
        }
        
        .form-control, .form-select {
            width: 100%;
            padding: 12px;
            border: 2px solid #dee2e6;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s;
        }
        
        .form-control:focus, .form-select:focus {
            outline: none;
            border-color: #667eea;
        }
        
        .form-control:read-only {
            background-color: #e9ecef;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
        }
        
        .btn {
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        
        .btn-success {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            color: white;
        }
        
        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(17, 153, 142, 0.4);
        }
        
        .btn-danger {
            background: #dc3545;
            color: white;
            padding: 6px 12px;
            font-size: 14px;
        }
        
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        
        .text-center {
            text-align: center;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: white;
            border-radius: 10px;
            overflow: hidden;
        }
        
        table thead {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        table th, table td {
            padding: 15px;
            text-align: left;
        }
        
        table tbody tr {
            border-bottom: 1px solid #e9ecef;
        }
        
        table tbody tr:hover {
            background: #f8f9fa;
        }
        
        .badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
        }
        
        .badge-info {
            background: #17a2b8;
            color: white;
        }
        
        .badge-primary {
            background: #007bff;
            color: white;
        }
        
        .total-banner {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            color: white;
            padding: 25px;
            border-radius: 10px;
            text-align: right;
            font-size: 24px;
            font-weight: 700;
            margin: 25px 0;
        }
        
        .empty-cart {
            text-align: center;
            padding: 60px 20px;
            color: #6c757d;
        }
        
        .empty-cart-icon {
            font-size: 80px;
            opacity: 0.3;
            margin-bottom: 20px;
        }
        
        .btn-group {
            display: flex;
            gap: 10px;
            justify-content: center;
            flex-wrap: wrap;
            margin-top: 20px;
        }
        
        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }
            
            .info-banner {
                flex-direction: column;
            }
            
            table {
                font-size: 14px;
            }
            
            table th, table td {
                padding: 10px 5px;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="main-card">
        <div class="header">
            <h1>🛒 TAMBAH PENJUALAN OBAT</h1>
            <p>Sistem Penjualan Apotek</p>
        </div>

        <div class="info-banner">
            <div class="info-item">
                <strong>📋 ID Penjualan:</strong> <?php echo $id_penjualan; ?>
            </div>
            <div class="info-item">
                <strong>📅 Tanggal:</strong> <?php echo date('d-m-Y'); ?>
            </div>
            <?php if(count($detail_obat) > 0): ?>
            <div class="info-item">
                <strong>🛍️ Total Item:</strong> <?php echo count($detail_obat); ?> Item
            </div>
            <?php endif; ?>
        </div>

        <div class="content">
            <div class="form-section">
                <div class="section-title">
                    ➕ Tambah Obat ke Transaksi
                </div>

                <form method="POST" action="">
                    <input type="hidden" name="id_penjualan" value="<?php echo $id_penjualan; ?>">
                    <input type="hidden" name="tgl_jual" value="<?php echo date('Y-m-d'); ?>">
                    
                    <div class="form-group">
                        <label class="form-label">💊 Pilih Obat</label>
                        <select name="id_obat" id="id_obat" class="form-select" required onchange="updateHargaObat()">
                            <option value="">-- Pilih Obat --</option>
                            <?php foreach($data_obat as $obat): ?>
                                <option value="<?= $obat['id_obat']; ?>" 
                                        data-harga="<?= $obat['harga']; ?>"
                                        data-jenis="<?= $obat['jenis_obat']; ?>"
                                        data-satuan="<?= $obat['satuan']; ?>">
                                    <?= $obat['nama_obat']; ?> (<?= $obat['jenis_obat']; ?>) - <?= formatRp($obat['harga']); ?>/<?= $obat['satuan']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">🏷️ Jenis Obat</label>
                            <input type="text" id="jenis_obat" class="form-control" readonly>
                        </div>

                        <div class="form-group">
                            <label class="form-label">📦 Satuan</label>
                            <input type="text" id="satuan" class="form-control" readonly>
                        </div>

                        <div class="form-group">
                            <label class="form-label">💰 Harga</label>
                            <input type="text" id="harga_display" class="form-control" readonly>
                            <input type="hidden" name="harga" id="harga">
                        </div>

                        <div class="form-group">
                            <label class="form-label">🔢 Jumlah (Qty)</label>
                            <input type="number" name="qty" class="form-control" min="1" required>
                        </div>
                    </div>

                    <div class="text-center" style="margin-top: 20px;">
                        <button type="submit" name="tambah_obat" class="btn btn-primary">
                            ➕ Tambah ke Keranjang
                        </button>
                    </div>
                </form>
            </div>

            <?php if(count($detail_obat) > 0): ?>
            <div class="section-title">
                🛒 Keranjang Belanja (<?php echo count($detail_obat); ?> Item)
            </div>

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Obat</th>
                        <th>Jenis</th>
                        <th>Harga</th>
                        <th>Qty</th>
                        <th>Subtotal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    foreach($detail_obat as $data): 
                    ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><strong><?php echo $data['nama_obat']; ?></strong></td>
                        <td><span class="badge badge-info"><?php echo $data['jenis_obat']; ?></span></td>
                        <td><?php echo formatRp($data['harga']); ?></td>
                        <td><span class="badge badge-primary"><?php echo $data['qty']; ?></span></td>
                        <td><strong><?php echo formatRp($data['subtotal']); ?></strong></td>
                        <td>
                            <a href="?id=<?php echo $id_penjualan; ?>&hapus=<?php echo $data['id_obat']; ?>" 
                               class="btn btn-danger"
                               onclick="return confirm('Hapus item ini?')">
                                ❌ Hapus
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div class="total-banner">
                💵 TOTAL PENJUALAN: <?php echo formatRp($total_penjualan); ?>
            </div>

            <form method="POST" action="">
                <input type="hidden" name="id_penjualan" value="<?php echo $id_penjualan; ?>">
                <div class="btn-group">
                    <button type="submit" name="simpan_transaksi" class="btn btn-success">
                        ✅ Simpan Transaksi
                    </button>
                    <a href="tambah_penjualan.php" class="btn btn-secondary">
                        🔄 Transaksi Baru
                    </a>
                    <a href="daftar_penjualan.php" class="btn btn-primary">
                        📋 Lihat Daftar
                    </a>
                </div>
            </form>
            <?php else: ?>
            <div class="empty-cart">
                <div class="empty-cart-icon">🛒</div>
                <h3>Keranjang Kosong</h3>
                <p>Belum ada obat di keranjang. Silakan tambahkan obat terlebih dahulu.</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
function updateHargaObat() {
    var select = document.getElementById('id_obat');
    var selectedOption = select.options[select.selectedIndex];
    var harga = selectedOption.getAttribute('data-harga');
    var jenis = selectedOption.getAttribute('data-jenis');
    var satuan = selectedOption.getAttribute('data-satuan');
    
    if (harga) {
        document.getElementById('harga_display').value = 'Rp ' + parseInt(harga).toLocaleString('id-ID');
        document.getElementById('harga').value = harga;
        document.getElementById('jenis_obat').value = jenis;
        document.getElementById('satuan').value = satuan;
    } else {
        document.getElementById('harga_display').value = '';
        document.getElementById('harga').value = '';
        document.getElementById('jenis_obat').value = '';
        document.getElementById('satuan').value = '';
    }
}
</script>
</body>
</html>