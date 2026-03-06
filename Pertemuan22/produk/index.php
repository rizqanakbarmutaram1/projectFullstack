<?php
include "../config/koneksi.php";

$data = mysqli_query($conn,"SELECT * FROM produk");

?>

<link rel="stylesheet" href="../css/style.css">

<div class="container">

<h2>Data Produk</h2>

<a href="tambah.php">Tambah Produk</a>

<br><br>

<table>

<tr>
    <th>No</th>
    <th>Produk</th>
    <th>Harga</th>
    <th>Stok</th>
    <th>Aksi</th>
</tr>

    <?php
$no=1;
while($row=mysqli_fetch_assoc($data)){
    ?>

    <tr>

    <td><?php echo $no++ ?></td>
    <td><?php echo $row['nama_produk'] ?></td>
    <td><?php echo $row['harga'] ?></td>
    <td><?php echo $row['stok'] ?></td>

    <td>

    <a href="edit.php?id=<?php echo $row['id'] ?>">Edit</a>

    |

    <a href="hapus.php?id=<?php echo $row['id'] ?>">Hapus</a>

    </td>

    </tr>

    <?php } ?>

</table>

</div>