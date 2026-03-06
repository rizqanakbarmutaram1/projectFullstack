<?php
include "../config/koneksi.php";

$id = $_GET['id'];

$data = mysqli_query($conn,"SELECT * FROM produk WHERE id='$id'");
$row = mysqli_fetch_assoc($data);

if(isset($_POST['update'])){

$nama = $_POST['nama'];
$harga = $_POST['harga'];
$stok = $_POST['stok'];

mysqli_query($conn,"UPDATE produk SET
nama_produk='$nama',
harga='$harga',
stok='$stok'
WHERE id='$id'");

header("location:index.php");

}
?>

<link rel="stylesheet" href="../css/style.css">

<div class="container">

<h2>Edit Produk</h2>

<form action="" method="POST">
    <input type="text" name="nama" value="<?php echo $row['nama_produk']?>">
    <input type="number" name="harga" value="<?php echo $row['harga']?>">
    <input type="number" name="stok" value="<?php echo $row['stok']?>">

    <button name="update">Update</button>

</form>

</div>