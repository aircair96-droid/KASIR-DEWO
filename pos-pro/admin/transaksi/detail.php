<?php

include "../../config/auth.php";
include "../../config/koneksi.php";

$id=(int)$_GET['id'];

$q=mysqli_query($conn,"
SELECT *
FROM transaksi
WHERE id='$id'
");

$trx=mysqli_fetch_assoc($q);

$detail=mysqli_query($conn,"
SELECT
detail_transaksi.*,
produk.nama_produk
FROM detail_transaksi
JOIN produk
ON detail_transaksi.produk_id=produk.id
WHERE transaksi_id='$id'
");

include "../../layouts/header.php";
include "../../layouts/sidebar.php";
include "../../layouts/navbar.php";

?>

<div class="content">

<div class="card shadow">

<div class="card-header bg-success text-white">

<h4>

Detail Transaksi

</h4>

</div>

<div class="card-body">

<table class="table">

<thead>

<tr>

<th>Produk</th>

<th>Qty</th>

<th>Harga</th>

<th>Subtotal</th>

</tr>

</thead>

<tbody>

<?php

while($d=mysqli_fetch_assoc($detail)){

?>

<tr>

<td><?= htmlspecialchars($d['nama_produk']) ?></td>

<td><?= $d['qty'] ?></td>

<td>

Rp <?= number_format($d['harga'],0,",",".") ?>

</td>

<td>

Rp <?= number_format($d['subtotal'],0,",",".") ?>

</td>

</tr>

<?php } ?>

</tbody>

<tfoot>

<tr>

<th colspan="3">

TOTAL

</th>

<th>

Rp <?= number_format($trx['total'],0,",",".") ?>

</th>

</tr>

</tfoot>

</table>

<a

href="riwayat.php"

class="btn btn-secondary">

Kembali

</a>

</div>

</div>

</div>

<?php

include "../../layouts/footer.php";

?>