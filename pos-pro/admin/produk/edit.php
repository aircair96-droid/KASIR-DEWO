<?php
include "../../config/auth.php";
include "../../config/koneksi.php";

$id = $_GET['id'];

$data = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM produk WHERE id='$id'"));

include "../../layouts/header.php";
include "../../layouts/sidebar.php";
include "../../layouts/navbar.php";
?>

<div class="container-fluid mt-4">

<div class="card shadow">

<div class="card-header">
<h4>Edit Produk</h4>
</div>

<div class="card-body">

<form action="update.php" method="POST" enctype="multipart/form-data">

<input type="hidden" name="id" value="<?= $data['id']; ?>">

<div class="mb-3">
<label>Nama Produk</label>
<input
type="text"
name="nama"
class="form-control"
value="<?= $data['nama_produk']; ?>"
required>
</div>

<div class="mb-3">
<label>Harga</label>
<input
type="number"
name="harga"
class="form-control"
value="<?= $data['harga']; ?>"
required>
</div>

<div class="mb-3">
<label>Stok</label>
<input
type="number"
name="stok"
class="form-control"
value="<?= $data['stok']; ?>"
required>
</div>

<div class="mb-3">

<label>Foto Lama</label><br>

<?php
if($data['gambar']!=""){
?>

<img
src="../../assets/uploads/<?= $data['gambar']; ?>"
width="120">

<?php
}
?>

</div>

<div class="mb-3">

<label>Ganti Foto</label>

<input
type="file"
name="gambar"
class="form-control">

</div>

<button class="btn btn-primary">

Update Produk

</button>

<a href="index.php" class="btn btn-secondary">

Kembali

</a>

</form>

</div>

</div>

</div>

<?php include "../../layouts/footer.php"; ?>