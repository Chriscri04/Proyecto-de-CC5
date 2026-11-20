<?php
require_once __DIR__ . '/../login/auth.php';
?>
<html>
    <head>
    <link rel="icon" type="image/png" href="../Icono/favicon.png?v=1">
        <title>Modificar Cuenta</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    </head>
    <body>
<?php
try {
$numero_cuenta = filter_var($_POST['numero_cuenta'] ?? $_POST['NumCuenta'] ?? null, FILTER_VALIDATE_INT);
$nombre_cuenta = is_string($_POST['nombre_cuenta'] ?? null) ? trim($_POST['nombre_cuenta']) : '';
$tipo_cuenta = is_string($_POST['tipo_cuenta'] ?? null) ? $_POST['tipo_cuenta'] : '';
if ($numero_cuenta === false || $numero_cuenta === null || $nombre_cuenta === '' || mb_strlen($nombre_cuenta) > 50 || !in_array($tipo_cuenta, ['A','P','C','I','G'], true)) {
    throw new Exception('Ingrese un número de cuenta, nombre y tipo válidos.');
}
$link = mysqli_connect("localhost", "root", "", "contabilidad");
mysqli_set_charset($link, "utf8mb4");
$existe = mysqli_execute_query($link, 'SELECT NumCuenta FROM cuentascontables WHERE IdUsuario = ? AND NumCuenta = ?', [$id_usuario, $numero_cuenta]);
if (!mysqli_fetch_assoc($existe)) { throw new Exception('Cuenta no disponible para este usuario.'); }
$query = 'UPDATE cuentascontables SET NombreCuenta = ?, Tipo = ? WHERE IdUsuario = ? AND NumCuenta = ?';
mysqli_execute_query($link, $query, [$nombre_cuenta, $tipo_cuenta, $id_usuario, $numero_cuenta]);
echo '<h2 class="text-center mt-4">Cuenta guardada correctamente ✅</h2>';
mysqli_close($link);
} catch (Exception $e) {
echo '<h2 class="text-center mt-4">' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . '</h2>';
}
?>
    <center>
        <a href="ListaCuentas.php" class="btn btn-primary">Volver a la lista</a>
    </center>
    </body>
</html>