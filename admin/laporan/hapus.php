<?php
include '../../config/admin.php';
include '../../config/database.php';

$id = (int)$_GET['id'];
mysqli_query($conn,"DELETE FROM laporan WHERE id='$id'");
header('Location:index.php');
