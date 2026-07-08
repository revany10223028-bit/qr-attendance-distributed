<?php

require_once "../config/Database.php";
require_once "../models/User.php";

class UserController
{
    private $conn;
    private $user;

    public function __construct()
    {
        $db = new Database();
        $this->conn = $db->connect();
        $this->user = new User($this->conn);
    }

    // Menampilkan semua user
    public function index()
    {
        echo json_encode(
            $this->user->getAll()
        );
    }

    // Menambah user
    public function store()
    {
        if ($this->user->insert($_POST)) {

            header("Location: ../../frontend/pages/users.php");
            exit;

        } else {

            echo "Gagal menambahkan user.";

        }
    }

    // Menghapus user
    public function delete()
    {
        if (!isset($_GET['id'])) {
            die("ID tidak ditemukan");
        }

        $this->user->delete($_GET['id']);

        header("Location: ../../frontend/pages/users.php");
        exit;
    }

    // Menampilkan satu user
    public function show($id)
    {
        return $this->user->getById($id);
    }

    // Update user
    public function update($id)
    {
        if ($this->user->update($id, $_POST)) {

            header("Location: ../../frontend/pages/users.php");
            exit;

        } else {

            echo "Gagal update user.";

        }
    }
}