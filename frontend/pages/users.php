<?php

require_once "../../auth-service/middleware/AuthMiddleware.php";

$url = "http://localhost/qr-attendance-distributed/auth-service/api/users.php";

$json = @file_get_contents($url);

$data = [];

if ($json !== false) {

    $data = json_decode($json, true);

    if (!is_array($data)) {
        $data = [];
    }

}

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<title>Data User</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>Data User</h2>

<a href="tambah-user.php" class="btn btn-primary mb-3">
    Tambah User
</a>

<table class="table table-bordered table-striped">

<thead class="table-dark">

<tr>
    <th>No</th>
    <th>Nama</th>
    <th>Email</th>
    <th>Role</th>
    <th width="170">Aksi</th>
</tr>

</thead>

<tbody>

<?php if (!empty($data)) : ?>

<?php $no = 1; ?>

<?php foreach ($data as $row) : ?>

<tr>

<td><?= $no++ ?></td>

<td><?= htmlspecialchars($row['nama']) ?></td>

<td><?= htmlspecialchars($row['email']) ?></td>

<td><?= htmlspecialchars($row['nama_role']) ?></td>

<td>

<a
href="edit-user.php?id=<?= $row['id'] ?>"
class="btn btn-warning btn-sm">

Edit

</a>

<a
href="../../auth-service/api/hapus-user.php?id=<?= $row['id'] ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Yakin ingin menghapus user ini?')">

Hapus

</a>

</td>

</tr>

<?php endforeach; ?>

<?php else : ?>

<tr>

<td colspan="5" class="text-center">

Belum ada data user.

</td>

</tr>

<?php endif; ?>

</tbody>

</table>

</div>

</body>

</html>