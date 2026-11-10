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
        if(isset($_POST['usuario']) && trim($_POST['usuario']) !== '') {
            $_SESSION['usuario'] = trim($_POST['usuario']);
        }
        
        if(!isset($_SESSION['usuario'])) {
            echo "Por favor, inicia sesión antes de continuar.";
        }else {
            echo "Bienvenido, " . $_SESSION['usuario'] . ".";
        }
    ?>
</body>
</html>