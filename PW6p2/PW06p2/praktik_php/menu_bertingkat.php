<?php
// Soal no 11: fungsi biasa (belum rekursif) - hanya menampilkan menu utama
require 'menu_data.php';

function tampilkanMenuBertingkat(array $menu) {
    echo "<ul>";
    foreach ($menu as $key => $item) {
        echo "<li>{$item['nama']}</li>";
    }
    echo "</ul>";
}

tampilkanMenuBertingkat($menu);
?>
