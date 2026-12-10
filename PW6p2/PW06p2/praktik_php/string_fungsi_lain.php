<?php
// Bonus: contoh fungsi string lain dari tabel di modul
$teks = "   belajar PHP itu seru   ";

echo "Asli            : [" . $teks . "]<br>";
echo "trim()          : [" . trim($teks) . "]<br>";
echo "ltrim()         : [" . ltrim($teks) . "]<br>";
echo "rtrim()         : [" . rtrim($teks) . "]<br>";
echo "strpos('PHP')   : " . strpos($teks, "PHP") . "<br>";
echo "strstr('PHP')   : " . strstr($teks, "PHP") . "<br>";
echo "substr(3, 6)    : " . substr($teks, 3, 6) . "<br>";
echo "str_replace     : " . str_replace("seru", "asyik", $teks) . "<br>";
echo "ucwords()       : " . ucwords(trim($teks)) . "<br>";
echo "explode()       : ";
print_r(explode(" ", trim($teks)));
?>
