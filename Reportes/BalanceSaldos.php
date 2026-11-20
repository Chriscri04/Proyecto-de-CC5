<?php
require_once __DIR__ . '/../login/auth.php';
?>
<html>
    <head>
    <link rel="icon" type="image/png" href="../Icono/favicon.png?v=1">
        <title>Balance de Saldos</title>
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
                border-color: #f1c40f;
                color: white;
            }
            input.form-control::placeholder {
                color: #aaaaaa;
            }
            input.form-control:focus {
                background-color: #3a3a3a;
                color: white;
                border-color: #f1c40f;
                box-shadow: 0 0 8px #f1c40f;
            }
            .tabla-balance {
                border-color: #f1c40f !important;
                color: white;
                background-color: #222222 !important;
            }
            .tabla-balance th {
                background-color: #222222;
                color: #f1c40f;
                border-color: #f1c40f !important;
            }
            .tabla-balance td {
                border-color: #f1c40f55 !important;
                color: white;
                background-color: #222222 !important;
            }
            .tabla-balance tr {
                background-color: #222222 !important;
            }
            .fila-tipo {
                background-color: #3a3000 !important;
                color: #f1c40f !important;
            }
            .fila-tipo td {
                background-color: #3a3000 !important;
                color: #f1c40f !important;
            }
            .fila-total td {
                background-color: #3a3000 !important;
                color: #f1c40f !important;
                border-top: 2px solid #f1c40f !important;
            }
            .card-tabla {
                background-color: transparent;
                border: 1px solid #f1c40f;
                box-shadow: 0 0 15px #f1c40f55;
            }
        </style>
    </head>
    <body class="py-5 fs-5">
        <h1 class="text-center mb-1" style="color:#f1c40f">
            <i class="fa-solid fa-scale-balanced" style="color:#f1c40f"></i> Balance de Saldos
        </h1>
        <p class="text-secondary mb-4">ChepeYaNoTePresta 🤓</p>

        <div class="container mt-2">
            <div class="card-tabla rounded p-0">
        <?php
        $link = mysqli_connect("localhost", "root", "", "contabilidad") or die("Error al conectar: " . mysqli_error($link));

        $query = "SELECT cc.NumCuenta, cc.NombreCuenta, cc.Tipo,
                  SUM(IF(rc.DebeHaber='D', rc.Valor, 0)) as Debe,
                  SUM(IF(rc.DebeHaber='H', rc.Valor, 0)) as Haber
                  FROM cuentascontables cc, registroscontables rc
                  WHERE cc.NumCuenta = rc.NumCuenta AND cc.IdUsuario = rc.IdUsuario AND cc.IdUsuario = ?
                  GROUP BY cc.NumCuenta, cc.NombreCuenta, cc.Tipo
                  ORDER BY cc.Tipo, cc.NombreCuenta";

        $result = mysqli_execute_query($link, $query, [$id_usuario]) or die("Error en la consulta: " . mysqli_error($link));

        $tipo_actual = "";
        $total_debe = 0;
        $total_haber = 0;
        $num_cuenta = "";
        $nombre_cuenta = "";
        $debe = "";
        $haber = "";
        $tipo = "";

        echo "<table class='table tabla-balance table-bordered mb-0'>\n";
        echo "<thead><tr>\n";
        echo "<th>Cuenta</th>\n";
        echo "<th class='text-end'>Debe (Q)</th>\n";
        echo "<th class='text-end'>Haber (Q)</th>\n";
        echo "</tr></thead>\n";

        while ($line = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
            $num_cuenta = $line["NumCuenta"];
            $nombre_cuenta = $line["NombreCuenta"];
            $tipo = $line["Tipo"];
            $debe = $line["Debe"];
            $haber = $line["Haber"];
            $nTipo = "";

            if($tipo == "A"){
                $nTipo = "Activo";
            }
            else if($tipo == "P"){
                $nTipo = "Pasivo";
            }
            else if($tipo == "C"){
                $nTipo = "Capital";
            }
            else if($tipo == "I"){
                $nTipo = "Ingreso";
            }
            else if($tipo == "G"){
                $nTipo = "Gasto";
            }

            if ($tipo != $tipo_actual) {
                $tipo_actual = $tipo;
                echo "<tr class='fila-tipo'>\n";
                echo "<td colspan='3'><b>" . $nTipo . "</b></td>\n";
                echo "</tr>\n";
            }

            $total_debe += $debe;
            $total_haber += $haber;

            echo "<tr>\n";
            echo "<td>&nbsp;&nbsp;&nbsp;" . $nombre_cuenta . "</td>\n";
            echo "<td class='text-end'>" . ($debe > 0 ? number_format($debe, 2) : "") . "</td>\n";
            echo "<td class='text-end'>" . ($haber > 0 ? number_format($haber, 2) : "") . "</td>\n";
            echo "</tr>\n";
        }

        echo "<tr class='fila-total'>\n";
        echo "<td class='text-end'><b>TOTALES</b></td>\n";
        echo "<td class='text-end'><b>" . number_format($total_debe, 2) . "</b></td>\n";
        echo "<td class='text-end'><b>" . number_format($total_haber, 2) . "</b></td>\n";
        echo "</tr>\n";

        echo "</table>\n";
        mysqli_close($link);
        ?>
            </div>
        </div>

        <div class="text-center mt-4">
            <a class="btn btn-secondary btn-lg rounded-pill px-4" href="../Reportes/reportes.php">Volver a Reportes</a>
        </div>
    </body>
</html>