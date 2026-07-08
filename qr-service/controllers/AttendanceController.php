<?php

require_once __DIR__ . "/../config/Database.php";
require_once __DIR__ . "/../models/Attendance.php";
require_once __DIR__ . "/../models/QR.php";

class AttendanceController
{
    private $conn;
    private $attendance;
    private $qr;

    public function __construct()
    {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }

        $db = new Database();
        $this->conn = $db->connect();

        $this->attendance = new Attendance($this->conn);
        $this->qr = new QR($this->conn);
    }

    // ==========================
    // SCAN QR
    // ==========================
    public function scan()
    {
        if (!isset($_SESSION['id'])) {
            die("Silakan login terlebih dahulu.");
        }

        if (!isset($_POST['token']) || empty($_POST['token'])) {
            die("Token QR tidak ditemukan.");
        }

        $token = $_POST['token'];

        // Ambil data QR
        $qr = $this->qr->getByToken($token);

        if (!$qr) {
            die("QR Code tidak ditemukan.");
        }

        // Cek expired
        if (strtotime($qr['expired_at']) < time()) {

            $stmt = $this->conn->prepare("
                UPDATE qr_codes
                SET status='expired'
                WHERE id=?
            ");

            $stmt->execute([$qr['id']]);

            die("QR Code sudah expired.");
        }

        // Cek apakah sudah absen
        $cek = $this->attendance->cekSudahAbsen(
            $_SESSION['id'],
            $qr['jadwal_id']
        );

        if ($cek) {
            $_SESSION['success'] = "Anda sudah melakukan absensi.";

            header("Location: ../../frontend/pages/riwayat.php");
            exit;
        }

        // Simpan absensi
        $this->attendance->simpan([
            "user_id"   => $_SESSION['id'],
            "jadwal_id" => $qr['jadwal_id'],
            "status"    => "Hadir",
            "device"    => $_SERVER['HTTP_USER_AGENT'],
            "ip"        => $_SERVER['REMOTE_ADDR']
        ]);

        $_SESSION['success'] = "Absensi berhasil.";

        header("Location: ../../frontend/pages/riwayat.php");
        exit;
    }

    // ==========================
    // RIWAYAT MAHASISWA
    // ==========================
    public function riwayat()
    {
        if (!isset($_SESSION['id'])) {
            echo json_encode([]);
            exit;
        }

        echo json_encode(
            $this->attendance->riwayat($_SESSION['id'])
        );
    }

    // ==========================
    // LAPORAN ADMIN
    // ==========================
    public function laporan()
    {
        echo json_encode(
            $this->attendance->laporan()
        );
    }
}