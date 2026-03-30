<html>
    <head>
        <title>Modificar Partida</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    </head>
    <body>
        <?php
            $fecha = $_POST["fecha"];
            $descripcion = $_POST["descripcion"];
            $num_cuenta = $_POST["num_cuenta"];
            $debe = $_POST["debe"] ?? [];
            $haber = $_POST["haber"] ?? [];
            $num_partida = $_POST["NumPartida"];

            $link = mysqli_connect("localhost", "root", "", "CONTABILIDAD") or die("Error al conectar a la base de datos: " . mysqli_error($link));

            $query1 = "UPDATE PartidasContables SET Fecha = '$fecha', Descripcion = '$descripcion' WHERE NumPartida = $num_partida" or die("Error en la consulta: " . mysqli_error($link));
            $result1 = mysqli_query($link,$query1);

            $queryEliminar = "DELETE FROM RegistrosContables WHERE NumPartida = $num_partida";
            $resultEliminar = mysqli_query($link, $queryEliminar);

            for ($i = 0; $i < count($num_cuenta); $i++) {
                $debe_val = $debe[$i];
                $haber_val = $haber[$i];
                $cuenta = $num_cuenta[$i];
                if ($debe_val > 0) {
                    $query2 = "INSERT INTO RegistrosContables (NumPartida, NumCuenta, DebeHaber, Valor) VALUES ($num_partida, $cuenta, 'D', $debe_val)";
                } elseif ($haber_val > 0) {
                    $query2 = "INSERT INTO RegistrosContables (NumPartida, NumCuenta, DebeHaber, Valor) VALUES ($num_partida, $cuenta, 'H', $haber_val)";
                }
                $result2 = mysqli_query($link, $query2);
            }

            echo '<h2 class="text-center mt-4">La partida ha sido modificada exitosamente ✅</h2>';
        ?>

        <center>
            <br><a class="btn btn-primary btn-lg px-3 py-3 rounded-pill" href="Partidas-Contables.php">Volver a Partidas Contables</a>
        </center>
    </body>
</html>