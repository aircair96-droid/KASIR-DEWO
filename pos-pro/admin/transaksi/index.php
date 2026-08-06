<?php

include "../../config/auth.php";
include "../../config/koneksi.php";

include "../../layouts/header.php";
include "../../layouts/sidebar.php";
include "../../layouts/navbar.php";

$produk = mysqli_query($conn, "SELECT * FROM produk ORDER BY nama_produk ASC");
?>

<div class="container-fluid mt-4">

    <!-- DAFTAR PRODUK -->
    <div class="card shadow mb-4">

        <div class="card-header">
            <h4>Kasir</h4>
        </div>

        <div class="card-body">

            <table class="table table-bordered table-hover align-middle">

                <thead class="table-dark">

                    <tr>
                        <th width="60">No</th>
                        <th width="80">Foto</th>
                        <th>Nama Produk</th>
                        <th width="150">Harga</th>
                        <th width="100">Stok</th>
                        <th width="120">Aksi</th>
                    </tr>

                </thead>

                <tbody>

                    <?php
                    $no = 1;

                    while ($p = mysqli_fetch_assoc($produk)) {
                    ?>

                        <tr>

                            <td><?= $no++ ?></td>

                            <td align="center">

                                <?php
                                if ($p['gambar'] != "" && file_exists("../../assets/uploads/" . $p['gambar'])) {
                                ?>

                                    <img src="../../assets/uploads/<?= $p['gambar']; ?>" width="60">

                                <?php
                                } else {
                                    echo "-";
                                }
                                ?>

                            </td>

                            <td><?= $p['nama_produk']; ?></td>

                            <td>
                                Rp <?= number_format($p['harga'], 0, ",", "."); ?>
                            </td>

                            <td><?= $p['stok']; ?></td>

                            <td>

                                <?php if ($p['stok'] > 0) { ?>

                                    <a href="cart_add.php?id=<?= $p['id']; ?>"
                                        class="btn btn-success btn-sm">
                                        Tambah
                                    </a>

                                <?php } else { ?>

                                    <button class="btn btn-secondary btn-sm" disabled>
                                        Habis
                                    </button>

                                <?php } ?>

                            </td>

                        </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

    <!-- KERANJANG -->
    <div class="card shadow">

        <div class="card-header">
            <h4>Keranjang Belanja</h4>
        </div>

        <div class="card-body">

            <table class="table table-bordered">

                <thead class="table-light">

                    <tr>

                        <th>Produk</th>
                        <th width="80">Qty</th>
                        <th width="150">Harga</th>
                        <th width="170">Subtotal</th>
                        <th width="100">Aksi</th>

                    </tr>

                </thead>

                <tbody>

                    <?php

                    $total = 0;

                    if (!empty($_SESSION['cart'])) {

                        foreach ($_SESSION['cart'] as $id => $item) {

                            // Mendukung session lama maupun baru
                            if (is_array($item)) {
                                $qty = isset($item['qty']) ? (int)$item['qty'] : 1;
                            } else {
                                $qty = (int)$item;
                            }

                            $q = mysqli_query($conn, "SELECT * FROM produk WHERE id='$id'");

                            if (mysqli_num_rows($q) == 0) {
                                continue;
                            }

                            $p = mysqli_fetch_assoc($q);

                            $subtotal = $qty * (int)$p['harga'];

                            $total += $subtotal;

                    ?>

                            <tr>

                                <td><?= $p['nama_produk']; ?></td>

                                <td><?= $qty; ?></td>

                                <td>

                                    Rp <?= number_format($p['harga'], 0, ",", "."); ?>

                                </td>

                                <td>

                                    Rp <?= number_format($subtotal, 0, ",", "."); ?>

                                </td>

                                <td>

                                    <a href="cart_delete.php?id=<?= $id; ?>"
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('Hapus dari keranjang?')">

                                        Hapus

                                    </a>

                                </td>

                            </tr>

                    <?php

                        }

                    } else {

                    ?>

                        <tr>

                            <td colspan="5" class="text-center">

                                Keranjang masih kosong.

                            </td>

                        </tr>

                    <?php } ?>

                </tbody>

                <tfoot>

                    <tr>

                        <th colspan="3">

                            Total Belanja

                        </th>

                        <th>

                            Rp <?= number_format($total, 0, ",", "."); ?>

                        </th>

                        <th></th>

                    </tr>

                </tfoot>

            </table>

            <?php if ($total > 0) { ?>

                <a href="checkout.php" class="btn btn-primary">

                    Lanjut Checkout

                </a>

                <a href="reset_cart.php" class="btn btn-secondary">

                    Kosongkan Keranjang

                </a>

            <?php } ?>

        </div>

    </div>

</div>

<?php
include "../../layouts/footer.php";
?>