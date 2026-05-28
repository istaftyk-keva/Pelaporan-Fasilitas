<?php
session_start();
include '../config/database.php';

if(!isset($_SESSION['login'])){
    header("Location: ../auth/login.php");
    exit;
}

if($_SESSION['role'] != 'admin'){
    session_destroy();
    header("Location: ../auth/login.php");
    exit;
}
?>
