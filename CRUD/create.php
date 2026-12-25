<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data Anggota</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-4">
    <h2>Tambah Data Anggota</h2>
    <form action="proses.php?aksi=tambah" method="post">
        <div class="form-group">
            <label>Nama:</label>
            <input type="text" class="form-control" name="nama" required>
        </div>
        <div class="form-group">
            <label>Jenis Kelamin:</label><br>
            <input type="radio" name="jenis_kelamin" value="L" required> Laki-laki
            <input type="radio" name="jenis_kelamin" value="P" required> Perempuan
        </div>
        <div class="form-group">
            <label>Alamat:</label>
            <input type="text" class="form-control" name="alamat" required>
        </div>
        <div class="form-group">
            <label>No. Telp:</label>
            <input type="text" class="form-control" name="no_telp" required>
        </div>
        <button type="submit" class="btn btn-primary">Simpan Data</button>
        <a class="btn btn-secondary" href="index.php">Kembali</a>
    </form>
</div>
</body>
</html>