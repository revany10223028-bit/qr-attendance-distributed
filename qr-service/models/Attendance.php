<?php

class Attendance
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    // Cek apakah user sudah absen
    public function cekSudahAbsen($user_id, $jadwal_id)
    {
        $stmt = $this->conn->prepare("
            SELECT id
            FROM attendance
            WHERE user_id = ?
            AND jadwal_id = ?
        ");

        $stmt->execute([
            $user_id,
            $jadwal_id
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Simpan absensi
    public function simpan($data)
    {
        $stmt = $this->conn->prepare("
            INSERT INTO attendance
            (
                user_id,
                jadwal_id,
                scan_time,
                status,
                device,
                ip_address
            )
            VALUES
            (
                ?,?,?,?,?,?
            )
        ");

        return $stmt->execute([
            $data['user_id'],
            $data['jadwal_id'],
            date("Y-m-d H:i:s"),
            $data['status'],
            $data['device'],
            $data['ip']
        ]);
    }

    // Riwayat mahasiswa
    public function riwayat($user_id)
    {
        $stmt = $this->conn->prepare("
            SELECT
                attendance.*,
                jadwal.mata_kuliah,
                jadwal.kelas,
                jadwal.tanggal
            FROM attendance
            JOIN jadwal
                ON attendance.jadwal_id = jadwal.id
            WHERE attendance.user_id = ?
            ORDER BY attendance.scan_time DESC
        ");

        $stmt->execute([$user_id]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Laporan admin
public function laporan()
{
    $stmt = $this->conn->query("
        SELECT
            attendance.*,
            jadwal.mata_kuliah,
            jadwal.kelas,
            jadwal.tanggal
        FROM attendance
        INNER JOIN jadwal
            ON attendance.jadwal_id = jadwal.id
        ORDER BY attendance.scan_time DESC
    ");

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}