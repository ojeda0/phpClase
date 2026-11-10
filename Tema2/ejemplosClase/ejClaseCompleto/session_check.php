<?php
    session_start();

    if(isset($_SESSION['long_time'])) {

        if(time() - $_SESSION['long_time'] > 60) {

            header("Location: index.php?mensaje=Se ha expirado la sesión.");

        }

    }else {
        header("Location: index.php?mensaje=Debes iniciar sesión.");
    }
?>