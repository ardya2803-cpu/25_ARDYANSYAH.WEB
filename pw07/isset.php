<?php
// Praktikum 1 - Function isset()

// Langkah 2: contoh dasar isset()
$nama = "Budi";
if (isset($nama)) {
    echo "Variabel 'nama' telah didefinisikan.";
} else {
    echo "Variabel 'nama' tidak ditemukan atau bernilai null.";
}
echo "<br><br>";

// Langkah 3: isset() digabung dengan kondisi lain
$umur = 20;
if (isset($umur) && $umur >= 18) {
    echo "Anda sudah dewasa.";
} else {
    echo "Anda belum dewasa atau variabel 'umur' tidak ditemukan.";
}
echo "<br><br>";

// Langkah 5: isset() pada array (echo dipisah per baris pakai <br>)
$data = array("nama" => "Jane", "usia" => 25);
if (isset($data["nama"])) {
    echo "Nama: " . $data["nama"];
} else {
    echo "Variabel 'nama' tidak ditemukan dalam array.";
}
echo "<br>";
