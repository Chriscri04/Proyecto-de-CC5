<?php
// Mantener la misma sesión y estilo de código del login.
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
$nombre = '';
$usuario = '';
$correo = '';
if (empty($_SESSION['token'])) {
    $_SESSION['token'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = is_string($_POST['nombre'] ?? null) ? trim($_POST['nombre']) : '';
    $usuario = is_string($_POST['usuario'] ?? null) ? trim($_POST['usuario']) : '';
    $correo = is_string($_POST['correo'] ?? null) ? strtolower(trim($_POST['correo'])) : '';
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    $confirmacion = is_string($_POST['confirmacion'] ?? null) ? $_POST['confirmacion'] : '';
    $token = is_string($_POST['token'] ?? null) ? $_POST['token'] : '';

    if (!hash_equals($_SESSION['token'], $token)) {
        $error = 'La sesión del formulario venció. Intente nuevamente.';
    } elseif ($nombre === '' || $usuario === '' || $correo === '' || $password === '' || $confirmacion === '') {
        $error = 'Complete todos los campos.';
    } elseif (mb_strlen($nombre, 'UTF-8') > 120) {
        $error = 'El nombre no puede superar los 120 caracteres.';
    } elseif (!preg_match('/^[a-zA-Z0-9_.-]{3,50}$/D', $usuario)) {
        $error = 'El usuario debe tener de 3 a 50 caracteres: letras, números, punto, guion o guion bajo.';
    } elseif (strlen($correo) > 254 || !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $error = 'Ingrese un correo válido.';
    } elseif (mb_strlen($password, 'UTF-8') < 8 || strlen($password) > 72 || strpos($password, "\0") !== false) {
        $error = 'La contraseña debe tener al menos 8 caracteres y no superar 72 bytes.';
    } elseif ($password !== $confirmacion) {
        $error = 'Las contraseñas no coinciden.';
    } else {
        try {
            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
            $link = mysqli_connect('localhost', 'root', '', 'contabilidad');
            mysqli_set_charset($link, 'utf8mb4');

            $hash = password_hash($password, PASSWORD_DEFAULT);
            $query = 'INSERT INTO usuarios (Usuario, Nombre, Correo, PasswordHash) VALUES (?, ?, ?, ?)';
            $consulta = mysqli_prepare($link, $query);
            mysqli_stmt_bind_param($consulta, 'ssss', $usuario, $nombre, $correo, $hash);
            mysqli_stmt_execute($consulta);
            mysqli_stmt_close($consulta);
            mysqli_close($link);

            $_SESSION['registro_completo'] = true;
            $_SESSION['token'] = bin2hex(random_bytes(32));
            header('Location: index.php', true, 303);
            exit;
        } catch (mysqli_sql_exception $e) {
            if ((int) $e->getCode() === 1062) {
                $error = 'El usuario o correo ya está registrado. Utilice otros datos o inicie sesión.';
            } else {
                error_log('Error en registro: ' . $e->getMessage());
                $error = 'No se pudo crear la cuenta. Intente nuevamente en unos momentos.';
            }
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
    <title>Crear cuenta</title>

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
                    <div class="icono-login mb-4"><i class="fa-solid fa-user-plus" aria-hidden="true"></i></div>
                    <h2 class="fw-bold mb-2">Crea tu cuenta</h2>
                    <p class="descripcion mb-4">Completa tus datos para comenzar.</p>

                    <?php
                    if ($error !== '') {
                        echo '<div class="alert alert-danger" role="alert">' . htmlspecialchars($error, ENT_QUOTES, 'UTF-8') . '</div>';
                    }
                    ?>

                    <form action="registro.php" method="post">
                        <input type="hidden" name="token" value="<?php echo htmlspecialchars($_SESSION['token'], ENT_QUOTES, 'UTF-8'); ?>">
                        <div class="mb-3">
                            <label for="nombre" class="fw-bold mb-2">Nombre:</label>
                            <input type="text" class="form-control" id="nombre" name="nombre" maxlength="120" autocomplete="name" placeholder="Ingrese su nombre" value="<?php echo htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8'); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="correo" class="fw-bold mb-2">Correo:</label>
                            <input type="email" class="form-control" id="correo" name="correo" maxlength="254" autocomplete="email" placeholder="nombre@ejemplo.com" value="<?php echo htmlspecialchars($correo, ENT_QUOTES, 'UTF-8'); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="usuario" class="fw-bold mb-2">Usuario:</label>
                            <input type="text" class="form-control" id="usuario" name="usuario" placeholder="Ingrese su usuario" maxlength="50" autocomplete="username" value="<?php echo htmlspecialchars($usuario, ENT_QUOTES, 'UTF-8'); ?>" required>
                        </div>
                        <div class="mb-4">
                            <label for="password" class="fw-bold mb-2">Contraseña:</label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="password" name="password" placeholder="Ingrese su contraseña" autocomplete="new-password" minlength="8" maxlength="72" required>
                                <button type="button" class="btn btn-outline-secondary" id="mostrar-password" aria-label="Mostrar contraseña" aria-controls="password" aria-pressed="false" hidden>
                                    <i class="fa-solid fa-eye" aria-hidden="true"></i>
                                </button>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label for="confirmacion" class="fw-bold mb-2">Confirmar contraseña:</label>
                            <input type="password" class="form-control" id="confirmacion" name="confirmacion" minlength="8" maxlength="72" autocomplete="new-password" placeholder="Repita su contraseña" required>
                            <p class="nota-login mt-2 mb-0">Use al menos 8 caracteres. Máximo 72 bytes (algunos caracteres ocupan más de uno).</p>
                        </div>
                        <button type="submit" class="btn btn-info btn-lg w-100 rounded-pill shadow-sm fw-bold">Crear cuenta <i class="fa-solid fa-arrow-right ms-2" aria-hidden="true"></i></button>
                    </form>
                    <p class="text-center mt-4 mb-0">¿Ya tienes cuenta? <a class="text-info" href="index.php">Inicia sesión</a></p>
                    <p class="nota-login text-center mt-4 mb-0"><i class="fa-solid fa-shield-halved me-1" aria-hidden="true"></i> Tu contraseña se guarda protegida</p>
                </div>
            </div>
        </div>
    </div>
    <footer class="text-center mt-5 nota-login">ChepeYaNoTePresta · Proyecto de contabilidad</footer>
    <script src="login.js"></script>
</body>
</html>
