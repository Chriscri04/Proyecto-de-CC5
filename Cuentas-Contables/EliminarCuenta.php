<html>
    <head>
        <title>Eliminar Cuenta</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    </head>
    <body>


<?php

$numero_cuenta = $_GET['NumCuenta'];

$link = mysqli_connect("localhost", "root", "", "CONTABILIDAD");

$query = "DELETE FROM CuentasContables WHERE NumCuenta='$numero_cuenta'";

$result = mysqli_query($link,$query);

echo '<h2 class="text-center mt-4">La cuenta ha sido eliminada exitosamente ✅</h2>';

mysqli_close($link);

?>
    <center>
        <a href="../Cuentas-Contables/Cuentas-Contables.html" class="btn btn-outline-success btn-lg px-3 py-3 rounded-pill shadow-sm">Regresar</a>
    </center>
    </body>
</html>