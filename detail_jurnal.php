<?php
include 'koneksipembayarannajwa.php';

if (!isset($_GET['id'])) {
    header("Location: tampil_pembayaran.php");
    exit;
}

$id = $_GET['id'];

// Ambil data pembayaran
$pembayaran = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT 
        p.id_bayar,
        p.total_bayar,
        pg.nama_pegawai,
        p.id_penjualan,
        pj.tgl_jual
    FROM pembayaran p
    LEFT JOIN pegawai pg ON p.id_pegawai = pg.id_pegawai
    LEFT JOIN penjualan pj ON p.id_penjualan = pj.id_penjualan
    WHERE p.id_bayar='$id'
"));

if (!$pembayaran) {
    echo "<script>alert('Data tidak ditemukan!'); window.location='tampil_pembayaran.php';</script>";
    exit;
}

// Ambil data jurnal dengan nilai kredit mengikuti debit
$query = mysqli_query($conn, "
    SELECT 
        j.id_jurnal,
        j.kode_akun,
        a.nama_akun,
        a.header_akun,
        j.posisi,
        j.nominal
    FROM jurnal j
    LEFT JOIN akun a ON j.kode_akun = a.kode_akun
    WHERE j.id_bayar='$id'
    ORDER BY j.posisi DESC, j.id_jurnal ASC
");

// Proses data untuk memastikan kredit mengikuti debit
$jurnal_data = array();
$debit_entries = array();
$kredit_entries = array();

while ($row = mysqli_fetch_assoc($query)) {
    if ($row['posisi'] == 'D') {
        $debit_entries[] = $row;
    } else {
        $kredit_entries[] = $row;
    }
}

// Gabungkan data dengan kredit mengikuti debit
$max_count = max(count($debit_entries), count($kredit_entries));
for ($i = 0; $i < $max_count; $i++) {
    if (isset($debit_entries[$i])) {
        $jurnal_data[] = $debit_entries[$i];
        
        $matching_kredit = null;
        foreach ($kredit_entries as $key => $kredit) {
            if ($kredit['nominal'] == $debit_entries[$i]['nominal']) {
                $matching_kredit = $kredit;
                unset($kredit_entries[$key]);
                break;
            }
        }
        
        if ($matching_kredit === null && isset($debit_entries[$i])) {
            $kredit_account = getKreditAccount($debit_entries[$i]['kode_akun']);
            
            $jurnal_data[] = array(
                'id_jurnal' => $debit_entries[$i]['id_jurnal'] . '-K',
                'kode_akun' => $kredit_account['kode'],
                'nama_akun' => $kredit_account['nama'],
                'header_akun' => $kredit_account['header'],
                'posisi' => 'K',
                'nominal' => $debit_entries[$i]['nominal']
            );
        } else if ($matching_kredit !== null) {
            $jurnal_data[] = $matching_kredit;
        }
    }
}

foreach ($kredit_entries as $kredit) {
    $jurnal_data[] = $kredit;
}

function getKreditAccount($debit_kode) {
    $account_mapping = array(
        '101' => array('kode' => '401', 'nama' => 'Pendapatan Penjualan', 'header' => 'Pendapatan'),
        '111' => array('kode' => '401', 'nama' => 'Pendapatan Penjualan', 'header' => 'Pendapatan'),
        '112' => array('kode' => '201', 'nama' => 'Piutang Usaha', 'header' => 'Kewajiban'),
        '121' => array('kode' => '601', 'nama' => 'Beban', 'header' => 'Beban'),
    );
    
    if (isset($account_mapping[$debit_kode])) {
        return $account_mapping[$debit_kode];
    }
    
    if (strpos($debit_kode, '101') !== false || strpos($debit_kode, '1-') !== false) {
        return array('kode' => '401', 'nama' => 'Pendapatan Penjualan', 'header' => 'Pendapatan');
    }
    
    return array('kode' => '999', 'nama' => 'Akun Lainnya', 'header' => 'Ekuitas');
}

$totalDebit = 0;
$totalKredit = 0;
foreach ($jurnal_data as $j) {
    if ($j['posisi'] == 'D') {
        $totalDebit += $j['nominal'];
    } else {
        $totalKredit += $j['nominal'];
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Detail Jurnal Pembayaran</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 100vh;
    padding: 20px;
}

.main-container {
    max-width: 1200px;
    margin: 0 auto;
}

.glass-card {
    background: rgba(255, 255, 255, 0.95);
    border-radius: 20px;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
    overflow: hidden;
}

.header-section {
    background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
    color: white;
    padding: 30px;
    text-align: center;
}

.header-section h3 {
    font-size: 28px;
    font-weight: 700;
    margin: 0;
}

.info-section {
    background: linear-gradient(135deg, #dbeafe 0%, #eff6ff 100%);
    border: 3px solid #3b82f6;
    border-radius: 15px;
    padding: 25px;
    margin: 20px;
}

.info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
}

.info-item {
    background: white;
    padding: 15px;
    border-radius: 10px;
    border-left: 4px solid #2563eb;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
}

.info-label {
    font-size: 13px;
    color: #6b7280;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 8px;
}

.info-value {
    font-size: 20px;
    color: #1f2937;
    font-weight: 700;
}

.info-item.highlight .info-value {
    font-size: 24px;
    color: #10b981;
}

.table-section {
    padding: 20px;
}

.section-title {
    color: #2563eb;
    font-size: 18px;
    font-weight: 700;
    margin-bottom: 15px;
    padding: 10px 15px;
    background: linear-gradient(90deg, #dbeafe 0%, transparent 100%);
    border-radius: 8px;
}

.table-custom {
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.table-custom thead {
    background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
    color: white;
}

.table-custom thead th {
    padding: 15px 12px;
    font-weight: 600;
    border: none;
    text-align: center;
    vertical-align: middle;
}

.table-custom tbody td {
    padding: 14px 12px;
    vertical-align: middle;
    border-bottom: 1px solid #e5e7eb;
}

.debit-row {
    background: linear-gradient(90deg, #dbeafe 0%, #eff6ff 100%);
}

.kredit-row {
    background: linear-gradient(90deg, #fee2e2 0%, #fef2f2 100%);
}

.badge-header {
    background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
    color: white;
    padding: 6px 14px;
    border-radius: 20px;
    font-weight: 600;
    font-size: 11px;
    display: inline-block;
}

.badge-position {
    padding: 6px 16px;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 700;
    display: inline-block;
}

.badge-debit {
    background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
    color: white;
}

.badge-kredit {
    background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
    color: white;
}

.table-custom tfoot {
    background: #f3f4f6;
    font-weight: 700;
}

.table-custom tfoot td {
    padding: 15px 12px;
    font-size: 15px;
    border-top: 2px solid #d1d5db;
}

.status-badge {
    padding: 10px 24px;
    border-radius: 10px;
    font-size: 15px;
    font-weight: 700;
    display: inline-block;
}

.status-balance {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    color: white;
}

.status-not-balance {
    background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
    color: white;
}

.action-buttons {
    padding: 20px;
    text-align: center;
}

.btn {
    padding: 12px 30px;
    border-radius: 10px;
    font-weight: 600;
    margin: 5px;
    text-decoration: none;
    display: inline-block;
    transition: all 0.3s;
}

.btn-secondary-custom {
    background: #6b7280;
    color: white;
    border: none;
}

.btn-secondary-custom:hover {
    background: #4b5563;
    color: white;
}

.btn-primary-custom {
    background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
    color: white;
    border: none;
}

.btn-primary-custom:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(37, 99, 235, 0.4);
    color: white;
}

.empty-state {
    text-align: center;
    padding: 50px 20px;
    color: #9ca3af;
}

.empty-state-icon {
    font-size: 48px;
    margin-bottom: 15px;
}

.empty-state-text {
    font-size: 18px;
    font-weight: 600;
    margin-bottom: 10px;
}

.empty-state-subtext {
    font-size: 14px;
}
</style>
</head>
<body>

<div class="main-container">
    <div class="glass-card">
        <!-- Header -->
        <div class="header-section">
            <h3>📊 Detail Jurnal Pembayaran</h3>
        </div>

        <!-- Info Pembayaran -->
        <div class="info-section">
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">🆔 ID Pembayaran</div>
                    <div class="info-value" style="color: #2563eb;"><?= $pembayaran['id_bayar'] ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">🔖 ID Penjualan</div>
                    <div class="info-value"><?= $pembayaran['id_penjualan'] ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">📅 Tanggal Transaksi</div>
                    <div class="info-value"><?= date('d/m/Y', strtotime($pembayaran['tgl_jual'])) ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">👤 Kasir/Pegawai</div>
                    <div class="info-value"><?= $pembayaran['nama_pegawai'] ?></div>
                </div>
                <div class="info-item highlight">
                    <div class="info-label">💰 Total Pembayaran</div>
                    <div class="info-value">Rp <?= number_format($pembayaran['total_bayar'], 0, ',', '.') ?></div>
                </div>
            </div>
        </div>

        <!-- Tabel Jurnal -->
        <div class="table-section">
            <div class="section-title">
                📝 Entry Jurnal Pembayaran
            </div>
            
            <div class="table-responsive">
                <table class="table table-custom table-hover">
                    <thead>
                        <tr>
                            <th style="width: 8%;">No</th>
                            <th style="width: 12%;">ID Jurnal</th>
                            <th style="width: 10%;">Kode Akun</th>
                            <th style="width: 20%;">Nama Akun</th>
                            <th style="width: 12%;">Header</th>
                            <th style="width: 10%;">Posisi</th>
                            <th style="width: 14%;">Debit (Rp)</th>
                            <th style="width: 14%;">Kredit (Rp)</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php 
                    if (count($jurnal_data) > 0) {
                        $no = 1;
                        foreach($jurnal_data as $j) { 
                            $rowClass = $j['posisi'] == 'D' ? 'debit-row' : 'kredit-row';
                            $badgeClass = $j['posisi'] == 'D' ? 'badge-debit' : 'badge-kredit';
                            $posisiText = $j['posisi'] == 'D' ? 'DEBIT' : 'KREDIT';
                    ?>
                        <tr class="<?= $rowClass ?>">
                            <td class="text-center"><?= $no++ ?></td>
                            <td class="text-center fw-bold"><?= $j['id_jurnal'] ?></td>
                            <td class="text-center fw-bold" style="color: #2563eb;"><?= $j['kode_akun'] ?></td>
                            <td><?= $j['nama_akun'] ?></td>
                            <td class="text-center">
                                <span class="badge-header"><?= $j['header_akun'] ?></span>
                            </td>
                            <td class="text-center">
                                <span class="badge-position <?= $badgeClass ?>"><?= $posisiText ?></span>
                            </td>
                            <td class="text-end fw-bold" style="color: #2563eb;">
                                <?= $j['posisi'] == 'D' ? number_format($j['nominal'], 0, ',', '.') : '-' ?>
                            </td>
                            <td class="text-end fw-bold" style="color: #ef4444;">
                                <?= $j['posisi'] == 'K' ? number_format($j['nominal'], 0, ',', '.') : '-' ?>
                            </td>
                        </tr>
                    <?php 
                        }
                    } else {
                    ?>
                        <tr>
                            <td colspan="8">
                                <div class="empty-state">
                                    <div class="empty-state-icon">📭</div>
                                    <div class="empty-state-text">Belum Ada Entry Jurnal</div>
                                    <div class="empty-state-subtext">Belum ada data jurnal untuk pembayaran ini</div>
                                </div>
                            </td>
                        </tr>
                    <?php } ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="6" class="text-end">TOTAL KESELURUHAN:</td>
                            <td class="text-end" style="color: #2563eb;">
                                Rp <?= number_format($totalDebit, 0, ',', '.') ?>
                            </td>
                            <td class="text-end" style="color: #ef4444;">
                                Rp <?= number_format($totalKredit, 0, ',', '.') ?>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="6" class="text-end"><strong>STATUS BALANCE:</strong></td>
                            <td colspan="2" class="text-center">
                                <?php if ($totalDebit == $totalKredit) { ?>
                                    <span class="status-badge status-balance">✅ BALANCE</span>
                                <?php } else { ?>
                                    <span class="status-badge status-not-balance">❌ NOT BALANCE</span>
                                <?php } ?>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="action-buttons">
            <a href="tampil_pembayaran.php" class="btn btn-secondary-custom">← Kembali ke Daftar Pembayaran</a>
            <a href="cetak_jurnal.php?id=<?= $id ?>" class="btn btn-primary-custom" target="_blank">🖨️ Cetak Jurnal</a>
        </div>
    </div>
</div>

</body>
</html>