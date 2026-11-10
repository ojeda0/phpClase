<?php session_start(); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        if(!isset($_SESSION['count'])) {
            $_SESSION['count'] = 0;
        }else {
            $_SESSION['count']++;
        }


        if($_SESSION['count'] === 1) {
            echo "Hola, has entrado en la página " . $_SESSION['count'] . " vez.";

        }else {
            echo "Hola, has entrado en la página " . $_SESSION['count'] . " veces.";
        }
    ?>

    <br><br>

    <a href="session1.3.php">Cerrar la sesión</a>
    <br>
    <a href="ejemploContador2.php">Siguiente página</a>
</body>
</html>