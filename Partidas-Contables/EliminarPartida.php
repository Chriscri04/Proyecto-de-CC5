<?php
require_once __DIR__ . '/../login/auth.php';
?>
<html>
    <head>
    <link rel="icon" type="image/png" href="../Icono/favicon.png?v=1">
        <title>Eliminar Partida</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">


    </head>
    <body>
    <?php
$link = mysqli_connect("localhost", "root", "", "contabilidad");
mysqli_set_charset($link, "utf8mb4");
$numero_partida = filter_var($_GET['NumPartida'] ?? null, FILTER_VALIDATE_INT);
if ($numero_partida === false || $numero_partida === null) { exit('Número de partida inválido.'); }
$existe = mysqli_execute_query($link, 'SELECT NumPartida FROM partidascontables WHERE IdUsuario = ? AND NumPartida = ?', [$id_usuario, $numero_partida]);
if (!mysqli_fetch_assoc($existe)) { exit('Partida no disponible para este usuario.'); }
mysqli_execute_query($link, 'DELETE FROM registroscontables WHERE IdUsuario = ? AND NumPartida = ?', [$id_usuario, $numero_partida]);
mysqli_execute_query($link, 'DELETE FROM partidascontables WHERE IdUsuario = ? AND NumPartida = ?', [$id_usuario, $numero_partida]);
echo '<h2 class="text-center mt-4">La partida ha sido eliminada exitosamente ✅</h2>';
mysqli_close($link);

?>

        <center>
            <br><a class="btn btn-outline-success btn-lg px-3 py-3 rounded-pill" href="Partidas-Contables.php">Volver a Partidas Contables</a>
        </center>
    </body>
</html>