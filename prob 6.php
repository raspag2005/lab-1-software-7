<html>
<body>

<h1> Calculadora </h1>

<form method="POST" action="<?php echo $_SERVER['PHP_SELF'];?>">
  1er Número: <input type="num" id="num1">
  <br>
  2do Número: <input type="num" id="num2">

<h2> Seleccionar operador </h2>

  <input type="radio" value="sum" name="op">Suma<br>
  <input type="radio" value="rest" name="op">Resta<br>
  <input type="radio" value="mult" name="op">Multiplicación<br>
  <br>
 <input type="submit">
</form> 

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $num1 = $_POST['num1'];
  $num2 = $_POST['num2'];
  if (empty($num1) or empty($num2)) {
    echo "No insertó número";
  } else {
    echo "Resultado: ";
    $op = $_POST['op'];
    if($op === "sum"){
      echo $num1 + $num2;
    } else if ($op === "rest") {
      echo $num1 - $num2;
    } else if ($op === "mult") {
      echo $num1 * $num2;
    } else {
      echo "Hubo un error";
    }
  }
}
?>

</body>
</html>