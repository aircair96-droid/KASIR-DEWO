<?php

include "../../config/auth.php";
include "../../config/koneksi.php";

$nama=$_POST['nama'];
$kategori = 1;
$harga=$_POST['harga'];
$stok=$_POST['stok'];

$gambar="";

if(isset($_FILES['gambar']) && $_FILES['gambar']['error']==0){

    $ext = strtolower(pathinfo($_FILES['gambar']['name'],PATHINFO_EXTENSION));

    $allow = ['jpg','jpeg','png','webp'];

    if(!in_array($ext,$allow)){

        die("Format gambar tidak didukung");

    }

    $gambar = uniqid().".".$ext;

    move_uploaded_file(
        $_FILES['gambar']['tmp_name'],
        "../../assets/uploads/".$gambar
    );
}

$sql = "INSERT INTO produk
(
kategori_id,
nama_produk,
harga,
stok,
gambar
)
VALUES
(
'$kategori',
'$nama',
'$harga',
'$stok',
'$gambar'
)";

if(mysqli_query($conn, $sql)){
    echo "Produk berhasil disimpan";
}else{
    die("Error: ".mysqli_error($conn));
}