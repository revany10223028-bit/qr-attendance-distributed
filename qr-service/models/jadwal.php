<?php

class Jadwal
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function getAll()
    {
        $sql = "
        SELECT *
        FROM jadwal
        ORDER BY tanggal ASC,
        jam_mulai ASC
        ";

        $stmt = $this->conn->prepare($sql);

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id)
    {
        $sql = "
        SELECT *
        FROM jadwal
        WHERE id=?
        ";

        $stmt = $this->conn->prepare($sql);

        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function insert($data)
    {
        $sql = "
        INSERT INTO jadwal
        (
            kode_mk,
            mata_kuliah,
            kelas,
            dosen,
            tanggal,
            jam_mulai,
            jam_selesai
        )

        VALUES(?,?,?,?,?,?,?)
        ";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([

            $data['kode_mk'],
            $data['mata_kuliah'],
            $data['kelas'],
            $data['dosen'],
            $data['tanggal'],
            $data['jam_mulai'],
            $data['jam_selesai']

        ]);
    }
}