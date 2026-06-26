<?php
// ========================================
// KONEKSI DATABASE
// ========================================
$koneksi = mysqli_connect("localhost", "root", "", "apotek");

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

function tampil_apoteker($query)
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


function tambah_apoteker($table, $data)
{
    global $koneksi;

    $kolom = implode(", ", array_keys($data));
    $nilai = "'" . implode("', '", array_values($data)) . "'";

    $query = "INSERT INTO $table ($kolom) VALUES ($nilai)";

    return mysqli_query($koneksi, $query);
}

function edit_apoteker($table, $data, $where)
{
    global $koneksi;

    $set = [];
    foreach ($data as $kolom => $nilai) {
        $set[] = "$kolom = '$nilai'";
    }

    $set_query = implode(", ", $set);

    $query = "UPDATE $table SET $set_query WHERE $where";

    return mysqli_query($koneksi, $query);
}

function delete_apoteker($table, $where)
{
    global $koneksi;

    $query = "DELETE FROM $table WHERE $where";

    return mysqli_query($koneksi, $query);
}
?>