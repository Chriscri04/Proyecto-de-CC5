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
            $valor = $_POST["valor"];
            $num_partida = $_POST["num_partida"];

            $link = mysqli_connect("localhost", "root", "", "CONTABILIDAD") or die("Error al conectar a la base de datos: " . mysqli_error($link));

            $query1 = "UPDATE PartidasContables SET Fecha = '$fecha', Descripcion = '$descripcion' WHERE NumPartida = $num_partida" or die("Error en la consulta: " . mysqli_error($link));
            $query2 = "UPDATE RegistrosContables SET Valor = '$valor', NumCuenta = '$num_cuenta' WHERE NumPartida = $num_partida" or die("Error en la consulta: " . mysqli_error($link));

            $result1 = mysqli_query($link,$query1);
            $result2 = mysqli_query($link,$query2);

            echo '<h2 class="text-center mt-4">La partida ha sido modificada exitosamente ✅</h2>';
        ?>

        <center>
            <br><a class="btn btn-primary btn-lg px-3 py-3 rounded-pill" href="Partidas-Contables.php">Volver a Partidas Contables</a>
        </center>
    </body>
</html>