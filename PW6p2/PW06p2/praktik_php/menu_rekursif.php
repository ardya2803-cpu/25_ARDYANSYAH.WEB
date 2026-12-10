<?php
// Soal no 12: fungsi rekursif - memanggil dirinya sendiri kalau ada subMenu
require 'menu_data.php';

function tampilkanMenuBertingkat(array $menu) {
    echo "<ul>";
    foreach ($menu as $key => $item) {
        echo "<li>{$item['nama']}";

        // kalau item punya subMenu, panggil fungsi ini lagi
        if (isset($item['subMenu'])) {
            tampilkanMenuBertingkat($item['subMenu']);
        }

        echo "</li>";
    }
    echo "</ul>";
}

tampilkanMenuBertingkat($menu);
?>
