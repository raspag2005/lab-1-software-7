<html>
<body>

<form method="POST" action="<?php echo $_SERVER['PHP_SELF'];?>">
  Insertar cantidad de pulgadas: <input type="number" name="num">
  <input type="submit">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $pulg = $_POST['num'];
  if (empty($pulg)) {
    echo "No insertó número";
  } else {
    echo "Conversión a centímetros: " . $pulg * 2.54;
  }
}
?>

</body>
</html>