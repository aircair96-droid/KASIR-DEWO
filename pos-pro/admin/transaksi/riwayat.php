<?php

include "../../config/auth.php";
include "../../config/koneksi.php";

$data=mysqli_query($conn,"
SELECT
transaksi.*,
users.nama
FROM transaksi
JOIN users
ON transaksi.user_id=users.id
ORDER BY transaksi.id DESC
");

include "../../layouts/header.php";
include "../../layouts/sidebar.php";
include "../../layouts/navbar.php";

?>

<div class="content">

<div class="card shadow">

<div class="card-header bg-primary text-white">

<h4 class="mb-0">

Riwayat Transaksi

</h4>

</div>

<div class="card-body">

<table class="table table-bordered table-hover" id="myTable">

<thead>

<tr>

<th>No</th>

<th>Kode</th>

<th>Tanggal</th>

<th>Kasir</th>

<th>Total</th>

<th>Aksi</th>

</tr>

</thead>

<tbody>

<?php

$no=1;

while($r=mysqli_fetch_assoc($data)){

?>

<tr>

<td><?= $no++ ?></td>

<td><?= $r['kode_transaksi'] ?></td>

<td><?= $r['created_at'] ?></td>

<td><?= htmlspecialchars($r['nama']) ?></td>

<td>

Rp <?= number_format($r['total'],0,",",".") ?>

</td>

<td>

<a

href="detail.php?id=<?= $r['id'] ?>"

class="btn btn-primary btn-sm">

Detail

</a>

<a

href="struk.php?id=<?= $r['id'] ?>"

class="btn btn-success btn-sm">

Print

</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>

<script>

$(document).ready(function(){

$('#myTable').DataTable();

});

</script>

<?php

include "../../layouts/footer.php";

?>