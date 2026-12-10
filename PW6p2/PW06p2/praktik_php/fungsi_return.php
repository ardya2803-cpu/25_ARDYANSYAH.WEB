<?php
//membuat fungsi yang mengembalikan nilai
function hitungUmur($thn_lahir, $thn_sekarang){
    $umur = $thn_sekarang - $thn_lahir;
    return $umur;
}

// isi sesuai dengan tahun lahir kalian
$tahunLahir = 2005;
echo "Umur saya adalah " . hitungUmur($tahunLahir, (int) date("Y")) . " tahun";
?>
