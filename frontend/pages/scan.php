<?php
require_once "../../auth-service/middleware/AuthMiddleware.php";
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<title>Scan QR Absensi</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<script src="https://unpkg.com/html5-qrcode"></script>

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-6">

<div class="card shadow">

<div class="card-header bg-success text-white">

<h4 class="mb-0">

Scan QR Absensi

</h4>

</div>

<div class="card-body text-center">

<p>

Arahkan kamera ke QR Code yang diberikan dosen.

</p>

<div id="reader"></div>

<div id="status" class="mt-3 text-success fw-bold"></div>

<form
id="formScan"
method="POST"
action="../../qr-service/api/scan.php">

<input
type="hidden"
name="token"
id="token">

</form>

<br>

<a
href="dashboard-mahasiswa.php"
class="btn btn-secondary">

Kembali

</a>

</div>

</div>

</div>

</div>

</div>

<script>

let sudahScan = false;

function sukses(decodedText){

    if(sudahScan){
        return;
    }

    sudahScan = true;

    document.getElementById("status").innerHTML =
    "QR berhasil dibaca. Sedang memproses absensi...";

    document.getElementById("token").value = decodedText;

    setTimeout(function(){

        document.getElementById("formScan").submit();

    },500);

}

function gagal(error){

    // abaikan error scan
}

const scanner = new Html5QrcodeScanner(

    "reader",

    {

        fps:10,

        qrbox:250

    },

    false

);

scanner.render(

    sukses,

    gagal

);

</script>

</body>

</html>