<?php
// Iniciar la sesión antes de mostrar el HTML.
ini_set('session.use_strict_mode', '1');
session_name('contabilidad_login');
session_set_cookie_params([
    'httponly' => true,
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'samesite' => 'Lax'
]);
session_start();
header('Cache-Control: no-store');

$error = '';
$usuario = '';

if (empty($_SESSION['token'])) {
    $_SESSION['token'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Obtener los datos del formulario.
    $usuario = is_string($_POST['usuario'] ?? null) ? trim($_POST['usuario']) : '';
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    $token = is_string($_POST['token'] ?? null) ? $_POST['token'] : '';

    if (!hash_equals($_SESSION['token'], $token)) {
        $error = 'La sesión del formulario venció. Intente nuevamente.';
    } elseif ($usuario === '' || $password === '') {
        $error = 'Ingrese su usuario y contraseña.';
    } elseif (strlen($usuario) > 200 || strlen($password) > 1024) {
        $error = 'Usuario o contraseña incorrectos.';
    } else {
        try {
            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
            $link = mysqli_connect('localhost', 'root', '', 'contabilidad');
            mysqli_set_charset($link, 'utf8mb4');

            // Consultar por parámetros para no mezclar el usuario con el SQL.
            $query = 'SELECT IdUsuario, Usuario, Nombre, PasswordHash FROM usuarios WHERE Usuario = ? LIMIT 1';
            $consulta = mysqli_prepare($link, $query);
            mysqli_stmt_bind_param($consulta, 's', $usuario);
            mysqli_stmt_execute($consulta);
            $result = mysqli_stmt_get_result($consulta);
            $cuenta = mysqli_fetch_assoc($result);
            mysqli_stmt_close($consulta);
            mysqli_close($link);

            // Comprobar la contraseña contra el hash guardado en la tabla.
            if ($cuenta && password_verify($password, $cuenta['PasswordHash'])) {
                session_regenerate_id(true);
                $_SESSION['IdUsuario'] = (int) $cuenta['IdUsuario'];
                $_SESSION['Usuario'] = $cuenta['Usuario'];
                $_SESSION['Nombre'] = $cuenta['Nombre'];
                $_SESSION['token'] = bin2hex(random_bytes(32));
                header('Location: ../main/index.php', true, 303);
                exit;
            }

            $error = 'Usuario o contraseña incorrectos.';
        } catch (mysqli_sql_exception $e) {
            error_log('Error en login: ' . $e->getMessage());
            $error = 'No se pudo iniciar sesión. Intente nuevamente en unos momentos.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <link rel="icon" type="image/png" href="../Icono/favicon.png?v=1">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="login.css?v=2">
</head>
<body class="py-5">
    <div>
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow fixed-top">
            <div class="container-fluid px-4">
                <a class="navbar-brand fw-bold" href="index.php">
                    <i class="fa-solid fa-vault me-2"></i>ChepeYaNoTePresta 🤓
                </a>
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="../main/creditos.html">Creditos del Proyecto</a>
                    </li>
                </ul>
            </div>
        </nav>
    </div>

    <div class="container login-contenido">
        <div class="row align-items-center justify-content-between g-5">
            <div class="col-12 col-md-6 presentacion">
                <p class="text-info fw-bold titulo-pequeno">TUS CUENTAS, EN ORDEN</p>
                <h1 class="mb-4">Tu contabilidad.<br><span class="text-info">Todo en un lugar.</span></h1>
                <p class="descripcion mb-4">Administra tus cuentas, registra tus partidas y consulta tus reportes de forma sencilla.</p>
                <div class="d-none d-md-block mt-5">
                    <p class="mb-4"><i class="fa-solid fa-calculator text-info me-3" aria-hidden="true"></i>Cuentas contables</p>
                    <p class="mb-4"><i class="fa-solid fa-file-invoice-dollar text-warning me-3" aria-hidden="true"></i>Partidas contables</p>
                    <p><i class="fa-solid fa-chart-pie text-success me-3" aria-hidden="true"></i>Reportes</p>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-5">
                <div class="card shadow p-4 p-lg-5 text-start">
                    <div class="icono-login mb-4"><i class="fa-solid fa-lock" aria-hidden="true"></i></div>
                    <h2 class="fw-bold mb-2">Bienvenido de nuevo</h2>
                    <p class="descripcion mb-4">Ingresa tus datos para continuar.</p>

                    <?php
                    if (!empty($_SESSION['registro_completo'])) {
                        echo '<div class="alert alert-success" role="status">Cuenta creada correctamente. Ya puede iniciar sesión.</div>';
                        unset($_SESSION['registro_completo']);
                    }
                    if (isset($_GET['salida']) && $_GET['salida'] === '1') {
                        echo '<div class="alert alert-success" role="status">Sesión cerrada correctamente.</div>';
                    }
                    if ($error !== '') {
                        echo '<div class="alert alert-danger" role="alert">' . htmlspecialchars($error, ENT_QUOTES, 'UTF-8') . '</div>';
                    }
                    ?>

                    <form action="index.php" method="post">
                        <input type="hidden" name="token" value="<?php echo htmlspecialchars($_SESSION['token'], ENT_QUOTES, 'UTF-8'); ?>">
                        <div class="mb-3">
                            <label for="usuario" class="fw-bold mb-2">Usuario:</label>
                            <input type="text" class="form-control" id="usuario" name="usuario" placeholder="Ingrese su usuario" maxlength="50" autocomplete="username" value="<?php echo htmlspecialchars($usuario, ENT_QUOTES, 'UTF-8'); ?>" required>
                        </div>
                        <div class="mb-4">
                            <label for="password" class="fw-bold mb-2">Contraseña:</label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="password" name="password" placeholder="Ingrese su contraseña" autocomplete="current-password" required>
                                <button type="button" class="btn btn-outline-secondary" id="mostrar-password" aria-label="Mostrar contraseña" aria-controls="password" aria-pressed="false" hidden>
                                    <i class="fa-solid fa-eye" aria-hidden="true"></i>
                                </button>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-info btn-lg w-100 rounded-pill shadow-sm fw-bold">Iniciar sesión <i class="fa-solid fa-arrow-right ms-2" aria-hidden="true"></i></button>
                    </form>
                    <p class="text-center mt-4 mb-0">¿No tienes cuenta? <a class="text-info" href="registro.php">Crea una cuenta</a></p>
                    <p class="nota-login text-center mt-4 mb-0"><i class="fa-solid fa-shield-halved me-1" aria-hidden="true"></i> Acceso para usuarios registrados</p>
                </div>
            </div>
        </div>
    </div>
    <footer class="text-center mt-5 nota-login">ChepeYaNoTePresta · Proyecto de contabilidad</footer>
    <script src="login.js"></script>
</body>
</html>
