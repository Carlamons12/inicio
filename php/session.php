<?php
    session_start();

    if (!isset($_SESSION['Usuario'])) {
        header("Location: index.php");
        session_unset();
        session_destroy();
        exit;
    }
?>