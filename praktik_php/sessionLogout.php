
<?php
session_start();

session_unset();
session_destroy();

echo "Anda berhasil logout.";
echo "<br>";
echo "<a href='sessionLoginForm.html'>Login kembali</a>";
?>
