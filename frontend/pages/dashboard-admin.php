<?php

require_once "../../auth-service/middleware/AuthMiddleware.php";

$user = json_decode(@file_get_contents(
"http://localhost/qr-attendance-distributed/auth-service/api/users.php"
), true);

$jadwal = json_decode(@file_get_contents(
"http://localhost/qr-attendance-distributed/qr-service/api/get-jadwal.php"
), true);

$qr = json_decode(@file_get_contents(
"http://localhost/qr-attendance-distributed/qr-service/api/get-qr.php"
), true);

$laporan = json_decode(@file_get_contents(
"http://localhost/qr-attendance-distributed/qr-service/api/laporan.php"
), true);

$jumlahUser = is_array($user) ? count($user) : 0;
$jumlahJadwal = is_array($jadwal) ? count($jadwal) : 0;
$jumlahQR = is_array($qr) ? count($qr) : 0;
$jumlahAbsen = is_array($laporan) ? count($laporan) : 0;

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Dashboard Admin</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>

body{
    background:#f4f6f9;
}

.sidebar{
    background:#0d6efd;
    min-height:100vh;
    color:white;
}

.sidebar a{
    color:white;
    text-decoration:none;
    display:block;
    padding:12px;
    border-radius:8px;
    margin-bottom:5px;
}

.sidebar a:hover{
    background:white;
    color:#0d6efd;
}

.card-dashboard{
    border:none;
    border-radius:15px;
    box-shadow:0 3px 10px rgba(0,0,0,.1);
}

</style>

</head>

<body>

<div class="container-fluid">

<div class="row">

<div class="col-md-2 sidebar p-3">

<h4 class="text-center">
QR Attendance
</h4>

<hr>

<a href="dashboard-admin.php">
<i class="bi bi-speedometer2"></i>
Dashboard
</a>

<a href="users.php">
<i class="bi bi-people-fill"></i>
Kelola User
</a>

<a href="jadwal.php">
<i class="bi bi-calendar-event"></i>
Kelola Jadwal
</a>

<a href="generate.php">
<i class="bi bi-qr-code"></i>
Generate QR
</a>

<a href="laporan.php">
<i class="bi bi-file-earmark-bar-graph"></i>
Laporan
</a>

<a href="../../auth-service/api/logout.php">
<i class="bi bi-box-arrow-right"></i>
Logout
</a>

</div>

<div class="col-md-10">

<nav class="navbar navbar-light bg-white shadow-sm">

<div class="container-fluid">

<h4>Dashboard Admin</h4>

<div>

Selamat Datang,

<b><?= $_SESSION['nama']; ?></b>

</div>

</div>

</nav>

<div class="container mt-4">

<div class="row">

<div class="col-md-3">

<div class="card card-dashboard text-center">

<div class="card-body">

<h1>👥</h1>

<h4><?= $jumlahUser ?></h4>

<p>Total User</p>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card card-dashboard text-center">

<div class="card-body">

<h1>📚</h1>

<h4><?= $jumlahJadwal ?></h4>

<p>Total Jadwal</p>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card card-dashboard text-center">

<div class="card-body">

<h1>📱</h1>

<h4><?= $jumlahQR ?></h4>

<p>QR Aktif</p>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card card-dashboard text-center">

<div class="card-body">

<h1>✅</h1>

<h4><?= $jumlahAbsen ?></h4>

<p>Total Absensi</p>

</div>

</div>

</div>

</div>

<?php

require_once "../../auth-service/middleware/AuthMiddleware.php";

$user = json_decode(@file_get_contents(
"http://localhost/qr-attendance-distributed/auth-service/api/users.php"
), true);

$jadwal = json_decode(@file_get_contents(
"http://localhost/qr-attendance-distributed/qr-service/api/get-jadwal.php"
), true);

$qr = json_decode(@file_get_contents(
"http://localhost/qr-attendance-distributed/qr-service/api/get-qr.php"
), true);

$laporan = json_decode(@file_get_contents(
"http://localhost/qr-attendance-distributed/qr-service/api/laporan.php"
), true);

$jumlahUser = is_array($user) ? count($user) : 0;
$jumlahJadwal = is_array($jadwal) ? count($jadwal) : 0;
$jumlahQR = is_array($qr) ? count($qr) : 0;
$jumlahAbsen = is_array($laporan) ? count($laporan) : 0;

?>
