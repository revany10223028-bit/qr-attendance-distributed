<?php

require_once "../../auth-service/middleware/AuthMiddleware.php";

$json = file_get_contents(
"http://localhost/qr-attendance-distributed/qr-service/api/get-jadwal.php"
);

$jadwal = json_decode($json,true);

?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Generate QR</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<div class="card">

<div class="card-header bg-success text-white">

<h3>Generate QR Code</h3>

</div>

<div class="card-body">

<form
action="../../qr-service/api/generate.php"
method="POST">

<div class="mb-3">

<label>Pilih Jadwal</label>

<select
name="jadwal_id"
class="form-control"
required>

<option value="">-- Pilih Jadwal --</option>

<?php

if(is_array($jadwal)){

foreach($jadwal as $row){

?>

<option value="<?= $row['id']; ?>">

<?= $row['kode_mk']; ?>
-
<?= $row['mata_kuliah']; ?>
-
<?= $row['kelas']; ?>

</option>

<?php

}

}

?>

</select>

</div>

<button
class="btn btn-success">

Generate QR

</button>

<a
href="dashboard-admin.php"
class="btn btn-secondary">

Kembali

</a>

</form>

<?php if(isset($_GET['img'])){ ?>

<hr>

<h4>QR Code Berhasil Dibuat</h4>

<img
src="../../qr-service/qrcode/<?= $_GET['img']; ?>"
width="300">

<br><br>

<a
href="../../qr-service/qrcode/<?= $_GET['img']; ?>"
target="_blank"
class="btn btn-primary">

Lihat QR

</a>

<?php } ?>

</div>

</div>

</div>

</body>

</html>