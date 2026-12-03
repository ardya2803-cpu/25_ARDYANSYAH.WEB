
<!DOCTYPE html>
<html>
<head>
    <title>Cara 01</title>
</head>
<body>
    <h3>Metode Pertama</h3>
    <p>Tanggal Hari ini: <?php echo date("d M Y"); ?></p>

    <h3>Metode Kedua</h3>
    <?php
    echo '<html>';
    echo '<head><title>Cara02</title></head>';
    echo '<body>';
    echo '<p>Tanggal Hari ini: ' . date('d M Y') . '</p>';
    echo '</body>';
    echo '</html>';
    ?>
</body>
</html>
