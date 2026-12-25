<?php
session_start();
include 'koneksi.php';
include 'csrf.php';

$sql = $db1->prepare("DELETE FROM anggota WHERE id=?");
$sql->bind_param('i', $_POST['id']);
$sql->execute();
echo json_encode(['success' => 'Sukses']);