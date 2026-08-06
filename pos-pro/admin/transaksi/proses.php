<?php
session_start();

include "../../config/auth.php";
include "../../config/koneksi.php";

if (!isset($_SESSION['cart']) || count($_SESSION['cart']) == 0) {
    header("Location:index.php");
    exit;
}

$total = (int)$_POST['total'];
$bayar = (int)$_POST['bayar'];

if ($bayar < $total) {
    echo "<script>
        alert('Nominal pembayaran kurang');
        history.back();
    </script>";
    exit;
}

$kembalian = $bayar - $total;
$user_id = $_SESSION['id'];

mysqli_begin_transaction($conn);

try {

    // Membuat kode transaksi
    $tanggal = date("Ymd");

    $q = mysqli_query($conn, "SELECT id FROM transaksi ORDER BY id DESC LIMIT 1");

    if (mysqli_num_rows($q) > 0) {
        $d = mysqli_fetch_assoc($q);
        $urut = $d['id'] + 1;
    } else {
        $urut = 1;
    }

    $kode = "TRX".$tanggal.str_pad($urut,4,"0",STR_PAD_LEFT);

    // Simpan transaksi utama
    $insert = mysqli_query($conn,"
        INSERT INTO transaksi
        (
            kode_transaksi,
            user_id,
            total,
            bayar,
            kembalian
        )
        VALUES
        (
            '$kode',
            '$user_id',
            '$total',
            '$bayar',
            '$kembalian'
        )
    ");

    if(!$insert){
        throw new Exception(mysqli_error($conn));
    }

    $id_transaksi = mysqli_insert_id($conn);

    // Simpan detail transaksi
    foreach($_SESSION['cart'] as $id_produk => $qty){

        // Support session lama & baru
        if(is_array($qty)){
            $qty = isset($qty['qty']) ? (int)$qty['qty'] : 1;
        }else{
            $qty = (int)$qty;
        }

        $id_produk = (int)$id_produk;

        $produk = mysqli_query($conn,"
            SELECT *
            FROM produk
            WHERE id='$id_produk'
            LIMIT 1
        ");

        if(!$produk){
            throw new Exception(mysqli_error($conn));
        }

        $p = mysqli_fetch_assoc($produk);

        if(!$p){
            throw new Exception("Produk tidak ditemukan.");
        }

        // Validasi stok
        if((int)$p['stok'] < $qty){
            throw new Exception(
                "Stok ".$p['nama_produk'].
                " tidak mencukupi. Stok tersedia ".$p['stok'].
                ", Qty ".$qty
            );
        }

        $harga = (int)$p['harga'];
        $subtotal = $harga * $qty;

        // Simpan detail transaksi
        $detail = mysqli_query($conn,"
            INSERT INTO detail_transaksi
            (
                transaksi_id,
                produk_id,
                qty,
                harga,
                subtotal
            )
            VALUES
            (
                '$id_transaksi',
                '$id_produk',
                '$qty',
                '$harga',
                '$subtotal'
            )
        ");

        if(!$detail){
            throw new Exception(mysqli_error($conn));
        }

        // Kurangi stok
        $stokBaru = (int)$p['stok'] - $qty;

        $update = mysqli_query($conn,"
            UPDATE produk
            SET stok='$stokBaru'
            WHERE id='$id_produk'
        ");

        if(!$update){
            throw new Exception(mysqli_error($conn));
        }

    }

    mysqli_commit($conn);

    unset($_SESSION['cart']);

    header("Location:struk.php?id=".$id_transaksi);
    exit;

}catch(Exception $e){

    mysqli_rollback($conn);

    echo "<script>
        alert('Transaksi gagal : ".addslashes($e->getMessage())."');
        window.location='index.php';
    </script>";

}