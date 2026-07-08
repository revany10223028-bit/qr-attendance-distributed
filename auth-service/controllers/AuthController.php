<?php

require_once __DIR__ . "/../config/Database.php";
require_once __DIR__ . "/../models/User.php";

class AuthController
{
    private $conn;
    private $user;

    public function __construct()
    {
        session_start();

        $db = new Database();

        $this->conn = $db->connect();

        $this->user = new User($this->conn);
    }

    public function login()
    {
        if (!isset($_POST['email']) || !isset($_POST['password'])) {

            die("Email atau Password kosong.");

        }

        $email = $_POST['email'];
        $password = $_POST['password'];

        $login = $this->user->login($email, $password);

        if (!$login) {

            die("Email atau Password salah.");

        }

        $_SESSION['id'] = $login['id'];
        $_SESSION['nama'] = $login['nama'];
        $_SESSION['email'] = $login['email'];
        $_SESSION['role_id'] = $login['role_id'];
        $_SESSION['role'] = $login['nama_role'];

        if ($login['role_id'] == 1) {

            header("Location: ../../frontend/pages/dashboard-admin.php");

        } elseif ($login['role_id'] == 2) {

            header("Location: ../../frontend/pages/dashboard-dosen.php");

        } elseif ($login['role_id'] == 3) {

            header("Location: ../../frontend/pages/dashboard-mahasiswa.php");

        } else {

            session_destroy();

            die("Role tidak dikenali.");

        }

        exit;
    }

    public function logout()
    {
        session_destroy();

        header("Location: ../../frontend/login.php");

        exit;
    }
}