<?php

$host = "localhost";
$user = "root";
$pass = "";
$db   = "pelaporan_fasilitas";

$conn = mysqli_connect($host,$user,$pass,$db);

if(!$conn){
    die("Koneksi gagal");
}
?>