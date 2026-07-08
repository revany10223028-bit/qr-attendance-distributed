<?php
require_once "../../auth-service/middleware/AuthMiddleware.php";
?>

<!DOCTYPE html>
<html>

<head>

<title>Tambah User</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<div class="card">

<div class="card-header bg-primary text-white">

Tambah User

</div>

<div class="card-body">

<form
action="../../auth-service/api/tambah-user.php"
method="POST">

<div class="mb-3">

<label>Nama</label>

<input
name="nama"
class="form-control">

</div>

<div class="mb-3">

<label>Email</label>

<input
name="email"
type="email"
class="form-control">

</div>

<div class="mb-3">

<label>Password</label>

<input
name="password"
class="form-control">

</div>

<div class="mb-3">

<label>Role</label>

<select
name="role_id"
class="form-control">

<option value="1">

Admin

</option>

<option value="2">

Dosen

</option>

<option value="3">

Mahasiswa

</option>

</select>

</div>

<button
class="btn btn-success">

Simpan

</button>

</form>

</div>

</div>

</div>

</body>

</html>