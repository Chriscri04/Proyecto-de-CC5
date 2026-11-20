<?php
// Cerrar sesión únicamente desde el botón del sistema.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// Verificar que el cierre se solicita desde el propio sitio.
$protocolo = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https' : 'http';
$origen = $protocolo . '://' . $_SERVER['HTTP_HOST'];
if (($_SERVER['HTTP_SEC_FETCH_SITE'] ?? '') === 'cross-site'
    || (isset($_SERVER['HTTP_ORIGIN']) && $_SERVER['HTTP_ORIGIN'] !== $origen)) {
    http_response_code(403);
    exit('Solicitud no válida. Cierre sesión desde el menú principal.');
}

ini_set('session.use_strict_mode', '1');
session_name('contabilidad_login');
session_start();
header('Cache-Control: no-store');

$token = is_string($_POST['token'] ?? null) ? $_POST['token'] : '';
if (empty($_SESSION['token']) || !hash_equals($_SESSION['token'], $token)) {
    http_response_code(403);
    exit('Solicitud no válida. Cierre sesión desde el menú principal.');
}

// Eliminar los datos y la cookie de la sesión del login.
$_SESSION = [];
$parametros = session_get_cookie_params();
setcookie(session_name(), '', [
    'expires' => time() - 3600,
    'path' => $parametros['path'],
    'domain' => $parametros['domain'],
    'secure' => $protocolo === 'https',
    'httponly' => true,
    'samesite' => 'Lax'
]);
session_destroy();

header('Location: index.php?salida=1', true, 303);
exit;
