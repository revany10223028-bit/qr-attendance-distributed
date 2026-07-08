<?php

class QR
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    // Simpan QR ke database
    public function generate($jadwal, $token, $gambar, $expired)
    {
        $sql = "INSERT INTO qr_codes
                (jadwal_id, qr_token, qr_image, expired_at, status)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            $jadwal,
            $token,
            $gambar,
            $expired,
            "aktif"
        ]);
    }

    // Cari QR berdasarkan token
    public function getByToken($token)
    {
        $sql = "SELECT *
                FROM qr_codes
                WHERE qr_token = ?
                LIMIT 1";

        $stmt = $this->conn->prepare($sql);

        $stmt->execute([$token]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Ambil semua QR
    public function getAll()
    {
        $stmt = $this->conn->query("
            SELECT qr_codes.*, jadwal.mata_kuliah
            FROM qr_codes
            JOIN jadwal
            ON qr_codes.jadwal_id = jadwal.id
            ORDER BY qr_codes.created_at DESC
        ");

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}