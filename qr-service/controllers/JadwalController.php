<?php

require_once __DIR__ . "/../config/Database.php";
require_once __DIR__ . "/../models/Jadwal.php";

class JadwalController
{
    private $conn;
    private $jadwal;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->connect();
        $this->jadwal = new Jadwal($this->conn);
    }

    // Menampilkan semua jadwal
    public function index()
    {
        header("Content-Type: application/json");

        echo json_encode(
            $this->jadwal->getAll()
        );
    }

    // Menampilkan satu jadwal
    public function show($id)
    {
        header("Content-Type: application/json");

        echo json_encode(
            $this->jadwal->getById($id)
        );
    }

    // Menambahkan jadwal
    public function store()
    {
        if ($this->jadwal->insert($_POST)) {

            echo json_encode([
                "status" => true,
                "message" => "Jadwal berhasil ditambahkan."
            ]);

        } else {

            echo json_encode([
                "status" => false,
                "message" => "Gagal menambahkan jadwal."
            ]);

        }
    }
}