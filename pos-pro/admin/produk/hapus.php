<?php

include "../../config/auth.php";
include "../../config/koneksi.php";

$id=$_GET['id'];

$data=mysqli_fetch_assoc(
mysqli_query($conn,"SELECT * FROM produk WHERE id='$id'")
);

if($data['gambar']!=""){

$file="../../assets/uploads/".$data['gambar'];

if(file_exists($file)){

unlink($file);

}

}

mysqli_query($conn,"DELETE FROM produk WHERE id='$id'");

header("Location:index.php");
exit;