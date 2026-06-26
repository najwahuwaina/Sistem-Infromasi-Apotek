<?php
include 'koneksipembayarannajwa.php';

$whereClause = "1=1";
$filterInfo = "Semua Data";

if (isset($_GET['dari']) && isset($_GET['sampai']) && $_GET['dari'] != '' && $_GET['sampai'] != '') {
    $dari = $_GET['dari'];
    $sampai = $_GET['sampai'];
    $whereClause = "pj.tgl_jual BETWEEN '$dari' AND '$sampai'";
    $filterInfo = "Periode: " . date('d/m/Y', strtotime($dari)) . " - " . date('d/m/Y', strtotime($sampai));
}

$query = mysqli_query($conn, "
    SELECT 
        j.id_jurnal,
        j.id_bayar,
        p.total_bayar,
        pg.nama_pegawai,
        pj.tgl_jual,
        j.kode_akun,
        a.nama_akun,
        a.header_akun,
        j.posisi,
        j.nominal
    FROM jurnal j
    LEFT JOIN pembayaran p ON j.id_bayar = p.id_bayar
    LEFT JOIN pegawai pg ON p.id_pegawai = pg.id_pegawai
    LEFT JOIN penjualan pj ON p.id_penjualan = pj.id_penjualan
    LEFT JOIN akun a ON j.kode_akun = a.kode_akun
    WHERE $whereClause
    ORDER BY pj.tgl_jual, j.id_bayar, j.posisi DESC
");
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

$jurnal_data = array();
$grouped_data = array();

while ($row = mysqli_fetch_assoc($query)) {
    $id_bayar = $row['id_bayar'];
    if (!isset($grouped_data[$id_bayar])) {
        $grouped_data[$id_bayar] = array(
            'info' => array(
                'total_bayar' => $row['total_bayar'],
                'nama_pegawai' => $row['nama_pegawai'],
                'tgl_jual' => $row['tgl_jual']
            ),
            'entries' => array()
        );
    }
    
    $grouped_data[$id_bayar]['entries'][] = $row;
}

foreach ($grouped_data as $id_bayar => $group) {
    $debit_entries = array();
    $kredit_entries = array();
    
    foreach ($group['entries'] as $entry) {
        if ($entry['posisi'] == 'D') {
            $debit_entries[] = $entry;
        } else {
            $kredit_entries[] = $entry;
        }
    }
    
    foreach ($debit_entries as $debit) {
        $jurnal_data[] = $debit;
        
        $matching_kredit = null;
        foreach ($kredit_entries as $key => $kredit) {
            if ($kredit['nominal'] == $debit['nominal']) {
                $matching_kredit = $kredit;
                unset($kredit_entries[$key]);
                break;
            }
        }
        
        if ($matching_kredit === null) {
            $kredit_account = getKreditAccount($debit['kode_akun']);
            
            $auto_kredit = array(
                'id_jurnal' => $debit['id_jurnal'] . '-K',
                'id_bayar' => $debit['id_bayar'],
                'total_bayar' => $debit['total_bayar'],
                'nama_pegawai' => $debit['nama_pegawai'],
                'tgl_jual' => $debit['tgl_jual'],
                'kode_akun' => $kredit_account['kode'],
                'nama_akun' => $kredit_account['nama'],
                'header_akun' => $kredit_account['header'],
                'posisi' => 'K',
                'nominal' => $debit['nominal']
            );
            
            $jurnal_data[] = $auto_kredit;
        } else {
            $jurnal_data[] = $matching_kredit;
        }
    }
    
    foreach ($kredit_entries as $kredit) {
        $jurnal_data[] = $kredit;
    }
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
<title>Laporan Jurnal</title>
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
    max-width: 1400px;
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

.header-section h2 {
    font-size: 32px;
    font-weight: 700;
    margin-bottom: 5px;
}

.header-section p {
    font-size: 16px;
    opacity: 0.9;
    margin: 0;
}

.filter-section {
    background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
    border: 2px solid #3b82f6;
    border-radius: 15px;
    padding: 25px;
    margin: 20px;
}

.filter-section label {
    font-weight: 600;
    color: #1e40af;
    margin-bottom: 8px;
}

.btn-primary-custom {
    background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
    border: none;
    color: white;
    font-weight: 600;
    padding: 12px;
    border-radius: 10px;
    transition: all 0.3s;
}

.btn-primary-custom:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(37, 99, 235, 0.4);
}

.btn-secondary-custom {
    background: #6b7280;
    border: none;
    color: white;
    font-weight: 600;
    padding: 12px;
    border-radius: 10px;
}

.table-container {
    padding: 20px;
    overflow-x: auto;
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
    padding: 15px;
    font-weight: 600;
    border: none;
    text-align: center;
    vertical-align: middle;
}

.table-custom tbody td {
    padding: 12px;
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
    padding: 6px 12px;
    border-radius: 20px;
    font-weight: 600;
    font-size: 11px;
    display: inline-block;
}

.table-custom tfoot {
    background: #f3f4f6;
    font-weight: 700;
}

.table-custom tfoot td {
    padding: 15px;
    font-size: 16px;
}

.summary-section {
    padding: 20px;
}

.summary-card {
    background: white;
    border: 2px solid #e5e7eb;
    border-radius: 15px;
    padding: 25px;
    text-align: center;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
    margin-bottom: 15px;
}

.summary-label {
    font-size: 14px;
    color: #6b7280;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 10px;
}

.summary-value {
    font-size: 28px;
    font-weight: 700;
    margin: 10px 0;
}

.summary-value.debit {
    color: #2563eb;
}

.summary-value.kredit {
    color: #ef4444;
}

.status-badge {
    padding: 12px 25px;
    border-radius: 10px;
    font-size: 18px;
    font-weight: 700;
    margin-top: 10px;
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

.action-buttons .btn {
    margin: 5px;
    padding: 12px 30px;
    border-radius: 10px;
    font-weight: 600;
}

/* Print Styles */
@media print {
    body {
        background: white;
        padding: 0;
    }
    
    .filter-section,
    .action-buttons,
    .no-print {
        display: none !important;
    }
    
    .glass-card {
        box-shadow: none;
        border-radius: 0;
    }
    
    .header-section {
        background: white !important;
        color: black !important;
        border-bottom: 3px solid #2563eb;
    }
    
    .table-custom thead {
        background: #2563eb !important;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }
    
    .debit-row {
        background: #dbeafe !important;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }
    
    .kredit-row {
        background: #fee2e2 !important;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }
    
    .badge-header {
        background: #f59e0b !important;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }
    
    .summary-card {
        border: 2px solid #e5e7eb;
        page-break-inside: avoid;
    }
    
    .status-badge {
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }
}
</style>
</head>
<body>

<div class="main-container">
    <div class="glass-card">
        <!-- Header -->
        <div class="header-section">
            <h2>📊 LAPORAN JURNAL LENGKAP</h2>
            <p><?= $filterInfo ?></p>
        </div>

        <!-- Filter -->
        <div class="filter-section no-print">
            <form method="get" class="row align-items-end">
                <div class="col-md-4 mb-2">
                    <label class="form-label">📅 Dari Tanggal</label>
                    <input type="date" name="dari" class="form-control" value="<?= isset($_GET['dari']) ? $_GET['dari'] : '' ?>">
                </div>
                <div class="col-md-4 mb-2">
                    <label class="form-label">📅 Sampai Tanggal</label>
                    <input type="date" name="sampai" class="form-control" value="<?= isset($_GET['sampai']) ? $_GET['sampai'] : '' ?>">
                </div>
                <div class="col-md-4 mb-2">
                    <button type="submit" class="btn btn-primary-custom w-100">🔍 Filter Data</button>
                    <a href="laporan_jurnal.php" class="btn btn-secondary-custom w-100 mt-2">↺ Reset Filter</a>
                </div>
            </form>
        </div>

        <!-- Table -->
        <div class="table-container">
            <div class="table-responsive">
                <table class="table table-custom table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>ID Bayar</th>
                            <th>Kasir/Pegawai</th>
                            <th>Kode Akun</th>
                            <th>Nama Akun</th>
                            <th>Header</th>
                            <th>Debit (Rp)</th>
                            <th>Kredit (Rp)</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php 
                    if (count($jurnal_data) > 0) {
                        $no = 1;
                        foreach($jurnal_data as $j) { 
                            $rowClass = $j['posisi'] == 'D' ? 'debit-row' : 'kredit-row';
                    ?>
                        <tr class="<?= $rowClass ?>">
                            <td class="text-center"><?= $no++ ?></td>
                            <td class="text-center"><?= date('d/m/Y', strtotime($j['tgl_jual'])) ?></td>
                            <td class="text-center fw-bold"><?= $j['id_bayar'] ?></td>
                            <td><?= $j['nama_pegawai'] ?></td>
                            <td class="text-center"><?= $j['kode_akun'] ?></td>
                            <td><?= $j['nama_akun'] ?></td>
                            <td class="text-center">
                                <span class="badge-header"><?= $j['header_akun'] ?></span>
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
                        echo "<tr><td colspan='9' class='text-center' style='padding:40px; color:#999;'>
                                <div style='font-size:18px;'>📭 Belum ada data jurnal</div>
                                <div style='font-size:14px; margin-top:10px;'>Silakan pilih periode untuk melihat data</div>
                              </td></tr>";
                    }
                    ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="7" class="text-end">TOTAL KESELURUHAN:</td>
                            <td class="text-end" style="color:#2563eb;">
                                Rp <?= number_format($totalDebit, 0, ',', '.') ?>
                            </td>
                            <td class="text-end" style="color:#ef4444;">
                                Rp <?= number_format($totalKredit, 0, ',', '.') ?>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- Summary -->
        <div class="summary-section">
            <div class="row">
                <div class="col-md-4">
                    <div class="summary-card">
                        <div class="summary-label">💰 Total Debit</div>
                        <div class="summary-value debit">Rp <?= number_format($totalDebit, 0, ',', '.') ?></div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="summary-card">
                        <div class="summary-label">💸 Total Kredit</div>
                        <div class="summary-value kredit">Rp <?= number_format($totalKredit, 0, ',', '.') ?></div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="summary-card">
                        <div class="summary-label">📊 Status Jurnal</div>
                        <?php if ($totalDebit == $totalKredit) { ?>
                            <div class="status-badge status-balance">✅ BALANCE</div>
                        <?php } else { ?>
                            <div class="status-badge status-not-balance">❌ NOT BALANCE</div>
                            <div style="margin-top:10px; font-size:12px; color:#dc2626;">
                                Selisih: Rp <?= number_format(abs($totalDebit - $totalKredit), 0, ',', '.') ?>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="action-buttons no-print">
            <a href="dashboardApotek.php" class="btn btn-secondary-custom">← Dashboard</a>
            <a href="tampil_pembayaran.php" class="btn btn-primary-custom">💰 Data Pembayaran</a>
            <button onclick="window.print()" class="btn btn-primary-custom">🖨️ Cetak Laporan</button>
        </div>
    </div>
</div>

</body>
</html>