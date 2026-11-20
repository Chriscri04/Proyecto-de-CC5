<?php
// Validación compartida por el ingreso y la modificación de partidas.
// No establece conexiones ni modifica datos por sí sola.
function validar_movimientos(mysqli $link, int $id_usuario, $cuentas, $debes, $haberes): array
{
    if (!is_array($cuentas) || !is_array($debes) || !is_array($haberes)
        || count($cuentas) < 2 || count($cuentas) !== count($debes) || count($cuentas) !== count($haberes)) {
        throw new Exception('Ingrese al menos dos movimientos completos.');
    }
    $cuentas = array_values($cuentas);
    $debes = array_values($debes);
    $haberes = array_values($haberes);
    $movimientos = [];
    $usadas = [];
    $total_debe = 0;
    $total_haber = 0;

    foreach ($cuentas as $i => $valor_cuenta) {
        $cuenta = filter_var($valor_cuenta, FILTER_VALIDATE_INT);
        $debe = $debes[$i] === '' ? '0' : $debes[$i];
        $haber = $haberes[$i] === '' ? '0' : $haberes[$i];
        if ($cuenta === false || $cuenta === null || isset($usadas[$cuenta])) {
            throw new Exception('Seleccione cuentas válidas sin repetirlas en la partida.');
        }
        if (!is_scalar($debe) || !is_scalar($haber)
            || !preg_match('/^\d{1,10}(\.\d{1,2})?$/D', (string) $debe)
            || !preg_match('/^\d{1,10}(\.\d{1,2})?$/D', (string) $haber)) {
            throw new Exception('Los montos deben ser positivos y tener como máximo dos decimales.');
        }
        $centavos_debe = (int) round((float) $debe * 100);
        $centavos_haber = (int) round((float) $haber * 100);
        if (($centavos_debe > 0) === ($centavos_haber > 0)) {
            throw new Exception('Cada movimiento debe tener un monto en debe o en haber, no en ambos.');
        }

        // Rechazar cuentas de otros usuarios aunque se envíen manualmente.
        $result = mysqli_execute_query($link, 'SELECT NumCuenta FROM cuentascontables WHERE IdUsuario = ? AND NumCuenta = ?', [$id_usuario, $cuenta]);
        if (!mysqli_fetch_assoc($result)) {
            throw new Exception('Una de las cuentas no está disponible para este usuario.');
        }
        $usadas[$cuenta] = true;
        $total_debe += $centavos_debe;
        $total_haber += $centavos_haber;
        $movimientos[] = [
            'cuenta' => $cuenta,
            'tipo' => $centavos_debe > 0 ? 'D' : 'H',
            'valor' => ($centavos_debe + $centavos_haber) / 100
        ];
    }
    if ($total_debe !== $total_haber) {
        throw new Exception('La partida no cuadra: el debe y el haber deben ser iguales.');
    }
    return $movimientos;
}
