<?php
session_start();

include "../../config/auth.php";
include "../../config/koneksi.php";

if (!isset($_SESSION['cart']) || count($_SESSION['cart']) == 0) {
    header("Location:index.php");
    exit;
}

$total = 0;
$items = [];

foreach ($_SESSION['cart'] as $id => $qty) {

    // Support format lama maupun baru
    if (is_array($qty)) {
        $qty = isset($qty['qty']) ? (int)$qty['qty'] : 1;
    } else {
        $qty = (int)$qty;
    }

    $id = (int)$id;

    $q = mysqli_query($conn, "SELECT * FROM produk WHERE id='$id'");

    if (!$q || mysqli_num_rows($q) == 0) {
        continue;
    }

    $p = mysqli_fetch_assoc($q);

    $subtotal = $qty * $p['harga'];

    $total += $subtotal;

    $items[] = [
        'id' => $p['id'],
        'nama' => $p['nama_produk'],
        'harga' => $p['harga'],
        'qty' => $qty,
        'subtotal' => $subtotal
    ];
}

include "../../layouts/header.php";
include "../../layouts/sidebar.php";
include "../../layouts/navbar.php";
?>

<div class="container-fluid mt-4">

<div class="row justify-content-center">

<div class="col-lg-8">

<div class="card shadow">

<div class="card-header bg-success text-white">

<h4 class="mb-0">
Checkout
</h4>

</div>

<div class="card-body">

<table class="table table-bordered">

<thead>

<tr>
<th>Produk</th>
<th>Harga</th>
<th>Qty</th>
<th>Subtotal</th>
</tr>

</thead>

<tbody>

<?php if(count($items)>0){ ?>

<?php foreach($items as $item){ ?>

<tr>

<td><?= htmlspecialchars($item['nama']) ?></td>

<td>
Rp <?= number_format($item['harga'],0,",",".") ?>
</td>

<td>
<?= $item['qty'] ?>
</td>

<td>
Rp <?= number_format($item['subtotal'],0,",",".") ?>
</td>

</tr>

<?php } ?>

<?php }else{ ?>

<tr>
<td colspan="4" class="text-center">
Keranjang kosong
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

<form action="proses.php" method="POST">

<input
type="hidden"
name="total"
value="<?= $total ?>">

<div class="mb-3">

<label>Total Belanja</label>

<input
type="text"
class="form-control"
value="Rp <?= number_format($total,0,",",".") ?>"
readonly>

</div>

<div class="mb-3">

<label>Nominal Bayar</label>

<input
type="number"
name="bayar"
id="bayar"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Kembalian</label>

<input
type="text"
id="kembalian"
class="form-control"
readonly>

</div>

<button
type="submit"
class="btn btn-success w-100"
id="btnSimpan"
disabled>

Simpan Transaksi

</button>

</form>

</div>

</div>

</div>

</div>

</div>

<script>

let total = <?= $total ?>;

const bayar = document.getElementById("bayar");
const kembali = document.getElementById("kembalian");
const tombol = document.getElementById("btnSimpan");

function hitung(){

let uang = parseInt(bayar.value) || 0;

let hasil = uang - total;

if(hasil < 0){

kembali.value = "Uang Kurang";

tombol.disabled = true;

}else{

kembali.value = "Rp " + hasil.toLocaleString('id-ID');

tombol.disabled = false;

}

}

bayar.addEventListener("keyup", hitung);
bayar.addEventListener("change", hitung);

</script>

<?php
include "../../layouts/footer.php";
?>