<html>
    <head>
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
        </style>
    </head>
    <body>
        <body class="py-5 fs-5">
        <h1 class="text-center mb-1" style="color:#2ecc71">
            <i class="fa-solid fa-book-open" style="color:#2ecc71"></i> Libro Mayor
        </h1>
        <p class="text-secondary mb-4">ChepeYaNoTePresta 🤓</p>

        <div class="container mt-2">
            <div class="card-tabla rounded p-0">
                <?php

                $link = mysqli_connect("localhost", "root", "", "CONTABILIDAD") or die("Error al conectar a la base de datos: " . mysqli_error($link));

                $query = "SELECT cc.NumCuenta, cc.NombreCuenta, pc.NumPartida, pc.Fecha, pc.Descripcion, rc.DebeHaber, rc.Valor
                FROM CuentasContables cc, RegistrosContables rc, PartidasContables pc
                WHERE cc.NumCuenta = rc.NumCuenta AND rc.NumPartida = pc.NumPartida
                ORDER BY pc.NumPartida";

                $result = mysqli_query($link, $query) or die("Error en la consulta: " . mysqli_error($link));

                $num_partida = "";
                $fecha = "";
                $descripcion = "";
                $num_cuenta = "";
                $nombre_cuenta = $line["NombreCuenta"];
                $valor = "";

                echo '<table class="table tabla-mayor table-bordered mb-0">\n';
                echo '\t<tr>\n';
                echo '\t\t<th>Cuenta: "' . $nombre_cuenta . '"</th>\n';
                echo '\t<\tr>\n';

                ?>

            </div>

        </div>

    </body>
</html>