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
        echo "La variable count de session vale: " . $_SESSION['count'];
    ?>

    <br><br>

    <a href="session1.3.php">Cerrar la sesión</a>
    <br>
    <a href="ejemploContador.php">Volver al contador</a>
</body>
</html>