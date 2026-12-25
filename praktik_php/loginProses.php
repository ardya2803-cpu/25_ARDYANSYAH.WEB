<?php
include "koneksi.php";

$username = $_POST['username'];
$password = $_POST['password'];

$query = "SELECT * FROM `user`
          WHERE username='$username'
          AND password='$password'";

$result = mysqli_query($connect, $query);

if (!$result) {
    die("Query gagal: " . mysqli_error($connect));
}

$cek = mysqli_num_rows($result);

if ($cek > 0) {
    echo "Anda berhasil login.<br>";
    echo "<a href='homeAdmin.html'>Menuju Halaman HOME</a>";
} else {
    echo "Login gagal. Username atau password salah.<br>";
    echo "<a href='loginForm.html'>Login kembali</a>";
}
?>