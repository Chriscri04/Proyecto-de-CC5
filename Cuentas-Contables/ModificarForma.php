<?php
require_once __DIR__ . '/../login/auth.php';
?>
<html>
    <head>
    <link rel="icon" type="image/png" href="../Icono/favicon.png?v=1">
        <title>Modificar Cuenta</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    </head>
    <body>
        <form action="ModificarCuenta.php" method="post">
<?php

$link = mysqli_connect("localhost", "root", "", "contabilidad");
mysqli_set_charset($link, "utf8mb4");
$num_cuenta = filter_var($_GET['NumCuenta'] ?? null, FILTER_VALIDATE_INT);
if ($num_cuenta === false || $num_cuenta === null) { exit('Número de cuenta inválido.'); }
$result = mysqli_execute_query($link, 'SELECT NombreCuenta, Tipo FROM cuentascontables WHERE IdUsuario = ? AND NumCuenta = ?', [$id_usuario, $num_cuenta]);
$cuenta = mysqli_fetch_assoc($result);
mysqli_close($link);
if (!$cuenta) { exit('Cuenta no disponible para este usuario.'); }
$nombre_cuenta = htmlspecialchars($cuenta['NombreCuenta'], ENT_QUOTES, 'UTF-8');
$tipo_cuenta = $cuenta['Tipo'];

echo '<div class="container mt-5 pt-5">';
echo '  <div class="card shadow p-4">';
echo '      <h4>Modifique su Cuenta Contable</h4>';
echo '          <div class="mb-3">';
echo '              <b>Numero de Cuenta: </b>';
echo '              <input type="text" class="form-control" name="NumCuenta" readonly value="' . $num_cuenta . '">';
echo '          </div>';
echo '          <div class="mb-3">';
echo '              <b>Nombre de la Cuenta: </b>';
echo '              <input type="text" class="form-control" name="nombre_cuenta" placeholder="Ingrese el nombre de la cuenta" value="' . $nombre_cuenta . '">';
echo '          </div>';
echo '          <div class="mb-3">';
echo '              <b>Tipo de Cuenta:</b>';
echo '              <select name="tipo_cuenta" id="tipoCuenta" class="form-select">';
echo '                  <option value="" disabled>Seleccione el tipo de cuenta</option>';
echo '                  <option value="A" ' . ($tipo_cuenta === 'A' ? 'selected' : '') . '>Activo</option>';
echo '                  <option value="P" ' . ($tipo_cuenta === 'P' ? 'selected' : '') . '>Pasivo</option>';
echo '                  <option value="C" ' . ($tipo_cuenta === 'C' ? 'selected' : '') . '>Capital</option>';
echo '                  <option value="I" ' . ($tipo_cuenta === 'I' ? 'selected' : '') . '>Ingresos</option>';
echo '                  <option value="G" ' . ($tipo_cuenta === 'G' ? 'selected' : '') . '>Gastos</option>';
echo '              </select>';
echo '          </div>';
echo '<input type="submit" class="btn btn-primary btn-lg w-100 rounded-pill shadow-sm" value="Enviar ✅">';
echo '  </div>';
echo '</div>';

?>
    
        </form>
        <center>
            <div class ="container mt-4 pt-4">
                <a href="ListaCuentas.php" class="btn btn-outline-secondary btn-lg w-100 rounded-pill shadow-sm">Volver a la lista 📋</a>
            </div>
        </center>
    </body>
</html>