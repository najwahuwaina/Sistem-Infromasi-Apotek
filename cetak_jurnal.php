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

// Ambil data jurnal
$jurnal = mysqli_query($conn, "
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
    ORDER BY j.posisi DESC
");

$totalDebit = 0;
$totalKredit = 0;
$jurnal_items = array();

while($j = mysqli_fetch_assoc($jurnal)) {
    $jurnal_items[] = $j;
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
<meta charset="UTF-8">
<title>Cetak Jurnal - ID <?= $id ?></title>
<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    padding: 30px;
    background: white;
    color: #1f2937;
}

.container {
    max-width: 900px;
    margin: 0 auto;
    border: 3px solid #2563eb;
    padding: 0;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

.header {
    background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
    color: white;
    padding: 30px;
    text-align: center;
    border-bottom: 5px solid #1e40af;
}

.header h1 {
    font-size: 28px;
    font-weight: 700;
    margin-bottom: 8px;
    letter-spacing: 1px;
}

.header .subtitle {
    font-size: 14px;
    opacity: 0.95;
    margin-bottom: 3px;
}

.header h2 {
    font-size: 24px;
    font-weight: 700;
    margin-top: 20px;
    padding-top: 20px;
    border-top: 2px solid rgba(255, 255, 255, 0.3);
    letter-spacing: 2px;
}

.info-section {
    background: linear-gradient(135deg, #dbeafe 0%, #eff6ff 100%);
    padding: 25px;
    margin: 0;
    border-bottom: 3px solid #93c5fd;
}

.info-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
}

.info-item {
    background: white;
    padding: 12px 15px;
    border-radius: 8px;
    border-left: 4px solid #2563eb;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
}

.info-label {
    font-size: 12px;
    color: #6b7280;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 5px;
}

.info-value {
    font-size: 16px;
    color: #1f2937;
    font-weight: 700;
}

.info-item.highlight {
    grid-column: 1 / -1;
    background: white;
    border-left: 4px solid #10b981;
}

.info-item.highlight .info-value {
    font-size: 24px;
    color: #10b981;
}

.table-section {
    padding: 25px;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 0;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

table thead {
    background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
    color: white;
}

table thead th {
    padding: 15px 12px;
    text-align: center;
    font-weight: 700;
    font-size: 13px;
    border: 1px solid #1e40af;
    letter-spacing: 0.5px;
}

table tbody td {
    padding: 12px;
    border: 1px solid #e5e7eb;
    font-size: 13px;
}

.debit-row {
    background: linear-gradient(90deg, #dbeafe 0%, #eff6ff 100%);
}

.kredit-row {
    background: linear-gradient(90deg, #fee2e2 0%, #fef2f2 100%);
}

.text-center {
    text-align: center;
}

.text-right {
    text-align: right;
}

.text-left {
    text-align: left;
}

.badge-header {
    background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
    color: white;
    padding: 5px 10px;
    border-radius: 12px;
    font-size: 11px;
    font-weight: 600;
    display: inline-block;
}

.badge-position {
    padding: 4px 10px;
    border-radius: 8px;
    font-size: 11px;
    font-weight: 700;
    display: inline-block;
}

.badge-debit {
    background: #2563eb;
    color: white;
}

.badge-kredit {
    background: #ef4444;
    color: white;
}

table tfoot {
    background: #f3f4f6;
    font-weight: 700;
}

table tfoot td {
    padding: 15px 12px;
    border: 2px solid #d1d5db;
    font-size: 14px;
}

.status-section {
    background: #f9fafb;
    padding: 20px;
    text-align: center;
    border-top: 3px solid #e5e7eb;
}

.status-badge {
    display: inline-block;
    padding: 15px 40px;
    border-radius: 12px;
    font-size: 20px;
    font-weight: 700;
    margin: 10px 0;
}

.status-balance {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    color: white;
    box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
}

.status-not-balance {
    background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
    color: white;
    box-shadow: 0 4px 15px rgba(239, 68, 68, 0.3);
}

.selisih {
    margin-top: 10px;
    font-size: 14px;
    color: #dc2626;
    font-weight: 600;
}

.footer-section {
    padding: 25px;
    border-top: 3px solid #e5e7eb;
}

.signature-area {
    display: flex;
    justify-content: space-between;
    margin-top: 40px;
}

.signature-box {
    text-align: center;
    width: 45%;
}

.signature-label {
    font-weight: 600;
    color: #4b5563;
    margin-bottom: 60px;
}

.signature-line {
    border-top: 2px solid #1f2937;
    margin: 10px auto 0;
    padding-top: 8px;
}

.signature-name {
    font-weight: 700;
    color: #1f2937;
}

.print-date {
    text-align: right;
    color: #6b7280;
    font-size: 13px;
    margin-bottom: 20px;
}

.no-print {
    text-align: center;
    margin-top: 30px;
    padding: 20px;
    background: #f9fafb;
    border-top: 3px solid #e5e7eb;
}

.btn {
    padding: 12px 30px;
    border: none;
    border-radius: 8px;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    margin: 0 5px;
    transition: all 0.3s;
}

.btn-print {
    background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
    color: white;
}

.btn-print:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(37, 99, 235, 0.4);
}

.btn-close {
    background: #6b7280;
    color: white;
}

.btn-close:hover {
    background: #4b5563;
}

@media print {
    body {
        padding: 0;
    }
    
    .container {
        border: none;
        box-shadow: none;
    }
    
    .no-print {
        display: none !important;
    }
    
    .header {
        background: #2563eb !important;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }
    
    .info-section {
        background: #dbeafe !important;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }
    
    .info-item {
        box-shadow: none;
        border: 1px solid #e5e7eb;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }
    
    table thead {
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
    
    .badge-header,
    .badge-position,
    .status-badge {
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }
    
    .signature-area {
        page-break-inside: avoid;
    }
}
</style>
</head>
<body>

<div class="container">
    <!-- Header -->
    <div class="header">
        <h1>🏥 APOTEK SEHAT SEJAHTERA</h1>
        <div class="subtitle">Jl. Kesehatan No. 123, Bandung</div>
        <div class="subtitle">Telp: (022) 1234567 | Email: apotek@sehat.com</div>
        <h2>📋 JURNAL PEMBAYARAN</h2>
    </div>

    <!-- Info Section -->
    <div class="info-section">
        <div class="info-grid">
            <div class="info-item">
                <div class="info-label">ID Pembayaran</div>
                <div class="info-value"><?= $pembayaran['id_bayar'] ?></div>
            </div>
            <div class="info-item">
                <div class="info-label">ID Penjualan</div>
                <div class="info-value"><?= $pembayaran['id_penjualan'] ?></div>
            </div>
            <div class="info-item">
                <div class="info-label">📅 Tanggal Transaksi</div>
                <div class="info-value"><?= date('d F Y', strtotime($pembayaran['tgl_jual'])) ?></div>
            </div>
            <div class="info-item">
                <div class="info-label">👤 Kasir/Pegawai</div>
                <div class="info-value"><?= $pembayaran['nama_pegawai'] ?></div>
            </div>
            <div class="info-item highlight">
                <div class="info-label">💰 Total Transaksi</div>
                <div class="info-value">Rp <?= number_format($pembayaran['total_bayar'], 0, ',', '.') ?></div>
            </div>
        </div>
    </div>

    <!-- Table Section -->
    <div class="table-section">
        <table>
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
            $no = 1;
            foreach($jurnal_items as $j) { 
                $rowClass = $j['posisi'] == 'D' ? 'debit-row' : 'kredit-row';
                $badgeClass = $j['posisi'] == 'D' ? 'badge-debit' : 'badge-kredit';
                $posisiText = $j['posisi'] == 'D' ? 'DEBIT' : 'KREDIT';
            ?>
                <tr class="<?= $rowClass ?>">
                    <td class="text-center"><?= $no++ ?></td>
                    <td class="text-center" style="font-weight: 600;"><?= $j['id_jurnal'] ?></td>
                    <td class="text-center" style="font-weight: 600; color: #2563eb;"><?= $j['kode_akun'] ?></td>
                    <td><?= $j['nama_akun'] ?></td>
                    <td class="text-center">
                        <span class="badge-header"><?= $j['header_akun'] ?></span>
                    </td>
                    <td class="text-center">
                        <span class="badge-position <?= $badgeClass ?>"><?= $posisiText ?></span>
                    </td>
                    <td class="text-right" style="font-weight: 700; color: #2563eb;">
                        <?= $j['posisi'] == 'D' ? number_format($j['nominal'], 0, ',', '.') : '-' ?>
                    </td>
                    <td class="text-right" style="font-weight: 700; color: #ef4444;">
                        <?= $j['posisi'] == 'K' ? number_format($j['nominal'], 0, ',', '.') : '-' ?>
                    </td>
                </tr>
            <?php } ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="6" class="text-right" style="font-size: 15px;">TOTAL KESELURUHAN:</td>
                    <td class="text-right" style="color: #2563eb; font-size: 15px;">
                        Rp <?= number_format($totalDebit, 0, ',', '.') ?>
                    </td>
                    <td class="text-right" style="color: #ef4444; font-size: 15px;">
                        Rp <?= number_format($totalKredit, 0, ',', '.') ?>
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>


    <div class="footer-section">
        <div class="print-date">
            Dicetak pada: <?= date('d F Y, H:i') ?> WIB
        </div>
        
        <div class="signature-area">
            <div class="signature-box">
                <div class="signature-label">Mengetahui,<br>Kepala Apotek</div>
                <div class="signature-line"></div>
                <div class="signature-name">( _______________ )</div>
            </div>
            
            <div class="signature-box">
                <div class="signature-label">Dibuat Oleh,<br>Kasir</div>
                <div class="signature-line"></div>
                <div class="signature-name"><?= $pembayaran['nama_pegawai'] ?></div>
            </div>
        </div>
    </div>

    <!-- Print Buttons -->
    <div class="no-print">
        <button onclick="window.print()" class="btn btn-print">🖨️ Cetak Jurnal</button>
        <button onclick="window.close()" class="btn btn-close">✕ Tutup Halaman</button>
    </div>
</div>

</body>
</html>