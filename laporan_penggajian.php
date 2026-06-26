<?php 
require 'koneksiNadia_penggajian.php';

// Ambil tahun dari filter (default tahun sekarang)
$tahun = isset($_GET['tahun']) ? $_GET['tahun'] : date('Y');

// Query Laporan: gunakan GROUP BY id_pegawai agar data gaji 12 bulan menyatu
$query_laporan = "SELECT 
                    p.id_pegawai,
                    p.nama_pegawai,
                    p.no_telp,
                    SUM(pg.gaji) as total_gaji_bruto_setahun,
                    COUNT(pg.id_gaji) as jumlah_bulan_kerja
                  FROM pegawai p
                  JOIN penggajian pg ON p.id_pegawai = pg.id_pegawai
                  WHERE YEAR(pg.tgl_penggajian) = '$tahun'
                  GROUP BY p.id_pegawai
                  ORDER BY p.nama_pegawai ASC";

$result_laporan = mysqli_query($koneksi, $query_laporan);

// Function format rupiah
function formatRp($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}


//Perhitungan PPh 21 Tahunan (UU HPP 2021)
function hitungPPh21Tahunan($gaji_bruto_setahun) {
    // 1. PTKP 2024 (Status TK/0 - Asumsi standar)
    $ptkp_tahunan = 54000000; 
    
    // 2. Biaya Jabatan (5% dari bruto, maksimal 6jt per tahun)
    $biaya_jabatan = $gaji_bruto_setahun * 0.05;
    if($biaya_jabatan > 6000000) $biaya_jabatan = 6000000;
    
    // 3. Penghasilan Neto Setahun
    $neto_setahun = $gaji_bruto_setahun - $biaya_jabatan;
    
    // 4. PKP (Penghasilan Kena Pajak)
    $pkp = $neto_setahun - $ptkp_tahunan;
    
    if($pkp <= 0) {
        return [
            'biaya_jabatan' => $biaya_jabatan,
            'neto' => $neto_setahun,
            'ptkp' => $ptkp_tahunan,
            'pkp' => 0,
            'pph21_tahunan' => 0,
            'gaji_bersih_setahun' => $gaji_bruto_setahun
        ];
    }
    
    // 5. Hitung Pajak Progresif
    $pajak = 0;
    if ($pkp <= 60000000) {
        $pajak = $pkp * 0.05;
    } elseif ($pkp <= 250000000) {
        $pajak = (60000000 * 0.05) + (($pkp - 60000000) * 0.15);
    } elseif ($pkp <= 500000000) {
        $pajak = (60000000 * 0.05) + (190000000 * 0.15) + (($pkp - 250000000) * 0.25);
    } else {
        // Dan seterusnya sesuai tarif UU HPP...
        $pajak = (60000000 * 0.05) + (190000000 * 0.15) + (250000000 * 0.25) + (($pkp - 500000000) * 0.30);
    }
    
    return [
        'biaya_jabatan' => $biaya_jabatan,
        'neto' => $neto_setahun,
        'ptkp' => $ptkp_tahunan,
        'pkp' => $pkp,
        'pph21_tahunan' => $pajak,
        'gaji_bersih_setahun' => $gaji_bruto_setahun - $pajak
    ];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Laporan Pajak Tahunan</title>
    <style>
        /* ... CSS yang Anda miliki ... */
        .header { background: #be185d; color: white; padding: 20px; text-align: center; border-radius: 10px 10px 0 0; }
        .table-wrapper { padding: 20px; background: white; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #fce7f3; color: #be185d; padding: 10px; border: 1px solid #ddd; }
        td { padding: 10px; border: 1px solid #ddd; text-align: center; }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h1>📊 LAPORAN PENGGAJIAN PEGAWAI </h1>
        <p>Periode : <?= $tahun; ?></p>
    </div>

    <div class="table-wrapper">
        <form method="GET" style="margin-bottom: 20px;" class="no-print">
            <label>Pilih Tahun: </label>
            <select name="tahun" onchange="this.form.submit()">
                <?php for($i=date('Y'); $i>=2020; $i--): ?>
                    <option value="<?= $i; ?>" <?= $tahun == $i ? 'selected' : ''; ?>><?= $i; ?></option>
                <?php endfor; ?>
            </select>
        </form>

        <table>
            <thead>
                <tr>
                    <th>Nama Pegawai (ID)</th>
                    <th>Total Bruto (1 Thn)</th>
                    <th>Biaya Jabatan</th>
                    <th>PTKP (TK/0)</th>
                    <th>PKP (Bruto - PTKP)</th>
                    <th>PPh 21 Terutang</th>
                    <th>Gaji Bersih Setahun</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                while($row = mysqli_fetch_assoc($result_laporan)): 
                    $pajak = hitungPPh21Tahunan($row['total_gaji_bruto_setahun']);
                ?>
                <tr>
                    <td>
                        <strong><?= $row['nama_pegawai']; ?></strong><br>
                        <small><?= $row['id_pegawai']; ?></small>
                    </td>
                    <td><?= formatRp($row['total_gaji_bruto_setahun']); ?></td>
                    <td><?= formatRp($pajak['biaya_jabatan']); ?></td>
                    <td><?= formatRp($pajak['ptkp']); ?></td>
                    <td style="color: blue; font-weight: bold;"><?= formatRp($pajak['pkp']); ?></td>
                    <td style="color: red; font-weight: bold;"><?= formatRp($pajak['pph21_tahunan']); ?></td>
                    <td style="background: #f0fdf4; font-weight: bold;"><?= formatRp($pajak['gaji_bersih_setahun']); ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        
        <div style="margin-top: 20px;" class="no-print">
            <button onclick="window.print()" class="btn btn-primary">Cetak Laporan Tahunan</button>
        </div>
    </div>
</div>

</body>
</html>