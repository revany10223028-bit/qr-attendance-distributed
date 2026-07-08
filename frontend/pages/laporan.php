<?php

require_once "../../auth-service/middleware/AuthMiddleware.php";

$laporan = json_decode(@file_get_contents(
"http://localhost/qr-attendance-distributed/qr-service/api/laporan.php"
), true);

$users = json_decode(@file_get_contents(
"http://localhost/qr-attendance-distributed/auth-service/api/users.php"
), true);

$userMap = [];

if (is_array($users)) {
    foreach ($users as $u) {
        $userMap[$u['id']] = $u['nama'];
    }
}

if (!is_array($laporan)) {
    $laporan = [];
}

?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Laporan Absensi</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>Laporan Absensi</h2>

<a href="dashboard-admin.php" class="btn btn-secondary mb-3">
Kembali
</a>

<table class="table table-bordered table-striped">

<thead class="table-dark">

<tr>

<th>No</th>
<th>Mahasiswa</th>
<th>Mata Kuliah</th>
<th>Kelas</th>
<th>Scan</th>
<th>Status</th>

</tr>

</thead>

<tbody>

<?php

if(count($laporan) > 0){

$no = 1;

foreach($laporan as $row){

?>

<tr>

<td><?= $no++; ?></td>

<td><?= htmlspecialchars($userMap[$row['user_id']] ?? '-'); ?></td>

<td><?= htmlspecialchars($row['mata_kuliah']); ?></td>

<td><?= htmlspecialchars($row['kelas']); ?></td>

<td><?= htmlspecialchars($row['scan_time']); ?></td>

<td>

<?php

if($row['status'] == "Hadir"){

    echo "<span class='badge bg-success'>Hadir</span>";

}elseif($row['status'] == "Terlambat"){

    echo "<span class='badge bg-warning'>Terlambat</span>";

}else{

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

<td colspan="6" class="text-center">
Belum ada data absensi.
</td>

</tr>

<?php

}

?>

</tbody>

</table>

</div>

</body>

</html>