<html>
    <head>
        <title>Eliminar Partida</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">


    </head>
    <body>
    <?php

    $numero_partida = $_GET['NumPartida'] ?? '';

    $link = mysqli_connect("localhost", "root", "", "CONTABILIDAD") or die("Error al conectar a la base de datos: " . mysqli_error($link));

    $query1 = "DELETE FROM RegistrosContables WHERE NumPartida='$numero_partida'" or die("Error en la consulta: " . mysqli_error($link));
    $query2 = "DELETE FROM PartidasContables WHERE NumPartida='$numero_partida'" or die("Error en la consulta: " . mysqli_error($link));

    $result1 = mysqli_query($link,$query1);
    $result2 = mysqli_query($link,$query2);

    echo '<h2 class="text-center mt-4">La partida ha sido eliminada exitosamente ✅</h2>';

    mysqli_close($link);

    ?>

        <center>
            <br><a class="btn btn-outline-success btn-lg px-3 py-3 rounded-pill" href="Partidas-Contables.php">Volver a Partidas Contables</a>
        </center>
    </body>
</html>