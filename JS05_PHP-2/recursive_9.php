
<?php

function tampilkanHaloDunia($jumlah) {
    if ($jumlah > 0) {
        echo "Halo dunia!<br>";

        // Memanggil fungsi kembali
        tampilkanHaloDunia($jumlah - 1);
    }
}

// Menjalankan fungsi sebanyak 5 kali
tampilkanHaloDunia(5);

?>
