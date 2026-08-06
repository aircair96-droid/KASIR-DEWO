<?php
include "../config/auth.php";
include "../config/koneksi.php";

// Statistik Dashboard
$totalProduk = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM produk"))['total'];
$totalKategori = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM kategori"))['total'];
$totalUser = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM users"))['total'];
$totalTransaksi = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM transaksi"))['total'];
$totalPendapatan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT IFNULL(SUM(total),0) AS total FROM transaksi"))['total'];

// Data Grafik
$chart = mysqli_query($conn, "
SELECT DATE(created_at) AS tanggal,
SUM(total) AS total
FROM transaksi
GROUP BY DATE(created_at)
ORDER BY DATE(created_at) ASC
LIMIT 7
");

$label = [];
$data = [];

while($row = mysqli_fetch_assoc($chart)){
    $label[] = $row['tanggal'];
    $data[] = (int)$row['total'];
}

include "../layouts/header.php";
include "../layouts/sidebar.php";
include "../layouts/navbar.php";
?>

<div class="container-fluid mt-4">

    <div class="row">

        <div class="col-md-3 mb-3">
            <div class="card shadow border-0">
                <div class="card-body">
                    <h6>Total Produk</h6>
                    <h2><?= $totalProduk ?></h2>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card shadow border-0">
                <div class="card-body">
                    <h6>Total Kategori</h6>
                    <h2><?= $totalKategori ?></h2>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card shadow border-0">
                <div class="card-body">
                    <h6>Total Transaksi</h6>
                    <h2><?= $totalTransaksi ?></h2>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card shadow border-0">
                <div class="card-body">
                    <h6>Total Pendapatan</h6>
                    <h2>Rp <?= number_format($totalPendapatan,0,",",".") ?></h2>
                </div>
            </div>
        </div>

    </div>

    <div class="card shadow border-0 mt-3">

        <div class="card-header bg-white">

            <h4>Grafik Penjualan</h4>

        </div>

        <div class="card-body">

            <canvas id="grafikPenjualan" height="100"></canvas>

        </div>

    </div>

</div>

<?php
include "../layouts/footer.php";
?>

<script>

const ctx = document.getElementById('grafikPenjualan');

new Chart(ctx,{
    type:'line',
    data:{
        labels: <?= json_encode($label) ?>,
        datasets:[{
            label:'Penjualan',
            data: <?= json_encode($data) ?>,
            borderWidth:3,
            fill:false,
            tension:0.3
        }]
    },
    options:{
        responsive:true,
        plugins:{
            legend:{
                display:true
            }
        },
        scales:{
            y:{
                beginAtZero:true
            }
        }
    }
});

</script>