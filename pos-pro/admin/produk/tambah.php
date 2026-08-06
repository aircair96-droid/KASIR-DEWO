<?php

include "../../config/auth.php";
include "../../config/koneksi.php";

$kategori=mysqli_query($conn,"SELECT * FROM kategori");

include "../../layouts/header.php";
include "../../layouts/sidebar.php";
include "../../layouts/navbar.php";

?>

<div class="content">

<div class="card">

<div class="card-body">

<h3>Tambah Produk</h3>

<form
action="simpan.php"
method="POST"
enctype="multipart/form-data">

<div class="mb-3">

<label>Nama Produk</label>

<input
type="text"
name="nama"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Harga</label>

<input
type="number"
name="harga"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Stok</label>

<input
type="number"
name="stok"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Foto</label>

<input
type="file"
name="gambar"
class="form-control">

</div>

<button
class="btn btn-primary">

Simpan

</button>

</form>

</div>

</div>

</div>

<?php

include "../../layouts/footer.php";

?>