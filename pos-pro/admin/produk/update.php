<?php
include "../../config/auth.php";
include "../../config/koneksi.php";

$id=$_POST['id'];
$nama=$_POST['nama'];
$harga=$_POST['harga'];
$stok=$_POST['stok'];

$data=mysqli_fetch_assoc(
mysqli_query($conn,"SELECT * FROM produk WHERE id='$id'")
);

$gambar=$data['gambar'];

if(isset($_FILES['gambar']) && $_FILES['gambar']['error']==0){

    if($gambar!="" && file_exists("../../assets/uploads/".$gambar)){
        unlink("../../assets/uploads/".$gambar);
    }

    $ext=strtolower(pathinfo($_FILES['gambar']['name'],PATHINFO_EXTENSION));

    $gambar=uniqid().".".$ext;

    move_uploaded_file(
        $_FILES['gambar']['tmp_name'],
        "../../assets/uploads/".$gambar
    );
}

mysqli_query($conn,"
UPDATE produk SET

nama_produk='$nama',
harga='$harga',
stok='$stok',
gambar='$gambar'

WHERE id='$id'
");

header("Location:index.php");
exit;