<?php
session_start();
include 'koneksi.php';
include 'csrf.php';

$sql = $db1->prepare("SELECT * FROM anggota WHERE id=?");
$sql->bind_param('i', $_POST['id']);
$sql->execute();
echo json_encode($sql->get_result()->fetch_assoc());