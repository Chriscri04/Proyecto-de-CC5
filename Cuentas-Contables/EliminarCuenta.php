<?php
require_once __DIR__ . '/../login/auth.php';
?>
<html>
    <head>
    <link rel="icon" type="image/png" href="../Icono/favicon.png?v=1">
        <title>Eliminar Cuenta</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    </head>
    <body>


<?php
$link = mysqli_connect("localhost", "root", "", "contabilidad");
mysqli_set_charset($link, "utf8mb4");
$numero_cuenta = filter_var($_GET['NumCuenta'] ?? null, FILTER_VALIDATE_INT);
if ($numero_cuenta === false || $numero_cuenta === null) { exit('Número de cuenta inválido.'); }
$query = 'DELETE FROM cuentascontables WHERE IdUsuario = ? AND NumCuenta = ?';
mysqli_execute_query($link, $query, [$id_usuario, $numero_cuenta]);
$mensaje = mysqli_affected_rows($link) > 0 ? 'Cuenta eliminada correctamente ✅' : 'Cuenta no disponible para este usuario.';
echo '<h2 class="text-center mt-4">' . $mensaje . '</h2>';
mysqli_close($link);

?>
    <center>
        <a href="../Cuentas-Contables/Cuentas-Contables.php" class="btn btn-outline-success btn-lg px-3 py-3 rounded-pill shadow-sm">Regresar</a>
    </center>
    </body>
</html>