<?php
require_once __DIR__ . '/../login/auth.php';
?>
<html>
    <head>
    <link rel="icon" type="image/png" href="../Icono/favicon.png?v=1">
        <title>Lista Partidas</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    </head>
    <body class="bg-light fs-5">

        <h1 class="text-center my-4">Lista de Partidas Contables</h1><br>

          <div class="container mb-4">
            <form method="POST" action="ListaPartidas.php">
                <div class="row g-2">
                    <div class="col-md-4">
                        <input type="number" name="filtro_partida" class="form-control" placeholder="Numero de partida">
                    </div>
                    <div class="col-md-4">
                        <input type="date" name="filtro_fecha" class="form-control">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">Filtrar</button>
                    </div>
                    <div class="col-md-2">
                        <a href="ListaPartidas.php" class="btn btn-secondary w-100">Limpiar</a>
                    </div>
                </div>
            </form>
        </div>

        <div class="container mt-4">
            <div class="card shadow">
                <div class="card-body p-0">

        <?php

        $filtro_partida = $_POST["filtro_partida"] ?? '';
        $filtro_fecha = $_POST["filtro_fecha"] ?? '';

        $filtraso = "";
        $parametros = [$id_usuario];
        if ($filtro_partida !== '') {
            $filtraso = "AND rc.NumPartida = ?";
            $parametros[] = $filtro_partida;
        } elseif ($filtro_fecha !== '') {
            $filtraso = "AND pc.Fecha = ?";
            $parametros[] = $filtro_fecha;
        }

 

        $link = mysqli_connect("localhost", "root", "", "contabilidad") or die("Error al conectar a la base de datos: " . mysqli_error($link));

        $query = "SELECT rc.NumPartida, rc.NumCuenta, rc.DebeHaber, rc.Valor, pc.Fecha, pc.Descripcion, cc.NombreCuenta
        FROM registroscontables rc, partidascontables pc, cuentascontables cc
        WHERE rc.NumPartida = pc.NumPartida AND rc.NumCuenta = cc.NumCuenta AND rc.IdUsuario = pc.IdUsuario AND rc.IdUsuario = cc.IdUsuario AND rc.IdUsuario = ? $filtraso
        ORDER BY rc.NumPartida";

        $result = mysqli_execute_query($link, $query, $parametros) or die("Error en la consulta: " . mysqli_error($link));

        $numero_partida="";
        $nombre_cuenta="";
        $num_cuenta="";
        $debe="";
        $haber="";
        $valor="";
        $fecha="";
        $descripcion="";

        echo "<table class='table table-hover table-striped table-secondary table-bordered mb-0'>\n";
        echo "\t<tr>\n";
        echo "\t\t<td><b>Numero de Partida</b></td>\n";
        echo "\t\t<td><b>Numero de Cuenta</b></td>\n";
        echo "\t\t<td><b>Nombre de Cuenta</b></td>\n";
        echo "\t\t<td><b>DebeHaber</b></td>\n";
        echo "\t\t<td><b>Valor (Q)</b></td>\n";
        echo "\t</tr>\n";

        $partida_actual = "";

        while ($line = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
            $numero_partida = $line["NumPartida"];
            $num_cuenta = $line["NumCuenta"];
            $nombre_cuenta = $line["NombreCuenta"];
            $valor = $line["Valor"];
            $fecha = $line["Fecha"];
            $descripcion = $line["Descripcion"];
            $db = "";
            if ($line["DebeHaber"] == "D"){
                $db = "Debe";
            }
            else if ($line["DebeHaber"] == "H"){
                $db = "Haber";
            }

            if ($line["NumPartida"] != $partida_actual){
                $partida_actual = $line["NumPartida"];
                echo "\t<tr class='table-dark'>\n";
                echo "\t\t<td colspan='5'>";
                echo "<b><i class='fa-solid fa-file-invoice me-2'></i>Numero de Partida " . $line["NumPartida"] . "</b><br>";
                echo "<i class='fa-solid fa-calendar me-2'></i>Fecha: " . $line["Fecha"] . "<br>";
                echo "<i class='fa-solid fa-pen-to-square me-2'></i>Descripción: " . $line["Descripcion"];
                echo "</td>\n";
                $descripcion_buena = urlencode($line["Descripcion"]);
                echo "\t\t<td><a href=EliminarPartida.php?NumPartida=$numero_partida><i class='fa-solid fa-trash text-danger mb-3 mt-2 '></i></a></td>\n";
                echo "\t\t<td><a href='ModificarFormaPartidas.php?NumPartida=$numero_partida&Fecha=$fecha&Descripcion=$descripcion_buena&NumCuenta=$num_cuenta&Valor=$valor'><i class='fa-solid fa-pen-to-square text-warning mb-3 mt-2 '></i></a></td>\n";
                echo "\t</tr>\n";
            }

            echo "\t<tr>\n";
            echo "\t\t<td>" . $line["NumPartida"] . "</td>\n";
            echo "\t\t<td>" . $line["NumCuenta"] . "</td>\n";
            echo "\t\t<td>" . $line["NombreCuenta"] . "</td>\n";
            echo "\t\t<td>" . $db . "</td>\n";
            echo "\t\t<td step='0.01'>" . number_format($line["Valor"], 2) . "</td>\n";
            echo "\t</tr>\n";
        }

        echo "</table>\n";

        mysqli_close($link);

        ?>

                </div>
            </div>

            <div class="text-center mt-4">
                <br><a class="btn btn-outline-primary btn-lg px-3 py-3 rounded-pill shadow-sm" href="Partidas-Contables.php">Volver al menu principal</a>
            </div>
        </div>
    </body>
</html>