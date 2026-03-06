<?php
include "../config/koneksi.php";

if(isset($_POST['simpan'])){

$nama = $_POST['nama'];
$harga = $_POST['harga'];
$stok = $_POST['stok'];

mysqli_query($conn,"INSERT INTO produk VALUES(NULL,'$nama','$harga','$stok')");

header("location:index.php");

}
?>

<link rel="stylesheet" href="../css/style.css">

<div class="container">

<h2>Tambah Produk</h2>

<form action="" method="POST">
    <input type="text" name="nama" placeholder="Nama Produk">
    <input type="number" name="harga" placeholder="Harga">
    <input type="number" name="stok" placeholder="Stok">

    <button name="simpan">Simpan</button>

</form>

</div>