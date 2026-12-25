<?php
session_start();
include 'koneksi.php';
include 'csrf.php';

$id = $_POST['id'] ?? '';
$nama = trim(strip_tags($_POST['nama']));
$jk = $_POST['jenis_kelamin'];
$alamat = trim(strip_tags($_POST['alamat']));
$no_telp = trim(strip_tags($_POST['no_telp']));

if ($id == "") {
    $sql = $db1->prepare("INSERT INTO anggota (nama, jenis_kelamin, alamat, no_telp) VALUES (?, ?, ?, ?)");
    $sql->bind_param("ssss", $nama, $jk, $alamat, $no_telp);
} else {
    $sql = $db1->prepare("UPDATE anggota SET nama=?, jenis_kelamin=?, alamat=?, no_telp=? WHERE id=?");
    $sql->bind_param("ssssi", $nama, $jk, $alamat, $no_telp, $id);
}
$sql->execute();
echo json_encode(['success' => 'Sukses']);