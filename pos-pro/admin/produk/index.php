<?php
include "../../config/auth.php";
include "../../config/koneksi.php";

$data = mysqli_query($conn,"
SELECT *
FROM produk
ORDER BY id DESC
");

include "../../layouts/header.php";
include "../../layouts/sidebar.php";
include "../../layouts/navbar.php";
?>

<div class="container-fluid mt-4">

<div class="card shadow border-0">

<div class="card-header bg-white d-flex justify-content-between align-items-center">

<h3 class="mb-0">
<i class="bi bi-box"></i>
Data Produk
</h3>

<a href="tambah.php" class="btn btn-primary">
<i class="bi bi-plus-circle"></i>
Tambah Produk
</a>

</div>

<div class="card-body">

<div class="table-responsive">

<table class="table table-hover table-bordered align-middle">

<thead class="table-dark">

<tr>

<th width="60">No</th>

<th width="90">Foto</th>

<th>Nama Produk</th>

<th width="150">Harga</th>

<th width="100">Stok</th>

<th width="180">Aksi</th>

</tr>

</thead>

<tbody>

<?php

$no=1;

while($row=mysqli_fetch_assoc($data)){

?>

<tr>

<td><?= $no++; ?></td>

<td align="center">

<?php

if($row['gambar']!=""){

?>

<img
src="../../assets/uploads/<?= $row['gambar']; ?>"
width="70"
class="img-thumbnail">

<?php

}else{

echo "-";

}

?>

</td>

<td>

<strong>

<?= htmlspecialchars($row['nama_produk']); ?>

</strong>

</td>

<td>

Rp <?= number_format($row['harga'],0,",","."); ?>

</td>

<td>

<span class="badge bg-success">

<?= $row['stok']; ?>

</span>

</td>

<td>

<a
href="edit.php?id=<?= $row['id']; ?>"
class="btn btn-warning btn-sm">

<i class="bi bi-pencil-square"></i>

Edit

</a>

<a
href="hapus.php?id=<?= $row['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Yakin ingin menghapus produk ini?')">

<i class="bi bi-trash"></i>

Hapus

</a>

</td>

</tr>

<?php

}

?>

<?php

if(mysqli_num_rows($data)==0){

?>

<tr>

<td colspan="6" class="text-center">

Belum ada data produk.

</td>

</tr>

<?php

}

?>

</tbody>

</table>

</div>

</div>

</div>

</div>

<?php
include "../../layouts/footer.php";
?>