<?php
require_once __DIR__ . '/../login/auth.php';
?>
<html>
    <head>
    <link rel="icon" type="image/png" href="../Icono/favicon.png?v=1">
        <title>Modificar Partida</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    </head>
    <body>
        <form action="ModificarPartida.php" method="post">
<?php
$link = mysqli_connect("localhost", "root", "", "contabilidad");
mysqli_set_charset($link, "utf8mb4");
$num_partida = filter_var($_GET['NumPartida'] ?? null, FILTER_VALIDATE_INT);
if ($num_partida === false || $num_partida === null) { exit('Número de partida inválido.'); }
$result = mysqli_execute_query($link, 'SELECT Fecha, Descripcion FROM partidascontables WHERE IdUsuario = ? AND NumPartida = ?', [$id_usuario, $num_partida]);
$partida = mysqli_fetch_assoc($result);
if (!$partida) { exit('Partida no disponible para este usuario.'); }
$fecha = htmlspecialchars($partida['Fecha'], ENT_QUOTES, 'UTF-8');
$descripcion = htmlspecialchars($partida['Descripcion'], ENT_QUOTES, 'UTF-8');
$registros = 'SELECT rc.NumCuenta, rc.DebeHaber, rc.Valor, cc.NombreCuenta
    FROM registroscontables rc JOIN cuentascontables cc ON rc.NumCuenta = cc.NumCuenta AND rc.IdUsuario = cc.IdUsuario
    WHERE rc.IdUsuario = ? AND rc.NumPartida = ?';
$result_registros = mysqli_execute_query($link, $registros, [$id_usuario, $num_partida]);
$query_cuentas = 'SELECT NumCuenta, NombreCuenta FROM cuentascontables WHERE IdUsuario = ? ORDER BY NumCuenta';
$result_cuentas = mysqli_execute_query($link, $query_cuentas, [$id_usuario]);
$cuentas = mysqli_fetch_all($result_cuentas, MYSQLI_ASSOC);

echo '<div class="container mt-5 pt-5">';
echo '  <div class="card shadow p-4">';
echo '      <h4>Modifique su Partida Contable</h4>';
echo '          <div class="mb-3">';
echo '              <b>Numero de Partida: </b>';
echo '              <input type="text" class="form-control" name="NumPartida" readonly value="' . $num_partida . '">';
echo '          </div>';
echo '          <div class="mb-3">';
echo '              <b>Fecha de ingreso: </b>';
echo '              <input type="date" class="form-control" name="fecha" value="' . $fecha . '">';
echo '          </div>';
echo '          <div class="mb-3">';
echo '              <b>Descripcion: </b>';
echo '              <div class="input-group">';
echo '                  <span class="input-group-text bg-light text-secondary">';
echo '                      <i class="fa-solid fa-pen-to-square"></i>';
echo '                  </span>';
echo '              <input type="text" class="form-control" name="descripcion" value="' . $descripcion . '" maxlength="100">';
echo '              </div>';
echo '          </div>';
echo '          <div class="mb-3">';
echo '              <h4>Cuentas</h4>';
echo '              <div class="mb-3">';
echo '                  <button type="button" class="btn btn-outline-secondary btn-sm" onclick="agregarfila()">';
echo '                      <i class="fa-solid fa-plus">Agregar Item </i>';
echo '                  </button>';
echo '              </div>';
echo '              <div class="table-responsive">';
echo '              <table class="table table-bordered align-center">';
echo '              <thead class="table-light">';
echo '              <tr class="text-center" id="tablaPartidas">';
echo '                  <th>Cuentas Contables</th>';
echo '                  <th>Debe (Q)</th>';
echo '                  <th>Haber (Q)</th>';
echo '                  <th></th>';
echo '              </tr>';
echo '              </thead>';
echo '              <tbody id="cuerpo">';

while ($line = mysqli_fetch_array($result_registros, MYSQLI_ASSOC)) {
    $num_cuenta_actual = $line["NumCuenta"];
    $debe_val = ($line["DebeHaber"] == "D") ? $line["Valor"] : "0.00";
    $haber_val = ($line["DebeHaber"] == "H") ? $line["Valor"] : "0.00";
    echo '<tr>';
    echo '<td><select name="num_cuenta[]" class="form-select">';
    foreach ($cuentas as $cuenta) {
        $selected = ($cuenta["NumCuenta"] == $num_cuenta_actual) ? 'selected' : '';
        echo '<option value="' . $cuenta["NumCuenta"] . '" ' . $selected . '>' . $cuenta["NumCuenta"] . ' - ' . $cuenta["NombreCuenta"] . '</option>';
    }
    echo '</select></td>';
    echo '<td><input type="number" name="debe[]" class="form-control" value="' . $debe_val . '" step="0.01"></td>';
    echo '<td><input type="number" name="haber[]" class="form-control" value="' . $haber_val . '" step="0.01"></td>';
    echo '<td><button type="button" class="btn btn-outline-danger btn-sm" onclick="this.closest(\'tr\').remove()"><i class="fa-solid fa-trash"></i></button></td>';
    echo '</tr>';
}

echo '              </tbody>';
echo '              </table>';
echo '              </div>';
echo '          </div>';
echo '          <input type="submit" class="btn btn-primary btn-lg w-100 rounded-pill shadow-sm" value="Enviar ✅">';
echo '  </div>';
echo '</div>';
?>
        </form>
        <div class="container mt-4 pt-4">
            <a href="ListaPartidas.php" class="btn btn-outline-secondary btn-lg w-100 rounded-pill shadow-sm">Volver a la lista 📋</a>
        </div>
        <script src="AgregarFila2.js"></script>
    </body>
</html>