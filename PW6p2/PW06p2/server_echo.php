<?php
// Soal no 22
echo $_SERVER['PHP_SELF'];
echo "<br>";
echo $_SERVER['SERVER_NAME'];
echo "<br>";
echo $_SERVER['HTTP_HOST'];
echo "<br>";
// HTTP_REFERER bisa kosong kalau halaman dibuka langsung, jadi dicek dulu
echo $_SERVER['HTTP_REFERER'] ?? '(kosong - dibuka langsung, bukan dari link lain)';
echo "<br>";
echo $_SERVER['HTTP_USER_AGENT'];
echo "<br>";
echo $_SERVER['SCRIPT_NAME'];
?>
