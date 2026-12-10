<html>
<body>

<form method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']);?>">
  Name: <input type="text" name="fname">
  <input type="submit">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  // collect value of input field
  $name = $_REQUEST['fname'];
  if (empty($name)) {
    echo "Name is empty";
  } else {
    echo htmlspecialchars($name);
  }
}
?>

<hr>
<small>Coba juga buka: request.php?fname=Budi (lewat GET). $_REQUEST tetap bisa membaca, sedangkan $_POST tidak.</small>
<?php
if (isset($_GET['fname'])) {
    echo "<br>\$_REQUEST['fname'] = " . htmlspecialchars($_REQUEST['fname']);
    echo "<br>\$_POST['fname'] = " . (isset($_POST['fname']) ? htmlspecialchars($_POST['fname']) : "(tidak ada)");
}
?>

</body>
</html>
