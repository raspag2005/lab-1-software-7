<html>
<body>

<form method="POST" action="<?php echo $_SERVER['PHP_SELF'];?>">
  Insertar radio de circunferencia: <input type="number" name="num">
  <input type="submit">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $radio = $_POST['num'];
  if (empty($radio)) {
    echo "No insertó número";
  } else {
    echo "Área de circunferencía: " . pi * $radio * $radio;
  }
}
?>

</body>
</html>