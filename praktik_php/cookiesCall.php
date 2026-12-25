
<!DOCTYPE html>
<html>
<head>
    <title>Memanggil Cookies</title>
</head>
<body>

<h2>Menampilkan Cookies</h2>

<?php
if (isset($_COOKIE["user"])) {
    echo "Nama User: " . htmlspecialchars($_COOKIE["user"]);
} else {
    echo "Cookies belum tersedia.";
}
?>

</body>
</html>
