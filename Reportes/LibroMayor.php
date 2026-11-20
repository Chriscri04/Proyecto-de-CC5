<?php
require_once __DIR__ . '/../login/auth.php';
?>
<html>
    <head>
    <link rel="icon" type="image/png" href="../Icono/favicon.png?v=1">
        <title>Libro Mayor</title>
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
                border-color: #2ecc71;
                color: white;
            }
            input.form-control::placeholder {
                color: #aaaaaa;
            }
            input.form-control:focus {
                background-color: #3a3a3a;
                color: white;
                border-color: #2ecc71;
                box-shadow: 0 0 8px #2ecc71;
            }
            .tabla-mayor {
                border-color: #2ecc71 !important;
                color: white;
                background-color: #222222 !important;
            }
            .tabla-mayor th {
                background-color: #222222;
                color: white;
                border-color: #2ecc71 !important;
            }
            .tabla-mayor td {
                border-color: #2ecc7155 !important;
                color: white;
            }
            .tabla-mayor td, .tabla-mayor tr {
                background-color: #222222 !important;
            }
            .fila-cabecera {
                background-color: #1a3a5c !important;
                color: #2ecc71 !important;
            }
            .fila-registro {
                background-color: #222222 !important;
            }
            .fila-registro:hover {
                background-color: #2a2a4a !important;
            }
            .card-tabla {
                background-color: transparent;
                border: 1px solid #2ecc71;
                box-shadow: 0 0 15px #2ecc7155;
            }
        </style>
    </head>
    <body class="py-5 fs-5">
        <h1 class="text-center mb-1" style="color:#2ecc71">
            <i class="fa-solid fa-book-open" style="color:#2ecc71"></i> Libro Mayor
        </h1>
        <p class="text-secondary mb-4">ChepeYaNoTePresta 🤓</p>

        <div class="container mt-2">
            <?php
            $link = mysqli_connect("localhost", "root", "", "contabilidad") or die("Error al conectar: " . mysqli_error($link));

            $query = "SELECT cc.NumCuenta, cc.NombreCuenta, pc.NumPartida, pc.Fecha, pc.Descripcion, rc.DebeHaber, rc.Valor
                      FROM cuentascontables cc, registroscontables rc, partidascontables pc
                      WHERE cc.NumCuenta = rc.NumCuenta AND rc.NumPartida = pc.NumPartida AND cc.IdUsuario = rc.IdUsuario AND rc.IdUsuario = pc.IdUsuario AND cc.IdUsuario = ?
                      ORDER BY cc.NombreCuenta, pc.Fecha ASC";

            $result = mysqli_execute_query($link, $query, [$id_usuario]) or die("Error en la consulta: " . mysqli_error($link));

            $cuenta_actual = "";
            $total_debe = 0;
            $total_haber = 0;
            $contador_cuentas = 0;

            while ($line = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
                $num_partida = $line["NumPartida"];
                $fecha = $line["Fecha"];
                $descripcion = $line["Descripcion"];
                $nombre_cuenta = $line["NombreCuenta"];
                $valor = $line["Valor"];

                if ($nombre_cuenta != $cuenta_actual) {
                    
                    if ($cuenta_actual != "") {
                        $saldo_final = abs($total_debe - $total_haber);
                        
                        echo "<tr>";
                        echo "<td colspan='3' class='text-end' style='color:white'><b>SALDO TOTAL</b></td>";
                        
                        if ($total_debe >= $total_haber) {
                            echo "<td class='text-end linea-total'><b>" . number_format($saldo_final, 2) . "</b></td>";
                            echo "<td class='text-end text-muted'>---</td>";
                        } else {
                            echo "<td class='text-end text-muted'>---</td>";
                            echo "<td class='text-end linea-total'><b>" . number_format($saldo_final, 2) . "</b></td>";
                        }
                        echo "</tr>";
                        echo "</table></div><br>";
                    }

                    $total_debe = 0;
                    $total_haber = 0;
                    $cuenta_actual = $nombre_cuenta;
                    $contador_cuentas++;

                    echo "<h2 style='color:#2ecc71' class='mt-4'>". $contador_cuentas . " - CUENTA: " . $cuenta_actual . "</h2>";
                    echo "<div class='card-tabla p-0 mb-3'>";
                    echo "<table class='table tabla-mayor table-bordered mb-0'>";
                    echo "<thead><tr>
                            <th>PARTIDA</th>
                            <th>FECHA</th>
                            <th>DESCRIPCION</th>
                            <th>DEBE</th>
                            <th>HABER</th>
                          </tr></thead>";
                }

                $debe_celda = ($line["DebeHaber"] == "D") ? number_format($valor, 2) : "";
                $haber_celda = ($line["DebeHaber"] == "H") ? number_format($valor, 2) : "";

                if ($line["DebeHaber"] == "D") $total_debe += $valor;
                if ($line["DebeHaber"] == "H") $total_haber += $valor;

                echo "<tr>";
                echo "<td class='text-center'>#" . $num_partida . "</td>";
                echo "<td class='text-center'>" . $fecha . "</td>";
                echo "<td>" . $descripcion . "</td>";
                echo "<td class='text-end'>$debe_celda</td>";
                echo "<td class='text-end'>$haber_celda</td>";
                echo "</tr>";
            }

            if ($cuenta_actual != "") {
                $saldo_final = abs($total_debe - $total_haber);
                echo "<tr>";
                echo "<td colspan='3' class='text-end' style='color:white'><b>SALDO TOTAL</b></td>";
                
                if ($total_debe >= $total_haber) {
                    echo "<td class='text-end linea-total'><b>" . number_format($saldo_final, 2) . "</b></td>";
                    echo "<td class='text-end text-muted'>---</td>";
                } else {
                    echo "<td class='text-end text-muted'>---</td>";
                    echo "<td class='text-end linea-total'><b>" . number_format($saldo_final, 2) . "</b></td>";
                }
                echo "</tr>";
                echo "</table></div>";
            }

            mysqli_close($link);
            ?>
        </div>

        <div class="text-center mt-4">
            <a class="btn btn-secondary btn-lg rounded-pill px-4" href="../Reportes/reportes.php">Volver a Reportes</a>
        </div>
    </body>
</html>