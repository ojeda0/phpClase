<?php
    session_start();

    $_SESSION[] = array();

    session_destroy();

    header("Location: index.php?mensaje=Se ha cerrado la sesión.");
?>