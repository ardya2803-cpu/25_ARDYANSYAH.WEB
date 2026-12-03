
<?php

$pesan = "saya arek malang";

// Mengubah kalimat menjadi array berdasarkan spasi
$pesanPerKata = explode(" ", $pesan);

// Membalikkan setiap kata
$pesanPerKata = array_map('strrev', $pesanPerKata);

// Menggabungkan kembali array menjadi string
$pesan = implode(" ", $pesanPerKata);

echo $pesan . "<br>";

?>
