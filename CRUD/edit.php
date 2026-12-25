<?php
include('koneksi.php');
$id = (int) ($_GET['id'] ?? 0);
$result = mysqli_query($koneksi, "SELECT * FROM anggota WHERE id = $id");
$row = mysqli_fetch_assoc($result);
if (!$row) die("Data tidak ditemukan.");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Anggota</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-4">
    <h2>Edit Data Anggota</h2>
    <form action="proses.php?aksi=ubah" method="post">
        <input type="hidden" name="id" value="<?= $row['id'] ?>">
        <div class="form-group">
            <label>Nama:</label>
            <input type="text" class="form-control" name="nama" value="<?= htmlspecialchars($row['nama']) ?>" required>
        </div>
        <div class="form-group">
            <label>Jenis Kelamin:</label><br>
            <input type="radio" name="jenis_kelamin" value="L" <?= $row['jenis_kelamin'] == 'L' ? 'checked' : '' ?> required> Laki-laki
            <input type="radio" name="jenis_kelamin" value="P" <?= $row['jenis_kelamin'] == 'P' ? 'checked' : '' ?> required> Perempuan
        </div>
        <div class="form-group">
            <label>Alamat:</label>
            <input type="text" class="form-control" name="alamat" value="<?= htmlspecialchars($row['alamat']) ?>" required>
        </div>
        <div class="form-group">
            <label>No. Telp:</label>
            <input type="text" class="form-control" name="no_telp" value="<?= htmlspecialchars($row['no_telp']) ?>" required>
        </div>
        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        <a class="btn btn-secondary" href="index.php">Kembali</a>
    </form>
</div>
</body>
</html>