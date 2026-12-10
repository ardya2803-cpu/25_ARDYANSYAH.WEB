<h3>Perulangan for (1 sampai 25)</h3>
<?php
for ($i = 1; $i <= 25; $i++) {
    echo "Perulangan ke-{$i} <br>";
}
?>

<h3>Fungsi rekursif (soal no 10)</h3>
<?php
function tampilkanAngka(int $jumlah, int $indeks = 1) {
    echo "Perulangan ke-{$indeks} <br>";

    //panggil diri sendiri selama $indeks < $jumlah
    if ($indeks < $jumlah) {
        tampilkanAngka($jumlah, $indeks + 1);
    }
}
tampilkanAngka(20);
?>
