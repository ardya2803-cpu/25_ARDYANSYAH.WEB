
<?php
function tampilkanAngka(int $jumlah, int $indeks = 1) {
    echo "Perulangan ke-" . $indeks . "<br>";

    // Memanggil diri sendiri selama indeks belum mencapai jumlah
    if ($indeks < $jumlah) {
        tampilkanAngka($jumlah, $indeks + 1);
    }
}

tampilkanAngka(20);
?>
