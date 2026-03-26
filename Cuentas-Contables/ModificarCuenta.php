<html>
    <head>
        <title>Modificar Cuenta</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    </head>
    <body>
<?php

$nombre_cuenta = $_POST["nombre_cuenta"];
$tipo_cuenta = $_POST["tipo_cuenta"];
$num_cuenta = $_POST["NumCuenta"];

$link = mysqli_connect("localhost", "root", "", "CONTABILIDAD");

$query = "UPDATE CuentasContables SET NombreCuenta='$nombre_cuenta', Tipo='$tipo_cuenta' WHERE NumCuenta=$num_cuenta";

$result = mysqli_query($link,$query);

echo '<h2 class="text-center mt-4">La cuenta ha sido modificada exitosamente ✅</h2>';

mysqli_close($link);

?>
    <center>
        <a href="ListaCuentas.php" class="btn btn-primary">Volver a la lista</a>
    </center>
    </body>
</html>