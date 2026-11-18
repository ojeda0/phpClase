<?php

    if(isset($_POST['color'])) {

        $color = htmlspecialchars($_POST['color']);
        setcookie('color', $color, time() + 3600 * 24);
        header("Location: destino.php");
        exit;

    }else {

        header("Location: formulario.php");
        exit;

    }

?>