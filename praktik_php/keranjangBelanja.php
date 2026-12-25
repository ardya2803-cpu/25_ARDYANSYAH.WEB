
<!DOCTYPE html>
<html>
<head>
    <title>Keranjang Belanja</title>
</head>
<body>
    <h2>Keranjang Belanja</h2>

    <?php
    $beliNovel = $_COOKIE['beliNovel'] ?? 0;
    $beliBuku = $_COOKIE['beliBuku'] ?? 0;

    echo "Jumlah Novel: " . htmlspecialchars($beliNovel) . "<br>";
    echo "Jumlah Buku: " . htmlspecialchars($beliBuku);
    ?>

    <br><br>
    <a href="formBeli.html">Kembali ke Form Pembelian</a>
</body>
</html>
