<?php
session_start();

if(isset($_SESSION['login'])){
    header("Location: admin/dashboard.php");
    exit;
}

include "layouts/header.php";
?>

<div class="container">

<div class="row justify-content-center mt-5">

<div class="col-md-4">

<div class="card shadow-lg">

<div class="card-body p-4">

<h3 class="text-center mb-4">

<i class="bi bi-shop"></i>

KASIR DEWO

</h3>

<form action="proses_login.php" method="POST">

<div class="mb-3">

<label>Username</label>

<input
type="text"
name="username"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Password</label>

<input
type="password"
name="password"
class="form-control"
required>

</div>

<button
class="btn btn-primary w-100">

Login

</button>

</form>

</div>

</div>

</div>

</div>

</div>

</body>

</html>