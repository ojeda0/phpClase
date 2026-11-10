<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        session_start();

        //DESTRUIR SESIÓN

        // 1. Vaciar el array de la sesion
        $_SESSION[] = array();

        // 2. destruir la sesion en el server
        session_destroy();

        echo "Sesión cerrada.";
    ?>

    <br><br>

    <a href="ejemploContador.php">Volver al contador</a>
</body>
</html>