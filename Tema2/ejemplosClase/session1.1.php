<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        session_start(); //PRIMERA LINEA SIEMPRE

        $_SESSION['usuario'] = "Abraham";

        echo "Variable creada: " . $_SESSION['usuario'];
    ?>
</body>
</html>