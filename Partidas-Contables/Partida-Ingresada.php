<?php
require_once __DIR__ . '/../login/auth.php';
?>
<html>
    <head>
    <link rel="icon" type="image/png" href="../Icono/favicon.png?v=1">
        <title>Partida Ingresada</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    </head>
    <body class="bg-light fs-5">
        <?php
try {
$numero_partida = filter_var($_POST['numero_partida'] ?? null, FILTER_VALIDATE_INT);
$fecha = is_string($_POST['fecha_ingreso'] ?? null) ? $_POST['fecha_ingreso'] : '';
$descripcion = is_string($_POST['descripcion'] ?? null) ? trim($_POST['descripcion']) : '';
$fecha_valida = DateTime::createFromFormat('!Y-m-d', $fecha);
if ($numero_partida === false || $numero_partida === null || !$fecha_valida || $fecha_valida->format('Y-m-d') !== $fecha || $descripcion === '' || mb_strlen($descripcion) > 100) {
    throw new Exception('Ingrese número de partida, fecha y descripción válidos.');
}
$link = mysqli_connect("localhost", "root", "", "contabilidad");
mysqli_set_charset($link, "utf8mb4");
require_once __DIR__ . '/validarMovimientos.php';
$movimientos = validar_movimientos($link, $id_usuario, $_POST['num_cuenta'] ?? [], $_POST['debe'] ?? [], $_POST['haber'] ?? []);
mysqli_execute_query($link, 'INSERT INTO partidascontables (IdUsuario, NumPartida, Fecha, Descripcion) VALUES (?, ?, ?, ?)', [$id_usuario, $numero_partida, $fecha, $descripcion]);
foreach ($movimientos as $movimiento) {
    mysqli_execute_query($link, 'INSERT INTO registroscontables (IdUsuario, NumPartida, NumCuenta, DebeHaber, Valor) VALUES (?, ?, ?, ?, ?)', [$id_usuario, $numero_partida, $movimiento['cuenta'], $movimiento['tipo'], $movimiento['valor']]);
}
mysqli_close($link);
echo '<h2 class="text-center mt-4">Partida guardada correctamente ✅</h2>';
} catch (Exception $e) {
    echo '<h2 class="text-center mt-4">' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . '</h2>';
}

?>
        
        <center>
            <br><a  class="btn btn-primary btn-lg px-3 py-3 rounded-pill shadow-sm"href="Partidas-Contables.php">Volver al menú principal</a>
        </center>
    </body>
</html>