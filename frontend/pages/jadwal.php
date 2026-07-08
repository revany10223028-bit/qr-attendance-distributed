<?php

$json = file_get_contents(
"http://localhost/qr-attendance-distributed/qr-service/api/get-jadwal.php"
);

$data = json_decode($json,true);

?>

<!DOCTYPE html>

<html>

<head>

<title>Data Jadwal</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>Data Jadwal</h2>

<a
href="tambah-jadwal.php"
class="btn btn-primary mb-3">

Tambah Jadwal

</a>

<table class="table table-bordered table-hover">

<tr class="table-primary">

<th>No</th>

<th>Kode</th>

<th>Mata Kuliah</th>

<th>Kelas</th>

<th>Dosen</th>

<th>Tanggal</th>

<th>Jam</th>

<th>Aksi</th>

</tr>

<?php

$no=1;

foreach($data as $row){

?>

<tr>

<td><?= $no++ ?></td>

<td><?= $row['kode_mk'] ?></td>

<td><?= $row['mata_kuliah'] ?></td>

<td><?= $row['kelas'] ?></td>

<td><?= $row['dosen'] ?></td>

<td><?= $row['tanggal'] ?></td>

<td>

<?= $row['jam_mulai'] ?>

-

<?= $row['jam_selesai'] ?>

</td>

<td>

<form
action="generate.php"
method="POST">

<input
type="hidden"
name="jadwal_id"
value="<?= $row['id'] ?>">

<button
class="btn btn-success btn-sm">

Generate QR

</button>

</form>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>

</html>