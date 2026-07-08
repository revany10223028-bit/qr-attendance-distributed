<?php

class Report
{
    private $conn;

    public function __construct($db)
    {
        $this->conn=$db;
    }

    public function getAll()
    {
        $stmt=$this->conn->query("
        SELECT *
        FROM attendance
        ORDER BY scan_time DESC
        ");

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function totalAbsensi()
    {
        $stmt=$this->conn->query("
        SELECT COUNT(*) total
        FROM attendance
        ");

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}