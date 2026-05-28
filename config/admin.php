<?php
if(session_status() == PHP_SESSION_NONE){
    session_start();
}

if(!isset($_SESSION['login'])){
    header("Location: ../../auth/login.php");
    exit;
}

if($_SESSION['role'] != 'admin'){
    session_destroy();
    header("Location: ../../auth/login.php");
    exit;
}
?>
