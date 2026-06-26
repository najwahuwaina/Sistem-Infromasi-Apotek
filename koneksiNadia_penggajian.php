<?php
// ========================================
// KONEKSI DATABASE
// ========================================
$koneksi = mysqli_connect("localhost", "root", "", "apotek");

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

/* =======================================
   FUNCTION TAMPIL DATA
======================================= */
function tampil($query)
{
    global $koneksi;

    $result = mysqli_query($koneksi, $query);
    if (!$result) {
        die("Query error: " . mysqli_error($koneksi));
    }

    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    return $rows;
}

/* =======================================
   FUNCTION TAMBAH PEGAWAI
======================================= */
function tambah_pegawai($data)
{
    global $koneksi;

    $id     = mysqli_real_escape_string($koneksi, $data['id_pegawai']);
    $nama   = mysqli_real_escape_string($koneksi, $data['nama_pegawai']);
    $jk     = mysqli_real_escape_string($koneksi, $data['jenis_kelamin']);
    $telp   = mysqli_real_escape_string($koneksi, $data['no_telp']);
    $alamat = mysqli_real_escape_string($koneksi, $data['alamat']);

    $query = "INSERT INTO pegawai
        (id_pegawai, nama_pegawai, jenis_kelamin, no_telp, alamat)
        VALUES
        ('$id','$nama','$jk','$telp','$alamat')";

    return mysqli_query($koneksi, $query);
}

/* =======================================
   FUNCTION EDIT PEGAWAI
======================================= */
function edit_pegawai($data)
{
    global $koneksi;

    $id     = mysqli_real_escape_string($koneksi, $data['id_pegawai']);
    $nama   = mysqli_real_escape_string($koneksi, $data['nama_pegawai']);
    $jk     = mysqli_real_escape_string($koneksi, $data['jenis_kelamin']);
    $telp   = mysqli_real_escape_string($koneksi, $data['no_telp']);
    $alamat = mysqli_real_escape_string($koneksi, $data['alamat']);

    $query = "UPDATE pegawai SET
        nama_pegawai='$nama',
        jenis_kelamin='$jk',
        no_telp='$telp',
        alamat='$alamat'
        WHERE id_pegawai='$id'";

    return mysqli_query($koneksi, $query);
}

/* =======================================
   FUNCTION DELETE PEGAWAI
======================================= */
function delete_pegawai($id)
{
    global $koneksi;
    
    // Escape string untuk keamanan
    $id = mysqli_real_escape_string($koneksi, $id);
    
    // Query delete
    $query = "DELETE FROM pegawai WHERE id_pegawai='$id'";
    
    // Eksekusi query dan return hasilnya
    return mysqli_query($koneksi, $query);
}

/* =======================================
   FUNCTION TAMBAH PENGGAJIAN
======================================= */
function tambah_penggajian($data)
{
    global $koneksi;

    $id_gaji        = mysqli_real_escape_string($koneksi, $data['id_gaji']);
    $tgl_penggajian = mysqli_real_escape_string($koneksi, $data['tgl_penggajian']);
    $gaji           = mysqli_real_escape_string($koneksi, $data['gaji']);
    $id_pegawai     = mysqli_real_escape_string($koneksi, $data['id_pegawai']);

    $query = "INSERT INTO penggajian
        (id_gaji, tgl_penggajian, gaji, id_pegawai)
        VALUES
        ('$id_gaji','$tgl_penggajian','$gaji','$id_pegawai')";

    return mysqli_query($koneksi, $query);
}

/* =======================================
   FUNCTION EDIT PENGGAJIAN
======================================= */
function edit_penggajian($data)
{
    global $koneksi;
    
    $id_gaji        = mysqli_real_escape_string($koneksi, $data['id_gaji']);
    $tgl_penggajian = mysqli_real_escape_string($koneksi, $data['tgl_penggajian']);
    $gaji           = mysqli_real_escape_string($koneksi, $data['gaji']);
    $id_pegawai     = mysqli_real_escape_string($koneksi, $data['id_pegawai']);
    
    $query = "UPDATE penggajian SET
        tgl_penggajian='$tgl_penggajian',
        gaji='$gaji',
        id_pegawai='$id_pegawai'
        WHERE id_gaji='$id_gaji'";
    
    return mysqli_query($koneksi, $query);
}

/* =======================================
   FUNCTION DELETE PENGGAJIAN
======================================= */
function delete_penggajian($id)
{
    global $koneksi;
    
    // Escape string untuk keamanan
    $id = mysqli_real_escape_string($koneksi, $id);
    
    // Query delete
    $query = "DELETE FROM penggajian WHERE id_gaji='$id'";
    
    // Eksekusi query dan return hasilnya
    return mysqli_query($koneksi, $query);
}
?>