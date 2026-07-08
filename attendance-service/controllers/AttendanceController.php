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

    public function scan()
    {
        if (!isset($_SESSION['id'])) {
            die("Silakan login terlebih dahulu.");
        }

        if (empty($_POST['token'])) {
            die("Token QR tidak ditemukan.");
        }

        $token = $_POST['token'];

        // cek token QR
        $qr = $this->qr->getByToken($token);

        if (!$qr) {
            die("QR Code tidak valid.");
        }

        // cek expired
        if (strtotime($qr['expired_at']) < time()) {
            die("QR Code sudah expired.");
        }

        // cek sudah absen
        $cek = $this->attendance->cekSudahAbsen(
            $_SESSION['id'],
            $qr['jadwal_id']
        );

        if ($cek) {
            die("Anda sudah melakukan absensi.");
        }

        // cek terlambat
        $status = "Hadir";

        $stmt = $this->conn->prepare("
            SELECT tanggal,jam_mulai
            FROM jadwal
            WHERE id=?
        ");

        $stmt->execute([$qr['jadwal_id']]);

        $jadwal = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($jadwal) {

            $mulai = strtotime(
                $jadwal['tanggal']." ".$jadwal['jam_mulai']
            );

            if (time() > ($mulai + (15 * 60))) {
                $status = "Terlambat";
            }
        }

        // simpan absensi
        $this->attendance->simpan([

            "user_id" => $_SESSION['id'],

            "jadwal_id" => $qr['jadwal_id'],

            "status" => $status,

            "device" => $_SERVER['HTTP_USER_AGENT'],

            "ip" => $_SERVER['REMOTE_ADDR']

        ]);

       $_SESSION['success'] = "Absensi berhasil.";

header("Location: ../../frontend/pages/riwayat.php");

exit;
    }

public function riwayat()
{
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }

    var_dump($_SESSION);
    exit;
}

   public function laporan()
{
    echo json_encode(
        $this->attendance->laporan()
    );
}

    public function laporan()
    {
        echo json_encode(

            $this->attendance->laporan()

        );
    }
}