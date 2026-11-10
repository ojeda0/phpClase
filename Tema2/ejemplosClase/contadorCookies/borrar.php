<?php
    setcookie('visitas', '', time() - 3600);

    header("Location: cookies.php");
?>