<html>
    <head>
        <title>Modificar Partida</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    </head>
    <body>
        <form action="ModificarPartida.php" method = "post">
<?php

$fecha = $_GET["Fecha"] ?? '';
$descripcion = $_GET["Descripcion"] ?? '';
$num_cuenta = $_GET["NumCuenta"] ?? '';
$valor = $_GET["Valor"] ?? '';



?>
        </form>
    </body>
</html>