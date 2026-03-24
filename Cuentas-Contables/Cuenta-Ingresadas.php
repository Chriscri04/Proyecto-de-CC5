<html>
    <head>
        <title>
            Cuenta Ingresada
        </title>
        
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

        <link rel="stylesheet" href="CC.css?v=1.1">

    </head>
    <body class="bg-light fs-5">
    


<?php
$numero_cuenta = $_POST['numero_cuenta'];
$nombre_cuenta = $_POST['nombre_cuenta'];
$tipo_cuenta = $_POST['tipo_cuenta'];

$link = mysqli_connect("localhost", "root", "", "CONTABILIDAD");


$query = "INSERT INTO CuentasContables (NumCuenta,NombreCuenta,Tipo) VALUES ('$numero_cuenta', '$nombre_cuenta', '$tipo_cuenta')";

$result = mysqli_query($link,$query);

echo '<h2 class="text-center mt-5">La cuenta ha sido ingresada exitosamente ✅</h2>';

mysqli_close($link);

?>

    <center>
        <a  class="btn btn-primary btn-lg px-5 py-5 rounded-pill shadow-sm"href="../Cuentas-Contables/Cuentas-Contables.html">Volver al menú principal</a>
    </center>
    </body>
</html>