<?php

    if(!isset($_COOKIE['visitas'])) {
        setcookie('visitas', '1', time() + 3600 * 24);
        echo "Bienvenido por primera vez.";
    }else {
        $visitas = (int) $_COOKIE['visitas'];
        $visitas++;
        setcookie('visitas', $visitas, time() + 3600 * 24);
        echo "Has visitado la página " . $visitas . " veces.";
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
    <br><br>
    <a href="borrar.php">Borrar cookie</a>
</body>
</html>