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

try{
    
// Obtener los datos del formulario y si no se han enviado, asignar un valor vacío
$numero_cuenta = $_POST['numero_cuenta'] ?? '';
$nombre_cuenta = $_POST['nombre_cuenta'] ?? '';
$tipo_cuenta = $_POST['tipo_cuenta'] ?? '';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

if(empty($numero_cuenta) || empty($nombre_cuenta) || empty($tipo_cuenta)){
    throw new Exception("Todos los campos son obligatorios");
}

$link = mysqli_connect("localhost", "root", "", "CONTABILIDAD");


$query = "INSERT INTO CuentasContables (NumCuenta,NombreCuenta,Tipo) VALUES ('$numero_cuenta', '$nombre_cuenta', '$tipo_cuenta')";

$result = mysqli_query($link,$query);

echo '<h2 class="text-center mt-4">La cuenta ha sido ingresada exitosamente ✅</h2>';

mysqli_close($link);
    
}
catch(Exception $e){
    echo '<h2 class="text-center mt-4">Error: ' . $e->getMessage() . ' ❌</h2>';
    echo '<h2 class="text-center mt-4">Ha ocurrido un error al ingresar la cuenta ❌</h2>';
}


?>

    <center>
        <br><a  class="btn btn-primary btn-lg px-3 py-3 rounded-pill shadow-sm"href="../Cuentas-Contables/Cuentas-Contables.html">Volver al menú principal</a>
    </center>
    </body>
</html>