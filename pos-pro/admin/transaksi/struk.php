<?php

include "../../config/auth.php";
include "../../config/koneksi.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$q = mysqli_query($conn,"
SELECT
transaksi.*,
users.nama
FROM transaksi
JOIN users
ON transaksi.user_id=users.id
WHERE transaksi.id='$id'
");

$trx = mysqli_fetch_assoc($q);

if(!$trx){

die("Transaksi tidak ditemukan");

}

$detail = mysqli_query($conn,"
SELECT
detail_transaksi.*,
produk.nama_produk
FROM detail_transaksi
JOIN produk
ON detail_transaksi.produk_id=produk.id
WHERE transaksi_id='$id'
");

?>
<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">

<title>Struk</title>

<style>

body{

font-family:Courier New;

width:300px;

margin:auto;

}

h3{

text-align:center;

margin:0;

}

table{

width:100%;

font-size:12px;

border-collapse:collapse;

}

td{

padding:2px;

}

hr{

border-top:dashed 1px black;

}

.center{

text-align:center;

}

.right{

text-align:right;

}

@media print{

button{

display:none;

}

}

</style>

</head>

<body>

<h3>KASIR DEWO</h3>

<p class="center">

Jl. Contoh No.1

<br>

08123456789

</p>

<hr>

Kode :

<?= $trx['kode_transaksi']; ?>

<br>

Tanggal :

<?= $trx['created_at']; ?>

<br>

Kasir :

<?= htmlspecialchars($trx['nama']); ?>

<hr>

<table>

<?php

while($d=mysqli_fetch_assoc($detail)){

?>

<tr>

<td colspan="2">

<?= htmlspecialchars($d['nama_produk']); ?>

</td>

</tr>

<tr>

<td>

<?= $d['qty']; ?>

x

<?= number_format($d['harga'],0,",","."); ?>

</td>

<td class="right">

<?= number_format($d['subtotal'],0,",","."); ?>

</td>

</tr>

<?php

}

?>

</table>

<hr>

<table>

<tr>

<td>Total</td>

<td class="right">

Rp <?= number_format($trx['total'],0,",","."); ?>

</td>

</tr>

<tr>

<td>Bayar</td>

<td class="right">

Rp <?= number_format($trx['bayar'],0,",","."); ?>

</td>

</tr>

<tr>

<td>Kembali</td>

<td class="right">

Rp <?= number_format($trx['kembalian'],0,",","."); ?>

</td>

</tr>

</table>

<hr>

<p class="center">

Terima Kasih

<br>

Selamat Berbelanja

</p>

<div class="center">

<button onclick="window.print()">

🖨 Cetak Struk

</button>

</div>

<script>

window.onload=function(){

window.print();

}

</script>

</body>

</html>