<html>
    <head>
        <title>Modificar Cuenta</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    </head>
    <body>
        <form action="ModificarCuenta.php" method="post">
<?php

$nombre_cuenta = $_GET["NombreCuenta"] ?? '';
$tipo_cuenta = $_GET["Tipo"] ?? '';
$num_cuenta = $_GET["NumCuenta"] ?? '';

echo '<div class="container mt-5 pt-5">';
echo '  <div class="card shadow p-4">';
echo '      <h4>Modifique su Cuenta Contable</h4>';
echo '          <div class="mb-3">';
echo '              <b>Numero de Cuenta: </b>';
echo '              <input type="text" class="form-control" name="NumCuenta" readonly value="' . $num_cuenta . '">';
echo '          </div>';
echo '          <div class="mb-3">';
echo '              <b>Nombre de la Cuenta: </b>';
echo '              <input type="text" class="form-control" name="nombre_cuenta" placeholder="Ingrese el nombre de la cuenta">';
echo '          </div>';
echo '          <div class="mb-3">';
echo '              <b>Tipo de Cuenta:</b>';
echo '              <select name="tipo_cuenta" id="tipoCuenta" class="form-select">';
echo '                  <option value="" disabled selected>Seleccione el tipo de cuenta</option>';
echo '                  <option value="A">Activo</option>';
echo '                  <option value="P">Pasivo</option>';
echo '                  <option value="C">Capital</option>';
echo '                  <option value="I">Ingresos</option>';
echo '                  <option value="G">Gastos</option>';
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