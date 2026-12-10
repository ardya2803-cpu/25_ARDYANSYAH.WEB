<?php
// Praktikum 5 - Regex di PHP

// Langkah 2 (contoh 1): mencocokkan pola
$pattern = '/hello/';
$text = 'Hello, world!';
if (preg_match($pattern, $text)) {
    echo "Cocokkan ditemukan!";
} else {
    echo "Tidak ada cocokan!"; // 'Hello' huruf besar, jadi tidak cocok (case sensitive)
}
echo "<br><br>";

// Langkah 2 (contoh 2): karakter set
$pattern = '/[0-9]/'; // Cocokkan satu digit.
$text = 'There are 3 apples.';
if (preg_match($pattern, $text)) {
    echo "Digit ditemukan!";
} else {
    echo "Tidak ada digit!";
}
echo "<br><br>";

// Langkah 2 (5.1): rentang huruf kecil
$pattern = '/[a-z]/'; // Cocokkan huruf kecil.
$text = 'This is a Sample Text.';
if (preg_match($pattern, $text)) {
    echo "Huruf kecil ditemukan!";
} else {
    echo "Tidak ada huruf kecil!";
}
echo "<br><br>";

// Langkah 6 (5.2): kuantifier + (satu atau lebih)
$pattern = '/[0-9]+/'; // Cocokkan satu atau lebih digit.
$text = 'There are 123 apples.';
if (preg_match($pattern, $text, $matches)) {
    echo "Cocokkan: " . $matches[0];
} else {
    echo "Tidak ada yang cocok!";
}
echo "<br><br>";

// Langkah 10 (5.3): preg_replace
$pattern = '/apple/';
$replacement = 'banana';
$text = 'I like apple pie.';
$new_text = preg_replace($pattern, $replacement, $text);
echo $new_text; // Output: "I like banana pie."
echo "<br><br>";

// Langkah 14 (5.4): kuantifier * (nol atau lebih)
$pattern = '/go*d/'; // Cocokkan "gd", "god", "good", "gooood", dll.
$text = 'god is good.';
if (preg_match($pattern, $text, $matches)) {
    echo "Cocokkan: " . $matches[0];
} else {
    echo "Tidak ada yang cocok!";
}
echo "<br><br>";

// Soal 5.5: kuantifier ? (0 atau 1 kali)
$pattern = '/go?d/'; // Cocokkan "gd" atau "god" saja
$text = 'god is good.';
if (preg_match($pattern, $text, $matches)) {
    echo "Cocokkan (?): " . $matches[0];
} else {
    echo "Tidak ada yang cocok!";
}
echo "<br><br>";

// Soal 5.6: kuantifier {n,m} (minimal n, maksimal m kali)
$pattern = '/go{1,2}d/'; // Cocokkan "god" atau "good" (huruf o 1 sampai 2 kali)
$text = 'god is good.';
if (preg_match($pattern, $text, $matches)) {
    echo "Cocokkan ({n,m}): " . $matches[0];
} else {
    echo "Tidak ada yang cocok!";
}
echo "<br>";
