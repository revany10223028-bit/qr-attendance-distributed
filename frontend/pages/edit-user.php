<?php

require_once "../../auth-service/middleware/AuthMiddleware.php";

$id = $_GET['id'];

$json = file_get_contents(
"http://localhost/qr-attendance-distributed/auth-service/api/user.php?id=".$id
);

$user = json_decode($json, true);

?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Edit User</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

<div class="card">

<div class="card-header bg-warning">

Edit User

</div>

<div class="card-body">

<form
action="../../auth-service/api/update-user.php?id=<?= $id ?>"
method="POST">

<div class="mb-3">

<label>Nama</label>

<input
type="text"
name="nama"
class="form-control"
value="<?= $user['nama'] ?>"
required>

</div>

<div class="mb-3">

<label>Email</label>

<input
type="email"
name="email"
class="form-control"
value="<?= $user['email'] ?>"
required>

</div>

<div class="mb-3">

<label>Password</label>

<input
type="text"
name="password"
class="form-control"
value="<?= $user['password'] ?>"
required>

</div>

<div class="mb-3">

<label>Role</label>

<select
name="role_id"
class="form-control">

<option value="1" <?= $user['role_id']==1?'selected':'' ?>>Admin</option>
<option value="2" <?= $user['role_id']==2?'selected':'' ?>>Dosen</option>
<option value="3" <?= $user['role_id']==3?'selected':'' ?>>Mahasiswa</option>

</select>

</div>

<button class="btn btn-success">

Update

</button>

<a href="users.php" class="btn btn-secondary">

Kembali

</a>

</form>

</div>

</div>

</div>

</body>
</html>