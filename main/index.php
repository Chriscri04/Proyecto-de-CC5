<?php
require_once __DIR__ . '/../login/auth.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/png" href="../Icono/favicon.png?v=1">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proyecto de CC5</title>
    

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link rel="stylesheet" href="main.css?v=1.1">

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
                        <a class="nav-link" href="index.php">Inicio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="creditos.html">Creditos del Proyecto</a>
                    </li>
                    <li class="nav-item">
                        <form action="../login/logout.php" method="post">
                            <input type="hidden" name="token" value="<?php echo htmlspecialchars($_SESSION['token'], ENT_QUOTES, 'UTF-8'); ?>">
                            <button type="submit" class="btn btn-outline-info rounded-pill ms-3">
                                <i class="fa-solid fa-right-from-bracket me-2"></i>Cerrar sesión
                            </button>
                        </form>
                    </li>
                </ul>
            </div>

        </nav>
    </div>



    <div class="container text-center">
        <h1 class="mb-5">ChepeYaNoTePresta 🤓</h1>

        <div class="row mt-4">
            <div class="col">
            <a class="btn btn-info btn-lg px-4 rounded-pill custom-btn" href="../Cuentas-Contables/Cuentas-Contables.php">Cuentas Contables
            <i class="fa-solid fa-calculator me-2"></i>
            </a>
        </div>
        <div class="col">
            <a class="btn btn-warning btn-lg px-4 rounded-pill custom-btn" href="../Partidas-Contables/Partidas-Contables.php">Partidas Contables
            <i class="fa-solid fa-file-invoice-dollar me-2"></i>
            </a>
        </div>
        <div class="col">
            <a class="btn btn-success btn-lg px-4 rounded-pill custom-btn" href="../Reportes/reportes.php">Reportes
            <i class="fa-solid fa-chart-pie me-2"></i>
            </a>
        </div>
        </div>
    </div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
