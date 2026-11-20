<?php
// Cargar antes de cualquier HTML en las páginas privadas.
ini_set('session.use_strict_mode', '1');
session_name('contabilidad_login');
session_set_cookie_params([
    'httponly' => true,
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'samesite' => 'Lax'
]);
session_start();
header('Cache-Control: no-store');

if (empty($_SESSION['IdUsuario'])) {
    header('Location: ../login/index.php', true, 303);
    exit;
}

// El propietario siempre procede de la sesión, nunca del formulario.
$id_usuario = (int) $_SESSION['IdUsuario'];
