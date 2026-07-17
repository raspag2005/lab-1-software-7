<html>

<head>
  <title>Formulario de entrada del dato</title>
</head>

<body>
  <form method="post" action="pagina2.php">
    Ingrese su nombre:
    <input type="text" name="nombre" id="nombre">
    <br>
    <br>
    Ingrese su Edad:
    <input type="text" name="edad" id="edad"> <br> <br>
    <input type="submit" value="confirmar">
  </form>
</body>

</html>

<?PHP

$Nombre = $_REQUEST['nombre']; echo "El nombre es: ".$Nombre. "<br>";
$Edad = $_POST["edad"];

if (isset($Edad) and $Edad >18){

    //Acciones

   echo "usted puede votar en las próximas elecciones 2028"; }
   else echo "Usted no es mayor de edad";
?>