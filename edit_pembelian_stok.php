<?php 
include "koneksi.php";

// Ambil ID dari URL
$id_pembelian_stok = isset($_GET['id']) ? $_GET['id'] : '';

if (empty($id_pembelian_stok)) {
    header("Location: tampil_pembelian_stok.php");
    exit;
}

// Ambil data pembelian_stok
$query_pembelian = mysqli_query($koneksi, "SELECT * FROM pembelian_stok WHERE id_pembelian_stok = '$id_pembelian_stok'");
$data_pembelian = mysqli_fetch_array($query_pembelian);

if (!$data_pembelian) {
    header("Location: tampil_pembelian_stok.php");
    exit;
}

// Ambil data detail pembelian
$query_detail = mysqli_query($koneksi, "SELECT * FROM detail_pembelian_stok WHERE id_pembelian_stok = '$id_pembelian_stok'");
$detail_items = [];
while ($row = mysqli_fetch_array($query_detail)) {
    $detail_items[] = $row;
}

// Ambil data suplier untuk dropdown
$suplier_query = mysqli_query($koneksi, "SELECT id_suplier, nama_suplier FROM suplier ORDER BY nama_suplier");

// Ambil data obat untuk dropdown
$obat_query = mysqli_query($koneksi, "SELECT id_obat, nama_obat, jenis_obat FROM obat ORDER BY nama_obat");

