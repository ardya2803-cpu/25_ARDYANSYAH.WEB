<?php
// Praktikum 2 - Function empty()

// Langkah 2: array kosong
$myArray = array(); // Array kosong
if (empty($myArray)) {
    echo "Array tidak terdefinisi atau kosong.";
} else {
    echo "Array terdefinisi dan tidak kosong.";
}
echo "<br><br>";

// Contoh di pendahuluan: string kosong
$nama = ""; // Variabel string kosong
if (empty($nama)) {
    echo "Nama tidak terdefinisi atau kosong.";
} else {
    echo "Nama terdefinisi dan tidak kosong.";
}
echo "<br><br>";

// Langkah 4: variabel yang tidak pernah dibuat
if (empty($nonExistentVar)) {
    echo "Variabel tidak terdefinisi atau kosong.";
} else {
    echo "Variabel terdefinisi dan tidak kosong.";
}
echo "<br>";
