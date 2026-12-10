<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Associative Array</title>
    <!-- Soal no.2: style tabel (internal CSS) -->
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        table { border-collapse: collapse; width: 60%; box-shadow: 0 2px 6px rgba(0,0,0,.15); }
        th { background: #2f5496; color: #fff; text-align: left; padding: 12px 16px; }
        td { padding: 12px 16px; border-bottom: 1px solid #ddd; }
        tr:nth-child(even) td { background: #f2f6fc; }
        tr:hover td { background: #dce6f7; }
    </style>
</head>
<body>
    <?php
    $Dosen = [
        'nama' => 'Elok Nur Hamdana',
        'domisili' => 'Malang',
        'jenis_kelamin' => 'Perempuan'
    ];

    // Langkah 1: tampilan teks biasa seperti di modul
    echo "Nama : {$Dosen['nama']} <br>";
    echo "Domisili : {$Dosen['domisili']} <br>";
    echo "Jenis Kelamin : {$Dosen['jenis_kelamin']} <br>";
    ?>

    <hr>
    <h3>Tampilan dengan style tabel (Soal 2)</h3>
    <table>
        <tr><th>Keterangan</th><th>Isi</th></tr>
        <?php
        foreach ($Dosen as $key => $value) {
            echo "<tr><td>" . ucwords(str_replace('_', ' ', $key)) . "</td><td>$value</td></tr>";
        }
        ?>
    </table>
</body>
</html>
