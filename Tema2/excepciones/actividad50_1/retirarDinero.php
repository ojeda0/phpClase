<?php

    declare(strict_types=1);
    
    function retirarDinero(float $saldoActual, float $cantidadRetirar): float{

        if($cantidadRetirar <= 0) {

            throw new InvalidArgumentException("La cantidad a retirar debe ser mayor que 0.");

        }

        if($cantidadRetirar > $saldoActual) {

            throw new RuntimeException("La cantidad a retirar no puede ser mayor que el saldo actual.");

        }

        return $saldoActual - $cantidadRetirar;

    }

    $saldo = 500.00;
    $ejemplosCantidad = [100, -50, 600, "ejemplo"];

    foreach($ejemplosCantidad as $cantidad) {

        echo "--- Intentando retirar: " . var_export($cantidad, true) . " ---<br>";

        try {

            $saldo = retirarDinero($saldo, $cantidad);
            echo "Dinero retirado correctamente. Saldo actual: " . $saldo . "€<br>";

        }catch(InvalidArgumentException $e) {

            echo "Error lógico: " . $e->getMessage() . "<br>";

        }catch(RuntimeException $e) {

            echo "Error de ejecución: " . $e->getMessage() . "<br>";

        }catch(Throwable $e) {

            echo "Error del sistema: La cantidad debe ser un número válido.<br>";

        }finally {

            echo "Operación finalizada.<br><br>";

        }

    }
?>