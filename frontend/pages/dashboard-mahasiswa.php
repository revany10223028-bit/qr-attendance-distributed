<?php

require_once "../../auth-service/middleware/AuthMiddleware.php";

?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Dashboard Mahasiswa</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<div class="card">

<div class="card-header bg-success text-white">

Dashboard Mahasiswa

</div>

<div class="card-body">

<h4>

Selamat Datang,

<?= $_SESSION['nama']; ?>

</h4>

<hr>

<a
href="scan.php"
class="btn btn-success">

Scan QR

</a>

<a
href="riwayat.php"
class="btn btn-primary">

Riwayat Absensi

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