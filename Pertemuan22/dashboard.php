<?php
session_start();

if(!isset($_SESSION['login'])){
    header("location:auth/login.php");
}
?>

<link rel="stylesheet" href="css/style.css">

<div class="container">

<h2>Dashboard</h2>

<a href="produk/index.php">Kelola Produk</a>

<br><br>

<a href="auth/logout.php">Logout</a>

</div>