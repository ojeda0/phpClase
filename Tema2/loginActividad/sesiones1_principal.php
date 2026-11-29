<?php
    session_start();

    if(!isset($_SESSION['usuario'])) {

        header("Location: sesiones1_login.php?redirigido=true");
        exit;

    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php

        echo "Bienvenido, " . $_SESSION['usuario'];

    ?>

    <br>

    <a href="sesiones1_logout.php">Cerrar sesión</a>
</body>
</html>