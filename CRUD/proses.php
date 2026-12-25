<?php
include('koneksi.php');

$aksi = $_GET['aksi'] ?? '';
$nama = $_POST['nama'] ?? '';
$jenis_kelamin = $_POST['jenis_kelamin'] ?? '';
$alamat = $_POST['alamat'] ?? '';
$no_telp = $_POST['no_telp'] ?? '';

if ($aksi == 'tambah') {
    $sql = mysqli_prepare($koneksi, "INSERT INTO anggota (nama, jenis_kelamin, alamat, no_telp) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($sql, "ssss", $nama, $jenis_kelamin, $alamat, $no_telp);
    mysqli_stmt_execute($sql);
} elseif ($aksi == 'ubah' && isset($_POST['id'])) {
    $sql = mysqli_prepare($koneksi, "UPDATE anggota SET nama=?, jenis_kelamin=?, alamat=?, no_telp=? WHERE id=?");
    mysqli_stmt_bind_param($sql, "ssssi", $nama, $jenis_kelamin, $alamat, $no_telp, $_POST['id']);
    mysqli_stmt_execute($sql);
} elseif ($aksi == 'hapus' && isset($_GET['id'])) {
    $sql = mysqli_prepare($koneksi, "DELETE FROM anggota WHERE id=?");
    mysqli_stmt_bind_param($sql, "i", $_GET['id']);
    mysqli_stmt_execute($sql);
}

mysqli_close($koneksi);
header("Location: index.php");