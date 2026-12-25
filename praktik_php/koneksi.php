<?php
$connect = mysqli_connect(
    "127.0.0.1",
    "root",
    "",
    "prakwebdb.",
    3306
);

if (!$connect) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>