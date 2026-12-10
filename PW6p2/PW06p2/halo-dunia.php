<?php
// Soal no 23. Buka: halo-dunia.php?nama=Elok&usia=30
$nama = $_GET['nama'] ?? '';  // pakai ?? supaya tidak ada peringatan kalau key kosong
$usia = $_GET['usia'] ?? '';

echo "Halo " . htmlspecialchars($nama) . "! Apakah benar anda berusia " . htmlspecialchars($usia) . " tahun?";
?>
