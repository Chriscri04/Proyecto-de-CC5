<?php
require_once __DIR__ . '/../login/auth.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/png" href="../Icono/favicon.png?v=1">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Partidas Contables</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link rel="stylesheet" href="CC.css?v=1.1">

    

</head>
<body class="py-5">
    <div>
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow fixed-top">
            <div class="container-fluid px-4">
                <a class="navbar-brand fw-bold" href="#">
                    <i class="fa-solid fa-vault me-2"></i>ChepeYaNoTePresta 🤓
                </a>

                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="../main/index.php">Inicio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../main/creditos.html">Creditos del Proyecto</a>
                </ul>
            </div>

        </nav>
    </div>

    <div class="container mt-5 pt-5">
        <div class="card shadow p-4">
            <h4>Agregue su Partida Contable</h4>
            <form action="Partida-Ingresada.php" method="POST">
                <div class="mb-3">
                    <b>Numero de Partida:</b>
                    <input type="text" name="numero_partida" class="form-control" placeholder="Ingrese el número de partida">
                </div>
                <div class="mb-3">
                    <b>Fecha de ingreso:</b>
                    <input type="date" name="fecha_ingreso" class="form-control">
                </div>
                <div class="mb-3">
                    <b>Descripcion:</b>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-secondary">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </span>
                        <input type="text" name="descripcion" class="form-control" placeholder="Ingrese una breve descripción de la partida" maxlength="100">
                    </div>
                </div>
                <div class="mb-3">
                    <h4>Cuentas</h4>
                    <div class="mb-3">
                        <button type="button" class="btn btn-outline-secondary btn-sm" onclick="agregarfila()">
                            <i class="fa-solid fa-plus">Agregar Item </i> 
                        </button>
                    </div>

                    <div class ="table-responsive">
                        <table class ="table table-bordered align-center">
                            <thead class="table-light">
                                <tr class="text-center" id="tablaPartidas">
                                    <th>Cuentas Contables</th>
                                    <th>Debe (Q)</th>
                                    <th>Haber (Q)</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody id="cuerpo">
                                <tr>
                                    <?php

                                        $link = mysqli_connect("localhost", "root", "", "contabilidad") or die("Error al conectar");
                                        $query = "SELECT NumCuenta, NombreCuenta FROM cuentascontables WHERE IdUsuario = ? ORDER BY NumCuenta";
                                        $result = mysqli_execute_query($link, $query, [$id_usuario]);

                                        echo '<td>';
                                        echo '<select name="num_cuenta[]" class="form-select">';
                                        echo '<option value="" disabled selected>Seleccione una cuenta</option>';
                                        while ($line = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
                                            $num_cuenta = $line["NumCuenta"];
                                            $nombre_cuenta = $line["NombreCuenta"];
                                            echo '<option value="' . $num_cuenta . '">' . $num_cuenta . ' - ' . $nombre_cuenta . '</option>';
                                        }
                                        echo '</select>';
                                        echo '</td>';
                                        echo '<td><input type="number" name="debe[]" class="form-control" placeholder="0.00" step="0.01"></td>';  
                                        echo '<td><input type="number" name="haber[]" class="form-control" placeholder="0.00" step="0.01"></td>';
                                        echo '<td><button type="button" class="btn btn-outline-danger btn-sm" onclick="this.closest(\'tr\').remove()"><i class="fa-solid fa-trash"></i></button></td>';

                                    ?>
                                </tr>
                        </tbody>
                        </table>
                    </div>
                </div>
                <input type="submit" class="btn btn-primary btn-lg w-100 rounded-pill shadow-sm" value="Enviar ✅">
            </form>
        </div>
        <div class="container mt-4 pt-4">
            <a class="btn btn-secondary btn-lg w-100 rounded-pill shadow-sm" href="ListaPartidas.php">Visualizar las tablas 📋</a>
        </div>
    </div>
    <script src="AgregarFila.js"></script>

</body>
</html>