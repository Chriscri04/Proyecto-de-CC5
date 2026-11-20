<?php
require_once __DIR__ . '/../login/auth.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/png" href="../Icono/favicon.png?v=1">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reportes</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link rel="stylesheet" href="reportes.css?v=1.1">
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
                    </li>
                </ul>
            </div>
        </nav>
    </div>

    <div class="container mt-5 pt-5">
        <h2 class="text-center mb-5">Reportes</h2>
        <div class="row justify-content-center g-4">

            <div class="col-md-4 d-flex">
                <a href="LibroDiario.php" class="card-reporte card-diario">
                    <i class="fa-solid fa-book fa-3x mb-3" style="color:#3d9af1"></i>
                    <h4>Libro de Diario</h4>
                    <p class="text-secondary">Registro cronológico de todas las partidas contables.</p>
                </a>
            </div>

            <div class="col-md-4 d-flex">
                <a href="LibroMayor.php" class="card-reporte card-mayor">
                    <i class="fa-solid fa-book-open fa-3x mb-3" style="color:#2ecc71"></i>
                    <h4>Libro Mayor</h4>
                    <p class="text-secondary">Resumen de movimientos por cuenta contable.</p>
                </a>
            </div>

            <div class="col-md-4 d-flex">
                <a href="BalanceSaldos.php" class="card-reporte card-balance">
                    <i class="fa-solid fa-scale-balanced fa-3x mb-3" style="color:#f1c40f"></i>
                    <h4>Balance de Saldo</h4>
                    <p class="text-secondary">Verificación del equilibrio entre debe y haber.</p>
                </a>
            </div>

        </div>
    </div>
</body>
</html>