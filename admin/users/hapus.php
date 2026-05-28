<?php
include '../../config/admin.php';
include '../../config/database.php';

$id = $_GET['id'];

mysqli_query($conn,"
DELETE FROM users
WHERE id='$id'
");

header('Location:index.php');
?>