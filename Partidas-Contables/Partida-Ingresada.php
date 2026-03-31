<html>
    <head>
        <title>Partida Ingresada</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    </head>
    <body class="bg-light fs-5">
        <?php

        try{
            $numero_partida = $_POST['numero_partida'] ?? '';
            $fecha_ingreso = $_POST['fecha_ingreso'] ?? '';
            $descripcion = $_POST['descripcion'] ?? '';

            $num_cuenta = $_POST['num_cuenta'] ?? '';
            $nombre_cuenta = $_POST['nombre_cuenta'] ?? '';
            $debe = $_POST['debe'] ?? '';
            $haber = $_POST['haber'] ?? '';
            $monto = $_POST['monto'] ?? '';

            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

            if(empty($numero_partida) || empty($fecha_ingreso) || empty($descripcion) || empty($num_cuenta) || empty($debe) || empty($haber)){

                throw new Exception("Todos los campos son obligatorios");
            }

            $cuadreD = 0;
            $cuadreH = 0;

                for($i = 0; $i < count($num_cuenta); $i++){
                    if($debe[$i] > 0){
                        $cuadreD += $debe[$i];
                    }
                    elseif($haber[$i] > 0){
                        $cuadreH += $haber[$i];
                    }
                }

                if($cuadreD != $cuadreH){
                    throw new Exception("La partida no cuadra. Total Debe: Q" . number_format($cuadreD, 2) . " Total Haber: Q" . number_format($cuadreH, 2));
                }   

            $link = mysqli_connect("localhost", "root", "", "CONTABILIDAD");

            $query1 = "INSERT INTO PartidasContables (NumPartida,Fecha,Descripcion) VALUES ('$numero_partida', '$fecha_ingreso', '$descripcion')";

            $result1 = mysqli_query($link,$query1);

            for($i = 0; $i < count($num_cuenta); $i++){
                $Debe = $debe[$i];
                $Haber = $haber[$i];
                $cuenta = $num_cuenta[$i];

                if ($Debe > 0){
                    $query2 = "INSERT INTO RegistrosContables VALUES ($numero_partida, $num_cuenta[$i], 'D', $debe[$i])";
                }
                elseif ($Haber > 0){
                    $query2 = "INSERT INTO RegistrosContables  VALUES ($numero_partida, $num_cuenta[$i], 'H', $haber[$i])";
                }
                

                $result2 = mysqli_query($link,$query2);
            }


            echo '<h2 class="text-center mt-4">La cuenta ha sido ingresada exitosamente ✅</h2>';

            mysqli_close($link);

            
        }

        catch(Exception $e){
            echo '<h2 class="text-center mt-4">Error: ' . $e->getMessage() . ' ❌</h2>';
            echo '<h2 class="text-center mt-4">Ha ocurrido un error al ingresar la cuenta ❌</h2>';
        }

        ?>
        
        <center>
            <br><a  class="btn btn-primary btn-lg px-3 py-3 rounded-pill shadow-sm"href="Partidas-Contables.php">Volver al menú principal</a>
        </center>
    </body>
</html>