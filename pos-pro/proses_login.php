<?php

session_start();

include "config/koneksi.php";

$username = trim($_POST['username']);
$password = $_POST['password'];

$stmt = mysqli_prepare($conn,"SELECT * FROM users WHERE username=?");

mysqli_stmt_bind_param($stmt,"s",$username);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$user = mysqli_fetch_assoc($result);

if($user){

if(password_verify($password,$user['password'])){

$_SESSION['login']=true;

$_SESSION['id']=$user['id'];

$_SESSION['nama']=$user['nama'];

$_SESSION['role']=$user['role'];

header("Location: admin/dashboard.php");

exit;

}

}

header("Location: login.php?error=1");