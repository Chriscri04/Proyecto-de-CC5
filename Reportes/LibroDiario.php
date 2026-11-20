<?php
require_once __DIR__ . '/../login/auth.php';
?>
<html>
    <head>
    <link rel="icon" type="image/png" href="../Icono/favicon.png?v=1">
        <title>Libro Diario</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        
        <style>
            body {
                font-family: Arial, Helvetica, sans-serif;
                background-color: #2c2c2c !important;
                margin: 0;
                display: flex;
                flex-direction: column;
                align-items: center;
                color: white;
            }
            input.form-control {
                background-color: #3a3a3a;
                border-color: #3d9af1;
                color: white;
            }
            input.form-control::placeholder {
                color: #aaaaaa;
            }
            input.form-control:focus {
                background-color: #3a3a3a;
                color: white;
                border-color: #3d9af1;
                box-shadow: 0 0 8px #3d9af1;
            }
            .tabla-diario {
                border-color: #3d9af1 !important;
                color: white;
                background-color: #222222 !important;
            }
            .tabla-diario th {
                background-color: #1a3a5c;
                color: #3d9af1;
                border-color: #3d9af1 !important;
            }
            .tabla-diario td {
                border-color: #3d9af155 !important;
                color: white;
            }
            .tabla-diario td, .tabla-diario tr {
                background-color: #222222 !important;
            }
            .fila-cabecera {
                background-color: #1a3a5c !important;
                color: #3d9af1 !important;
            }
            .fila-registro {
                background-color: #222222 !important;
            }
            .fila-registro:hover {
                background-color: #2a2a4a !important;
            }
            .card-tabla {
                background-color: transparent;
                border: 1px solid #3d9af1;
                box-shadow: 0 0 15px #3d9af155;
            }
        </style>
    </head>
    <body class="py-5 fs-5">
        <h1 class="text-center mb-1" style="color:#3d9af1">
            <i class="fa-solid fa-book" style="color:#3d9af1"></i> Libro Diario
        </h1>
        <p class="text-secondary mb-4">ChepeYaNoTePresta 🤓</p>

        <div class="container mb-4">
            <form method="POST" action="LibroDiario.php">
                <div class="row g-2 justify-content-center">
                    <div class="col-md-4">
                        <input type="number" name="filtro_partida" class="form-control" placeholder="Numero de partida">
                    </div>
                    <div class="col-md-4">
                        <input type="date" name="filtro_fecha" class="form-control">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn w-100" style="background-color:#3d9af1; color:white;">Filtrar</button>
                    </div>
                    <div class="col-md-2">
                        <a href="LibroDiario.php" class="btn btn-secondary w-100">Limpiar</a>
                    </div>
                </div>
            </form>
        </div>

        <div class="container mt-2">
            <div class="card-tabla rounded p-0">
        <?php

        $filtro_partida = $_POST["filtro_partida"] ?? '';
        $filtro_fecha = $_POST["filtro_fecha"] ?? '';
        $filtraso = "";
        $parametros = [$id_usuario];

        if ($filtro_partida !== '') {
            $filtraso = "AND pc.NumPartida = ?";
            $parametros[] = $filtro_partida;
        } elseif ($filtro_fecha !== '') {
            $filtraso = "AND pc.Fecha = ?";
            $parametros[] = $filtro_fecha;
        }

        $link = mysqli_connect("localhost", "root", "", "contabilidad") or die("Error al conectar");

        $query = "SELECT pc.NumPartida, pc.Fecha, pc.Descripcion, rc.NumCuenta, rc.DebeHaber, rc.Valor, cc.NombreCuenta
        FROM partidascontables pc, registroscontables rc, cuentascontables cc
        WHERE pc.NumPartida = rc.NumPartida AND rc.NumCuenta = cc.NumCuenta AND rc.IdUsuario = pc.IdUsuario AND rc.IdUsuario = cc.IdUsuario AND rc.IdUsuario = ? $filtraso
        ORDER BY pc.NumPartida";

        $result = mysqli_execute_query($link, $query, $parametros) or die("Error en la consulta: " . mysqli_error($link));

        $numero_partida = "";
        $fecha = "";
        $descripcion = "";
        $nombre_cuenta = "";
        $valor = "";

        echo "<table class='table tabla-diario table-bordered mb-0'>\n";
        echo "\t<tr>\n";
        echo "\t\t<th>Cuenta</th>\n";
        echo "\t\t<th class='text-end'>Debe (Q)</th>\n";
        echo "\t\t<th class='text-end'>Haber (Q)</th>\n";
        echo "\t</tr>\n";

        $partida_actual = "";
        $total_debe = 0;
        $total_haber = 0;

        while ($line = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
            $numero_partida = $line["NumPartida"];
            $nombre_cuenta = $line["NombreCuenta"];
            $valor = $line["Valor"];
            $fecha = $line["Fecha"];
            $descripcion = $line["Descripcion"];

            if ($line["NumPartida"] != $partida_actual) {
                if ($partida_actual != "") {
                    echo "\t<tr style='background-color:#1a3a5c !important; border-top: 2px solid #3d9af1;'>\n";
                    echo "\t\t<td><b>Total Partida #$partida_actual</b></td>\n";
                    echo "\t\t<td class='text-end'><b>" . number_format($total_debe, 2) . "</b></td>\n";
                    echo "\t\t<td class='text-end'><b>" . number_format($total_haber, 2) . "</b></td>\n";
                    echo "\t</tr>\n";
                }

                $total_debe = 0;
                $total_haber = 0;
                $partida_actual = $line["NumPartida"];

                echo "\t<tr class='fila-cabecera'>\n";
                echo "\t\t<td colspan='3'>";
                echo "<b><i class='fa-solid fa-file-invoice me-2'></i>Partida #" . $line["NumPartida"] . "</b><br>";
                echo "<i class='fa-solid fa-calendar me-2'></i>Fecha: " . $line["Fecha"] . "<br>";
                echo "<i class='fa-solid fa-pen-to-square me-2'></i>Descripción: " . $line["Descripcion"];
                echo "</td>\n";
                echo "\t</tr>\n";
            }

            $debe_val = ($line["DebeHaber"] == "D") ? number_format($line["Valor"], 2) : "";
            $haber_val = ($line["DebeHaber"] == "H") ? number_format($line["Valor"], 2) : "";

            if ($line["DebeHaber"] == "D") $total_debe += $line["Valor"];
            if ($line["DebeHaber"] == "H") $total_haber += $line["Valor"];

            echo "\t<tr class='fila-registro'>\n";
            echo "\t\t<td>" . $line["NombreCuenta"] . "</td>\n";
            echo "\t\t<td class='text-end'>" . $debe_val . "</td>\n";
            echo "\t\t<td class='text-end'>" . $haber_val . "</td>\n";
            echo "\t</tr>\n";
        }

        if ($partida_actual != "") {
            echo "\t<tr style='background-color:#1a3a5c !important; border-top: 2px solid #3d9af1;'>\n";
            echo "\t\t<td><b>Total Partida #$partida_actual</b></td>\n";
            echo "\t\t<td class='text-end'><b>" . number_format($total_debe, 2) . "</b></td>\n";
            echo "\t\t<td class='text-end'><b>" . number_format($total_haber, 2) . "</b></td>\n";
            echo "\t</tr>\n";
        }

        echo "</table>\n";
        mysqli_close($link);

        ?>
            </div>
        </div>

        <div class="text-center mt-4">
            <a class="btn btn-secondary btn-lg px-4 rounded-pill" href="../Reportes/reportes.php">Volver a Reportes</a>
        </div>
    </body>
</html>