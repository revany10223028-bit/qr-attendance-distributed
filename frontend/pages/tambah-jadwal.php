<?php
require_once "../../auth-service/middleware/AuthMiddleware.php";
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Tambah Jadwal</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<div class="card">

<div class="card-header bg-success text-white">

<h3>Tambah Jadwal</h3>

</div>

<div class="card-body">

<form
action="../../qr-service/api/tambah-jadwal.php"
method="POST">

<div class="mb-3">

<label>Kode Mata Kuliah</label>

<input
type="text"
name="kode_mk"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Mata Kuliah</label>

<input
type="text"
name="mata_kuliah"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Kelas</label>

<input
type="text"
name="kelas"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Dosen</label>

<input
type="text"
name="dosen"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Tanggal</label>

<input
type="date"
name="tanggal"
class="form-control"
required>

</div>

<div class="row">

<div class="col">

<label>Jam Mulai</label>

<input
type="time"
name="jam_mulai"
class="form-control"
required>

</div>

<div class="col">

<label>Jam Selesai</label>

<input
type="time"
name="jam_selesai"
class="form-control"
required>

</div>

</div>

<br>

<button
class="btn btn-success">

Simpan

</button>

<a
href="jadwal.php"
class="btn btn-secondary">

Kembali

</a>

</form>

</div>

</div>

</div>

</body>

</html>