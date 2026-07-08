<?php

require_once "../../auth-service/middleware/AuthMiddleware.php";

?>

<!DOCTYPE html>

<html>

<head>

<title>Dashboard Dosen</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<div class="card">

<div class="card-header bg-primary text-white">

Dashboard Dosen

</div>

<div class="card-body">

<h4>

Selamat datang,

<?= $_SESSION['nama']; ?>

</h4>

<hr>

<a
href="laporan.php"
class="btn btn-success">

Lihat Absensi

</a>

<a
href="../../auth-service/api/logout.php"
class="btn btn-danger">

Logout

</a>

</div>

</div>

</div>

</body>

</html>