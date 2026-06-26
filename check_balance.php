<?php
include 'koneksipembayarannajwa.php';

// Cek semua jurnal dan statusnya
$checkAll = mysqli_query($conn, "
    SELECT 
        j.id_bayar,
        p.total_bayar,
        SUM(CASE WHEN j.posisi='D' THEN j.nominal ELSE 0 END) as total_debit,
        SUM(CASE WHEN j.posisi='K' THEN j.nominal ELSE 0 END) as total_kredit,
        COUNT(CASE WHEN j.posisi='D' THEN 1 END) as jumlah_debit,
        COUNT(CASE WHEN j.posisi='K' THEN 1 END) as jumlah_kredit
    FROM jurnal j
    LEFT JOIN pembayaran p ON j.id_bayar = p.id_bayar
    GROUP BY j.id_bayar
    ORDER BY j.id_bayar
");

// Proses perbaikan otomatis
if (isset($_POST['fix_all'])) {
    $fixed = 0;
    $failed = 0;
    
    // Reset dan buat ulang semua jurnal
    $allPembayaran = mysqli_query($conn, "SELECT * FROM pembayaran");
    
    while($p = mysqli_fetch_assoc($allPembayaran)) {
        $id = $p['id_bayar'];
        $total = $p['total_bayar'];
        $akun = $p['kode_akun'];
        
        // Hapus jurnal lama
        mysqli_query($conn, "DELETE FROM jurnal WHERE id_bayar='$id'");
        
        // Buat jurnal baru yang balance
        $debit = mysqli_query($conn, "INSERT INTO jurnal (id_bayar, kode_akun, posisi, nominal) VALUES ('$id', '$akun', 'D', '$total')");
        $kredit = mysqli_query($conn, "INSERT INTO jurnal (id_bayar, kode_akun, posisi, nominal) VALUES ('$id', '401', 'K', '$total')");
        
        if ($debit && $kredit) {
            $fixed++;
        } else {
            $failed++;
        }
    }
    
    echo "<script>
        alert('✅ Perbaikan selesai!\\n\\n✓ Berhasil: $fixed jurnal\\n✗ Gagal: $failed jurnal');
        window.location='check_balance.php';
    </script>";
}

$totalBalance = 0;
$totalNotBalance = 0;
?>
<!DOCTYPE html>
<html>
<head>
<title>Check & Fix Balance Jurnal</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="luxury.css">
<style>
.status-ok {
    background: #10b981;
    color: white;
    padding: 5px 15px;
    border-radius: 20px;
    font-weight: 600;
    font-size: 12px;
}
.status-error {
    background: #ef4444;
    color: white;
    padding: 5px 15px;
    border-radius: 20px;
    font-weight: 600;
    font-size: 12px;
}
.summary-box {
    background: rgba(255, 255, 255, 0.95);
    padding: 20px;
    border-radius: 12px;
    margin-bottom: 20px;
    border: 2px solid rgba(255, 255, 255, 0.3);
    text-align: center;
}
.summary-value {
    font-size: 36px;
    font-weight: 700;
    margin: 10px 0;
}
</style>
</head>
<body>
<div class="container my-5">
<div class="glass shadow-lg">
<div class="header-lux text-center">
<h4>🔍 Check & Fix Balance Jurnal</h4>
<p style="margin:5px 0 0 0; font-size:14px; opacity:0.9;">Deteksi dan perbaiki jurnal yang tidak balance</p>
</div>
<div class="p-4">

<!-- Summary -->
<div class="row mb-4">
<?php
mysqli_data_seek($checkAll, 0); // Reset pointer
while($c = mysqli_fetch_assoc($checkAll)) {
    if ($c['total_debit'] == $c['total_kredit']) {
        $totalBalance++;
    } else {
        $totalNotBalance++;
    }
}
?>
<div class="col-md-6">
<div class="summary-box">
<div style="font-size:14px; color:#6b7280; font-weight:600; text-transform:uppercase;">Jurnal Balance</div>
<div class="summary-value" style="color:#10b981;"><?= $totalBalance ?></div>
<div style="font-size:12px; color:#6b7280;">✅ Sudah Benar</div>
</div>
</div>
<div class="col-md-6">
<div class="summary-box">
<div style="font-size:14px; color:#6b7280; font-weight:600; text-transform:uppercase;">Jurnal Not Balance</div>
<div class="summary-value" style="color:#ef4444;"><?= $totalNotBalance ?></div>
<div style="font-size:12px; color:#6b7280;">❌ Perlu Diperbaiki</div>
</div>
</div>
</div>

<!-- Tombol Perbaikan -->
<?php if ($totalNotBalance > 0) { ?>
<div class="alert" style="background: rgba(239, 68, 68, 0.2); border: 1px solid rgba(239, 68, 68, 0.5); color: white; border-radius: 8px; padding: 15px; margin-bottom:20px;">
<strong>⚠️ Ditemukan <?= $totalNotBalance ?> jurnal yang tidak balance!</strong><br>
Klik tombol di bawah untuk memperbaiki semua jurnal secara otomatis.
<form method="post" style="margin-top:10px;">
<button type="submit" name="fix_all" class="btn btn-lux" onclick="return confirm('Perbaiki semua jurnal?\n\nSistem akan:\n1. Hapus jurnal lama\n2. Buat jurnal baru yang balance\n\nProses ini tidak dapat dibatalkan!')">
🔧 Perbaiki Semua Jurnal Otomatis
</button>
</form>
</div>
<?php } else { ?>
<div class="alert" style="background: rgba(16, 185, 129, 0.2); border: 1px solid rgba(16, 185, 129, 0.5); color: white; border-radius: 8px; padding: 15px; margin-bottom:20px;">
<strong>✅ Semua jurnal sudah balance!</strong><br>
Tidak ada yang perlu diperbaiki.
</div>
<?php } ?>

<!-- Tabel Detail -->
<h6 style="color:white; margin-bottom:15px; text-shadow: 1px 1px 2px rgba(0,0,0,0.3);">📊 Detail Status Jurnal</h6>
<table class="table table-hover align-middle">
<thead>
<tr>
<th>ID Bayar</th>
<th>Total Bayar</th>
<th>Debit</th>
<th>Kredit</th>
<th>Entry D/K</th>
<th>Selisih</th>
<th>Status</th>
<th>Aksi</th>
</tr>
</thead>
<tbody>
<?php 
mysqli_data_seek($checkAll, 0); // Reset pointer
while($c = mysqli_fetch_assoc($checkAll)) {
    $selisih = abs($c['total_debit'] - $c['total_kredit']);
    $isBalance = ($c['total_debit'] == $c['total_kredit']);
    $rowClass = $isBalance ? '' : 'style="background: rgba(239, 68, 68, 0.05);"';
?>
<tr <?= $rowClass ?>>
<td class="fw-semibold"><?= $c['id_bayar'] ?></td>
<td>Rp <?= number_format($c['total_bayar'], 0, ',', '.') ?></td>
<td style="color:#3b82f6;">Rp <?= number_format($c['total_debit'], 0, ',', '.') ?></td>
<td style="color:#ef4444;">Rp <?= number_format($c['total_kredit'], 0, ',', '.') ?></td>
<td><?= $c['jumlah_debit'] ?>D / <?= $c['jumlah_kredit'] ?>K</td>
<td><?= $selisih > 0 ? '<span style="color:#ef4444;">Rp ' . number_format($selisih, 0, ',', '.') . '</span>' : '-' ?></td>
<td>
<?php if ($isBalance) { ?>
<span class="status-ok">✅ BALANCE</span>
<?php } else { ?>
<span class="status-error">❌ NOT BALANCE</span>
<?php } ?>
</td>
<td>
<a href="detail_jurnal.php?id=<?= $c['id_bayar'] ?>" class="btn btn-sm" style="background:#667eea; color:white;">Detail</a>
</td>
</tr>
<?php } ?>
</tbody>
</table>

<div class="mt-4">
<a href="index.php" class="btn btn-secondary">← Dashboard</a>
<a href="tampil_pembayaran.php" class="btn btn-lux">💰 Data Pembayaran</a>
<a href="laporan_jurnal.php" class="btn" style="background:#667eea; color:white;">📊 Laporan Jurnal</a>
</div>

</div>
</div>
</div>
</body>
</html>