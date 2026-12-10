<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Array Terindeks</title>
</head>
<body>
<h2>Array Terindeks</h2>
<?php
$Listdosen = ["Elok Nur Hamdana", "Unggul Pamenang", "Bagas Nugraha"];

// Langkah 1: menampilkan dengan indeks (urutan sengaja dibalik: 2, 0, 1)
echo $Listdosen[2] . "<br>";
echo $Listdosen[0] . "<br>";
echo $Listdosen[1] . "<br>";

echo "<hr>";

// Soal no.1: menampilkan array dengan perulangan
echo "<h3>Soal 1 - Perulangan for</h3>";
for ($i = 0; $i < count($Listdosen); $i++) {
    echo ($i + 1) . ". " . $Listdosen[$i] . "<br>";
}

echo "<h3>Soal 1 - Perulangan foreach</h3>";
foreach ($Listdosen as $index => $dosen) {
    echo "Indeks ke-$index : $dosen<br>";
}
?>
</body>
</html>
