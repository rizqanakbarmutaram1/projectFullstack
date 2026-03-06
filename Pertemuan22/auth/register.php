<?php
include "../config/koneksi.php";

if(isset($_POST['register'])){

$nama = $_POST['nama'];
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

mysqli_query($conn,"INSERT INTO users (nama,email,password) VALUES('$nama','$email','$password')");

header("location:login.php");

}
?>

<link rel="stylesheet" href="../css/style.css">

<div class="container">

<h2>Register</h2>

<form action="" method="POST">
    <input type="text" name="nama" placeholder="Nama">
    <input type="email" name="email" placeholder="Email">
    <input type="password" name="password" placeholder="Password">

    <button name="register">Daftar</button>

</form>

<a href="login.php">Login</a>

</div>