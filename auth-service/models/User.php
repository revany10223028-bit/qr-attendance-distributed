<?php

class User
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    // Login
    public function login($email, $password)
    {
        $sql = "SELECT
                    users.id,
                    users.nama,
                    users.email,
                    users.role_id,
                    roles.nama_role
                FROM users
                INNER JOIN roles
                    ON users.role_id = roles.id
                WHERE users.email = ?
                AND users.password = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$email, $password]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Ambil semua user
    public function getAll()
    {
        $sql = "SELECT
                    users.*,
                    roles.nama_role
                FROM users
                INNER JOIN roles
                    ON users.role_id = roles.id
                ORDER BY users.id DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Ambil user berdasarkan ID
    public function getById($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE id=?");
        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Tambah user
    public function insert($data)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO users (role_id,nama,email,password)
             VALUES (?,?,?,?)"
        );

        return $stmt->execute([
            $data['role_id'],
            $data['nama'],
            $data['email'],
            $data['password']
        ]);
    }

    // Hapus user
    public function delete($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM users WHERE id=?");
        return $stmt->execute([$id]);
    }

    // Update user
    public function update($id, $data)
    {
        $stmt = $this->conn->prepare(
            "UPDATE users
             SET role_id=?,
                 nama=?,
                 email=?,
                 password=?
             WHERE id=?"
        );

        return $stmt->execute([
            $data['role_id'],
            $data['nama'],
            $data['email'],
            $data['password'],
            $id
        ]);
    }
}