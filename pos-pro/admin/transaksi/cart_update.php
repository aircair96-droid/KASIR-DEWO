<?php

include "../../config/auth.php";
include "../../config/koneksi.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$aksi = $_GET['aksi'] ?? '';

if(!isset($_SESSION['cart'][$id])){
    header("Location:index.php");
    exit;
}

$q = mysqli_query($conn,"SELECT stok FROM produk WHERE id='$id'");
$data = mysqli_fetch_assoc($q);

if($aksi=="tambah"){

    if($_SESSION['cart'][$id] < $data['stok']){

        $_SESSION['cart'][$id]++;

    }

}

if($aksi=="kurang"){

    $_SESSION['cart'][$id]--;

    if($_SESSION['cart'][$id]<=0){

        unset($_SESSION['cart'][$id]);

    }

}

header("Location:index.php");
exit;