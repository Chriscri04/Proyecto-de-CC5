<?php
require_once __DIR__ . '/../login/auth.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/png" href="../Icono/favicon.png?v=1">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cuentas Contables</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link rel="stylesheet" href="CC.css?v=1.1">

</head>
<body>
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
            <h4>Agregue su Cuenta Contable</h4>
            <form action="../Cuentas-Contables/Cuenta-Ingresadas.php" method="post">
                <div class="mb-3">
                    <b>Numero de Cuenta: </b>
                    <input type="text" class="form-control" name="numero_cuenta" placeholder="Ingrese el número de cuenta">
                </div>
                <div class="mb-3">
                    <b>Nombre de la Cuenta: </b>
                    <input type="text" class="form-control" name="nombre_cuenta" placeholder="Ingrese el nombre de la cuenta">
                </div>
                <div class="mb-3">
                    <b>Tipo de Cuenta:</b>
                    <select name="tipo_cuenta" id="tipoCuenta" class="form-select">
                        <option value="" disabled selected>Seleccione el tipo de cuenta</option>
                        <option value="A">Activo</option>
                        <option value="P">Pasivo</option>
                        <option value="C">Capital</option>
                        <option value="I">Ingresos</option>
                        <option value="G">Gastos</option>
                    </select>
                </div>
                <input type="submit" class="btn btn-primary btn-lg w-100 rounded-pill shadow-sm" value="Enviar ✅">
            </form>
        </div>

        <div class="container mt-4 pt-4">
            <a class="btn btn-secondary btn-lg w-100 rounded-pill shadow-sm" href="ListaCuentas.php">Visualizar las tablas 📋</a>
        </div>
    </div>
</body>
</html>