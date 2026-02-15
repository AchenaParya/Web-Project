<?php
    session_start();
    if(isset($_SESSION['is_login']) || $_SESSION["user_data"] || $_SESSION["id"] ){
        session_unset();
        session_destroy();
        header("Location: index.php");
    }
?>