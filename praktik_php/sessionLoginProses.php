
<?php
include "koneksi.php";

$username = $_POST['username'] ?? '';
$password = md5($_POST['password'] ?? '');

$stmt = mysqli_prepare(
    $connect,
    "SELECT username FROM `user` WHERE username = ? AND password = ?"
);

mysqli_stmt_bind_param($stmt, "ss", $username, $password);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($result);

if ($row) {
    session_start();

    $_SESSION['username'] = $row['username'];
    $_SESSION['status'] = 'login';

    echo "Anda Berhasil Login, silahkan menuju ";
    echo "<a href='homeSession.php'>Halaman Home</a>";
} else {
    echo "Gagal login, silahkan login lagi.<br>";
    echo "<a href='sessionLoginForm.html'>Halaman Login</a>";
}

mysqli_stmt_close($stmt);
?>

