<?php
include 'koneksi.php';
echo "Koneksi database: BERHASIL<br>";

$result = mysqli_query($koneksi, "SELECT * FROM anggota");
echo "Jumlah data anggota: " . mysqli_num_rows($result) . "<hr>";

while ($row = mysqli_fetch_assoc($result)) {
    echo htmlspecialchars(implode(" | ", $row)) . "<br>";
}