if (isset($_POST['update'])) {
    $tgl_beli_stok = mysqli_real_escape_string($koneksi, $_POST['tgl_beli_stok']);
    $id_suplier = mysqli_real_escape_string($koneksi, $_POST['id_suplier']);
    
    // Ambil data detail pembelian dari form
    $id_obat_array = $_POST['id_obat'];
    $jumlah_array = $_POST['jumlah'];
    $harga_array = $_POST['harga'];
    
    // Validasi input tidak kosong
    if (empty($tgl_beli_stok) || empty($id_suplier) || empty($id_obat_array[0])) {
        $error = "Tanggal, Suplier, dan minimal 1 item obat harus diisi!";
    } else {
        // Hitung total pembelian
        $total_pembelian = 0;
        for ($i = 0; $i < count($id_obat_array); $i++) {
            if (!empty($id_obat_array[$i]) && !empty($jumlah_array[$i]) && !empty($harga_array[$i])) {
                $subtotal = $jumlah_array[$i] * $harga_array[$i];
                $total_pembelian += $subtotal;
            }
        }
        
        // Mulai transaksi
        mysqli_begin_transaction($koneksi);
        
        try {
            // Update tabel pembelian_stok
            $query_update_pembelian = "UPDATE pembelian_stok 
                                      SET tgl_beli_stok = '$tgl_beli_stok', 
                                          total_pembelian = '$total_pembelian', 
                                          id_suplier = '$id_suplier'
                                      WHERE id_pembelian_stok = '$id_pembelian_stok'";
            
            $result_update_pembelian = mysqli_query($koneksi, $query_update_pembelian);
            
            if (!$result_update_pembelian) {
                throw new Exception("Gagal mengupdate data pembelian: " . mysqli_error($koneksi));
            }
            
            // Hapus detail pembelian lama
            $query_delete_detail = "DELETE FROM detail_pembelian_stok WHERE id_pembelian_stok = '$id_pembelian_stok'";
            $result_delete = mysqli_query($koneksi, $query_delete_detail);
            
            if (!$result_delete) {
                throw new Exception("Gagal menghapus detail pembelian lama: " . mysqli_error($koneksi));
            }
            
            // Insert detail pembelian baru
            $check_detail_query = mysqli_query($koneksi, "SELECT MAX(id_detail_pembelian_stok) as last_id FROM detail_pembelian_stok");
            $check_detail_data = mysqli_fetch_array($check_detail_query);
            $new_detail_id = ($check_detail_data['last_id'] > 0) ? $check_detail_data['last_id'] + 1 : 601;
            
            for ($i = 0; $i < count($id_obat_array); $i++) {
                if (!empty($id_obat_array[$i]) && !empty($jumlah_array[$i]) && !empty($harga_array[$i])) {
                    $id_obat = mysqli_real_escape_string($koneksi, $id_obat_array[$i]);
                    $jumlah = mysqli_real_escape_string($koneksi, $jumlah_array[$i]);
                    $harga = mysqli_real_escape_string($koneksi, $harga_array[$i]);
                    $subtotal = $jumlah * $harga;
                    
                    $query_detail = "INSERT INTO detail_pembelian_stok (id_detail_pembelian_stok, jumlah, harga, subtotal, id_pembelian_stok, id_obat)
                                    VALUES ('$new_detail_id', '$jumlah', '$harga', '$subtotal', '$id_pembelian_stok', '$id_obat')";
                    
                    $result_detail = mysqli_query($koneksi, $query_detail);
                    
                    if (!$result_detail) {
                        throw new Exception("Gagal menambah detail pembelian: " . mysqli_error($koneksi));
                    }
                    
                    $new_detail_id++;
                }
            }
            
            // Commit transaksi
            mysqli_commit($koneksi);
            
            // Set session untuk notifikasi sukses
            session_start();
            $_SESSION['success'] = "Data pembelian stok berhasil diupdate!";
            
            header("Location: tampil_pembelian_stok.php");
            exit;
            
        } catch (Exception $e) {
            // Rollback jika terjadi error
            mysqli_rollback($koneksi);
            $error = $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Pembelian Stok</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .card-custom {
            border-radius: 15px;
            border: none;
            box-shadow: 0px 4px 15px rgba(0,0,0,0.1);
            background: white;
        }
        .btn-primary {
            background: #4b7bec;
            border-color: #4b7bec;
        }
        .btn-primary:hover {
            background: #3867d6;
            border-color: #3867d6;
        }
        .btn-success {
            background: #26de81;
            border-color: #26de81;
        }
        .btn-success:hover {
            background: #20bf6b;
            border-color: #20bf6b;
        }
        .btn-danger {
            background: #fc5c65;
            border-color: #fc5c65;
        }
        .btn-danger:hover {
            background: #eb3b5a;
            border-color: #eb3b5a;
        }
        .detail-row {
            background: #f8f9fa;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 10px;
            border: 1px solid #e0e0e0;
        }
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        .total-box {
            background: #e7f3ff;
            padding: 20px;
            border-radius: 10px;
            border: 2px solid #4b7bec;
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="card p-4 col-lg-10 mx-auto card-custom">
        <h4 class="mb-3 text-center"><i class="fa-solid fa-pen-to-square"></i> Edit Pembelian Stok</h4>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="post" id="formPembelian">
            <div class="row mb-4">
                <div class="col-md-4 mb-3">
                    <label class="form-label">ID Pembelian Stok</label>
                    <input type="text" value="<?= $data_pembelian['id_pembelian_stok']; ?>" class="form-control" readonly>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Tanggal Pembelian</label>
                    <input type="date" name="tgl_beli_stok" class="form-control" value="<?= $data_pembelian['tgl_beli_stok']; ?>" required>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Suplier</label>
                    <select name="id_suplier" class="form-control" required>
                        <option value="">-- Pilih Suplier --</option>
                        <?php 
                        mysqli_data_seek($suplier_query, 0);
                        while($suplier = mysqli_fetch_array($suplier_query)): 
                        ?>
                            <option value="<?= $suplier['id_suplier']; ?>" <?= ($suplier['id_suplier'] == $data_pembelian['id_suplier']) ? 'selected' : ''; ?>>
                                <?= $suplier['id_suplier']; ?> - <?= $suplier['nama_suplier']; ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
            </div>

            <hr>

            <div class="section-header">
                <h5><i class="fa-solid fa-list"></i> Detail Pembelian</h5>
                <button type="button" class="btn btn-success btn-sm" onclick="tambahBaris()">
                    <i class="fa-solid fa-plus"></i> Tambah Item
                </button>
            </div>

            <div id="detailContainer">
                <?php 
                $row_index = 0;
                foreach ($detail_items as $detail): 
                ?>
                <div class="detail-row" id="row-<?= $row_index; ?>">
                    <div class="row align-items-end">
                        <div class="col-md-4 mb-2">
                            <label class="form-label">Obat</label>
                            <select name="id_obat[]" class="form-control obat-select" onchange="updateSubtotal(<?= $row_index; ?>)" required>
                                <option value="">-- Pilih Obat --</option>
                                <?php 
                                mysqli_data_seek($obat_query, 0);
                                while($obat = mysqli_fetch_array($obat_query)): 
                                ?>
                                    <option value="<?= $obat['id_obat']; ?>" <?= ($obat['id_obat'] == $detail['id_obat']) ? 'selected' : ''; ?>>
                                        <?= $obat['nama_obat']; ?> (<?= $obat['jenis_obat']; ?>)
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="col-md-2 mb-2">
                            <label class="form-label">Jumlah</label>
                            <input type="number" name="jumlah[]" class="form-control jumlah-input" min="1" value="<?= $detail['jumlah']; ?>" onchange="updateSubtotal(<?= $row_index; ?>)" required>
                        </div>

                        <div class="col-md-3 mb-2">
                            <label class="form-label">Harga Satuan</label>
                            <input type="number" name="harga[]" class="form-control harga-input" min="0" step="0.01" value="<?= $detail['harga']; ?>" onchange="updateSubtotal(<?= $row_index; ?>)" required>
                        </div>

                        <div class="col-md-2 mb-2">
                            <label class="form-label">Subtotal</label>
                            <input type="text" class="form-control subtotal-display" value="<?= number_format($detail['subtotal'], 0, ',', '.'); ?>" readonly>
                        </div>

                        <div class="col-md-1 mb-2">
                            <label class="form-label d-none d-md-block">&nbsp;</label>
                            <button type="button" class="btn btn-danger btn-sm w-100" onclick="hapusBaris(<?= $row_index; ?>)" <?= (count($detail_items) == 1 && $row_index == 0) ? 'disabled' : ''; ?>>
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <?php 
                $row_index++;
                endforeach; 
                ?>
            </div>

            <div class="row mt-4">
                <div class="col-md-8"></div>
                <div class="col-md-4">
                    <div class="total-box">
                        <h5 class="mb-2">Total Pembelian</h5>
                        <h3 class="text-primary mb-0" id="totalPembelian">Rp <?= number_format($data_pembelian['total_pembelian'], 0, ',', '.'); ?></h3>
                    </div>
                </div>
            </div>

            <hr>

            <div class="d-flex justify-content-between mt-4">
                <button type="submit" name="update" class="btn btn-primary">
                    <i class="fa-solid fa-save"></i> Update
                </button>
                <a href="tampil_pembelian_stok.php" class="btn btn-secondary">
                    <i class="fa-solid fa-arrow-left"></i> Kembali
                </a>
            </div>
        </form>
    </div>
</div>

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<script>
let rowCount = <?= count($detail_items); ?>;

function tambahBaris() {
    const container = document.getElementById('detailContainer');
    const newRow = document.createElement('div');
    newRow.className = 'detail-row';
    newRow.id = 'row-' + rowCount;
    
    newRow.innerHTML = `
        <div class="row align-items-end">
            <div class="col-md-4 mb-2">
                <label class="form-label">Obat</label>
                <select name="id_obat[]" class="form-control obat-select" onchange="updateSubtotal(${rowCount})" required>
                    <option value="">-- Pilih Obat --</option>
                    <?php 
                    mysqli_data_seek($obat_query, 0);
                    while($obat = mysqli_fetch_array($obat_query)): 
                    ?>
                        <option value="<?= $obat['id_obat']; ?>">
                            <?= $obat['nama_obat']; ?> (<?= $obat['jenis_obat']; ?>)
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="col-md-2 mb-2">
                <label class="form-label">Jumlah</label>
                <input type="number" name="jumlah[]" class="form-control jumlah-input" min="1" value="1" onchange="updateSubtotal(${rowCount})" required>
            </div>

            <div class="col-md-3 mb-2">
                <label class="form-label">Harga Satuan</label>
                <input type="number" name="harga[]" class="form-control harga-input" min="0" step="0.01" value="0" onchange="updateSubtotal(${rowCount})" required>
            </div>

            <div class="col-md-2 mb-2">
                <label class="form-label">Subtotal</label>
                <input type="text" class="form-control subtotal-display" value="0" readonly>
            </div>

            <div class="col-md-1 mb-2">
                <label class="form-label d-none d-md-block">&nbsp;</label>
                <button type="button" class="btn btn-danger btn-sm w-100" onclick="hapusBaris(${rowCount})">
                    <i class="fa-solid fa-trash"></i>
                </button>
            </div>
        </div>
    `;
    
    container.appendChild(newRow);
    rowCount++;
}

function hapusBaris(rowId) {
    const row = document.getElementById('row-' + rowId);
    if (row) {
        row.remove();
        hitungTotal();
    }
}

function updateSubtotal(rowId) {
    const row = document.getElementById('row-' + rowId);
    if (!row) return;
    
    const jumlah = parseFloat(row.querySelector('.jumlah-input').value) || 0;
    const harga = parseFloat(row.querySelector('.harga-input').value) || 0;
    const subtotal = jumlah * harga;
    
    row.querySelector('.subtotal-display').value = formatRupiah(subtotal);
    hitungTotal();
}

function hitungTotal() {
    let total = 0;
    const rows = document.querySelectorAll('.detail-row');
    
    rows.forEach(row => {
        const jumlah = parseFloat(row.querySelector('.jumlah-input').value) || 0;
        const harga = parseFloat(row.querySelector('.harga-input').value) || 0;
        total += jumlah * harga;
    });
    
    document.getElementById('totalPembelian').textContent = formatRupiah(total);
}

function formatRupiah(angka) {
    return 'Rp ' + angka.toFixed(0).replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}

// Hitung total saat halaman dimuat
window.onload = function() {
    hitungTotal();
};
</script>

</body>
</html>