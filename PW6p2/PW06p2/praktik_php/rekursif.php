<?php
/*
 * SOAL NO 9 - Fungsi rekursif tanpa kondisi berhenti.
 *
 * Kode asli di modul (JANGAN dijalankan langsung, nanti rekursi tidak
 * pernah berhenti sampai memori/stack habis dan PHP error/hang):
 *
 * function tampilkanHaloDunia(){
 *     echo "Halo dunia! <br>";
 *     tampilkanHaloDunia();
 * }
 * tampilkanHaloDunia();
 *
 * Di bawah ini versi yang SUDAH DIAMANKAN dengan batas pemanggilan,
 * jadi bisa dijalankan buat lihat perilakunya.
 */
function tampilkanHaloDunia($hitung = 1, $batas = 10){
    echo "Halo dunia! (pemanggilan ke-$hitung)<br>";

    // kondisi berhenti (base case) - tanpa ini rekursi tidak akan pernah berhenti
    if ($hitung < $batas) {
        tampilkanHaloDunia($hitung + 1, $batas);
    }
}

tampilkanHaloDunia();
?>
