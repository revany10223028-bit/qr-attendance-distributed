<?php

require_once __DIR__ . "/../config/Database.php";
require_once __DIR__ . "/../models/QR.php";
require_once __DIR__ . "/../libraries/phpqrcode/qrlib.php";

class QRController
{
    private $conn;
    private $qr;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->connect();
        $this->qr = new QR($this->conn);
    }

    // Menampilkan semua QR
    public function index()
    {
        echo json_encode(
            $this->qr->getAll()
        );
    }

    // Generate QR
    public function generate()
    {
        if (!isset($_POST['jadwal_id'])) {
            die("Jadwal belum dipilih.");
        }

        $jadwal = $_POST['jadwal_id'];

        $token = bin2hex(random_bytes(16));

        $expired = date(
            "Y-m-d H:i:s",
            strtotime("+10 minutes")
        );

        $folder = __DIR__ . "/../qrcode/";

        if (!file_exists($folder)) {
            mkdir($folder, 0777, true);
        }

        $gambar = $token . ".png";

        QRcode::png(
            $token,
            $folder . $gambar,
            QR_ECLEVEL_H,
            10
        );

        $simpan = $this->qr->generate(
            $jadwal,
            $token,
            $gambar,
            $expired
        );

        if ($simpan) {

            header("Location: ../../frontend/pages/generate.php?img=".$gambar);
            exit;

        } else {

            die("Gagal menyimpan QR.");

        }
    }

    // Validasi QR
    public function validate()
    {
        if (!isset($_POST['token'])) {

            echo json_encode([
                "status" => false,
                "message" => "Token tidak dikirim."
            ]);

            exit;
        }

        $token = $_POST['token'];

        $data = $this->qr->getByToken($token);

        if (!$data) {

            echo json_encode([
                "status" => false,
                "message" => "QR tidak ditemukan."
            ]);

            exit;
        }

        if (strtotime($data['expired_at']) < time()) {

            echo json_encode([
                "status" => false,
                "message" => "QR Expired."
            ]);

            exit;
        }

        echo json_encode([
            "status" => true,
            "jadwal_id" => $data['jadwal_id'],
            "token" => $data['qr_token']
        ]);
    }
}