<?php
session_start();

if (isset($_SESSION['login'])) {
    header("Location: dashboard-admin.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - Sistem Absensi QR</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container">

    <div class="row justify-content-center align-items-center" style="min-height:100vh;">

        <div class="col-md-5">

            <div class="card shadow">

                <div class="card-header bg-primary text-white text-center">

                    <h3>Sistem Absensi QR Code</h3>

                </div>

                <div class="card-body">

                    <?php
                    if(isset($_GET['error'])){
                    ?>

                    <div class="alert alert-danger">

                        Email atau Password salah!

                    </div>

                    <?php
                    }
                    ?>

                    <form action="../../auth-service/api/login.php" method="POST">

                        <div class="mb-3">

                            <label class="form-label">

                                Email

                            </label>

                            <input
                                type="email"
                                name="email"
                                class="form-control"
                                placeholder="Masukkan Email"
                                required>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">

                                Password

                            </label>

                            <input
                                type="password"
                                name="password"
                                class="form-control"
                                placeholder="Masukkan Password"
                                required>

                        </div>

                        <button
                            type="submit"
                            class="btn btn-primary w-100">

                            Login

                        </button>

                    </form>

                </div>

                <div class="card-footer text-center">

                    <small>

                        Distributed QR Attendance System

                    </small>

                </div>

            </div>

        </div>

    </div>

</div>

</body>

</html>