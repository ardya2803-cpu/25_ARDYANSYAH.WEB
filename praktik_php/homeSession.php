
<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Home Session</title>
</head>
<body>

<?php
if (isset($_SESSION['status']) && $_SESSION['status'] == 'login') {

    echo "Selamat datang " .
         htmlspecialchars($_SESSION['username']);

    echo "<br><br>";
    echo "<a href='sessionLogout.php'>Log Out</a>";

} else {

    echo "Anda belum login. Silahkan ";
    echo "<a href='sessionLoginForm.html'>Log In</a>";
}
?>

</body>
</html>
