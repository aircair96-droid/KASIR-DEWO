<?php

include "../../config/auth.php";
include "../../config/koneksi.php";

$tgl1 = $_GET['tgl1'] ?? "";
$tgl2 = $_GET['tgl2'] ?? "";

$where = "";

if($tgl1!="" && $tgl2!=""){

    $where="WHERE DATE(created_at)
    BETWEEN '$tgl1'
    AND '$tgl2'";

}

$query=mysqli_query($conn,"
SELECT *
FROM transaksi
$where
ORDER BY id DESC
");

include "../../layouts/header.php";
include "../../layouts/sidebar.php";
include "../../layouts/navbar.php";
?>

<div class="content">

<div class="card shadow">

<div class="card-header">

<h3>Laporan Penjualan</h3>

</div>

<div class="card-body">

<form method="GET">

<div class="row">

<div class="col-md-4">

<input
type="date"
name="tgl1"
class="form-control"
value="<?= $tgl1 ?>">

</div>

<div class="col-md-4">

<input
type="date"
name="tgl2"
class="form-control"
value="<?= $tgl2 ?>">

</div>

<div class="col-md-4">

<button
class="btn btn-primary">

Filter

</button>

<a
href="pdf.php?tgl1=<?= $tgl1 ?>&tgl2=<?= $tgl2 ?>"
class="btn btn-danger">

PDF

</a>

<a
href="excel.php?tgl1=<?= $tgl1 ?>&tgl2=<?= $tgl2 ?>"
class="btn btn-success">

Excel

</a>

</div>

</div>

</form>

<br>

<table class="table table-bordered">

<thead>

<tr>

<th>No</th>

<th>Kode</th>

<th>Tanggal</th>

<th>Total</th>

</tr>

</thead>

<tbody>

<?php

$no=1;

$total=0;

while($d=mysqli_fetch_assoc($query)){

$total+=$d['total'];

?>

<tr>

<td><?= $no++ ?></td>

<td><?= $d['kode_transaksi'] ?></td>

<td><?= $d['created_at'] ?></td>

<td>

Rp <?= number_format($d['total'],0,",",".") ?>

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

Rp <?= number_format($total,0,",",".") ?>

</th>

</tr>

</tfoot>

</table>

</div>

</div>

</div>

<?php

include "../../layouts/footer.php";

?>