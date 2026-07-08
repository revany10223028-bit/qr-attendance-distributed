<?php

require_once "../../auth-service/middleware/AuthMiddleware.php";

$url = "http://localhost/qr-attendance-distributed/qr-service/api/riwayat.php";

require_once "../../qr-service/config/Database.php";
require_once "../../qr-service/models/Attendance.php";

$db = new Database();
$conn = $db->connect();

$attendance = new Attendance($conn);

$data = $attendance->riwayat($_SESSION['id']);

    if (!is_array($data)) {
        $data = [];
    }

?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Riwayat Absensi</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<div class="card">

<div class="card-header bg-primary text-white">

<h3>Riwayat Absensi</h3>

</div>

<div class="card-body">

<?php if(isset($_SESSION['success'])){ ?>

<div class="alert alert-success">

<?= $_SESSION['success']; ?>

</div>

<?php unset($_SESSION['success']); } ?>

<a href="dashboard-mahasiswa.php" class="btn btn-secondary mb-3">
Kembali
</a>

<table class="table table-bordered table-striped">

<thead class="table-dark">

<tr>

<th>No</th>
<th>Mata Kuliah</th>
<th>Kelas</th>
<th>Waktu Scan</th>
<th>Status</th>

</tr>

</thead>

<tbody>

<?php

if(count($data)>0){

$no = 1;

foreach($data as $row){

?>

<tr>

<td><?= $no++; ?></td>

<td><?= htmlspecialchars($row['mata_kuliah']); ?></td>

<td><?= htmlspecialchars($row['kelas']); ?></td>

<td><?= htmlspecialchars($row['scan_time']); ?></td>

<td>

<?php

switch($row['status']){

case "Hadir":
echo "<span class='badge bg-success'>Hadir</span>";
break;

case "Terlambat":
echo "<span class='badge bg-warning'>Terlambat</span>";
break;

default:
echo "<span class='badge bg-danger'>Tidak Hadir</span>";

}

?>

</td>

</tr>

<?php

}

}else{

?>

<tr>

<td colspan="5" class="text-center">

Belum ada data absensi.

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>

</body>

</html>