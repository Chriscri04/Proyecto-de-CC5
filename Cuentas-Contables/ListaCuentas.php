<?php
require_once __DIR__ . '/../login/auth.php';
?>
<html>
    <head>
    <link rel="icon" type="image/png" href="../Icono/favicon.png?v=1">
        <title>Lista de Cuentas Contables</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

        <link rel="stylesheet" href="CC.css?v=1.1">
</head>
<body class="bg-light fs-5">
    <h1 class="text-center mt-4">Lista de Cuentas Contables</h1><br>

    <div class = "container mt-4">
        <div class="card shadow">
            <div class="card-body p-0">
<?php

$link = mysqli_connect("localhost", "root", "", "contabilidad") or die("Error al conectar a la base de datos: " . mysqli_error($link));

$query = "SELECT * FROM cuentascontables WHERE IdUsuario = ? order by NumCuenta";

$result = mysqli_execute_query($link, $query, [$id_usuario]) or die("Error en la consulta: " . mysqli_error($link));

$numero_cuenta="";
$nombre_cuenta="";
$tipo_cuenta="";

echo "<table class='table table-hover table-striped table-secondary table-bordered mb-0'>\n";
echo "\t<tr class='table-dark'>\n";
echo "\t\t<td><b>Numero de Cuenta</b></td>\n";
echo "\t\t<td><b>Nombre de Cuenta</b></td>\n";
echo "\t\t<td><b>Tipo de Cuenta</b></td>\n";
echo "\t</tr>\n";

while ($line = mysqli_fetch_array($result, MYSQLI_ASSOC)) {

    $numero_cuenta = $line["NumCuenta"];
    $nombre_cuenta = $line["NombreCuenta"];
    $tipo = $line["Tipo"];
    $nTipo = "";

    if($tipo == "A"){
        $nTipo = "Activo";
    }
    else if($tipo == "P"){
        $nTipo = "Pasivo";
    }
    else if($tipo == "C"){
        $nTipo = "Capital";
    }
    else if($tipo == "I"){
        $nTipo = "Ingreso";
    }
    else if($tipo == "G"){
        $nTipo = "Gasto";
    }
    
    echo "\t<tr>\n";
    echo "\t\t<td>" . $line["NumCuenta"] . "</td>\n";
    echo "\t\t<td>" . $line["NombreCuenta"] . "</td>\n";
    echo "\t\t<td>" . $nTipo . "</td>\n";
    echo "\t\t<td><a href=EliminarCuenta.php?NumCuenta=$numero_cuenta><i class='fa-solid fa-trash text-danger mb-3 mt-2'></i></a></td>\n";
    echo "\t\t<td><a href=ModificarForma.php?NumCuenta=$numero_cuenta&NombreCuenta=$nombre_cuenta&Tipo=$tipo&><i class='fa-solid fa-pen-to-square text-warning mb-3 mt-2'></i></a></td>\n";
    echo "\t</tr>\n";
}
echo "</table>\n";

mysqli_close($link);

?>
            </div>
        </div>
        <center>
            <br><a class="btn btn-outline-primary btn-lg px-3 py-3 rounded-pill shadow-sm"href="../Cuentas-Contables/Cuentas-Contables.php">Volver al menú principal</a>
        </center>
    </body>
</html>