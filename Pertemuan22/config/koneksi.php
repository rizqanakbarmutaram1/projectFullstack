<?php

$host = "localhost";
$user = "root";
$pass = "";
$db   = "toko_app";

$conn = mysqli_connect($host,$user,$pass,$db);

if(!$conn){
    die("Koneksi gagal");
}

?>