<?php

class Attendance
{

    private $conn;

    public function __construct($db)
    {
        $this->conn=$db;
    }

    public function save($user,$jadwal,$token)
    {

        $sql="INSERT INTO attendance
        (user_id,jadwal_id,qr_token)
        VALUES(?,?,?)";

        $stmt=$this->conn->prepare($sql);

        return $stmt->execute([

            $user,

            $jadwal,

            $token

        ]);

    }

}

public function sudahAbsen($user,$jadwal)
{

    $sql="SELECT COUNT(*) jumlah
    FROM attendance
    WHERE user_id=?
    AND jadwal_id=?";

    $stmt=$this->conn->prepare($sql);

    $stmt->execute([

        $user,

        $jadwal

    ]);

    return $stmt->fetch(PDO::FETCH_ASSOC);

}

public function laporan()
{
    $stmt = $this->conn->query("
        SELECT
            attendance.*,
            jadwal.mata_kuliah,
            jadwal.kelas,
            jadwal.tanggal
        FROM attendance
        JOIN jadwal
            ON attendance.jadwal_id = jadwal.id
        ORDER BY attendance.scan_time DESC
    ");

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
